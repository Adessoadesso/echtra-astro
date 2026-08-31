/**
 * BookingCalendar.jsx (reference copy — build uses src/components/BookingCalendar.jsx)
 * Echtra Echtra — Astro React island
 *
 * Usage in an .astro file:
 *   import BookingCalendar from '../components/BookingCalendar.jsx'
 *   <BookingCalendar client:load experienceSlug="galway-walking-tour" experienceName="Galway Walking Tour" bookingUrl="/book/galway-walking-tour" />
 *
 * Props:
 *   experienceSlug  string   Used to fetch availability from your API endpoint.
 *   experienceName  string   Displayed in the calendar header. Default: "Select Your Date"
 *   bookingUrl      string   Where "Book Now →" navigates to (with ?date=YYYY-MM-DD appended).
 *   apiBase         string   Base URL for your availability API. Default: "/api"
 *
 * Availability API contract (GET):
 *   Request:  GET {apiBase}/availability/{experienceSlug}?year=YYYY&month=MM
 *   Response: { "available": ["2025-06-03", "2025-06-05", ...] }
 *   Dates are ISO strings (YYYY-MM-DD). Any date absent from the array is unavailable.
 *   On error the calendar falls back to showing all future weekdays as available.
 */

import { useState, useEffect, useCallback } from 'react'

// ─── Helpers ────────────────────────────────────────────────────────────────

const MONTHS = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December',
]

const today = new Date()
today.setHours(0, 0, 0, 0)

function toISO(year, month, day) {
  const mm = String(month + 1).padStart(2, '0')
  const dd = String(day).padStart(2, '0')
  return `${year}-${mm}-${dd}`
}

function daysInMonth(year, month) {
  return new Date(year, month + 1, 0).getDate()
}

/** Mon-indexed start offset (0 = Mon … 6 = Sun) */
function startOffset(year, month) {
  const dow = new Date(year, month, 1).getDay()
  return dow === 0 ? 6 : dow - 1
}

function isToday(year, month, day) {
  return (
    today.getFullYear() === year &&
    today.getMonth() === month &&
    today.getDate() === day
  )
}

function isPast(year, month, day) {
  return new Date(year, month, day) < today
}

// ─── Styles ──────────────────────────────────────────────────────────────────
// Scoped via a <style> tag injected once. Keeps the component self-contained
// and avoids fighting Astro's CSS scoping on islands.

