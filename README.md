# Echtra Echtra — Astro Platform

Static site built with Astro. Generates HTML from Markdown operator files.
Upload the `dist/` folder to your server. No PHP, no database, no CMS.

---

## Quick Start

```bash
npm install
npm run dev        # Local dev server at localhost:4321
npm run build      # Build to dist/
```

After build, upload the `dist/` folder to your server root.

---

## Adding an Operator (10 minutes)

1. Create a new file in `src/content/experiences/`
2. Name it `operator-name-location.md` — e.g. `hawk-walks-ni.md`
3. Copy the frontmatter from an existing file and fill in the fields
4. Write the editorial description in the body below `---`
5. Run `npm run build` — the page is generated automatically
6. Upload `dist/` to your server

That's it. No CMS login, no database, no admin panel.

---

## Adding a Location Guide

1. Create a new file in `src/content/locations/`
2. Name it `location-name.md` — e.g. `kilkenny.md`
3. Fill in the frontmatter fields
4. Write the editorial guide in the body (Markdown)
5. Set `hasPersonalPhotography: true` when you have personal photos
6. Experiences tagged with this location slug appear automatically

---

## Key Files

```
src/content/experiences/    ← One .md file per operator
src/content/locations/      ← One .md file per location
src/pages/experiences/
  [slug].astro              ← Single experience template
  index.astro               ← All experiences + search
  location/[slug].astro     ← Location guide template
src/styles/
  global.css                ← Design tokens, shared components
  experience.css            ← Single experience page styles
scripts/
  generate-gttd-feed.mjs   ← Google Things To Do feed generator
```

---

## GTTD Feed Generation

```bash
node scripts/generate-gttd-feed.mjs
```

Reads all experience files, generates `gttd-feed/feed.json`.
Upload this file to Google's SFTP endpoint.

Set up as a daily cron:
```
0 6 * * * node /path/to/scripts/generate-gttd-feed.mjs
```

---

## Search (Pagefind)

`npm run build` runs Astro, then Pagefind (`pagefind --site dist`), so `dist/pagefind/` is created every production build. Deploy the full `dist/` output; do not skip the build script or search on `/experiences` will have nothing to load.

To re-index only (after copying a prebuilt `dist/` without running the full build):

```bash
npx pagefind --site dist
```

**Local dev:** `astro dev` does not serve `/pagefind/*` until you have run `npm run build` at least once in that checkout (or otherwise have `dist/pagefind` available to the dev server).

---

## Intake Pipeline (JSON -> Experience Files)

Use this when collecting operator details from your intake form and converting them into real markdown files.

1. Set a remote JSON feed URL once in `.env`:

```bash
INTAKE_JSON_URL=https://your-source.example.com/experiences.json
```

If the feed URL is behind HTTP Basic auth, also set:

```bash
INTAKE_BASIC_USER=your-username
INTAKE_BASIC_PASS=your-password
```

2. Pull latest intake rows into `data/intake/experiences.json`:

```bash
npm run sync:intake
```

3. Preview import safely:

```bash
npm run import:intake -- --dry-run
```

4. Create new files in `src/content/experiences/`:

```bash
npm run import:intake
```

5. If you explicitly want to replace existing files:

```bash
npm run import:intake -- --overwrite
```

This is manual by design, so your existing live tours are unaffected unless you run the import command.

Input conventions supported by the importer:

- Multi-value lists use `|` (example: `whatsIncluded`, `notIncluded`, `locations`, `categories`, `heroChips`)
- `highlights` can be line-based text using `Title :: Description` (one per line)
- `gttdPlaceIds` can be line-based text using `PLACE_ID :: RELATION_TYPE_NEAR :: Place Name`
- Full field helper/template reference: `scripts/sheet-row-template.md`

---

## Deploying to Your Server

```bash
npm run build
```

Upload the entire `dist/` folder to your server's web root via FTP/SFTP.
No Node.js needed on the server — just static file serving.

```
your-server/public_html/
└── dist/           ← upload everything inside here
    ├── index.html
    ├── experiences/
    │   ├── index.html
    │   └── panoramic-ireland-causeway-coast/
    │       └── index.html
    └── styles/
        ├── global.css
        └── experience.css
```

Or point your domain directly at the `dist/` folder.

### Standard publishing procedure

1. Synchronise with GitHub before local development (`git fetch`; compare local `main` with `origin/main` and review incoming commits).
2. Implement and verify the requested changes.
3. Run one normal local build (`npm run build`).
4. Following operator release approval, commit the approved source changes and push to `main` — the push triggers the existing GitHub Actions production deployment.
5. Verify the existing GitHub Actions production deployment (workflow run and post-deploy URL checks).
6. Verify the affected live pages.

