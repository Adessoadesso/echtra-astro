// src/content.config.ts
// Astro v6 content collections — each collection requires a loader
// Moved from src/content/config.ts per the v6 migration guide

import { defineCollection, z } from 'astro:content'
import { glob } from 'astro/loaders'

/** YAML parses unquoted `2024-09-15` as a Date; editors often type ISO dates without quotes. */
const dateStringish = z
  .union([z.string(), z.date()])
  .transform((val) => (val instanceof Date ? val.toISOString().slice(0, 10) : val))

// ── Experience schema ──────────────────────────────
const experiences = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/experiences' }),
  schema: z.object({

    // Core
    title:          z.string().max(100),
    operatorName:   z.string(),
    operatorWebsite: z.string().url().optional(),

    // Operator admin
    operatorType:   z.enum(['editorial', 'signed-up']).default('editorial'),
    operatorStatus: z.enum(['active', 'inactive', 'pending']).default('active'),
    listingVisibility: z.enum(['public', 'preview']).default('public'),
    operatorContact: z.string().email().optional(), // private — never rendered

    // Experience details
    duration:       z.string().optional(),
    groupSize:      z.string().optional(),
    season:         z.string().optional(),
    meetingPoint:   z.string().optional(),
    languages:      z.string().default('English'),

    // Pricing
    priceFrom:      z.number().optional(),
    priceCurrency:  z.enum(['EUR', 'GBP', 'USD', 'NOK']).default('EUR'),
    priceDisplay:   z.string().optional(),
    priceExtra:     z.string().optional(),

    // Booking
    commercialModel: z.enum(['free-editorial', 'monthly-fee', 'commission']).default('free-editorial'),
    isBookable:      z.boolean().default(false),
    /** When true with isBookable, shows the live date picker. Prefer `bookingTourId` (Panoramic Astro API) over legacy Joomla fields. */
    bookingCalendarEnabled: z.boolean().default(false),
    /** Base URL for “Book Now” — `?day=` or `?date=` appended depending on operator API. */
    bookingCheckoutUrl: z.string().optional(),
    /** Operator’s dedicated booking page for this tour (e.g. under calendar: “book directly, any date”). */
    operatorTourBookingUrl: z.string().url().optional(),
    /**
     * Primary “Check availability and book” CTA target for experiences booked entirely on the
     * operator’s site. Rendered as an ordinary link to this exact URL (no referral parameters,
     * no calendar hosted on Echtra).
     */
    bookingCtaUrl: z.string().url().optional(),
    /**
     * Panoramic Ireland Astro booking API tour id (e.g. `giants-causeway-photo-tour`, `dublin-photo-tour`).
     * Uses `GET {bookingApiBase}/api/booking/calendar?tourId=…&month=YYYY-MM`.
     */
    bookingTourId: z.string().min(1).optional(),
    /** Panoramic booking API origin. Default: PUBLIC_PANORAMIC_BOOKING_API or https://api.panoramicireland.com */
    bookingApiBase: z.string().url().optional(),
    /**
     * Legacy OS Services `id` on Joomla — used with check-availability.php (deprecated; returns 410 on Panoramic).
     */
    bookingServiceId: z.number().int().positive().optional(),
    /** Employee eid on OS Services — pass to check-availability as employee_id (Darren’s calendar across services). */
    bookingEmployeeId: z.number().int().positive().optional(),
    /** Override availability endpoint (default: PUBLIC_PANORAMIC_AVAILABILITY_API or panoramicireland.com). */
    bookingAvailabilityApiUrl: z.string().url().optional(),
    externalBookingUrl: z.string().url().optional(),
    cancellationPolicy: z.string().default('Free cancellation up to 48 hours before'),

    // GTTD feed fields
    gttdId:     z.string().optional(),
    gttdActive: z.boolean().default(false),
    gttdPlaceIds: z.array(z.object({
      placeId:      z.string(),
      relationType: z.enum([
        'RELATION_TYPE_NEAR',
        'RELATION_TYPE_LOCATED_AT',
      ]).default('RELATION_TYPE_NEAR'),
      placeName: z.string().optional(),
    })).optional(),

    // Media
    heroImage:      z.string().optional(),
    editorialImage: z.string().optional(),
    imageRights:    z.boolean().default(false),
    imageSource:    z.string().optional(),

    // Editorial
    echtraPick:    z.boolean().default(false),
    verified:      z.boolean().default(false),
    editorialNote: z.string().optional(),
    pullQuote:     z.string().optional(),
    /** Optional hero line under deck — short caps labels, joined with middots in the template (CSV import: pipe-separated). */
    heroChips:     z.array(z.string()).optional(),
    whatsIncluded: z.array(z.string()).optional(),
    notIncluded:   z.array(z.string()).optional(),
    highlights:    z.array(z.object({
      title:       z.string(),
      description: z.string(),
    })).optional(),

    // Taxonomy
    locations:   z.array(z.string()).default([]),
    categories:  z.array(z.string()).default([]),

    // Internal tracking
    dateContacted:   dateStringish.optional(),
    contactResponse: z.enum(['pending', 'yes', 'no', 'no-reply']).default('pending'),
    internalNotes:   z.string().optional(),

    // Sort order
    sortOrder: z.number().default(99),
  }),
})

