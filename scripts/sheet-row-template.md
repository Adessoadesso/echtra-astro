# Intake Sheet Template (Experience Import)

Use this as your quick reference when building or updating a Google Sheet / Form feeding the intake importer.

## Header Row (copy/paste)

```text
title,operatorName,slug,operatorStatus,listingVisibility,locations,categories,operatorWebsite,operatorContact,operatorType,dateContacted,contactResponse,internalNotes,duration,groupSize,season,meetingPoint,languages,priceFrom,priceCurrency,priceDisplay,priceExtra,commercialModel,isBookable,bookingCalendarEnabled,externalBookingUrl,bookingCheckoutUrl,operatorTourBookingUrl,cancellationPolicy,heroImage,editorialImage,imageRights,imageSource,editorialNote,pullQuote,body,highlights,whatsIncluded,notIncluded,heroChips,gttdId,gttdActive,gttdPlaceIds,echtraPick,verified,sortOrder
```

## Global Rules

- Multi-value fields use `|` (pipe) separator.
- `highlights` uses one line per item: `Title :: Description`.
- `gttdPlaceIds` uses one line per item: `PLACE_ID :: RELATION_TYPE_NEAR :: Place Name`.
- Booleans use `true` / `false`.
- Dates use `YYYY-MM-DD`.
- Slugs use lowercase + dashes (`-`).

## Field Notes

- `title`: Public experience title.
- `operatorName`: Experience provider name.
- `slug`: URL slug (recommended to set explicitly).
- `operatorStatus`: `active` | `pending` | `inactive`.
- `listingVisibility`: `public` | `preview`.
- `locations`: Slugs, separated by `|`.
- `categories`: Slugs, separated by `|`.
- `operatorWebsite`: Full URL (`https://...`).
- `operatorContact`: Internal email/contact.
- `operatorType`: `editorial` | `signed-up`.
- `dateContacted`: Internal contact date.
- `contactResponse`: `pending` | `yes` | `no` | `no-reply`.
- `internalNotes`: Internal-only notes.
- `duration`: Example `4 hours`.
- `groupSize`: Example `Up to 8 guests`.
- `season`: Example `May - October`.
- `meetingPoint`: Meeting/pickup text.
- `languages`: Example `English` or `English | Italian`.
- `priceFrom`: Numeric only (no symbol).
- `priceCurrency`: `EUR` | `GBP` | `USD` | `NOK`.
- `priceDisplay`: Human-readable pricing text.
- `priceExtra`: Secondary price note.
- `commercialModel`: `free-editorial` | `monthly-fee` | `commission`.
- `isBookable`: `true` or `false`.
- `bookingCalendarEnabled`: `true` or `false`.
- `externalBookingUrl`: Booking page URL.
- `bookingCheckoutUrl`: Direct checkout URL.
- `operatorTourBookingUrl`: Tour-specific booking URL.
- `cancellationPolicy`: Plain text policy.
- `heroImage`: Site path (example `/images/experiences/example.jpg`).
- `editorialImage`: Optional alternate image path.
- `imageRights`: `true` or `false`.
- `imageSource`: Credit/source text.
- `editorialNote`: Internal/editorial guidance.
- `pullQuote`: Optional quote snippet.
- `body`: Main markdown body text.
- `highlights`: Multi-line `Title :: Description`.
- `whatsIncluded`: Items separated by `|`.
- `notIncluded`: Items separated by `|`.
- `heroChips`: Labels separated by `|`.
- `gttdId`: Feed mapping id.
- `gttdActive`: `true` or `false`.
- `gttdPlaceIds`: Multi-line `PLACE_ID :: RELATION_TYPE_NEAR :: Place Name` (or `RELATION_TYPE_LOCATED_AT`).
- `echtraPick`: `true` or `false`.
- `verified`: `true` or `false`.
- `sortOrder`: Numeric sort priority (lower appears first).

## Example Cell Values

- `locations`: `ireland | causeway-coast`
- `highlights`:
  - `Puffins on the clifftop :: Quiet observation near burrows`
  - `Small groups :: Better pacing and less crowding`
- `gttdPlaceIds`:
  - `ChIJ123abc :: RELATION_TYPE_NEAR :: Giant's Causeway`
