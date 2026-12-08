#!/usr/bin/env node
/**
 * Export all experience frontmatter to CSV.
 *
 *   npm run export:experiences
 *   → data/exports/experiences.csv
 */

import { mkdir, readdir, readFile, writeFile } from 'node:fs/promises'
import { join, dirname } from 'node:path'
import { fileURLToPath } from 'node:url'

const __dirname = dirname(fileURLToPath(import.meta.url))
const CONTENT_DIR = join(__dirname, '../src/content/experiences')
const OUTPUT_DIR = join(__dirname, '../data/exports')
const OUTPUT_FILE = join(OUTPUT_DIR, 'experiences.csv')
const SITE_URL = 'https://echtraechtra.com'

const COLUMNS = [
  'slug',
  'title',
  'operatorName',
  'operatorWebsite',
  'operatorContact',
  'operatorType',
  'operatorStatus',
  'listingVisibility',
  'duration',
  'groupSize',
  'season',
  'meetingPoint',
  'languages',
  'priceFrom',
  'priceCurrency',
  'priceDisplay',
  'priceExtra',
  'commercialModel',
  'isBookable',
  'externalBookingUrl',
  'operatorTourBookingUrl',
  'bookingTourId',
  'cancellationPolicy',
  'gttdId',
  'gttdActive',
  'echtraPick',
  'verified',
  'locations',
  'categories',
  'dateContacted',
  'contactResponse',
  'sortOrder',
  'url',
]

function parseFrontmatter(md) {
  const m = md.match(/^---\n([\s\S]*?)\n---/)
  if (!m) return {}
  const fm = m[1]
  const out = {}
  let currentArrayKey = null

  for (const line of fm.split('\n')) {
    if (/^[A-Za-z]/.test(line)) {
      currentArrayKey = null
      const idx = line.indexOf(':')
      if (idx === -1) continue
      const key = line.slice(0, idx).trim()
      const value = line.slice(idx + 1).trim()
      if (value === '') {
        out[key] = []
        currentArrayKey = key
      } else if (value === 'true' || value === 'false') {
        out[key] = value === 'true'
      } else {
        out[key] = value.replace(/^["']|["']$/g, '')
      }
      continue
    }
    if (line.startsWith('  - ') && currentArrayKey) {
      if (!Array.isArray(out[currentArrayKey])) out[currentArrayKey] = []
      out[currentArrayKey].push(line.replace('  - ', '').trim().replace(/^["']|["']$/g, ''))
    }
  }
  return out
}

function csvEscape(value) {
  const s = value == null ? '' : String(value)
  if (/[",\n\r]/.test(s)) return `"${s.replace(/"/g, '""')}"`
  return s
}

function cell(data, key) {
  const v = data[key]
  if (Array.isArray(v)) return v.join('|')
  if (typeof v === 'boolean') return v ? 'true' : 'false'
  return v ?? ''
}

async function main() {
  const files = (await readdir(CONTENT_DIR)).filter((f) => f.endsWith('.md'))
  const rows = []

  for (const file of files) {
    const slug = file.replace(/\.md$/, '')
    const md = await readFile(join(CONTENT_DIR, file), 'utf8')
    const data = parseFrontmatter(md)
    rows.push({
      ...data,
      slug,
      url: `${SITE_URL}/experiences/${slug}/`,
    })
  }

  rows.sort(
    (a, b) =>
      String(a.operatorName || '').localeCompare(String(b.operatorName || '')) ||
      String(a.title || '').localeCompare(String(b.title || ''))
  )

  const lines = [COLUMNS.join(',')]
  for (const row of rows) {
    lines.push(COLUMNS.map((col) => csvEscape(cell(row, col))).join(','))
  }

  await mkdir(OUTPUT_DIR, { recursive: true })
  await writeFile(OUTPUT_FILE, lines.join('\n') + '\n', 'utf8')
  console.log(`Wrote ${OUTPUT_FILE}`)
  console.log(`Experiences: ${rows.length}`)
}

main().catch((err) => {
  console.error(err)
  process.exit(1)
})
