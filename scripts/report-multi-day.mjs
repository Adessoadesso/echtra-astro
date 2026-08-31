#!/usr/bin/env node

import fs from 'node:fs/promises'
import path from 'node:path'

const ROOT = process.cwd()
const CONTENT_DIR = path.join(ROOT, 'src', 'content', 'experiences')
const INTAKE_DIR = path.join(ROOT, 'data', 'intake')
const TAG = 'Multi-Day'

function stripQuotes(value) {
  return String(value || '').trim().replace(/^['"]|['"]$/g, '')
}

function hasMultiDaySignal(duration, categories) {
  const text = `${duration || ''} ${(categories || []).join(' ')}`.toLowerCase()
  return /(multi[\s-]?day|\b\d+\s*days?\b|\b\d+\s*nights?\b)/i.test(text)
}

function hasMultiDayTag(categories) {
  return (categories || []).some((c) => String(c).toLowerCase() === TAG.toLowerCase())
}

function parseFrontmatter(md) {
  const match = md.match(/^---\n([\s\S]*?)\n---/)
  if (!match) return { duration: '', categories: [] }
  const yaml = match[1]

  const durationMatch = yaml.match(/^duration:\s*(.+)$/m)
  const duration = durationMatch ? stripQuotes(durationMatch[1]) : ''

  const categoriesBlock = yaml.match(/^categories:\s*\n((?:\s+- .*\n?)*)/m)
  const categories = categoriesBlock
    ? categoriesBlock[1]
        .split('\n')
        .map((line) => line.match(/^\s+-\s+(.+)$/))
        .filter(Boolean)
        .map((m) => stripQuotes(m[1]))
    : []

  return { duration, categories }
}

async function scanMarkdownFiles() {
  const files = await fs.readdir(CONTENT_DIR)
  const mdFiles = files.filter((f) => f.endsWith('.md'))
  const rows = []

  for (const file of mdFiles) {
    const fullPath = path.join(CONTENT_DIR, file)
    const content = await fs.readFile(fullPath, 'utf8')
    const { duration, categories } = parseFrontmatter(content)
    rows.push({
      source: 'content',
      id: file.replace(/\.md$/, ''),
      duration,
      categories,
    })
  }

  return rows
}

async function scanIntakeFiles() {
  const files = await fs.readdir(INTAKE_DIR)
  const jsonFiles = files.filter((f) => f.endsWith('.json'))
  const rows = []

  for (const file of jsonFiles) {
    const fullPath = path.join(INTAKE_DIR, file)
    const raw = await fs.readFile(fullPath, 'utf8')
    let parsed
    try {
      parsed = JSON.parse(raw)
    } catch {
      continue
    }
    if (!Array.isArray(parsed)) continue

    for (const item of parsed) {
      rows.push({
        source: `intake:${file}`,
        id: item.slug || item.title || '(missing-id)',
        duration: item.duration || '',
        categories: Array.isArray(item.categories) ? item.categories : [],
      })
    }
  }

  return rows
}

function printSection(title, items) {
  console.log(`\n${title} (${items.length})`)
  if (!items.length) {
    console.log('  - none')
    return
  }
  for (const item of items) {
    console.log(`  - [${item.source}] ${item.id} :: duration="${item.duration}" :: categories=${JSON.stringify(item.categories)}`)
  }
}

async function main() {
  const [contentRows, intakeRows] = await Promise.all([scanMarkdownFiles(), scanIntakeFiles()])
  const allRows = [...contentRows, ...intakeRows]

  const missingTag = allRows.filter(
    (r) => hasMultiDaySignal(r.duration, r.categories) && !hasMultiDayTag(r.categories),
  )
  const taggedNoSignal = allRows.filter(
    (r) => hasMultiDayTag(r.categories) && !hasMultiDaySignal(r.duration, r.categories),
  )
  const tagged = allRows.filter((r) => hasMultiDayTag(r.categories))

  console.log('Multi-day classification report')
  console.log(`Sources scanned: content=${contentRows.length}, intake=${intakeRows.length}, total=${allRows.length}`)
  console.log(`Tagged "${TAG}": ${tagged.length}`)

  printSection(`Needs "${TAG}" tag`, missingTag)
  printSection(`Tagged "${TAG}" but weak signal`, taggedNoSignal)
}

main().catch((err) => {
  console.error(err)
  process.exit(1)
})