const CSS = `
  .ee-cal-wrap *{box-sizing:border-box;margin:0;padding:0}
  .ee-cal-wrap{
    --ink:#1A1916;--ink-mid:#4A4844;--ink-lt:#8A8580;
    --cream:#FAF8F3;--rule:#E4E0D9;--white:#FFFFFF;--dark:#1A1412;
    --gold:#B8922A;--gold-lt:#F5E8C4;--teal:#1A7A6E;--teal-lt:#EAF4F2;
    --ff-disp:'Cinzel',serif;
    --ff-body:'Cormorant Garamond',serif;
    --ff-ui:'DM Sans',sans-serif;
    font-family:var(--ff-ui);
    background:var(--cream);
    border:1px solid var(--rule);
    border-radius:3px;
    max-width:480px;
    width:100%;
    overflow:hidden;
  }
  /* Header */
  .ee-cal-head{
    padding:24px 28px 20px;
    border-bottom:1px solid var(--rule);
    background:var(--white);
  }
  .ee-eyebrow{
    font-size:10px;font-weight:500;letter-spacing:0.18em;
    text-transform:uppercase;color:var(--gold);
    display:flex;align-items:center;gap:8px;margin-bottom:10px;
  }
  .ee-eyebrow::before{
    content:'';display:block;width:24px;height:1px;background:var(--gold);
  }
  .ee-cal-head h2{
    font-family:var(--ff-disp);font-size:20px;font-weight:400;
    color:var(--ink);letter-spacing:0.04em;line-height:1.2;
  }
  /* Month nav */
  .ee-nav-row{
    display:flex;align-items:center;justify-content:space-between;
    padding:14px 28px;border-bottom:1px solid var(--rule);
    background:var(--white);
  }
  .ee-month-label{
    font-family:var(--ff-disp);font-size:15px;font-weight:400;
    color:var(--ink);letter-spacing:0.06em;
  }
  .ee-nav-btn{
    background:none;border:1px solid var(--rule);color:var(--ink-mid);
    width:30px;height:30px;border-radius:2px;cursor:pointer;
    font-size:13px;display:flex;align-items:center;justify-content:center;
    transition:all 0.12s;font-family:var(--ff-ui);line-height:1;
  }
  .ee-nav-btn:hover{border-color:var(--ink-mid);color:var(--ink);background:var(--cream);}
  .ee-nav-btn:disabled{opacity:0.3;cursor:default;pointer-events:none;}
  /* Day names */
  .ee-day-names{
    display:grid;grid-template-columns:repeat(7,1fr);
    padding:10px 20px 6px;background:var(--cream);
    border-bottom:1px solid var(--rule);
  }
  .ee-day-name{
    text-align:center;font-size:9px;font-weight:500;
    color:var(--ink-lt);letter-spacing:0.14em;text-transform:uppercase;padding:4px 0;
  }
  /* Grid */
  .ee-days-grid{
    display:grid;grid-template-columns:repeat(7,1fr);
    padding:12px 20px 20px;gap:3px;background:var(--cream);
    min-height:220px;
  }
  .ee-day{
    aspect-ratio:1;display:flex;align-items:center;justify-content:center;
    border-radius:2px;font-size:13px;font-weight:400;
    color:var(--ink-lt);cursor:default;position:relative;transition:all 0.1s;
    font-family:var(--ff-ui);
  }
  .ee-day--past{color:#C8C4BC;}
  .ee-day--unavail{color:#C8C4BC;}
  .ee-day--unavail::after{
    content:'';position:absolute;bottom:4px;left:50%;transform:translateX(-50%);
    width:3px;height:3px;border-radius:50%;background:var(--rule);
  }
  .ee-day--avail{
    color:var(--ink);cursor:pointer;
    border:1px solid var(--rule);background:var(--white);
  }
  .ee-day--avail:hover{
    background:var(--teal-lt);border-color:var(--teal);color:var(--teal);
  }
  .ee-day--today.ee-day--avail{border-color:var(--teal);}
  .ee-day--today.ee-day--avail::before{
    content:'';position:absolute;top:4px;right:4px;
    width:4px;height:4px;border-radius:50%;background:var(--teal);
  }
  .ee-day--selected{
    background:var(--gold) !important;color:var(--white) !important;
    border-color:var(--gold) !important;font-weight:500;
  }
  .ee-day--selected:hover{
    background:var(--gold) !important;color:var(--white) !important;
  }
  /* Loading shimmer */
  .ee-day--loading{
    background:linear-gradient(90deg,var(--rule) 25%,var(--cream) 50%,var(--rule) 75%);
    background-size:200% 100%;
    animation:ee-shimmer 1.2s infinite;
    border-radius:2px;
  }
  @keyframes ee-shimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}
  /* Legend */
  .ee-legend{
    display:flex;align-items:center;gap:20px;
    padding:10px 28px 12px;border-top:1px solid var(--rule);
    background:var(--cream);
  }
  .ee-leg{
    display:flex;align-items:center;gap:6px;font-size:10px;
    letter-spacing:0.1em;text-transform:uppercase;color:var(--ink-lt);font-weight:400;
  }
  .ee-leg-dot{width:10px;height:10px;border-radius:1px;position:relative;}
  .ee-leg-dot--avail{background:var(--white);border:1px solid var(--rule);}
  .ee-leg-dot--unavail{background:var(--cream);border:1px solid var(--rule);}
  .ee-leg-dot--unavail::after{
    content:'';position:absolute;top:50%;left:50%;transform:translate(-50%,-30%);
    width:3px;height:3px;border-radius:50%;background:var(--rule);
  }
  .ee-leg-dot--sel{background:var(--gold);}
  /* Error banner */
  .ee-error{
    padding:10px 28px;font-size:11px;color:var(--ink-lt);
    letter-spacing:0.06em;background:var(--cream);border-top:1px solid var(--rule);
  }
  /* Selection bar */
  .ee-sel-bar{
    padding:16px 28px;background:var(--dark);
    display:flex;align-items:center;gap:16px;min-height:60px;
  }
  .ee-sel-inner{flex:1;}
  .ee-sel-eyebrow{
    font-size:9px;letter-spacing:0.16em;text-transform:uppercase;
    color:#6A6460;font-weight:400;margin-bottom:4px;
  }
  .ee-sel-date{
    font-family:var(--ff-body);font-size:17px;font-weight:300;
    color:var(--cream);font-style:italic;letter-spacing:0.01em;
  }
  .ee-sel-empty{font-size:12px;color:#6A6460;letter-spacing:0.04em;}
  .ee-book-btn{
    background:var(--gold);color:var(--dark);border:none;
    padding:9px 18px;border-radius:2px;
    font-family:var(--ff-ui);font-size:11px;font-weight:600;
    letter-spacing:0.12em;text-transform:uppercase;cursor:pointer;
    transition:background 0.12s;white-space:nowrap;flex-shrink:0;
    text-decoration:none;display:inline-block;
  }
  .ee-book-btn:hover{background:#C8A23A;}
`

