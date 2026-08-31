// scripts/transform-wp-frontmatter.mjs
// Transforms WordPress-export frontmatter to the Echtra Astro blog schema.
// Run once: node scripts/transform-wp-frontmatter.mjs

import { readFileSync, writeFileSync, readdirSync } from 'fs'
import { join } from 'path'

const BLOG_DIR = new URL('../src/content/blog/', import.meta.url).pathname.replace(/^\/([A-Z]:)/, '$1')

// ── Category mapping ──────────────────────────────────────────────────────────
// Priority order: specific regions first, then europe as fallback
const CATEGORY_PRIORITY = [
  { match: ['ireland'],                                         slug: 'ireland'       },
  { match: ['north-america', 'usa', 'canada', 'caribbean'],    slug: 'north-america' },
  { match: ['middle-east', 'dubai', 'uae', 'abu-dhabi'],       slug: 'middle-east'   },
  { match: ['beach'],                                           slug: 'beach'         },
  { match: ['getting-around', 'transport', 'flyatlantic',
            'travel-news', 'airlines', 'amtrak', 'rail'],      slug: 'getting-around'},
  { match: ['culture', 'food', 'music', 'art'],                slug: 'culture'       },
]

function pickCategory(categories) {
  if (!Array.isArray(categories) || categories.length === 0) return 'europe'
  const cats = categories.map(c => String(c).toLowerCase())
  for (const { match, slug } of CATEGORY_PRIORITY) {
    if (match.some(m => cats.includes(m))) return slug
  }
  return 'europe'
}

// ── Read-time estimate (~220 wpm) ─────────────────────────────────────────────
function estimateReadTime(bodyText) {
  const words = bodyText.trim().split(/\s+/).length
  return Math.max(1, Math.round(words / 220))
}

// ── Extract a deck from the first substantive paragraph ───────────────────────
function extractDeck(bodyText) {
  const lines = bodyText.split('\n')
  for (const line of lines) {
    const clean = line.replace(/^#+\s*/, '').replace(/\*\*/g, '').replace(/\*/g, '').trim()
    // Skip headings, short lines, image syntax, HTML
    if (clean.length > 60 && !clean.startsWith('!') && !clean.startsWith('<') && !clean.startsWith('[')) {
      return clean.length > 200 ? clean.slice(0, 197) + '…' : clean
    }
  }
  return undefined
}

// ── Simple YAML frontmatter parser (handles the WP export format) ─────────────
function parseFrontmatter(raw) {
  const match = raw.match(/^---\n([\s\S]*?)\n---\n?([\s\S]*)$/m)
  if (!match) return null
  const [, yamlBlock, body] = match

  const fm = {}
  let currentKey = null
  let inArray = false

  for (const line of yamlBlock.split('\n')) {
    const arrayItem = line.match(/^\s+-\s+"?(.*?)"?\s*$/)
    const keyVal    = line.match(/^(\w[\w-]*):\s*"?(.*?)"?\s*$/)

    if (arrayItem && inArray && currentKey) {
      fm[currentKey].push(arrayItem[1])
    } else if (keyVal) {
      currentKey = keyVal[1]
      const val  = keyVal[2].trim()
      if (val === '' || val === null) {
        fm[currentKey] = []
        inArray = true
      } else {
        fm[currentKey] = val
        inArray = false
      }
    }
  }

  return { fm, body }
}

// ── Build new frontmatter string ──────────────────────────────────────────────
function buildFrontmatter(fields) {
  const lines = ['---']
  for (const [k, v] of Object.entries(fields)) {
    if (v === undefined || v === null) continue
    if (Array.isArray(v)) {
      if (v.length === 0) {
        lines.push(`${k}: []`)
      } else {
        lines.push(`${k}:`)
        v.forEach(item => lines.push(`  - "${item}"`))
      }
    } else if (typeof v === 'boolean') {
      lines.push(`${k}: ${v}`)
    } else if (typeof v === 'number') {
      lines.push(`${k}: ${v}`)
    } else {
      // Escape double quotes in strings
      const safe = String(v).replace(/"/g, '\\"')
      lines.push(`${k}: "${safe}"`)
    }
  }
  lines.push('---')
  return lines.join('\n')
}

// ── Main ──────────────────────────────────────────────────────────────────────
const files = readdirSync(BLOG_DIR).filter(f => f.endsWith('.md'))
let transformed = 0
let skipped = 0

for (const file of files) {
  const filePath = join(BLOG_DIR, file)
  const raw = readFileSync(filePath, 'utf8')
  const parsed = parseFrontmatter(raw)

  if (!parsed) { console.log(`⚠ skipped (no frontmatter): ${file}`); skipped++; continue }

  const { fm, body } = parsed

  // Already-converted files have 'category' (singular) — skip them
  if (fm.category && !fm.categories) {
    console.log(`✓ already converted: ${file}`)
    skipped++
    continue
  }

  const date = fm.date
    ? String(fm.date).slice(0, 10)
    : new Date().toISOString().slice(0, 10)

  const category = pickCategory(fm.categories)

  const tags = Array.isArray(fm.tags)
    ? fm.tags.map(t => String(t).toLowerCase().replace(/\s+/g, '-'))
    : []

  const heroImage = fm.coverImage
    ? `/images/blog/${fm.coverImage}`
    : undefined

  const deck = extractDeck(body)
  const readTime = estimateReadTime(body)

  const newFm = {
    title:              fm.title || file.replace('.md', ''),
    deck,
    author:             'Betsy',
    date,
    category,
    tags,
    heroImage,
    heroCaption:        undefined,
    heroFullWidth:      false,
    readTime,
    relatedExperiences: [],
    featured:           false,
  }

  const newContent = buildFrontmatter(newFm) + '\n\n' + body.replace(/^\n+/, '')
  writeFileSync(filePath, newContent, 'utf8')
  console.log(`✓ ${file}  [${category}]  ${readTime} min`)
  transformed++
}

console.log(`\nDone. ${transformed} transformed, ${skipped} skipped.`)
