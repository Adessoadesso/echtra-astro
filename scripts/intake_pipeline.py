#!/usr/bin/env python3
"""
Safe intake pipeline for experience batches.

Flow:
1) Validate + normalize intake JSON.
2) Optionally add "Multi-Day" category where duration/categories indicate multi-day.
3) Backup original intake file (on --apply) and retain latest N backups.
4) Write updated intake JSON atomically (on --apply).
5) Run importer and astro sync (on --apply, unless skipped).
"""

from __future__ import annotations

import argparse
import datetime as dt
import json
import re
import shutil
import subprocess
import sys
from difflib import SequenceMatcher
from pathlib import Path
from tempfile import NamedTemporaryFile
from typing import Any


ROOT = Path(__file__).resolve().parent.parent
DEFAULT_INTAKE = ROOT / "data" / "intake" / "experiences.json"
CONTENT_DIR = ROOT / "src" / "content" / "experiences"
BACKUPS_ROOT = ROOT / "data" / "intake" / "backups"
CONTENT_BACKUPS_ROOT = ROOT / "data" / "intake" / "content-backups"
SITE_SNAPSHOTS_ROOT = ROOT / "data" / "intake" / "site-snapshots"
REJECTED_ROOT = ROOT / "data" / "intake" / "rejected"

MULTI_DAY_TAG = "Multi-Day"
MULTI_DAY_PATTERN = re.compile(r"(multi[\s-]?day|\b\d+\s*days?\b|\b\d+\s*nights?\b)", re.IGNORECASE)
SLUG_PATTERN = re.compile(r"^[a-z0-9]+(?:-[a-z0-9]+)*$")
EMAIL_PATTERN = re.compile(r"^[^\s@]+@[^\s@]+\.[^\s@]+$")


class IntakeError(Exception):
    pass


def normalize_text(value: Any) -> str:
    s = str(value or "").strip().lower()
    s = re.sub(r"[^a-z0-9]+", " ", s)
    return " ".join(s.split())


def normalize_url(value: Any) -> str:
    raw = str(value or "").strip().lower()
    if not raw:
        return ""
    raw = re.sub(r"^https?://", "", raw)
    raw = raw.rstrip("/")
    return raw


def to_slug(value: str) -> str:
    s = str(value or "").strip().lower()
    s = re.sub(r"[^a-z0-9]+", "-", s)
    s = re.sub(r"^-+|-+$", "", s)
    return s


def as_list(value: Any) -> list[str]:
    if value is None:
        return []
    if isinstance(value, list):
        return [str(x).strip() for x in value if str(x).strip()]
    return [x.strip() for x in str(value).split("|") if x.strip()]


def normalize_slug(record: dict[str, Any]) -> str:
    raw = record.get("slug") or record.get("id") or record.get("title") or ""
    slug = to_slug(str(raw))
    if not slug:
        raise IntakeError("Row missing slug/title.")
    if not SLUG_PATTERN.match(slug):
        raise IntakeError(f'Invalid slug "{slug}".')
    return slug


def add_multi_day_tag(record: dict[str, Any]) -> bool:
    categories = as_list(record.get("categories"))
    duration = str(record.get("duration") or "").strip()
    signal_text = f"{duration} {' '.join(categories)}"
    has_signal = bool(MULTI_DAY_PATTERN.search(signal_text))
    has_tag = any(c.lower() == MULTI_DAY_TAG.lower() for c in categories)
    if has_signal and not has_tag:
        categories.append(MULTI_DAY_TAG)
        record["categories"] = categories
        return True
    return False


