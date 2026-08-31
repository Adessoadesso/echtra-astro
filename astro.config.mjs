// astro.config.mjs
import { defineConfig } from 'astro/config'
import react from '@astrojs/react'
import sitemap from '@astrojs/sitemap'

export default defineConfig({
  output: 'static',
  site: 'https://echtraechtra.com',
  outDir: './dist',

  markdown: {
    remarkPlugins: [],
  },

  integrations: [
    react(),
    sitemap(),
  ],
})
