# Echtra Echtra website agent instructions

## Project scope and identity

- The authoritative website checkout is `R:\Cursor\echtra-astro`; it is the static Astro 6.1.1 site with Decap CMS 3.4.0 under `public/admin/`.
- The GitHub repository is `Adessoadesso/echtra-astro`, production branch `main`. Decap uses the GitHub backend and the existing Cloudflare Worker OAuth service.
- Production is hosted on cPanel behind Cloudflare. The root Apache rules in `public/.htaccess` admit Cloudflare source ranges, the configured server address, loopback, and ACME validation requests. Preserve these safeguards and exceptions.
- The Editorial CRM at `R:\EchtraEchtra-Outreach` is an independent private application. Its Astro catalogue refresh is manual and read-only; it does not publish to the website or send email.
- Preserve the project association, framework, hosting, visual design, CMS, URLs, and Cloudflare protections. Do not access or modify Panoramic Ireland repositories.
- Do not push, deploy, publish, or merge production-bound work without explicit authorization. Once the operator approves a release, committing and pushing the approved source changes to GitHub is part of the standard publishing procedure below (no separate prompt is needed for that synchronisation step). A push to `main` starts production deployment.

## Verify the workspace

- Before changing website files, confirm `git rev-parse --show-toplevel` is exactly `R:\Cursor\echtra-astro` and `git remote get-url origin` resolves to `Adessoadesso/echtra-astro`. Stop if either differs. Never make changes from another checkout.

## Standard publishing procedure

1. Synchronise with GitHub before local development (`git fetch`; compare local `main` with `origin/main`, review incoming commits, and fast-forward or merge before editing).
2. Implement and verify the requested changes.
3. Run one normal local build (`npm run build` — Astro build + Pagefind) and confirm it succeeds and `dist/` is updated.
4. Following operator release approval, commit the approved source changes and push them to `main`. The push triggers the existing GitHub Actions production deployment.
5. Verify the existing GitHub Actions production deployment — the workflow run succeeds and its post-deploy URL checks pass.
6. Verify the affected live pages. A push alone is not production evidence until the workflow and live pages are confirmed.

- Decap CMS content changes merged to `main` already trigger the automatic production deployment; synchronise the local repository with GitHub before subsequent local development so local work starts from the deployed commit.
- WinSCP remains available as a manual fallback only; it is not a mandatory second deployment. `dist/` is generated output: do not commit it.
- Never silently overwrite conflicting local or remote changes. If local and remote have diverged or a conflict exists, stop, preserve both sides, and report before continuing. No force pushes, destructive resets, or automatic conflict resolution.
- This procedure uses the existing npm scripts, GitHub Actions workflow and manual WinSCP fallback only; it adds no new scripts, workflows, approval systems, infrastructure, dependencies or automated hosting uploads.

## Content and assets

- Preserve editorial content, drafts, original photographs, and historical media. Do not edit article or experience content for technical work; do not alter the unfinished Venice article unless explicitly requested.
- Keep Decap media under `public/images/`. Treat contact exports and operator data as private; do not add them to Git.
- Preserve published routes and canonical consistency across pages, sitemap, and Astro configuration. Do not rename or remove published routes without a reviewed redirect or recovery plan.
- Keep older hashed CSS, JavaScript, and font assets on production. Do not use a broad remote mirror or clean-slate deployment.

## CMS, deployment, and hosting

