import fs from 'node:fs/promises'
import path from 'node:path'

const ROOT = process.cwd()
const FLAG_ARGS = new Set(['--dry-run', '--overwrite'])
const posArgs = process.argv.slice(2).filter((a) => !FLAG_ARGS.has(a))
const INPUT = posArgs[0]
  ? path.isAbsolute(posArgs[0])
    ? posArgs[0]
    : path.join(ROOT, posArgs[0])
  : path.join(ROOT, 'data', 'intake', 'experiences.json')
const OUT_DIR = path.join(ROOT, 'src', 'content', 'experiences')

const ALLOWED = {
  operatorType: new Set(['editorial', 'signed-up']),
  operatorStatus: new Set(['active', 'inactive', 'pending']),
  listingVisibility: new Set(['public', 'preview']),
  commercialModel: new Set(['free-editorial', 'monthly-fee', 'commission']),
  priceCurrency: new Set(['EUR', 'GBP', 'USD', 'NOK']),
  contactResponse: new Set(['pending', 'yes', 'no', 'no-reply']),
  relationType: new Set(['RELATION_TYPE_NEAR', 'RELATION_TYPE_LOCATED_AT']),
}

function die(msg) {
  console.error(`[intake] ${msg}`)
  process.exit(1)
}

function isObj(v) {
  return v && typeof v === 'object' && !Array.isArray(v)
}

function toSlug(raw) {
  return String(raw || '')
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '')
}

function parseBool(v, fallback = false) {
  if (typeof v === 'boolean') return v
  if (v == null) return fallback
  const t = String(v).trim().toLowerCase()
  if (['true', '1', 'yes', 'y'].includes(t)) return true
  if (['false', '0', 'no', 'n'].includes(t)) return false
  return fallback
}

function isLikelyEmail(v) {
  const s = String(v || '').trim()
  if (!s) return false
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(s)
}

function assertSafeInput(row, slug) {
  const requestedVisibility = String(row?.listingVisibility || '').trim().toLowerCase()
  const requestedBookable = parseBool(row?.isBookable, false)
  const requestedCalendar = parseBool(row?.bookingCalendarEnabled, false)
  const requestedPublished = parseBool(row?.isPublished, false)

  if (requestedVisibility === 'public') {
    die(`Row "${slug}" requested listingVisibility=public. Refusing import; set preview in source.`)
  }
  if (requestedBookable) {
    die(`Row "${slug}" requested isBookable=true. Refusing import for safety.`)
  }
  if (requestedCalendar) {
    die(`Row "${slug}" requested bookingCalendarEnabled=true. Refusing import for safety.`)
  }
  if (requestedPublished) {
    die(`Row "${slug}" requested isPublished=true. Refusing import for safety.`)
  }
}

function parseNum(v) {
  if (typeof v === 'number') return Number.isFinite(v) ? v : undefined
  if (v == null || String(v).trim() === '') return undefined
  const n = Number(v)
  return Number.isFinite(n) ? n : undefined
}

function asList(v) {
  if (Array.isArray(v)) return v.map((x) => String(x).trim()).filter(Boolean)
  if (v == null) return []
  return String(v)
    .split('|')
    .map((x) => x.trim())
    .filter(Boolean)
}

function asHighlights(v) {
  if (Array.isArray(v)) {
    return v
      .filter((x) => isObj(x) && x.title && x.description)
      .map((x) => ({
        title: String(x.title).trim(),
        description: String(x.description).trim(),
      }))
      .filter((x) => x.title && x.description)
  }
  if (v == null) return []
  return String(v)
    .split(/\r?\n/)
    .map((line) => line.trim())
    .filter(Boolean)
    .map((line) => {
      const [title, ...rest] = line.split('::')
      return {
        title: String(title || '').trim(),
        description: String(rest.join('::') || '').trim(),
      }
    })
    .filter((x) => x.title && x.description)
}

