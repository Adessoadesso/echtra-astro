#!/usr/bin/env node
/**
 * import-experiences.mjs
 * Reads a CSV and generates experience .md files in src/content/experiences/
 *
 * Usage:
 *   node scripts/import-experiences.mjs operators.csv
 *   node scripts/import-experiences.mjs scripts/operators-template.csv
 *
 * - Rows with empty operatorName are skipped silently.
 * - Rows missing title are skipped with a warning.
 * - Existing files are never overwritten — a warning is logged instead.
 * - Warnings are collected and printed as a summary at the end.
 *
 * Hero chips (optional column heroChips): pipe-separated labels, e.g.
 *   MULTIPLE STOPS | SINGLE LOCATION | LIGHT-DRIVEN PACING
 */

import { readFileSync, writeFileSync, existsSync, mkdirSync } from 'fs'
import { join, resolve, dirname } from 'path'
import { fileURLToPath } from 'url'

const __dirname = dirname(fileURLToPath(import.meta.url))
const ROOT      = resolve(__dirname, '..')
const OUT_DIR   = join(ROOT, 'src', 'content', 'experiences')

// ─── CSV parser ───────────────────────────────────────────────────────────────
// Handles RFC 4180: quoted fields, embedded commas, doubled-quote escapes.
// Does NOT handle embedded newlines inside quoted fields.

function parseCSV(text) {
  const lines = text.replace(/\r\n/g, '\n').replace(/\r/g, '\n').split('\n')
  if (lines.length < 2) return []

  const headers = splitRow(lines[0])
  const rows = []

  for (let i = 1; i < lines.length; i++) {
    const line = lines[i]
    if (!line.trim()) continue
    const values = splitRow(line)
    const row = {}
    headers.forEach((h, idx) => {
      row[h.trim()] = (values[idx] ?? '').trim()
    })
    rows.push(row)
  }

  return rows
}

function splitRow(line) {
  const fields = []
  let field = ''
  let inQuotes = false

  for (let i = 0; i < line.length; i++) {
    const ch = line[i]
    if (ch === '"') {
      if (inQuotes && line[i + 1] === '"') {
        // Doubled quote inside a quoted field → literal "
        field += '"'
        i++
      } else {
        inQuotes = !inQuotes
      }
    } else if (ch === ',' && !inQuotes) {
      fields.push(field)
      field = ''
    } else {
      field += ch
    }
  }
  fields.push(field)
  return fields
}

// ─── Slug ────────────────────────────────────────────────────────────────────

function slugify(text) {
  return text
    .toLowerCase()
    .replace(/[^a-z0-9\s-]/g, '')
    .trim()
    .replace(/[\s-]+/g, '-')
}

// ─── YAML helpers ─────────────────────────────────────────────────────────────