def validate_record(record: Any, index: int) -> dict[str, Any]:
    if not isinstance(record, dict):
        raise IntakeError(f"Row {index}: expected object.")

    title = str(record.get("title") or "").strip()
    operator_name = str(record.get("operatorName") or "").strip()
    if not title:
        raise IntakeError(f"Row {index}: missing title.")
    if not operator_name:
        raise IntakeError(f"Row {index}: missing operatorName.")

    record["slug"] = normalize_slug(record)
    operator_contact = str(record.get("operatorContact") or "").strip()
    if operator_contact and not EMAIL_PATTERN.match(operator_contact):
        moved = f"Operator contact (non-email): {operator_contact}"
        existing_notes = str(record.get("internalNotes") or "").strip()
        record["internalNotes"] = f"{existing_notes} | {moved}" if existing_notes else moved
        record["operatorContact"] = ""

    requested_visibility = str(record.get("listingVisibility") or "").strip().lower()
    requested_bookable = bool(record.get("isBookable") is True)
    requested_calendar = bool(record.get("bookingCalendarEnabled") is True)
    requested_published = bool(record.get("isPublished") is True)
    if requested_visibility == "public":
        raise IntakeError(f'Row {index} ({record["slug"]}): listingVisibility=public is blocked for safety.')
    if requested_bookable:
        raise IntakeError(f'Row {index} ({record["slug"]}): isBookable=true is blocked for safety.')
    if requested_calendar:
        raise IntakeError(
            f'Row {index} ({record["slug"]}): bookingCalendarEnabled=true is blocked for safety.'
        )
    if requested_published:
        raise IntakeError(f'Row {index} ({record["slug"]}): isPublished=true is blocked for safety.')

    # Safety defaults at intake level to prevent accidental publishability.
    record["isPublished"] = False
    record["isBookable"] = False
    record["bookingCalendarEnabled"] = False
    record["listingVisibility"] = "preview"

    if "categories" in record and not isinstance(record["categories"], list):
        record["categories"] = as_list(record["categories"])
    if "locations" in record and not isinstance(record["locations"], list):
        record["locations"] = as_list(record["locations"])

    if "gttdPlaceIds" in record and record["gttdPlaceIds"] is not None:
        if not isinstance(record["gttdPlaceIds"], list):
            raise IntakeError(f'Row {index} ({record["slug"]}): gttdPlaceIds must be an array.')
        for i, pid in enumerate(record["gttdPlaceIds"]):
            if not isinstance(pid, dict) or not str(pid.get("placeId") or "").strip():
                raise IntakeError(
                    f'Row {index} ({record["slug"]}): gttdPlaceIds[{i}] needs a placeId.'
                )

    if "highlights" in record and record["highlights"] is not None:
        if not isinstance(record["highlights"], list):
            raise IntakeError(f'Row {index} ({record["slug"]}): highlights must be an array.')
        for i, h in enumerate(record["highlights"]):
            if not isinstance(h, dict):
                raise IntakeError(f'Row {index} ({record["slug"]}): highlights[{i}] must be an object.')
            if not str(h.get("title") or "").strip() or not str(h.get("description") or "").strip():
                raise IntakeError(
                    f'Row {index} ({record["slug"]}): highlights[{i}] needs title and description.'
                )

    return record


def parse_scalar(frontmatter: str, key: str) -> str:
    m = re.search(rf"^{re.escape(key)}:\s*(.+)$", frontmatter, flags=re.MULTILINE)
    if not m:
        return ""
    return str(m.group(1)).strip().strip('"').strip("'")


def parse_place_ids(frontmatter: str) -> set[str]:
    ids = set()
    for m in re.finditer(r"^\s*placeId:\s*(.+)$", frontmatter, flags=re.MULTILINE):
        v = str(m.group(1)).strip().strip('"').strip("'")
        if v:
            ids.add(v)
    return ids


def read_frontmatter(md_text: str) -> str:
    m = re.match(r"^---\n([\s\S]*?)\n---", md_text)
    return m.group(1) if m else ""


def build_existing_index() -> list[dict[str, Any]]:
    rows: list[dict[str, Any]] = []
    for p in CONTENT_DIR.glob("*.md"):
        text = p.read_text(encoding="utf-8")
        fm = read_frontmatter(text)
        rows.append(
            {
                "slug": p.stem,
                "title_norm": normalize_text(parse_scalar(fm, "title")),
                "operator_norm": normalize_text(parse_scalar(fm, "operatorName")),
                "website_norm": normalize_url(parse_scalar(fm, "operatorWebsite")),
                "contact_norm": normalize_text(parse_scalar(fm, "operatorContact")),
                "meeting_norm": normalize_text(parse_scalar(fm, "meetingPoint")),
                "place_ids": parse_place_ids(fm),
            }
        )
    return rows


