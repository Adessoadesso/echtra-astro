#!/usr/bin/env node
// scripts/generate-gttd-feed.mjs
// Reads all Markdown experience files and generates Google Things To Do JSON feed
// Run after adding operators: node scripts/generate-gttd-feed.mjs
// Cron: 0 6 * * * node /path/to/scripts/generate-gttd-feed.mjs

import { readdir, readFile, writeFile, mkdir } from 'fs/promises'
import { join, dirname } from 'path'
import { fileURLToPath } from 'url'

const __dirname = dirname(fileURLToPath(import.meta.url))
const CONTENT_DIR = join(__dirname, '../src/content/experiences')
const OUTPUT_DIR  = join(__dirname, '../gttd-feed')
const SITE_URL    = 'https://echtraechtra.com'

// ── Parse YAML frontmatter from markdown ──────────────
function parseFrontmatter(content) {
  const match = content.match(/^---\n([\s\S]*?)\n---/)
  if (!match) return {}

  const yaml = match[1]
  const result = {}

  // Simple YAML parser for our specific field types
  const lines = yaml.split('\n')
  let currentKey = null
  let currentArray = null
  let currentObject = null
  let inMultiline = false
  let multilineKey = null
  let multilineValue = ''

  for (let i = 0; i < lines.length; i++) {
    const line = lines[i]

    // Multiline string (> or |)
    if (inMultiline) {
      if (line.startsWith('  ') || line === '') {
        multilineValue += (multilineValue ? ' ' : '') + line.trim()
        continue
      } else {
        result[multilineKey] = multilineValue.trim()
        inMultiline = false
        multilineValue = ''
        multilineKey = null
      }
    }

    // Array item
    if (line.match(/^  - /) && currentArray !== null) {
      const val = line.replace(/^  - /, '').trim()
      // Check if it's an object start (key: value on same line)
      if (val.includes(':')) {
        currentObject = {}
        currentArray.push(currentObject)
        const [k, v] = val.split(': ')
        currentObject[k.trim()] = v?.trim().replace(/^["']|["']$/g, '') ?? ''
      } else {
        currentArray.push(val.replace(/^["']|["']$/g, ''))
        currentObject = null
      }
      continue
    }

    // Object property (indented under array item)
    if (line.match(/^    /) && currentObject !== null) {
      const trimmed = line.trim()
      if (trimmed.includes(': ')) {
        const colonIdx = trimmed.indexOf(': ')
        const k = trimmed.slice(0, colonIdx).trim()
        const v = trimmed.slice(colonIdx + 2).trim().replace(/^["']|["']$/g, '')
        currentObject[k] = v
      }
      continue
    } else if (line.match(/^    /) === null) {
      currentObject = null
    }

    // Top-level key
    if (line.match(/^\w/)) {
      currentArray = null
      const colonIdx = line.indexOf(':')
      if (colonIdx === -1) continue
      const key = line.slice(0, colonIdx).trim()
      const val = line.slice(colonIdx + 1).trim()

      if (val === '' || val === '|' || val === '>') {
        // Array or multiline follows
        if (lines[i + 1]?.match(/^  - /)) {
          result[key] = []
          currentArray = result[key]
          currentKey = key
        } else if (val === '>' || val === '|') {
          inMultiline = true
          multilineKey = key
        }
      } else {
        // Scalar value
        let parsed = val.replace(/^["']|["']$/g, '')
        if (parsed === 'true')  parsed = true
        if (parsed === 'false') parsed = false
        if (!isNaN(Number(parsed)) && parsed !== '') parsed = Number(parsed)
        result[key] = parsed
        currentKey = key
        currentArray = null
      }
    }
  }

  if (inMultiline && multilineKey) {
    result[multilineKey] = multilineValue.trim()
  }

  return result
}

// ── Currency codes ──────────────────────────────────
const CURRENCY_CODES = { EUR: 'EUR', GBP: 'GBP', USD: 'USD', NOK: 'NOK' }

// ── Build GTTD product object ──────────────────────
function buildProduct(slug, data) {
  if (!data.gttdId || !data.gttdActive) return null

  const landingUrl = data.isBookable
    ? `${SITE_URL}/experiences/${slug}`
    : (data.externalBookingUrl || `${SITE_URL}/experiences/${slug}`)

  const product = {
    id:         data.gttdId,
    title:      data.title,
    description: data.description || data.editorialNote || '',
    brand_name: data.operatorName,
    inventory_types: ['INVENTORY_TYPE_OPERATOR_DIRECT'],
    options: [{
      id:    `${data.gttdId}-option-1`,
      title: data.title,
      landing_page: { url: landingUrl },
    }],
  }

  // Price
  if (data.priceFrom) {
    product.options[0].price_options = [{
      type: 'PRICE_TYPE_STARTING_FROM',
      value: {
        currency_code: CURRENCY_CODES[data.priceCurrency] || 'EUR',
        units: String(Math.floor(data.priceFrom)),
        nanos: 0,
      },
    }]
  }

  // PlaceIDs
  if (data.gttdPlaceIds && data.gttdPlaceIds.length > 0) {
    product.options[0].related_locations = data.gttdPlaceIds
      .filter(p => p.placeId)
      .map(p => ({
        location: { place_info: { place_id: p.placeId } },
        relation_type: p.relationType || 'RELATION_TYPE_NEAR',
      }))
  }

  // Hero image
  if (data.heroImage) {
    product.media = [{
      url: `${SITE_URL}${data.heroImage}`,
      type: 'MEDIA_TYPE_PHOTO',
    }]
  }

  return product
}

// ── Main ──────────────────────────────────────────
async function generateFeed() {
  console.log('🔄 Reading experience files...')

  const files = (await readdir(CONTENT_DIR)).filter(f => f.endsWith('.md'))
  console.log(`   Found ${files.length} experience files`)

  const products = []
  const skipped  = []

  for (const file of files) {
    const content = await readFile(join(CONTENT_DIR, file), 'utf-8')
    const data    = parseFrontmatter(content)
    const slug    = file.replace('.md', '')

    if (!data.gttdActive) {
      skipped.push(slug)
      continue
    }
    if (!data.gttdId) {
      console.warn(`   ⚠️  ${slug} — gttdActive but no gttdId set, skipping`)
      continue
    }
    if (data.operatorStatus === 'inactive') {
      console.warn(`   ⚠️  ${slug} — operator inactive, skipping`)
      continue
    }

    const product = buildProduct(slug, data)
    if (product) {
      products.push(product)
      console.log(`   ✓ ${slug}`)
    }
  }

  console.log(`\n   Skipped (gttdActive: false): ${skipped.length}`)
  console.log(`   Products in feed: ${products.length}`)

  // Build feed object
  const feed = {
    feed_metadata: {
      shard_id:     0,
      total_shards: 1,
      record_version: Date.now(),
      processing_instruction: {
        action: 'PROCESS_AS_SNAPSHOT',
        max_removal_share: 0.3,
      },
    },
    products,
  }

  // Write output
  await mkdir(OUTPUT_DIR, { recursive: true })
  const outputPath = join(OUTPUT_DIR, 'feed.json')
  await writeFile(outputPath, JSON.stringify(feed, null, 2))

  const sizeKB = ((await readFile(outputPath)).length / 1024).toFixed(1)
  console.log(`\n✅ Feed written to gttd-feed/feed.json (${sizeKB} KB)`)
  console.log(`   ${products.length} products ready for Google GTTD`)

  // Print feed summary
  console.log('\n── Feed Summary ─────────────────────────────')
  products.forEach(p => {
    console.log(`  ${p.id}`)
    console.log(`  ${p.title}`)
    console.log(`  → ${p.options[0].landing_page.url}`)
    console.log('')
  })

  console.log('── Next Steps ───────────────────────────────')
  console.log('  1. Review gttd-feed/feed.json')
  console.log('  2. Upload to Google SFTP when credentials received')
  console.log('  3. Run daily: 0 6 * * * node scripts/generate-gttd-feed.mjs')
}

generateFeed().catch(err => {
  console.error('Feed generation failed:', err)
  process.exit(1)
})
