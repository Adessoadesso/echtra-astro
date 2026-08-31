import fs from 'node:fs/promises'
import path from 'node:path'

const ROOT = process.cwd()
const ENV_PATH = path.join(ROOT, '.env')
const OUT_PATH = path.join(ROOT, 'data', 'intake', 'experiences.json')

function readEnvValue(content, key) {
  const line = content
    .split(/\r?\n/)
    .map((x) => x.trim())
    .find((x) => x.startsWith(`${key}=`))
  if (!line) return undefined
  return line.slice(key.length + 1).trim()
}

async function resolveUrl() {
  const fromProcess = process.env.INTAKE_JSON_URL?.trim()
  if (fromProcess) return fromProcess

  const envExists = await fs
    .access(ENV_PATH)
    .then(() => true)
    .catch(() => false)
  if (!envExists) return undefined

  const envContent = await fs.readFile(ENV_PATH, 'utf8')
  const fromDotEnv = readEnvValue(envContent, 'INTAKE_JSON_URL')
  return fromDotEnv?.trim()
}

async function resolveBasicAuth() {
  const userFromProcess = process.env.INTAKE_BASIC_USER?.trim()
  const passFromProcess = process.env.INTAKE_BASIC_PASS?.trim()
  if (userFromProcess && passFromProcess) {
    return { user: userFromProcess, pass: passFromProcess }
  }

  const envExists = await fs
    .access(ENV_PATH)
    .then(() => true)
    .catch(() => false)
  if (!envExists) return undefined

  const envContent = await fs.readFile(ENV_PATH, 'utf8')
  const user = readEnvValue(envContent, 'INTAKE_BASIC_USER')?.trim()
  const pass = readEnvValue(envContent, 'INTAKE_BASIC_PASS')?.trim()
  if (user && pass) return { user, pass }
  return undefined
}

function validateRows(rows) {
  if (!Array.isArray(rows)) {
    throw new Error('Feed must be a JSON array')
  }
  for (const [i, row] of rows.entries()) {
    if (!row || typeof row !== 'object' || Array.isArray(row)) {
      throw new Error(`Row ${i + 1} is not an object`)
    }
    if (!row.slug && !row.title) {
      throw new Error(`Row ${i + 1} needs slug or title`)
    }
    if (!row.operatorName) {
      throw new Error(`Row ${i + 1} missing operatorName`)
    }
  }
}

async function main() {
  if (process.argv.includes('--help')) {
    console.log('Usage: npm run sync:intake')
    console.log('Reads INTAKE_JSON_URL and writes data/intake/experiences.json')
    process.exit(0)
  }

  const url = await resolveUrl()
  if (!url) {
    throw new Error('INTAKE_JSON_URL is not set in .env or environment')
  }
  const basicAuth = await resolveBasicAuth()

  console.log(`[sync:intake] Fetching ${url}`)
  const headers = {
    accept: 'application/json,text/plain,*/*',
    'user-agent': 'echtra-intake-sync/1.0',
  }
  if (basicAuth) {
    const token = Buffer.from(`${basicAuth.user}:${basicAuth.pass}`, 'utf8').toString('base64')
    headers.authorization = `Basic ${token}`
  }

  const res = await fetch(url, {
    headers,
  })
  if (!res.ok) {
    if (res.status === 401 || res.status === 403) {
      throw new Error(
        'Feed requires auth. Set INTAKE_BASIC_USER and INTAKE_BASIC_PASS in .env'
      )
    }
    throw new Error(`Fetch failed with status ${res.status}`)
  }

  const text = await res.text()
  let rows
  try {
    rows = JSON.parse(text)
  } catch {
    throw new Error('Response was not valid JSON')
  }

  validateRows(rows)
  await fs.mkdir(path.dirname(OUT_PATH), { recursive: true })
  await fs.writeFile(OUT_PATH, `${JSON.stringify(rows, null, 2)}\n`, 'utf8')
  console.log(`[sync:intake] Wrote ${rows.length} rows to ${OUT_PATH}`)
}

main().catch((err) => {
  console.error(`[sync:intake] ${err.message}`)
  process.exit(1)
})