def candidate_signature(rec: dict[str, Any]) -> dict[str, Any]:
    place_ids = {
        str(p.get("placeId") or "").strip()
        for p in (rec.get("gttdPlaceIds") or [])
        if isinstance(p, dict) and str(p.get("placeId") or "").strip()
    }
    return {
        "slug": rec.get("slug", ""),
        "title_norm": normalize_text(rec.get("title", "")),
        "operator_norm": normalize_text(rec.get("operatorName", "")),
        "website_norm": normalize_url(rec.get("operatorWebsite", "")),
        "contact_norm": normalize_text(rec.get("operatorContact", "")),
        "meeting_norm": normalize_text(rec.get("meetingPoint", "")),
        "place_ids": place_ids,
    }


def title_similarity(a: str, b: str) -> float:
    if not a or not b:
        return 0.0
    return SequenceMatcher(None, a, b).ratio()


def duplicate_reason(candidate: dict[str, Any], existing: dict[str, Any]) -> str:
    if candidate["website_norm"] and candidate["website_norm"] == existing["website_norm"]:
        if candidate["operator_norm"] and candidate["operator_norm"] == existing["operator_norm"]:
            return "same operator + website"
    if candidate["contact_norm"] and candidate["contact_norm"] == existing["contact_norm"]:
        if candidate["operator_norm"] and candidate["operator_norm"] == existing["operator_norm"]:
            return "same operator + contact"
    if candidate["place_ids"] and existing["place_ids"] and (candidate["place_ids"] & existing["place_ids"]):
        if candidate["operator_norm"] and candidate["operator_norm"] == existing["operator_norm"]:
            return "same operator + overlapping gttdPlaceIds"
    if candidate["operator_norm"] and candidate["operator_norm"] == existing["operator_norm"]:
        if title_similarity(candidate["title_norm"], existing["title_norm"]) >= 0.86:
            return "same operator + very similar title"
    if candidate["title_norm"] and candidate["title_norm"] == existing["title_norm"]:
        if candidate["meeting_norm"] and candidate["meeting_norm"] == existing["meeting_norm"]:
            return "same title + same meeting point"
    return ""


def reject_duplicates(
    validated: list[dict[str, Any]], existing_index: list[dict[str, Any]]
) -> tuple[list[dict[str, Any]], list[dict[str, Any]]]:
    accepted: list[dict[str, Any]] = []
    rejected: list[dict[str, Any]] = []

    # Build "seen" index from existing + accepted as we go, to catch in-batch dupes too.
    seen = list(existing_index)
    for rec in validated:
        cand = candidate_signature(rec)
        reason = ""
        match_slug = ""
        for ex in seen:
            reason = duplicate_reason(cand, ex)
            if reason:
                match_slug = ex.get("slug", "")
                break
        if reason:
            rejected.append(
                {
                    "slug": rec.get("slug", ""),
                    "duplicateOfSlug": match_slug,
                    "reason": reason,
                    "record": rec,
                }
            )
            continue
        accepted.append(rec)
        seen.append(cand)
    return accepted, rejected


def create_backup(intake_path: Path, keep: int) -> Path:
    stamp = dt.datetime.now().strftime("%Y%m%d-%H%M%S")
    target_dir = BACKUPS_ROOT / intake_path.stem
    target_dir.mkdir(parents=True, exist_ok=True)
    backup_path = target_dir / f"{intake_path.stem}-{stamp}.json"
    shutil.copy2(intake_path, backup_path)

    backups = sorted(target_dir.glob("*.json"), key=lambda p: p.stat().st_mtime, reverse=True)
    for old in backups[keep:]:
        old.unlink(missing_ok=True)

    return backup_path


