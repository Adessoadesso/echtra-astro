/**
 * One-off: repair flattened YAML from bulk JSON import (gttdPlaceIds / lists on one line).
 */
import fs from 'node:fs/promises'
import path from 'node:path'

const EXP = path.join(process.cwd(), 'src', 'content', 'experiences')

async function main() {
  const names = (await fs.readdir(EXP)).filter(
    (f) => f.startsWith('skellig-michael-landing-tour-') && f.endsWith('.md')
  )
  for (const name of names) {
    const p = path.join(EXP, name)
    const text = await fs.readFile(p, 'utf8')
    const m = text.match(/^---\r?\n([\s\S]*?)\r?\n---\r?\n([\s\S]*)$/)
    if (!m) {
      console.warn(`skip (no frontmatter): ${name}`)
      continue
    }
    let fm = m[1]
    const bodyMd = m[2]

    fm = fm.replace(/^gttdPlaceIds:\s+- /m, 'gttdPlaceIds:\n  - ')
    fm = fm.replace(/^highlights:\s+- /m, 'highlights:\n  - ')
    for (const key of [
      'heroChips',
      'whatsIncluded',
      'notIncluded',
      'locations',
      'categories',
    ]) {
      fm = fm.replace(new RegExp(`^(${key}):\\s+- `, 'm'), '$1:\n  - ')
    }

    fm = fm.replace(/^(\s*)- Portmagee\s*$/m, '$1- ireland')
    fm = fm.replace(
      /^http:\/\/www\.skelligcoastadventures\.ie/m,
      'https://www.skelligcoastadventures.ie'
    )
    fm = fm.replace(/^groupSize:\s*(\d+)\s*$/m, 'groupSize: "$1"')
    fm = fm.replace(/^dateContacted:\s*(\d{4}-\d{2}-\d{2})\s*$/m, 'dateContacted: "$1"')

    fm = fm
      .split('\n')
      .filter((line) => !/^body:\s/.test(line))
      .join('\n')

    await fs.writeFile(p, `---\n${fm}\n---\n${bodyMd}`)
    console.log(`fixed ${name}`)
  }
}

main().catch((e) => {
  console.error(e)
  process.exit(1)
})
