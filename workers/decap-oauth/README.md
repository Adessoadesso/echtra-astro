# Decap CMS — Cloudflare OAuth proxy

Replaces Netlify `api.netlify.com` auth (which fails when the site is hosted on cPanel, not Netlify).

## 1. GitHub OAuth app

[github.com/settings/developers](https://github.com/settings/developers) → your app → **Authorization callback URL**:

```
https://echtra-decap-auth.<your-account-subdomain>.workers.dev/callback?provider=github
```

(Use the exact URL from step 3 after `wrangler deploy`.)

## 2. Deploy worker

```powershell
cd R:\Cursor\echtra-astro\workers\decap-oauth
npm install
npx wrangler secret put GITHUB_OAUTH_ID      # GitHub Client ID
npx wrangler secret put GITHUB_OAUTH_SECRET  # GitHub Client secret
npx wrangler deploy
```

Copy the `https://….workers.dev` URL from the deploy output.

## 3. Update CMS config

In `public/admin/config.yml`, set:

```yaml
backend:
  name: github
  repo: Adessoadesso/echtra-astro
  branch: main
  base_url: https://echtra-decap-auth.<your-subdomain>.workers.dev
  auth_endpoint: auth
```

Upload to cPanel: `public_html/admin/config.yml` and `public_html/admin/index.html`.

## 4. Lock down /admin/

cPanel → **Directory Privacy** → `public_html/admin` → password protect.

This hides `config.yml` from the public (Decap still needs it, but only after the HTTP password).

## 5. Test

1. Open `https://echtraechtra.com/admin/index.html`
2. Login with GitHub → authorize → popup closes
3. Collections should load

Optional: add custom domain `decap-auth.echtraechtra.com` in Cloudflare Workers → Triggers.
