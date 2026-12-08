/**
 * GitHub OAuth proxy for Decap CMS (replaces Netlify api.netlify.com auth).
 * Routes: GET /auth, GET /callback?provider=github&code=...
 */

interface Env {
  GITHUB_OAUTH_ID: string
  GITHUB_OAUTH_SECRET: string
}

function randomState(): string {
  const buf = new Uint8Array(8)
  crypto.getRandomValues(buf)
  return Array.from(buf, (b) => b.toString(16).padStart(2, '0')).join('')
}

function callbackPage(status: 'success' | 'error', token: string): Response {
  const payload = JSON.stringify({ token })
  const html = `<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Decap CMS</title></head>
<body>
<script>
(function () {
  var payload = ${JSON.stringify(payload)};
  function receiveMessage() {
    window.opener.postMessage('authorization:github:${status}:' + payload, '*');
    window.removeEventListener('message', receiveMessage, false);
  }
  window.addEventListener('message', receiveMessage, false);
  window.opener.postMessage('authorizing:github', '*');
})();
</script>
<p>Authorizing Decap… you can close this window.</p>
</body></html>`

  return new Response(html, {
    headers: { 'Content-Type': 'text/html; charset=utf-8' },
  })
}

export default {
  async fetch(request: Request, env: Env): Promise<Response> {
    const url = new URL(request.url)

    if (url.pathname === '/auth') {
      const provider = url.searchParams.get('provider')
      if (provider !== 'github') {
        return new Response('Invalid provider', { status: 400 })
      }

      const scope = url.searchParams.get('scope') || 'repo'
      const state = url.searchParams.get('state') || randomState()
      const redirectUri = `https://${url.host}/callback?provider=github`

      const authUrl = new URL('https://github.com/login/oauth/authorize')
      authUrl.searchParams.set('client_id', env.GITHUB_OAUTH_ID)
      authUrl.searchParams.set('redirect_uri', redirectUri)
      authUrl.searchParams.set('scope', scope)
      authUrl.searchParams.set('state', state)

      return Response.redirect(authUrl.toString(), 302)
    }

    if (url.pathname === '/callback') {
      const provider = url.searchParams.get('provider')
      if (provider !== 'github') {
        return new Response('Invalid provider', { status: 400 })
      }

      const code = url.searchParams.get('code')
      if (!code) {
        return callbackPage('error', '')
      }

      const redirectUri = `https://${url.host}/callback?provider=github`

      const tokenRes = await fetch('https://github.com/login/oauth/access_token', {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          'User-Agent': 'echtra-decap-oauth',
        },
        body: JSON.stringify({
          client_id: env.GITHUB_OAUTH_ID,
          client_secret: env.GITHUB_OAUTH_SECRET,
          code,
          redirect_uri: redirectUri,
          grant_type: 'authorization_code',
        }),
      })

      const data = (await tokenRes.json()) as { access_token?: string; error?: string }
      if (!data.access_token) {
        console.error('GitHub token error', data)
        return callbackPage('error', '')
      }

      return callbackPage('success', data.access_token)
    }

    return new Response('Echtra Decap OAuth — use /auth and /callback', { status: 200 })
  },
}