// ── Location schema ────────────────────────────────
const locations = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/locations' }),
  schema: z.object({
    name:             z.string(),
    /** Shown as "Experiences in …" on the location hub. Use when grammar needs an article, e.g. "the Causeway Coast". */
    experiencesInPhrase: z.string().optional(),
    subtitle:         z.string().optional(),
    parentLocation:   z.string().optional(),
    heroImage:        z.string().optional(),
    heroImageCaption: z.string().optional(),
    hasPersonalPhotography: z.boolean().default(false),
    sortOrder: z.number().default(99),
    season: z.string().optional(),
    seasons: z.object({
      spring: z.string().optional(),
      summer: z.string().optional(),
      autumn: z.string().optional(),
      winter: z.string().optional(),
    }).optional(),
    /** Optional compact image strip below stats (capped height in layout) — `public/` URLs, plain <img>. */
    guideImages: z.array(z.object({
      src: z.string(),
      caption: z.string().optional(),
    })).optional(),
    keyFacts: z.array(z.object({
      label: z.string(),
      value: z.string(),
    })).optional(),

    /**
     * Self-contained SVG map rendered from tracked Natural Earth geometry (no tiles, no map API).
     * `ireland` is the only dataset currently bundled — see src/data/geo/.
     */
    svgMap: z.enum(['ireland']).optional(),

    /**
     * Location map markers. Rendered by Leaflet (OpenStreetMap/CARTO tiles) by default, or by the
     * self-contained SVG map when `svgMap` is set (markers are then plain SVG links using `href`).
     */
    guideMap: z.object({
      centerLat: z.number(),
      centerLng: z.number(),
      zoom: z.number().optional(),
      legendLabel: z.string().optional(),
      markers: z.array(z.object({
        lat: z.number(),
        lng: z.number(),
        label: z.string(),
        description: z.string().optional(),
        /** SVG map only: internal link to an experience or location page. */
        href: z.string().optional(),
        /** SVG map only: which side of the dot the label sits on (default right). */
        labelSide: z.enum(['left', 'right', 'up', 'down']).optional(),
      })),
    }).optional(),

    /** Places to stay — outbound links only; no booking through Echtra unless you add it later. */
    stays: z.array(z.object({
      name: z.string(),
      url: z.string().url(),
      /** Verified decimal-degree coordinates (OpenStreetMap) — optional; stays without them have no map marker. */
      lat: z.number().optional(),
      lng: z.number().optional(),
      /** When set on any stay, the hub groups all stays by this label (accordion). Omit everywhere for a flat list. */
      region: z.string().optional(),
      area: z.string().optional(),
      note: z.string().optional(),
    })).optional(),
  }),
})

// ── Category schema ────────────────────────────────
const categories = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/categories' }),
  schema: z.object({
    title:       z.string(),
    description: z.string().optional(),
    icon:        z.string().optional(),
    sortOrder:   z.number().default(99),
  }),
})

// ── Blog schema ──────────────────────────────────────────────
const blog = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/blog' }),
  schema: z.object({
    title:       z.string(),
    deck:        z.string().optional(),
    author:      z.string().default('Betsy'),
    date:        dateStringish,
    category:    z.string(),
    tags:        z.array(z.string()).default([]),
    heroImage:       z.string().optional(),
    heroCaption:     z.string().optional(),
    heroFullWidth:   z.boolean().default(false),
    readTime:    z.number().optional(),
    relatedExperiences: z.array(z.string()).default([]),
    featured:    z.boolean().default(false),
  }),
})

export const collections = { experiences, locations, categories, blog }