def create_content_backup(
    intake_path: Path, existing_slugs: list[str], keep: int, overwrite: bool
) -> Path | None:
    # Content files only need backup when they may be changed by import.
    # Non-overwrite imports skip existing files by design.
    if not existing_slugs or not overwrite:
        return None

    stamp = dt.datetime.now().strftime("%Y%m%d-%H%M%S")
    target_dir = CONTENT_BACKUPS_ROOT / intake_path.stem / stamp
    target_dir.mkdir(parents=True, exist_ok=True)

    copied = 0
    for slug in existing_slugs:
        src = CONTENT_DIR / f"{slug}.md"
        if not src.exists():
            continue
        shutil.copy2(src, target_dir / src.name)
        copied += 1

    # Keep only the newest N snapshot folders for this intake file.
    family_root = CONTENT_BACKUPS_ROOT / intake_path.stem
    snapshots = sorted(
        [p for p in family_root.iterdir() if p.is_dir()],
        key=lambda p: p.stat().st_mtime,
        reverse=True,
    )
    for old in snapshots[keep:]:
        shutil.rmtree(old, ignore_errors=True)

    return target_dir if copied else None


def create_site_snapshot(intake_path: Path, keep: int) -> Path:
    """
    Create a zipped snapshot of the full experiences content folder so imports can be
    rolled back to a known good pre-import state (including deletion of newly created files).
    """
    SITE_SNAPSHOTS_ROOT.mkdir(parents=True, exist_ok=True)
    stamp = dt.datetime.now().strftime("%Y%m%d-%H%M%S")
    safe_name = f"{stamp}-{intake_path.stem}-experiences"
    archive_base = SITE_SNAPSHOTS_ROOT / safe_name
    archive_file = shutil.make_archive(
        base_name=str(archive_base),
        format="zip",
        root_dir=str(CONTENT_DIR.parent),
        base_dir=CONTENT_DIR.name,
    )

    snapshots = sorted(
        SITE_SNAPSHOTS_ROOT.glob("*.zip"),
        key=lambda p: p.stat().st_mtime,
        reverse=True,
    )
    for old in snapshots[keep:]:
        old.unlink(missing_ok=True)

    return Path(archive_file)