// ─── Component ───────────────────────────────────────────────────────────────

export default function BookingCalendar({
  experienceSlug = '',
  experienceName = 'Select Your Date',
  bookingUrl = '/book',
  apiBase = '/api',
}) {
  const [viewYear, setViewYear] = useState(today.getFullYear())
  const [viewMonth, setViewMonth] = useState(today.getMonth())
  const [available, setAvailable] = useState(new Set())
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState(null)
  const [selected, setSelected] = useState(null) // { year, month, day }

  // ── Fetch availability for the current view month ──────────────────────────
  const fetchAvailability = useCallback(async (year, month) => {
    if (!experienceSlug) return
    setLoading(true)
    setError(null)
    try {
      const mm = String(month + 1).padStart(2, '0')
      const res = await fetch(
        `${apiBase}/availability/${experienceSlug}?year=${year}&month=${mm}`
      )
      if (!res.ok) throw new Error(`HTTP ${res.status}`)
      const data = await res.json()
      // data.available = ["2025-06-03", "2025-06-07", ...]
      const set = new Set(
        (data.available || []).map((iso) => {
          const [, , dd] = iso.split('-')
          return Number(dd)
        })
      )
      setAvailable(set)
    } catch (err) {
      console.warn('[BookingCalendar] availability fetch failed:', err.message)
      setError('Availability could not be loaded. Showing indicative dates.')
      // Fallback: mark all future weekdays as available
      setAvailable(fallbackAvailability(year, month))
    } finally {
      setLoading(false)
    }
  }, [experienceSlug, apiBase])

  useEffect(() => {
    fetchAvailability(viewYear, viewMonth)
  }, [viewYear, viewMonth, fetchAvailability])

  // ── Fallback availability (future weekdays only) ───────────────────────────
  function fallbackAvailability(year, month) {
    const set = new Set()
    const days = daysInMonth(year, month)
    for (let d = 1; d <= days; d++) {
      if (isPast(year, month, d)) continue
      const dow = new Date(year, month, d).getDay()
      if (dow !== 0 && dow !== 6) set.add(d)
    }
    return set
  }

  // ── Navigation ─────────────────────────────────────────────────────────────
  function prevMonth() {
    if (viewYear === today.getFullYear() && viewMonth === today.getMonth()) return
    setViewMonth((m) => {
      if (m === 0) { setViewYear((y) => y - 1); return 11 }
      return m - 1
    })
  }

  function nextMonth() {
    setViewMonth((m) => {
      if (m === 11) { setViewYear((y) => y + 1); return 0 }
      return m + 1
    })
  }

  const atMinMonth =
    viewYear === today.getFullYear() && viewMonth === today.getMonth()

  // ── Date selection ─────────────────────────────────────────────────────────
  function pickDate(day) {
    setSelected({ year: viewYear, month: viewMonth, day })
  }

  const selectedLabel = selected
    ? new Date(selected.year, selected.month, selected.day).toLocaleDateString(
        'en-IE',
        { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }
      )
    : null

  const selectedISO = selected
    ? toISO(selected.year, selected.month, selected.day)
    : null

  // ── Render helpers ─────────────────────────────────────────────────────────
  function renderDays() {
    const cells = []
    const offset = startOffset(viewYear, viewMonth)
    const total = daysInMonth(viewYear, viewMonth)

    // Empty leading cells
    for (let i = 0; i < offset; i++) {
      cells.push(<div key={`e-${i}`} className="ee-day" aria-hidden="true" />)
    }

    for (let d = 1; d <= total; d++) {
      const past = isPast(viewYear, viewMonth, d)
      const todayCell = isToday(viewYear, viewMonth, d)
      const isAvail = !past && available.has(d)
      const isSelected =
        selected &&
        selected.year === viewYear &&
        selected.month === viewMonth &&
        selected.day === d

      let cls = 'ee-day'
      if (loading) cls += ' ee-day--loading'
      else if (past) cls += ' ee-day--past'
      else if (!isAvail) cls += ' ee-day--unavail'
      else cls += ' ee-day--avail'
      if (todayCell && !loading) cls += ' ee-day--today'
      if (isSelected && !loading) cls += ' ee-day--selected'

      cells.push(
        <div
          key={d}
          className={cls}
          onClick={isAvail && !loading ? () => pickDate(d) : undefined}
          role={isAvail && !loading ? 'button' : undefined}
          aria-label={
            isAvail && !loading
              ? `${MONTHS[viewMonth]} ${d}, ${viewYear} — available`
              : undefined
          }
          aria-pressed={isSelected || undefined}
          tabIndex={isAvail && !loading ? 0 : undefined}
          onKeyDown={
            isAvail && !loading
              ? (e) => { if (e.key === 'Enter' || e.key === ' ') pickDate(d) }
              : undefined
          }
        >
          {loading ? '' : d}
        </div>
      )
    }
    return cells
  }

  // ── JSX ───────────────────────────────────────────────────────────────────
  return (
    <>
      {/* Inject scoped styles once */}
      <style dangerouslySetInnerHTML={{ __html: CSS }} />

      <div className="ee-cal-wrap" role="application" aria-label="Booking calendar">
        {/* Header */}
        <div className="ee-cal-head">
          <div className="ee-eyebrow">Book an Experience</div>
          <h2>{experienceName}</h2>
        </div>

        {/* Month navigation */}
        <div className="ee-nav-row">
          <button
            className="ee-nav-btn"
            onClick={prevMonth}
            disabled={atMinMonth}
            aria-label="Previous month"
          >
            ←
          </button>
          <div className="ee-month-label" aria-live="polite">
            {MONTHS[viewMonth]} {viewYear}
          </div>
          <button
            className="ee-nav-btn"
            onClick={nextMonth}
            aria-label="Next month"
          >
            →
          </button>
        </div>

        {/* Day names */}
        <div className="ee-day-names" aria-hidden="true">
          {['Mon','Tue','Wed','Thu','Fri','Sat','Sun'].map((n) => (
            <div key={n} className="ee-day-name">{n}</div>
          ))}
        </div>

        {/* Days grid */}
        <div className="ee-days-grid" role="grid" aria-label="Calendar dates">
          {renderDays()}
        </div>

        {/* Error banner */}
        {error && (
          <div className="ee-error" role="alert">{error}</div>
        )}

        {/* Legend */}
        <div className="ee-legend" aria-hidden="true">
          <div className="ee-leg">
            <div className="ee-leg-dot ee-leg-dot--avail" />
            Available
          </div>
          <div className="ee-leg">
            <div className="ee-leg-dot ee-leg-dot--unavail" />
            Unavailable
          </div>
          <div className="ee-leg">
            <div className="ee-leg-dot ee-leg-dot--sel" />
            Selected
          </div>
        </div>

        {/* Selection / booking bar */}
        <div className="ee-sel-bar" aria-live="polite" aria-atomic="true">
          <div className="ee-sel-inner">
            <div className="ee-sel-eyebrow">Selected date</div>
            {selectedLabel ? (
              <div className="ee-sel-date">{selectedLabel}</div>
            ) : (
              <div className="ee-sel-empty">No date chosen yet</div>
            )}
          </div>
          {selectedISO && (
            <a
              className="ee-book-btn"
              href={`${bookingUrl}?date=${selectedISO}`}
            >
              Book Now →
            </a>
          )}
        </div>
      </div>
    </>
  )
}