- Keep Decap configured for `Adessoadesso/echtra-astro` and `main`, with the existing Worker endpoints and secrets architecture. Use editorial branches and pull requests for review.
- `.github/workflows/deploy.yml` runs for every push to `main`, including merged Decap pull requests. Treat every such push as a production deployment. Manual dispatch is also available on `main` and requires the `confirm_production` checkbox.
- A CMS save, draft, or open pull request is not production evidence. Confirm release success only after the workflow succeeds and post-deploy URL checks pass.
- Preserve deployment safeguards: required FTP secret checks, `FTP_REMOTE_DIR` validation (trailing slash and no `..` segment), confirmed cPanel document root and site-scoped FTP account, FTPS on port 21 with TLS certificate validation, and the non-canceling production concurrency group.
- The workflow saves a site artifact and generated HTML page manifest for 90 days, uploads the complete `dist/` build in upload-only mode, overwrites matching paths, and retains remote-only files. Uploads are non-atomic. Incremental deployment is not implemented; do not change this behavior without an approved implementation and recovery plan.
- Keep the manual dispatch confirmation and automatic `main` trigger. Do not guess `FTP_REMOTE_DIR` or disable TLS validation.
- Production checks use the verified Chrome 131 browser user agent because Cloudflare challenged curl's default agent. The workflow checks the homepage, sitemap, and a representative experience URL; distinguish a Cloudflare challenge from an origin failure.
- cPanel Directory Privacy owns production `public_html/admin/.htaccess`. Never deploy the local placeholder over the server-generated authentication rules.

## Recovery and operations documentation

- The established source baseline was commit `534d6cac45a99e829c52220ec71e5954d07eafeb`. Preserve the retained `dist/` from 22 October 2026 until a new release is explicitly approved and a separate verified recovery copy exists.
- The recorded independent website recovery is `Y:\EchtraEchtra-Recovery\initial-2026-12-08`, with its checksum manifest and Git integrity log in the sibling `initial-2026-12-08-verification` folder. This is separate from Panoramic Ireland recovery.
- Preserve .env, ignored files, original media, and all uncommitted changes during reconciliation; do not discard or overwrite them.
- The recorded initial snapshot predates these instruction changes. Include the current AGENTS.md in the next complete website source snapshot.
- Complete independent website source snapshots must include `.git`, `AGENTS.md`, tracked and untracked changes, ignored files, original media, local configuration, and retained `dist/`. Keep sensitive configuration access-restricted. Verify hashes, Git object integrity, and basic worktree recovery before relying on a snapshot.
- The locally excluded `docs/operations-manual.md` is the human operations guide, not an agent rule or backup procedure. The CRM recovery task copies that manual separately; the website `AGENTS.md` is covered by complete website source recovery.
- The known 31 August 2026 Actions deployment attempt failed because `FTP_SERVER` was missing; it was not a successful release.
- Use the prior deployment artifact and its page manifest for rollback. Restore overwritten files from the artifact and review only the named new HTML paths. Do not delete historical hashed assets or media.
- Do not overwrite or rebuild the retained `dist/` during audits or reconciliation. If a new build is approved, keep a separate recoverable copy of the old baseline first.
- See `README.md` for project setup and `docs/operations-manual.md` for human publishing, hosting, and recovery procedures. Keep agent rules, operating procedures, and recovery documentation distinct.

## Credentials and local configuration

- Never print, commit, or request passwords, tokens, OAuth client secrets, or `.env` values. Keep credentials in GitHub Actions secrets or the relevant provider secret store.
- Keep `.env` ignored and include it only in access-restricted backups. `PUBLIC_` values are browser-visible and must not contain credentials that require secrecy.
- Do not add dependency caches, generated build caches, private configuration, credentials, or potentially sensitive exports to Git.

## Task scope and efficiency

- Minimize token use and execution time without compromising correctness, security, or data integrity.
- Inspect only files and components relevant to the request. Reuse verified findings, manifests, reports, and test results while they remain applicable.
- Do not re-inspect unchanged files or rerun successful commands without a specific reason. Avoid full logs, whole-repository reads, and generated output; use targeted searches, bounded output, and concise summaries.
- Do not investigate speculatively beyond scope or make unsolicited refactors, dependency upgrades, or architecture changes.
- Avoid unnecessary interim reports and repetitive explanations. Provide one consolidated completion report with changes, validation, limitations, and outstanding work.
- Validate changed behavior with focused checks. Do not repeat full builds, test suites, audits, or backup verification when targeted validation is enough; do not rebuild just to confirm an already verified deployment artifact.
- When a command fails, investigate that failure rather than restarting the workflow. If permissions, network, or sandbox restrictions block progress, report the exact blocker instead of retrying equivalent commands.
- Higher reasoning effort does not expand the requested scope.