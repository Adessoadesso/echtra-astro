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

### Automatic deploy (GitHub Actions)

Pushes to `main` run `.github/workflows/deploy.yml`: `npm ci` → `npm run build` → upload `dist/` to your server via FTP.

**Repository secrets** (GitHub → Settings → Secrets and variables → Actions):

| Secret | Example | Purpose |
|---|---|---|
| `FTP_SERVER` | `ftp.echtraechtra.com` | cPanel FTP host |
| `FTP_USERNAME` | your cPanel user | FTP login |
| `FTP_PASSWORD` | •••••••• | FTP password |
| `FTP_REMOTE_DIR` | `public_html/` | Remote folder that should receive the *contents* of `dist/` (trailing slash) |

Optional build-time secrets (only if you want to override defaults in CI):

| Secret | Purpose |
|---|---|
| `PUBLIC_WEB3FORMS_ACCESS_KEY` | Contact form key |
| `PUBLIC_PANORAMIC_BOOKING_API` | Booking API origin |

You can also trigger a deploy manually: **Actions → Build and deploy → Run workflow**.

---

## Decap CMS (production)

Content editor: **https://echtraechtra.com/admin/** — log in with GitHub.

### One-time OAuth setup

Decap uses GitHub to commit content. Authentication is handled by Netlify’s free OAuth proxy (no Netlify hosting required).

1. **GitHub OAuth app** — [github.com/settings/developers](https://github.com/settings/developers) → New OAuth App:
   - **Homepage URL:** `https://echtraechtra.com/admin/`
   - **Authorization callback URL:** `https://api.netlify.com/auth/done`
2. Copy the app’s **Client ID** and **Client secret**.
3. **Netlify** — [app.netlify.com/user/applications](https://app.netlify.com/user/applications) → **New OAuth application** → **GitHub** → paste Client ID and secret → Save.
4. Ensure your GitHub user can push to `Adessoadesso/echtra-astro` (you own it — done).

After deploy, open `/admin/`, click **Login with GitHub**, and authorize. Edits commit directly to `main`; the deploy workflow rebuilds the site.

### Local editing (desktop)

```bash
npx decap-server    # terminal 1 — proxy on :8081
npm run dev         # terminal 2
# http://localhost:4321/admin/
```

With `decap-server` running, local `/admin/` writes to your working tree without GitHub login.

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