function asPlaceIds(v) {
  if (Array.isArray(v)) {
    return v
      .filter((x) => isObj(x) && x.placeId)
      .map((x) => ({
        placeId: String(x.placeId).trim(),
        relationType: ALLOWED.relationType.has(String(x.relationType))
          ? String(x.relationType)
          : 'RELATION_TYPE_NEAR',
        placeName: x.placeName ? String(x.placeName).trim() : undefined,
      }))
  }
  if (v == null) return []
  return String(v)
    .split(/\r?\n/)
    .map((line) => line.trim())
    .filter(Boolean)
    .map((line) => {
      const [placeId, relationType, placeName] = line.split('::').map((x) => x.trim())
      return {
        placeId,
        relationType: ALLOWED.relationType.has(String(relationType))
          ? String(relationType)
          : 'RELATION_TYPE_NEAR',
        placeName: placeName || undefined,
      }
    })
    .filter((x) => x.placeId)
}

function q(str) {
  return `"${String(str).replace(/\\/g, '\\\\').replace(/"/g, '\\"')}"`
}

function emitYaml(value, indent = 0) {
  const pad = ' '.repeat(indent)
  if (Array.isArray(value)) {
    if (value.length === 0) return '[]'
    return value
      .map((item) => {
        if (isObj(item)) {
          const lines = Object.entries(item)
            .filter(([, v]) => v !== undefined && v !== null && v !== '')
            .map(([k, v], i) => {
              const prefix = i === 0 ? `${pad}- ${k}: ` : `${pad}  ${k}: `
              return prefix + emitYaml(v, indent + 2)
            })
          return lines.join('\n')
        }
        return `${pad}- ${emitYaml(item, indent + 2)}`
      })
      .join('\n')
  }
  if (isObj(value)) {
    const lines = Object.entries(value)
      .filter(([, v]) => v !== undefined && v !== null && v !== '')
      .map(([k, v]) => {
        const ev = emitYaml(v, indent + 2)
        const block =
          ev.includes('\n') ||
          (Array.isArray(v) && v.length > 0) ||
          (isObj(v) && Object.keys(v).length > 0)
        if (block) return `${pad}${k}:\n${ev}`
        return `${pad}${k}: ${ev}`
      })
    return lines.length ? lines.join('\n') : '{}'
  }
  if (typeof value === 'number') return String(value)
  if (typeof value === 'boolean') return value ? 'true' : 'false'
  const s = String(value)
  if (s === '') return '""'
  if (/^[A-Za-z0-9 _./:+()'-]+$/.test(s)) return s
  return q(s)
}

function normalize(row) {
  const slug = toSlug(row.slug || row.id || row.title)
  if (!slug) die('Row missing slug/title')
  if (!row.title || !row.operatorName) {
    die(`Row "${slug}" missing required title/operatorName`)
  }
  assertSafeInput(row, slug)

  let operatorContact = row.operatorContact ? String(row.operatorContact).trim() : undefined
  let internalNotes = row.internalNotes ? String(row.internalNotes).trim() : undefined
  if (operatorContact && !isLikelyEmail(operatorContact)) {
    const moved = `Operator contact (non-email): ${operatorContact}`
    internalNotes = internalNotes ? `${internalNotes} | ${moved}` : moved
    operatorContact = undefined
  }

  const out = {
    title: String(row.title).trim(),
    operatorName: String(row.operatorName).trim(),
    operatorWebsite: row.operatorWebsite ? String(row.operatorWebsite).trim() : undefined,
    operatorContact,
    operatorType: ALLOWED.operatorType.has(String(row.operatorType))
      ? String(row.operatorType)
      : 'editorial',
    operatorStatus: ALLOWED.operatorStatus.has(String(row.operatorStatus))
      ? String(row.operatorStatus)
      : 'pending',
    // Safety gate: imports are always draft/preview unless explicitly edited after import.
    listingVisibility: 'preview',
    duration: row.duration ? String(row.duration).trim() : undefined,
    groupSize: row.groupSize ? String(row.groupSize).trim() : undefined,
    season: row.season ? String(row.season).trim() : undefined,
    meetingPoint: row.meetingPoint ? String(row.meetingPoint).trim() : undefined,
    languages: row.languages ? String(row.languages).trim() : 'English',
    priceFrom: parseNum(row.priceFrom),
    priceCurrency: ALLOWED.priceCurrency.has(String(row.priceCurrency))
      ? String(row.priceCurrency)
      : 'EUR',
    priceDisplay: row.priceDisplay ? String(row.priceDisplay).trim() : undefined,
    priceExtra: row.priceExtra ? String(row.priceExtra).trim() : undefined,
    commercialModel: ALLOWED.commercialModel.has(String(row.commercialModel))
      ? String(row.commercialModel)
      : 'free-editorial',
    // Safety gate: never import as bookable to avoid accidental live bookings.
    isBookable: false,
    bookingCalendarEnabled: false,
    externalBookingUrl: row.externalBookingUrl ? String(row.externalBookingUrl).trim() : undefined,
    bookingCheckoutUrl: row.bookingCheckoutUrl ? String(row.bookingCheckoutUrl).trim() : undefined,
    operatorTourBookingUrl: row.operatorTourBookingUrl
      ? String(row.operatorTourBookingUrl).trim()
      : undefined,
    cancellationPolicy: row.cancellationPolicy ? String(row.cancellationPolicy).trim() : undefined,
    gttdId: row.gttdId ? String(row.gttdId).trim() : undefined,
    gttdActive: parseBool(row.gttdActive, false),
    gttdPlaceIds: asPlaceIds(row.gttdPlaceIds),
    heroImage: row.heroImage ? String(row.heroImage).trim() : undefined,
    editorialImage: row.editorialImage ? String(row.editorialImage).trim() : undefined,
    imageRights: parseBool(row.imageRights, false),
    imageSource: row.imageSource ? String(row.imageSource).trim() : undefined,
    echtraPick: parseBool(row.echtraPick, false),
    verified: parseBool(row.verified, false),
    editorialNote: row.editorialNote ? String(row.editorialNote).trim() : undefined,
    pullQuote: row.pullQuote ? String(row.pullQuote).trim() : undefined,
    heroChips: asList(row.heroChips),
    whatsIncluded: asList(row.whatsIncluded),
    notIncluded: asList(row.notIncluded),
    highlights: asHighlights(row.highlights),
    locations: [
      ...new Set(
        asList(row.locations)
          .map((s) => toSlug(String(s).replace(/'/g, '')))
          .filter(Boolean),
      ),
    ],
    categories: asList(row.categories),
    dateContacted: row.dateContacted ? String(row.dateContacted).trim() : undefined,
    contactResponse: ALLOWED.contactResponse.has(String(row.contactResponse))
      ? String(row.contactResponse)
      : 'pending',
    internalNotes,
    sortOrder: parseNum(row.sortOrder) ?? 99,
    body: row.body ? String(row.body).trim() : '',
  }

  return { slug, data: out }
}

function toMarkdown({ data }) {
  const { body: mdBody = '', ...rest } = data
  const front = emitYaml(rest)
  const body = mdBody || ''
  return `---\n${front}\n---\n${body ? `\n${body}\n` : '\n'}`
}

async function main() {
  const dryRun = process.argv.includes('--dry-run')
  const overwrite = process.argv.includes('--overwrite')

  console.log(`[intake] reading ${INPUT}`)

  const raw = await fs.readFile(INPUT, 'utf8').catch(() => {
    die(`Missing intake file at ${INPUT}`)
  })
  const rows = JSON.parse(raw)
  if (!Array.isArray(rows)) die('Intake file must be a JSON array')

  let written = 0
  let skipped = 0
  for (const row of rows) {
    const rec = normalize(row)
    const outPath = path.join(OUT_DIR, `${rec.slug}.md`)
    const exists = await fs
      .access(outPath)
      .then(() => true)
      .catch(() => false)
    if (exists && !overwrite) {
      console.log(`[intake] skip existing ${rec.slug}.md (use --overwrite to replace)`)
      skipped++
      continue
    }
    if (dryRun) {
      console.log(`[intake] ${exists ? 'would overwrite' : 'would create'} ${rec.slug}.md`)
      continue
    }
    await fs.writeFile(outPath, toMarkdown(rec), 'utf8')
    console.log(`[intake] ${exists ? 'overwrote' : 'created'} ${rec.slug}.md`)
    written++
  }

  if (dryRun) {
    console.log(`[intake] dry run complete (${rows.length} rows, ${skipped} skipped existing)`)
    return
  }
  console.log(`[intake] complete (${written} written, ${skipped} skipped existing)`)
}

main().catch((err) => {
  console.error(err)
  process.exit(1)
})