// Double-quote a string value — safe for any YAML string.
function qs(value) {
  const escaped = String(value)
    .replace(/\\/g, '\\\\')
    .replace(/"/g, '\\"')
  return `"${escaped}"`
}

// Unquoted YAML — only use for simple slug-style values (a-z, 0-9, hyphens).
function slug(value) {
  return String(value)
}

// Block scalar for multi-line or long strings (editorialNote, internalNotes).
// Uses >- to fold newlines and strip the trailing newline.
function blockScalar(value) {
  const trimmed = value.trim()
  const indented = trimmed.split('\n').map(l => '  ' + l).join('\n')
  return `>-\n${indented}`
}

// Parse a CSV boolean column: "true", "yes", "1" → true.
function parseBool(value) {
  return ['true', 'yes', '1'].includes(String(value).toLowerCase().trim())
}

// Parse a CSV number column. Returns null if not a valid number.
function parseNum(value) {
  const n = Number(String(value).trim())
  return isNaN(n) || String(value).trim() === '' ? null : n
}

// Convert a comma-separated CSV column to a YAML block list of slug values.
// Used for locations and categories — slugs never need quoting.
function slugList(value) {
  const items = (value ?? '').split(',').map(s => s.trim()).filter(Boolean)
  if (items.length === 0) return '[]'
  return '\n' + items.map(s => `  - ${slug(s)}`).join('\n')
}

// ─── Frontmatter builder ──────────────────────────────────────────────────────

function buildFrontmatter(row) {
  // Collect lines into an array; push directly for complex multi-line structures.
  const lines = []

  // Helper: push "key: value" only when value is non-empty.
  const put = (key, value) => {
    if (value !== undefined && value !== null && value !== '') {
      lines.push(`${key}: ${value}`)
    }
  }

  // Shorthand helpers
  const str     = (key, col)             => { const v = row[col]?.trim(); if (v) put(key, qs(v)) }
  const block   = (key, col)             => { const v = row[col]?.trim(); if (v) put(key, blockScalar(v)) }
  const bool    = (key, col, def=false)  => { const b = parseBool(row[col] ?? ''); if (b !== def) put(key, b) }
  const num     = (key, col, def=null)   => { const n = parseNum(row[col] ?? ''); if (n !== null && n !== def) put(key, n) }
  const enumVal = (key, col, allowed)    => {
    const v = (row[col] ?? '').trim()
    if (v && allowed.includes(v)) put(key, v)
  }

  // ── Core ────────────────────────────────────────────────
  str('title',           'title')
  str('operatorName',    'operatorName')
  str('operatorWebsite', 'operatorWebsite')
  str('operatorContact', 'operatorContact')  // private — never rendered
  enumVal('operatorType',   'operatorType',   ['editorial', 'signed-up'])
  enumVal('operatorStatus', 'operatorStatus', ['active', 'inactive', 'pending'])

  // ── Experience details ───────────────────────────────────
  str('duration',     'duration')
  str('groupSize',    'groupSize')
  str('season',       'season')
  str('meetingPoint', 'meetingPoint')
  // languages defaults to English in schema — only write if different
  const langs = (row['languages'] ?? '').trim()
  if (langs && langs !== 'English') put('languages', qs(langs))

  // ── Pricing ──────────────────────────────────────────────
  num('priceFrom', 'priceFrom')
  // priceCurrency defaults to EUR — only write if different
  const currency = (row['priceCurrency'] ?? '').trim()
  if (currency && currency !== 'EUR') put('priceCurrency', currency)
  str('priceDisplay', 'priceDisplay')
  str('priceExtra',   'priceExtra')

  // ── Booking ──────────────────────────────────────────────
  enumVal('commercialModel', 'commercialModel', ['free-editorial', 'monthly-fee', 'commission'])
  bool('isBookable', 'isBookable', false)  // default false — only write if true
  str('externalBookingUrl', 'externalBookingUrl')
  // cancellationPolicy has a schema default — only write if different
  const cancel = (row['cancellationPolicy'] ?? '').trim()
  if (cancel && cancel !== 'Free cancellation up to 48 hours before') {
    put('cancellationPolicy', qs(cancel))
  }

  // ── GTTD ─────────────────────────────────────────────────
  str('gttdId', 'gttdId')
  bool('gttdActive', 'gttdActive', false)

  const gttdPlaces = []
  for (let n = 1; n <= 3; n++) {
    const placeId = (row[`gttdPlaceId${n}`] ?? '').trim()
    if (!placeId) continue
    const placeName  = (row[`gttdPlaceId${n}Name`]     ?? '').trim()
    const relRaw     = (row[`gttdPlaceId${n}Relation`]  ?? '').trim()
    const relAllowed = ['RELATION_TYPE_NEAR', 'RELATION_TYPE_LOCATED_AT']
    const relType    = relAllowed.includes(relRaw) ? relRaw : 'RELATION_TYPE_NEAR'
    gttdPlaces.push({ placeId, placeName, relType })
  }
  if (gttdPlaces.length > 0) {
    lines.push('gttdPlaceIds:')
    for (const p of gttdPlaces) {
      lines.push(`  - placeId: ${qs(p.placeId)}`)
      lines.push(`    relationType: ${p.relType}`)
      if (p.placeName) lines.push(`    placeName: ${qs(p.placeName)}`)
    }
  }

  // ── Media ────────────────────────────────────────────────
  str('heroImage', 'heroImage')

  // ── Editorial ────────────────────────────────────────────
  bool('echtraPick', 'echtraPick', false)
  bool('verified',   'verified',   false)
  block('editorialNote', 'editorialNote')
  str('pullQuote', 'pullQuote')
  const heroChipsRaw = (row['heroChips'] ?? '').trim()
  if (heroChipsRaw) {
    const chips = heroChipsRaw.split('|').map((s) => s.trim()).filter(Boolean)
    if (chips.length > 0) {
      lines.push('heroChips:')
      for (const c of chips) {
        lines.push(`  - ${qs(c)}`)
      }
    }
  }

  // ── Taxonomy (locations and categories as slug lists) ────
  const locList = (row['locations'] ?? '').split(',').map(s => s.trim()).filter(Boolean)
  if (locList.length > 0) {
    lines.push('locations:')
    locList.forEach(l => lines.push(`  - ${slug(l)}`))
  } else {
    lines.push('locations: []')
  }

  const catList = (row['categories'] ?? '').split(',').map(s => s.trim()).filter(Boolean)
  if (catList.length > 0) {
    lines.push('categories:')
    catList.forEach(c => lines.push(`  - ${slug(c)}`))
  } else {
    lines.push('categories: []')
  }

  // ── Internal tracking ────────────────────────────────────
  str('dateContacted', 'dateContacted')
  const contactRes = (row['contactResponse'] ?? '').trim()
  const contactAllowed = ['pending', 'yes', 'no', 'no-reply']
  // contactResponse defaults to "pending" — only write if different
  if (contactRes && contactRes !== 'pending' && contactAllowed.includes(contactRes)) {
    put('contactResponse', contactRes)
  }
  block('internalNotes', 'internalNotes')

  // ── Sort order ───────────────────────────────────────────
  num('sortOrder', 'sortOrder', 99)  // default 99 — only write if different

  return lines.join('\n') + '\n'
}

// ─── Required field warnings ──────────────────────────────────────────────────

function checkRow(row, rowNum) {
  const issues = []
  if (!row['title']?.trim()) {
    issues.push('title is empty — file will have a blank title')
  }
  if (!row['locations']?.trim()) {
    issues.push('locations is empty — experience will not appear on any location page')
  }
  if (row['operatorWebsite']?.trim() && !row['operatorWebsite'].startsWith('http')) {
    issues.push(`operatorWebsite does not start with http — "${row['operatorWebsite']}"`)
  }
  if (row['priceFrom']?.trim() && parseNum(row['priceFrom']) === null) {
    issues.push(`priceFrom "${row['priceFrom']}" is not a valid number — will be omitted`)
  }
  const operatorTypeVal = (row['operatorType'] ?? '').trim()
  if (operatorTypeVal && !['editorial', 'signed-up'].includes(operatorTypeVal)) {
    issues.push(`operatorType "${operatorTypeVal}" is not valid (use "editorial" or "signed-up")`)
  }
  const commercialVal = (row['commercialModel'] ?? '').trim()
  if (commercialVal && !['free-editorial', 'monthly-fee', 'commission'].includes(commercialVal)) {
    issues.push(`commercialModel "${commercialVal}" is not valid`)
  }
  return issues
}

// ─── Main ─────────────────────────────────────────────────────────────────────

const csvPath = process.argv[2]
if (!csvPath) {
  console.error('Error: no CSV file specified.')
  console.error('')
  console.error('Usage: node scripts/import-experiences.mjs <csv-file>')
  console.error('       node scripts/import-experiences.mjs scripts/operators-template.csv')
  process.exit(1)
}

let csvText
try {
  csvText = readFileSync(resolve(csvPath), 'utf8')
} catch (err) {
  console.error(`Error: could not read "${csvPath}"`)
  console.error(err.message)
  process.exit(1)
}

if (!existsSync(OUT_DIR)) mkdirSync(OUT_DIR, { recursive: true })

const rows     = parseCSV(csvText)
const warnings = []
let created    = 0
let skipped    = 0

console.log(`\nImporting from: ${csvPath}`)
console.log(`Output:         ${OUT_DIR}`)
console.log(`Rows found:     ${rows.length}\n`)

for (let i = 0; i < rows.length; i++) {
  const row    = rows[i]
  const rowNum = i + 2  // row 1 is the header

  // Skip entirely blank rows
  if (!row['operatorName']?.trim()) {
    skipped++
    continue
  }

  // Validate and collect warnings (non-fatal)
  const issues = checkRow(row, rowNum)
  if (issues.length > 0) {
    issues.forEach(issue =>
      warnings.push(`Row ${rowNum} (${row['operatorName']}): ${issue}`)
    )
  }

  // Skip rows with no title — can't build a meaningful slug or frontmatter
  if (!row['title']?.trim()) {
    warnings.push(`Row ${rowNum} (${row['operatorName']}): skipped — title is required`)
    skipped++
    continue
  }

  // Build file slug from operator name + title
  const operatorSlug = slugify(row['operatorName'])
  const titleSlug    = slugify(row['title'])
  const fileSlug     = `${operatorSlug}-${titleSlug}`.replace(/-{2,}/g, '-').slice(0, 80)
  const outPath      = join(OUT_DIR, `${fileSlug}.md`)

  // Never overwrite existing files
  if (existsSync(outPath)) {
    warnings.push(`Row ${rowNum} (${row['operatorName']}): skipped — "${fileSlug}.md" already exists`)
    skipped++
    continue
  }

  const frontmatter = buildFrontmatter(row)
  const content     = `---\n${frontmatter}---\n\n`
  writeFileSync(outPath, content, 'utf8')
  console.log(`  ✓  ${fileSlug}.md`)
  created++
}

// Summary
console.log('')
console.log('─'.repeat(50))
console.log(`Created:  ${created} file${created !== 1 ? 's' : ''}`)
console.log(`Skipped:  ${skipped} row${skipped !== 1 ? 's' : ''}`)

if (warnings.length > 0) {
  console.log(`Warnings: ${warnings.length}`)
  console.log('')
  warnings.forEach(w => console.log(`  ⚠  ${w}`))
}

console.log('')
