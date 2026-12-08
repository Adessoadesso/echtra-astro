# Echtra Echtra project instructions

## Project identity and architecture

- This project is the static Astro 6.1.1 site at `R:\Cursor\echtra-astro`, with Decap CMS 3.4.0 served from `public/admin/`.
- Production is hosted on cPanel behind Cloudflare for security and reverse proxy services.
- Decap CMS uses the GitHub backend for `Adessoadesso/echtra-astro`, branch `main`, and the existing Cloudflare Worker OAuth service.
- Preserve the current hosting architecture, project association, framework, visual design, CMS, and Cloudflare protection.
- Do not change project association, move this repository, or access or modify the Panoramic Ireland repository without explicit approval.

## Verify the workspace before changes

Before modifying files, verify `git rev-parse --show-toplevel` is exactly `R:\Cursor\echtra-astro` and verify the configured remote is `Adessoadesso/echtra-astro`. Stop if either check differs. Never run project changes from another checkout or repository.

## Source, production baseline, and history

- The established local baseline was commit `534d6cac45a99e829c52220ec71e5954d07eafeb`.
- The retained `dist/` is the 22 October 2026 production baseline. Preserve it until a new production release is explicitly approved and a verified recovery copy exists.
- The initial verified local recovery copy is at `Y:\EchtraEchtra-Recovery\initial-2026-12-08`; its checksum manifest and Git integrity log are in the sibling `initial-2026-12-08-verification` folder. This is separate from Panoramic Ireland recovery.
- The known GitHub Actions deployment attempt on 31 August 2026 failed because `FTP_SERVER` was missing. Do not treat it as a successful deployment.
- Local `.env`, ignored files, original media, and uncommitted changes are part of the working project and must not be discarded during reconciliation.

## Content, media, URLs, and assets

- Preserve editorial content and original photographs. Do not edit article or experience content as part of technical work; do not alter the unfinished Venice article unless explicitly requested.
- Keep Decap media under `public/images/` so Astro includes it in the static build. Treat contact exports and operator data as potentially sensitive; do not add them to Git without review.
- Preserve published public URLs and canonical consistency across pages, sitemap, and Astro configuration. Do not rename or remove published routes without a reviewed redirect or recovery plan.
- Deploy new static assets without deleting older hashed CSS, JavaScript, or font assets. Do not use a broad remote mirror or clean-slate deployment.

## Decap and production publishing

- Keep the Decap repository and branch set to `Adessoadesso/echtra-astro` and `main`; keep the existing Worker OAuth endpoints and secrets architecture.
- Use Decap's editorial workflow so drafts and review changes remain on CMS branches until a pull request is approved and merged.
- A Decap save, draft, or pull request is not a production deployment. Production success requires a successful deployment workflow and post-deploy URL checks.
- `.github/workflows/deploy.yml` deploys automatically when changes are pushed to `main`, including merged Decap editorial pull requests. It also supports manual dispatch on `main`, where the required production confirmation must be checked. Keep both safeguards and use the verified Chrome 131 browser user agent for production HTTP checks: Cloudflare returns a Managed Challenge (403) for curl's default user agent, while that browser user agent returned the real homepage and sitemap (200) over HTTP/1.1 and HTTP/2.
- Use FTPS with certificate validation and a dedicated FTP account scoped to this site's verified document root. Never guess `FTP_REMOTE_DIR`.
- cPanel Directory Privacy owns `public_html/admin/.htaccess`; never commit the local placeholder or overwrite the server-generated authentication rules during deployment.

## Backup, rollback, and recovery

- Before repository reconciliation or production changes, make a complete backup on a verified independent device. Include Git history, committed and working-tree changes, untracked and ignored project files, original media, local configuration, and the retained October `dist/`.
- Exclude reproducible dependency caches such as `node_modules/` and `.astro/`. Restrict access to backups containing `.env` or other sensitive configuration.
- Verify backup file hashes, Git object integrity, and basic worktree recoverability before modifying project files.
- Keep a previous built-site artifact and a manifest of generated HTML page paths for rollback. Restore overwritten files from the prior artifact. For pages introduced by a release, review the exact page paths and either restore a redirect or remove only those named HTML files. Never delete historical hashed assets or media as part of rollback.
- Do not overwrite or rebuild the retained `dist/` during audits or reconciliation. If a new build is approved, keep a separate recoverable copy of the old baseline first.

## Credentials and local configuration

- Never print, commit, or request passwords, tokens, OAuth client secrets, or `.env` values in chat.
- Keep credentials in GitHub Actions secrets or the relevant provider's secret store. Keep `.env` ignored and include it only in access-restricted backups.
- `PUBLIC_` values are included in browser-delivered output and are not suitable for credentials that must remain secret.
- Do not add dependency caches, generated build caches, private configuration, credentials, or potentially sensitive exports to Git.

## Efficient work

- Reuse established audit and production comparison findings. Avoid repeated audits, builds, production comparisons, and unnecessary image or data processing.
- Run only the minimum checks needed for the requested change. Do not build or deploy as a substitute for review or approval.
