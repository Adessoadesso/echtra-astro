#!/usr/bin/env node

import { mkdir, readdir, readFile, writeFile } from 'node:fs/promises'
import { join, dirname } from 'node:path'
import { fileURLToPath } from 'node:url'

const __dirname = dirname(fileURLToPath(import.meta.url))
const CONTENT_DIR = join(__dirname, '../src/content/experiences')
const OUTPUT_DIR = join(__dirname, '../data/exports')
const OUTPUT_FILE = join(OUTPUT_DIR, 'experience-contacts.md')
const OUTPUT_TEXT_FILE = join(OUTPUT_DIR, 'experience-contacts.txt')
const SITE_URL = 'https://echtraechtra.com'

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

function norm(v) {
  return String(v || '').trim()
}

async function main() {
  const files = (await readdir(CONTENT_DIR)).filter((f) => f.endsWith('.md'))
  const items = []

  for (const file of files) {
    const slug = file.replace(/\.md$/, '')
    const md = await readFile(join(CONTENT_DIR, file), 'utf8')
    const data = parseFrontmatter(md)
    items.push({
      slug,
      title: norm(data.title) || slug,
      operatorName: norm(data.operatorName) || 'Unknown operator',
      operatorContact: norm(data.operatorContact),
      operatorWebsite: norm(data.operatorWebsite),
      operatorTourBookingUrl: norm(data.operatorTourBookingUrl),
      externalBookingUrl: norm(data.externalBookingUrl),
      locations: Array.isArray(data.locations) ? data.locations : [],
      listingVisibility: norm(data.listingVisibility) || 'preview',
      operatorStatus: norm(data.operatorStatus) || 'pending',
      url: `${SITE_URL}/experiences/${slug}/`,
    })
  }

  items.sort((a, b) => a.operatorName.localeCompare(b.operatorName) || a.title.localeCompare(b.title))

  const providerMap = new Map()
  for (const row of items) {
    const key = row.operatorName.toLowerCase()
    if (!providerMap.has(key)) {
      providerMap.set(key, {
        operatorName: row.operatorName,
        operatorContact: row.operatorContact,
        operatorWebsite: row.operatorWebsite,
        experiences: [],
      })
    }
    providerMap.get(key).experiences.push(row)
  }
  const providers = [...providerMap.values()].sort((a, b) => a.operatorName.localeCompare(b.operatorName))

  const lines = []
  lines.push('# Echtra Experience Contacts')
  lines.push('')
  lines.push(`Generated: ${new Date().toISOString()}`)
  lines.push(`Total experiences: ${items.length}`)
  lines.push(`Total providers: ${providers.length}`)
  lines.push('')
  lines.push('## Providers')
  lines.push('')

  for (const p of providers) {
    lines.push(`### ${p.operatorName}`)
    lines.push(`- Contact: ${p.operatorContact || 'N/A'}`)
    lines.push(`- Website: ${p.operatorWebsite || 'N/A'}`)
    lines.push(`- Experience count: ${p.experiences.length}`)
    lines.push('')
    for (const e of p.experiences) {
      lines.push(`- ${e.title} — ${e.url}`)
    }
    lines.push('')
  }

  lines.push('## All Experiences')
  lines.push('')
  for (const e of items) {
    lines.push(`### ${e.title}`)
    lines.push(`- Operator: ${e.operatorName}`)
    lines.push(`- Public URL: ${e.url}`)
    lines.push(`- Contact: ${e.operatorContact || 'N/A'}`)
    lines.push(`- Website: ${e.operatorWebsite || 'N/A'}`)
    lines.push(`- Tour URL: ${e.operatorTourBookingUrl || 'N/A'}`)
    lines.push(`- External booking URL: ${e.externalBookingUrl || 'N/A'}`)
    lines.push(`- Locations: ${e.locations.length ? e.locations.join(', ') : 'N/A'}`)
    lines.push(`- Visibility/Status: ${e.listingVisibility} / ${e.operatorStatus}`)
    lines.push('')
  }

  await mkdir(OUTPUT_DIR, { recursive: true })
  const output = lines.join('\n') + '\n'
  await writeFile(OUTPUT_FILE, output, 'utf8')
  await writeFile(OUTPUT_TEXT_FILE, output, 'utf8')
  console.log(`Wrote ${OUTPUT_FILE}`)
  console.log(`Wrote ${OUTPUT_TEXT_FILE}`)
}

main().catch((err) => {
  console.error(err)
  process.exit(1)
})