def write_rejected_file(intake_path: Path, rejected: list[dict[str, Any]]) -> Path | None:
    if not rejected:
        return None
    REJECTED_ROOT.mkdir(parents=True, exist_ok=True)
    stamp = dt.datetime.now().strftime("%Y%m%d-%H%M%S")
    out = REJECTED_ROOT / f"{intake_path.stem}-duplicates-{stamp}.json"
    out.write_text(json.dumps(rejected, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    return out


def atomic_write_json(path: Path, payload: list[dict[str, Any]]) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    with NamedTemporaryFile("w", encoding="utf-8", delete=False, dir=str(path.parent), suffix=".tmp") as tmp:
        json.dump(payload, tmp, indent=2, ensure_ascii=False)
        tmp.write("\n")
        tmp_path = Path(tmp.name)
    tmp_path.replace(path)


def run_cmd(command: list[str]) -> None:
    exe = command[0]
    if sys.platform.startswith("win"):
        resolved = shutil.which(exe) or shutil.which(f"{exe}.cmd") or shutil.which(f"{exe}.bat")
        if resolved:
            command = [resolved, *command[1:]]
    result = subprocess.run(command, cwd=ROOT)
    if result.returncode != 0:
        raise IntakeError(f"Command failed ({result.returncode}): {' '.join(command)}")


def parse_args() -> argparse.Namespace:
    parser = argparse.ArgumentParser(description="Validate, tag, import, and sync intake files safely.")
    parser.add_argument("--file", default=str(DEFAULT_INTAKE), help="Path to intake JSON file.")
    parser.add_argument("--apply", action="store_true", help="Apply changes. Default is dry-run.")
    parser.add_argument(
        "--auto",
        action="store_true",
        help="Run dry-run preview, then apply + backup + import + sync.",
    )
    parser.add_argument("--keep-backups", type=int, default=30, help="How many backups to retain per intake file.")
    parser.add_argument("--overwrite", action="store_true", help="Pass --overwrite to intake importer.")
    parser.add_argument("--skip-import", action="store_true", help="Do not run npm import:intake.")
    parser.add_argument("--skip-sync", action="store_true", help="Do not run astro sync.")
    return parser.parse_args()


def main() -> int:
    args = parse_args()
    if args.apply and args.auto:
        raise IntakeError("Use either --apply or --auto, not both.")
    intake_path = Path(args.file)
    if not intake_path.is_absolute():
        intake_path = (ROOT / intake_path).resolve()

    if not intake_path.exists():
        raise IntakeError(f"Missing intake file: {intake_path}")
    if intake_path.suffix.lower() != ".json":
        raise IntakeError("Intake file must be a .json file.")
    if args.keep_backups < 1:
        raise IntakeError("--keep-backups must be >= 1.")

    raw = intake_path.read_text(encoding="utf-8")
    try:
        data = json.loads(raw)
    except json.JSONDecodeError as exc:
        raise IntakeError(f"Invalid JSON: {exc}") from exc

    if not isinstance(data, list):
        raise IntakeError("Intake JSON must be an array of objects.")
    if not data:
        raise IntakeError("Intake JSON is empty.")

    seen: set[str] = set()
    existing_slugs = {p.stem for p in CONTENT_DIR.glob("*.md")}
    existing_index = build_existing_index()
    tag_added = 0
    validated: list[dict[str, Any]] = []
    created_slugs: list[str] = []
    exists_in_content: list[str] = []

    for i, row in enumerate(data, start=1):
        rec = validate_record(row, i)
        slug = rec["slug"]
        if slug in seen:
            raise IntakeError(f'Duplicate slug in intake: "{slug}"')
        seen.add(slug)

        if add_multi_day_tag(rec):
            tag_added += 1

        if slug in existing_slugs:
            exists_in_content.append(slug)
        else:
            created_slugs.append(slug)

        validated.append(rec)

    accepted_rows, rejected_rows = reject_duplicates(validated, existing_index)

    print(f"[pipeline] intake: {intake_path}")
    print(f"[pipeline] rows: {len(validated)}")
    print(f"[pipeline] accepted rows: {len(accepted_rows)}")
    print(f"[pipeline] rejected as possible duplicates: {len(rejected_rows)}")
    print(f"[pipeline] multi-day tags added: {tag_added}")
    print(f"[pipeline] new slugs (vs content): {len(created_slugs)}")
    print(f"[pipeline] existing slugs in content: {len(exists_in_content)}")
    if exists_in_content and not args.overwrite:
        print("[pipeline] note: existing slugs will be skipped by importer unless --overwrite is used.")

    should_apply = args.apply or args.auto

    if not should_apply:
        print("[pipeline] dry-run complete (no files changed).")
        return 0

    if args.auto:
        print("[pipeline] auto mode: dry-run checks passed, proceeding to apply steps.")

    backup = create_backup(intake_path, args.keep_backups)
    print(f"[pipeline] backup created: {backup}")
    site_snapshot = create_site_snapshot(intake_path, args.keep_backups)
    print(f"[pipeline] site snapshot created: {site_snapshot}")
    content_backup = create_content_backup(intake_path, exists_in_content, args.keep_backups, args.overwrite)
    if content_backup:
        print(f"[pipeline] content backup created: {content_backup}")

    atomic_write_json(intake_path, validated)
    print("[pipeline] intake file updated safely.")
    rejected_file = write_rejected_file(intake_path, rejected_rows)
    if rejected_file:
        print(f"[pipeline] duplicates written to: {rejected_file}")

    if not accepted_rows:
        print("[pipeline] no accepted rows to import after duplicate filtering.")
        return 0

    if not args.skip_import:
        with NamedTemporaryFile("w", encoding="utf-8", delete=False, suffix=".json") as tmp:
            json.dump(accepted_rows, tmp, indent=2, ensure_ascii=False)
            tmp.write("\n")
            accepted_path = Path(tmp.name)
        cmd = ["npm", "run", "import:intake", "--", str(intake_path)]
        cmd = ["npm", "run", "import:intake", "--", str(accepted_path)]
        if args.overwrite:
            cmd.append("--overwrite")
        print(f"[pipeline] running: {' '.join(cmd)}")
        try:
            run_cmd(cmd)
        finally:
            accepted_path.unlink(missing_ok=True)

    if not args.skip_sync:
        sync_cmd = ["npx", "astro", "sync"]
        print(f"[pipeline] running: {' '.join(sync_cmd)}")
        run_cmd(sync_cmd)

    print("[pipeline] complete.")
    return 0


if __name__ == "__main__":
    try:
        raise SystemExit(main())
    except IntakeError as exc:
        print(f"[pipeline] ERROR: {exc}", file=sys.stderr)
        raise SystemExit(1)
