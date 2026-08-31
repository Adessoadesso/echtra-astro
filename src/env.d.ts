/// <reference path="../.astro/types.d.ts" />
/// <reference types="@astrojs/react/client" />

interface ImportMetaEnv {
  /** Panoramic Ireland Astro booking API origin (calendar + reserve). */
  readonly PUBLIC_PANORAMIC_BOOKING_API?: string
  /** Legacy Joomla check-availability.php URL (deprecated on Panoramic). */
  readonly PUBLIC_PANORAMIC_AVAILABILITY_API?: string
}

interface ImportMeta {
  readonly env: ImportMetaEnv
}