Decap CMS content changes merged to `main` already trigger the production deployment; synchronise the local repository with GitHub before subsequent local development. WinSCP remains available as a manual fallback, not a mandatory second deployment. Never silently overwrite conflicting local or remote changes — stop and report conflicts first. `dist/` is generated output and is not committed to Git. This procedure uses the existing npm scripts, GitHub Actions workflow and manual WinSCP fallback only.

### Production deploy (GitHub Actions)

Every push to `main` automatically runs `.github/workflows/deploy.yml` and deploys a full site build to cPanel. The workflow checks the required FTP configuration, saves the upload payload and page manifest as a rollback artifact, uploads over FTPS without deleting remote-only files, then checks the homepage, sitemap, and a representative experience URL. It preserves cPanel-managed `admin/.htaccess`. Manual dispatch on `main` is also available and requires the production confirmation checkbox.

**Repository secrets** (GitHub → Settings → Secrets and variables → Actions):

| Secret | Example | Purpose |
|---|---|---|
| `FTP_SERVER` | `ftp.echtraechtra.com` | cPanel FTP host |
| `FTP_USERNAME` | dedicated cPanel FTP user | FTP login, restricted to this site's document root |
| `FTP_PASSWORD` | set in GitHub; never commit | FTP password |
| `FTP_REMOTE_DIR` | verified cPanel FTP path | Remote folder receiving the *contents* of `dist/` (must end in `/`) |

Optional build-time secrets (only if you want to override defaults in CI):

| Secret | Purpose |
|---|---|
| `PUBLIC_WEB3FORMS_ACCESS_KEY` | Contact form key |
| `PUBLIC_PANORAMIC_BOOKING_API` | Booking API origin |

Confirm the cPanel document root and the FTP account's starting directory before setting `FTP_REMOTE_DIR`. The upload-only deployment overwrites matching files but retains server-only files, including older hashed assets and media. It transfers the full build each time.

---

## Decap CMS (production)

Content editor: **https://echtraechtra.com/admin/index.html** — log in with GitHub.

### OAuth (Cloudflare Worker)

The site is on cPanel, not Netlify. GitHub login uses **`workers/decap-oauth`**:

- **Worker:** `https://echtra-decap-auth.dmclfoto.workers.dev`
- **GitHub OAuth callback:** `https://echtra-decap-auth.dmclfoto.workers.dev/callback?provider=github`
- **Secrets:** `GITHUB_OAUTH_ID`, `GITHUB_OAUTH_SECRET` (via `wrangler secret put`)
- **Deploy:** `cd workers/decap-oauth && npx wrangler deploy`

See `workers/decap-oauth/README.md` for full setup.

`public/admin/config.yml` must keep:

```yaml
backend:
  name: github
  repo: Adessoadesso/echtra-astro
  branch: main
  auth_scope: repo
  base_url: https://echtra-decap-auth.dmclfoto.workers.dev
  auth_endpoint: auth
publish_mode: editorial_workflow
```

Decap saves drafts and review changes through CMS branches and pull requests. A change is published when its pull request is approved and merged to `main`; that push triggers automatic production deployment. Manual dispatch on `main` is available when the production confirmation is checked. A CMS save or open pull request does not indicate that production has updated; verify the workflow and post-deploy checks.

**Do not use Netlify OAuth** for this project — it only works reliably when the site is hosted on Netlify.

### Lock down /admin/

`config.yml` is public by design (Decap loads it in the browser). Use **cPanel → Directory Privacy → `public_html/admin`** to password-protect the CMS and config.

### Local editing (desktop)

```bash
npx decap-server    # terminal 1 — proxy on :8081
npm run dev         # terminal 2
# http://localhost:4321/admin/
```

Temporarily add `local_backend: { url: http://127.0.0.1:8081/api/v1 }` to `config.yml` for local-only editing without GitHub login.

---

## Commercial Model Reference

Each experience file has a `commercialModel` field:

| Value | Description |
|---|---|
| `free-editorial` | Listed free — pre-GTTD phase, no fee |
| `monthly-fee` | Pays monthly fee — GTTD feed included |
| `commission` | 10% commission — full Echtra booking |

And `operatorStatus`:

| Value | Description |
|---|---|
| `active` | Live on site and in GTTD feed |
| `pending` | Being set up — not yet live |
| `inactive` | Hidden from site and feed |

---

## Operator Contact Tracking

Each file has internal fields (never rendered publicly):

```yaml
dateContacted: "2026-03-27"
contactResponse: pending   # pending / yes / no / no-reply
internalNotes: "Emailed Darren, awaiting reply"
operatorContact: darren@operator.com   # never rendered
```

Use these to track your outreach status per operator.

---

## Environment

- Node.js 18+
- Astro 4.x
- No database required
- No server-side runtime required for serving
