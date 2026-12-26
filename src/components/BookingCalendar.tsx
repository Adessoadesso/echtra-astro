/**
 * BookingCalendar.tsx — Astro React island
 * @see https://docs.astro.build/en/guides/framework-components/
 */

import { useState, useEffect, useCallback, type ReactNode } from 'react'

/** Live month grid from Joomla `check-availability.php` (legacy Panoramic / OS Services). */
export interface JoomlaAvailabilityConfig {
  apiUrl: string
  serviceId: number
  /** OS Services employee eid — same as booking-admin-app; ties calendar to the guide’s time, not only this service row. */
  employeeId?: number
  participants?: number
}

/** Panoramic Ireland Astro booking API (`api.panoramicireland.com`). */
export interface PanoramicBookingConfig {
  apiBase: string
  tourId: string
  /** Query param for pre-selected date on the operator checkout page. Default `day` (new API). */
  dateParam?: 'day' | 'date'
}

export interface BookingCalendarProps {
  experienceSlug?: string
  experienceName?: string
  bookingUrl?: string
  apiBase?: string
  /** When set, fetches live days from the operator booking API (CORS must allow Echtra’s origin). */
  joomlaAvailability?: JoomlaAvailabilityConfig | null
  /** Panoramic Ireland booking API (Astro migration — preferred over Joomla when set). */
  panoramicBooking?: PanoramicBookingConfig | null
}

const MONTHS = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December',
]

const today = new Date()
today.setHours(0, 0, 0, 0)

function toISO(year: number, month: number, day: number) {
  const mm = String(month + 1).padStart(2, '0')
  const dd = String(day).padStart(2, '0')
  return `${year}-${mm}-${dd}`
}

function daysInMonth(year: number, month: number) {
  return new Date(year, month + 1, 0).getDate()
}

function startOffset(year: number, month: number) {
  const dow = new Date(year, month, 1).getDay()
  return dow === 0 ? 6 : dow - 1
}

function isToday(year: number, month: number, day: number) {
  return (
    today.getFullYear() === year &&
    today.getMonth() === month &&
    today.getDate() === day
  )
}

function isPast(year: number, month: number, day: number) {
  return new Date(year, month, day) < today
}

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
    min-width:0;
    overflow:hidden;
  }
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
  .ee-day-names{
    display:grid;grid-template-columns:repeat(7,1fr);
    padding:10px 20px 6px;background:var(--cream);
    border-bottom:1px solid var(--rule);
  }
  .ee-day-name{
    text-align:center;font-size:9px;font-weight:500;
    color:var(--ink-lt);letter-spacing:0.14em;text-transform:uppercase;padding:4px 0;
  }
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
  .ee-day--loading{
    background:linear-gradient(90deg,var(--rule) 25%,var(--cream) 50%,var(--rule) 75%);
    background-size:200% 100%;
    animation:ee-shimmer 1.2s infinite;
    border-radius:2px;
  }
  @keyframes ee-shimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}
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
  .ee-error{
    padding:10px 28px;font-size:11px;color:var(--ink-lt);
    letter-spacing:0.06em;background:var(--cream);border-top:1px solid var(--rule);
  }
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
  @media (max-width: 560px){
    .ee-cal-head{padding:18px 16px 14px;}
    .ee-nav-row{padding:12px 16px;}
    .ee-month-label{font-size:13px;}
    .ee-day-names{padding:10px 10px 6px;}
    .ee-days-grid{padding:10px 10px 14px;}
    .ee-legend{
      padding:10px 16px 12px;
      gap:10px 14px;
      flex-wrap:wrap;
      justify-content:center;
    }
    .ee-sel-bar{
      padding:14px 16px;
      flex-direction:column;
      align-items:stretch;
      gap:10px;
      min-height:0;
    }
    .ee-sel-inner{min-width:0;}
    .ee-sel-date{font-size:15px;}
    .ee-book-btn{
      width:100%;
      text-align:center;
      padding:10px 14px;
    }
  }
