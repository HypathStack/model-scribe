import { defineConfig } from 'vitepress'

const repo = 'https://github.com/HypathStack/model-scribe'

export default defineConfig({
  title: 'ModelScribe',
  description: 'Driver-based Eloquent audit logs for Laravel',
  lang: 'en-US',
  base: '/model-scribe/',
  lastUpdated: true,
  head: [
    ['link', { rel: 'icon', href: '/model-scribe/favicon.ico', sizes: 'any' }],
    ['link', { rel: 'apple-touch-icon', href: '/model-scribe/apple-touch-icon.png' }],
  ],
  themeConfig: {
    logo: { src: '/logo.png', alt: 'ModelScribe logo' },
    search: { provider: 'local' },
    nav: [
      { text: 'Guide', link: '/guide/installation' },
      { text: 'Reference', link: '/reference/api' },
      { text: 'Changelog', link: `${repo}/blob/main/CHANGELOG.md` },
    ],
    sidebar: [
      {
        text: 'Getting started',
        items: [
          { text: 'Installation', link: '/guide/installation' },
          { text: 'Auditing models', link: '/guide/auditing-models' },
          { text: 'Manual logging', link: '/guide/manual-logging' },
          { text: 'Querying logs', link: '/guide/querying' },
        ],
      },
      {
        text: 'Storage',
        items: [
          { text: 'Drivers', link: '/guide/drivers' },
          { text: 'Multi-table routing', link: '/guide/routing' },
          { text: 'Retention and pruning', link: '/guide/pruning' },
        ],
      },
      {
        text: 'Reference',
        items: [
          { text: 'API', link: '/reference/api' },
          { text: 'Configuration', link: '/reference/configuration' },
          { text: 'Known limitations', link: '/reference/limitations' },
        ],
      },
    ],
    socialLinks: [{ icon: 'github', link: repo }],
    editLink: { pattern: `${repo}/edit/main/docs/:path` },
    footer: { message: 'Released under the MIT License.' },
  },
})
