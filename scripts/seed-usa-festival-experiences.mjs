#!/usr/bin/env node
/**
 * Reads data/intake/experiences-usa-festival-tours.json and writes
 * src/content/experiences/<slug>.md with listingVisibility: public
 * (standard intake import forces preview — USA hub needs public).
 */
import { readFile, writeFile, mkdir } from 'node:fs/promises'
import path from 'node:path'
import { fileURLToPath } from 'node:url'

const __dirname = path.dirname(fileURLToPath(import.meta.url))
const ROOT = path.join(__dirname, '..')
const JSON_PATH = path.join(ROOT, 'data/intake/experiences-usa-festival-tours.json')
const OUT_DIR = path.join(ROOT, 'src/content/experiences')

function toSlug(raw) {
  return String(raw || '')
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '')
}

function yamlScalar(s) {
  if (s === undefined || s === null) return '""'
  const t = String(s)
  if (t === '') return '""'
  if (t === 'true' || t === 'false') return t
  if (/^\d+(\.\d+)?$/.test(t) && !t.startsWith('0')) return t
  return JSON.stringify(t)
}

function defaultOperatorWebsite(row) {
  const src = String(row.bookingSource || '').toLowerCase()
  if (src === 'getyourguide') return 'https://www.getyourguide.com/'
  if (src === 'viator') return 'https://www.viator.com/'
  const u = String(row.bookingUrl || '')
  if (u.startsWith('http')) {
    try {
      return new URL(u).origin
    } catch {
      return u
    }
  }
  return u || undefined
}

function buildLocations(row) {
  const list = [toSlug('USA'), toSlug(row.destination || '')]
  return [...new Set(list.filter(Boolean))]
}

function buildBody(row) {
  let t = String(row.shortDescription || '').trim()
  t += '\n\n**Festival context:** '
  t += String(row.festivalContext || 'Local festival or event season')
  if (row.festivalDates) t += ` (${row.festivalDates})`
  t += '.\n\n'
  if (row.festivalUrl) {
    t += `Festival information and tickets (sold separately) are on the [official site](${row.festivalUrl}).\n\n`
  } else {
    t += 'Check local listings for current festival dates and official ticket sales.\n\n'
  }
  t +=
    'This page links to a **bookable tour or day activity** in the area. It is **not** a festival pass or event ticket — those are only from the organiser or official sellers.\n\n'
  if (row.imageCredit) t += `*Image credit: ${row.imageCredit}.*`
  return t.trim() + '\n'
}

function buildInternalNotes(row) {
  const parts = [`Booking source: ${row.bookingSource || 'unknown'}.`]
  if (row.bookingUrlNote) parts.push(String(row.bookingUrlNote))
  if (row.id === 'great-smoky-mountains-guided-hike') {
    parts.push('Link may be a search hub — book a specific Smokies / Appalachian hike on the operator’s site or GetYourGuide / Viator search.')
  }
  return parts.join(' ')
}

async function main() {
  const raw = await readFile(JSON_PATH, 'utf8')
  const rows = JSON.parse(raw)
  if (!Array.isArray(rows)) throw new Error('Expected array')

  await mkdir(OUT_DIR, { recursive: true })

  for (let i = 0; i < rows.length; i++) {
    const row = rows[i]
    const slug = String(row.id || '').trim()
    if (!slug) throw new Error(`Row ${i}: missing id`)

    const title = String(row.title || slug).trim()
    const op = String(row.operatorName || 'Operator').trim()
    const website = row.operatorWebsite || defaultOperatorWebsite(row)
    const booking = String(row.bookingUrl || '').trim()
    if (!booking) throw new Error(`Row ${slug}: missing bookingUrl`)

    const locations = buildLocations(row)
    const categories = Array.isArray(row.categories) ? row.categories.map(String) : []
    const highlights = Array.isArray(row.highlights) ? row.highlights : []
    const chips = (Array.isArray(row.tags) ? row.tags : [])
      .slice(0, 3)
      .map((t) => String(t).replace(/-/g, ' '))
    if (!chips.length && categories.length) {
      chips.push(categories[0])
    }

    const filteredHl = highlights.filter((h) => h && h.title && h.description)
    const highlightsYaml = filteredHl.length
      ? `highlights:\n${filteredHl
          .map(
            (h) =>
              `  - title: ${yamlScalar(h.title)}\n    description: ${yamlScalar(h.description)}`,
          )
          .join('\n')}`
      : 'highlights: []'

    const inc = row.whatsIncluded || []
    const exc = row.notIncluded || []
    const yamlInc = inc.length
      ? inc.map((x) => `  - ${yamlScalar(x)}`).join('\n')
      : '  []'
    const yamlExc = exc.length
      ? exc.map((x) => `  - ${yamlScalar(x)}`).join('\n')
      : '  []'

    const yamlCats = categories.length
      ? categories.map((c) => `  - ${yamlScalar(c)}`).join('\n')
      : '  []'
    const yamlLocs = locations.map((l) => `  - ${l}`).join('\n')
    const yamlChips = chips.length
      ? chips.map((c) => `  - ${yamlScalar(c)}`).join('\n')
      : '  []'

    const body = buildBody(row)
    const internalNotes = buildInternalNotes(row)
    const sortOrder = 100 + i

    const md = `---
title: ${yamlScalar(title)}
operatorName: ${yamlScalar(op)}
operatorWebsite: ${yamlScalar(website || '')}
operatorType: editorial
operatorStatus: active
listingVisibility: public
duration: ${yamlScalar(row.duration || '')}
groupSize: ${yamlScalar(row.groupSize || '')}
season: ${yamlScalar('Year-round — check operator for current dates')}
meetingPoint: ${yamlScalar(row.destination || 'See operator')}
languages: English
priceCurrency: USD
priceDisplay: "See booking link"
commercialModel: free-editorial
isBookable: false
bookingCalendarEnabled: false
externalBookingUrl: ${yamlScalar(booking)}
operatorTourBookingUrl: ${yamlScalar(booking)}
cancellationPolicy: "Third-party and operator terms apply. Confirm dates, inclusions, and refund rules before you book."
gttdActive: false
gttdPlaceIds: []
imageRights: false
echtraPick: ${row.echtraPick === true}
verified: ${row.verified === true}
editorialNote: ${yamlScalar(
      `${row.editorialNote || ''} Festival tickets are sold only through official festival channels — not on this page.`.trim(),
    )}
pullQuote: ${yamlScalar(row.pullQuote || '')}
heroChips:
${yamlChips}
whatsIncluded:
${yamlInc}
notIncluded:
${yamlExc}
${highlightsYaml}
locations:
${yamlLocs}
categories:
${yamlCats}
contactResponse: pending
internalNotes: ${yamlScalar(internalNotes)}
sortOrder: ${sortOrder}
---

${body}`

    await writeFile(path.join(OUT_DIR, `${slug}.md`), md, 'utf8')
    console.log(`[usa-seed] wrote ${slug}.md`)
  }
  console.log(`[usa-seed] done (${rows.length} files)`)
}

main().catch((e) => {
  console.error(e)
  process.exit(1)
})