`

type Selected = { year: number; month: number; day: number }

type JoomlaDayRow = {
  date?: string
  available?: boolean
  times?: string[]
}

function parseJoomlaAvailabilityMonth(raw: unknown): string[] {
  if (!raw || typeof raw !== 'object' || Array.isArray(raw)) return []
  const o = raw as Record<string, unknown>
  if ('error' in o) return []
  const out: string[] = []
  for (const key of Object.keys(o)) {
    const row = o[key] as JoomlaDayRow
    if (row && typeof row === 'object' && row.available === true) {
      const iso = typeof row.date === 'string' ? row.date : key
      if (/^\d{4}-\d{2}-\d{2}$/.test(iso)) out.push(iso)
    }
  }
  return out
}

function parsePanoramicAvailabilityMonth(raw: unknown): string[] {
  if (!raw || typeof raw !== 'object' || Array.isArray(raw)) return []
  const o = raw as Record<string, unknown>
  if ('error' in o) return []
  const days = o.days
  if (!Array.isArray(days)) return []
  const out: string[] = []
  for (const row of days) {
    if (!row || typeof row !== 'object') continue
    const d = row as { day?: string; open?: boolean }
    if (d.open === true && typeof d.day === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(d.day)) {
      out.push(d.day)
    }
  }
  return out
}

export default function BookingCalendar({
  experienceSlug = '',
  experienceName = 'Select Your Date',
  bookingUrl = '/book',
  apiBase = '/api',
  joomlaAvailability = null,
  panoramicBooking = null,
}: BookingCalendarProps) {
  const [viewYear, setViewYear] = useState(today.getFullYear())
  const [viewMonth, setViewMonth] = useState(today.getMonth())
  const [available, setAvailable] = useState<Set<string>>(new Set())
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const [selected, setSelected] = useState<Selected | null>(null)

  function fallbackAvailability(year: number, month: number): Set<string> {
    const set = new Set<string>()
    const days = daysInMonth(year, month)
    for (let d = 1; d <= days; d++) {
      if (isPast(year, month, d)) continue
      const dow = new Date(year, month, d).getDay()
      if (dow !== 0 && dow !== 6) set.add(toISO(year, month, d))
    }
    return set
  }

  const fetchAvailability = useCallback(
    async (year: number, month: number) => {
      const usePanoramic = Boolean(panoramicBooking?.apiBase && panoramicBooking?.tourId)
      const useJoomla =
        !usePanoramic &&
        Boolean(joomlaAvailability?.apiUrl) &&
        (joomlaAvailability?.serviceId ?? 0) > 0
      if (!usePanoramic && !useJoomla && !experienceSlug) return

      setLoading(true)
      setError(null)
      try {
        if (usePanoramic && panoramicBooking) {
          const mm = String(month + 1).padStart(2, '0')
          const apiRoot = panoramicBooking.apiBase.replace(/\/$/, '')
          const u = new URL(`${apiRoot}/api/booking/calendar`)
          u.searchParams.set('tourId', panoramicBooking.tourId)
          u.searchParams.set('month', `${year}-${mm}`)
          const res = await fetch(u.toString())
          if (!res.ok) throw new Error(`HTTP ${res.status}`)
          const raw = await res.json()
          if (
            raw &&
            typeof raw === 'object' &&
            !Array.isArray(raw) &&
            'error' in raw
          ) {
            throw new Error(
              String((raw as { error?: string }).error ?? 'API error')
            )
          }
          const dates = parsePanoramicAvailabilityMonth(raw)
          setAvailable(new Set(dates))
          return
        }

        if (useJoomla && joomlaAvailability) {
          const mm = String(month + 1).padStart(2, '0')
          const last = daysInMonth(year, month)
          const startDate = `${year}-${mm}-01`
          const endDate = `${year}-${mm}-${String(last).padStart(2, '0')}`
          const u = new URL(joomlaAvailability.apiUrl)
          u.searchParams.set('service_id', String(joomlaAvailability.serviceId))
          u.searchParams.set('start_date', startDate)
          u.searchParams.set('end_date', endDate)
          u.searchParams.set(
            'participants',
            String(joomlaAvailability.participants ?? 1)
          )
          const eid = joomlaAvailability.employeeId
          if (eid != null && eid > 0) {
            u.searchParams.set('employee_id', String(eid))
          }
          const res = await fetch(u.toString())
          if (!res.ok) throw new Error(`HTTP ${res.status}`)
          const raw = await res.json()
          if (
            raw &&
            typeof raw === 'object' &&
            !Array.isArray(raw) &&
            'error' in raw
          ) {
            throw new Error(
              String((raw as { error?: string }).error ?? 'API error')
            )
          }
          const dates = parseJoomlaAvailabilityMonth(raw)
          setAvailable(new Set(dates))
          return
        }

        const mm = String(month + 1).padStart(2, '0')
        const res = await fetch(
          `${apiBase}/availability/${experienceSlug}?year=${year}&month=${mm}`
        )
        if (!res.ok) throw new Error(`HTTP ${res.status}`)
        const data = (await res.json()) as { available?: string[] }
        setAvailable(new Set(data.available || []))
      } catch (err) {
        const msg = err instanceof Error ? err.message : String(err)
        console.warn('[BookingCalendar] availability fetch failed:', msg)
        const useLiveApi =
          Boolean(panoramicBooking?.apiBase && panoramicBooking?.tourId) ||
          Boolean(joomlaAvailability?.apiUrl && (joomlaAvailability?.serviceId ?? 0) > 0)
        if (useLiveApi) {
          setError(
            'Live availability could not be loaded. Please refresh or book on the operator site.'
          )
          setAvailable(new Set())
        } else {
          setError('Availability could not be loaded. Showing indicative dates.')
          setAvailable(fallbackAvailability(year, month))
        }
      } finally {
        setLoading(false)
      }
    },
    [experienceSlug, apiBase, joomlaAvailability, panoramicBooking]
  )

  useEffect(() => {
    fetchAvailability(viewYear, viewMonth)
  }, [viewYear, viewMonth, fetchAvailability])

  function prevMonth() {
    if (viewYear === today.getFullYear() && viewMonth === today.getMonth()) return
    setViewMonth((m) => {
      if (m === 0) {
        setViewYear((y) => y - 1)
        return 11
      }
      return m - 1
    })
  }

  function nextMonth() {
    setViewMonth((m) => {
      if (m === 11) {
        setViewYear((y) => y + 1)
        return 0
      }
      return m + 1
    })
  }

  const atMinMonth =
    viewYear === today.getFullYear() && viewMonth === today.getMonth()

  function pickDate(day: number) {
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

  function renderDays() {
    const cells: ReactNode[] = []
    const offset = startOffset(viewYear, viewMonth)
    const total = daysInMonth(viewYear, viewMonth)

    for (let i = 0; i < offset; i++) {
      cells.push(<div key={`e-${i}`} className="ee-day" aria-hidden="true" />)
    }

    for (let d = 1; d <= total; d++) {
      const past = isPast(viewYear, viewMonth, d)
      const todayCell = isToday(viewYear, viewMonth, d)
      const iso = toISO(viewYear, viewMonth, d)
      const isAvail = !past && available.has(iso)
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
              ? (e) => {
                  if (e.key === 'Enter' || e.key === ' ') pickDate(d)
                }
              : undefined
          }
        >
          {loading ? '' : d}
        </div>
      )
    }
    return cells
  }

  const dateParam = panoramicBooking?.dateParam ?? (panoramicBooking ? 'day' : 'date')

  return (
    <>
      <style dangerouslySetInnerHTML={{ __html: CSS }} />

      <div className="ee-cal-wrap" role="application" aria-label="Booking calendar">
        <div className="ee-cal-head">
          <div className="ee-eyebrow">Book an Experience</div>
          <h2>{experienceName}</h2>
        </div>

        <div className="ee-nav-row">
          <button
            type="button"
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
            type="button"
            className="ee-nav-btn"
            onClick={nextMonth}
            aria-label="Next month"
          >
            →
          </button>
        </div>

        <div className="ee-day-names" aria-hidden="true">
          {['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].map((n) => (
            <div key={n} className="ee-day-name">
              {n}
            </div>
          ))}
        </div>

        <div className="ee-days-grid" role="grid" aria-label="Calendar dates">
          {renderDays()}
        </div>

        {error && (
          <div className="ee-error" role="alert">
            {error}
          </div>
        )}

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
              target="_blank"
              rel="noopener noreferrer"
              href={
                bookingUrl.includes('?')
                  ? `${bookingUrl}&${dateParam}=${selectedISO}`
                  : `${bookingUrl}?${dateParam}=${selectedISO}`
              }
            >
              Book Now →
            </a>
          )}
        </div>
      </div>
    </>
  )
}
