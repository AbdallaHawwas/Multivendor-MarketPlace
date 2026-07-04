import tailwindcss from '@tailwindcss/vite'

export default defineNuxtConfig({
  compatibilityDate: '2025-06-01',
  future: {
    compatibilityVersion: 4,
  },
  srcDir: '.',
  devtools: { enabled: true },
  ssr: true,

  modules: ['@nuxtjs/i18n', '@nuxt/image', 'nuxt-schema-org'],

  css: ['~/assets/css/main.css'],

  vite: {
    plugins: [tailwindcss()],
  },

  runtimeConfig: {
    public: {
      apiBase: process.env.NUXT_PUBLIC_API_BASE || 'http://localhost:8080/api/v1',
      siteApiBase: process.env.NUXT_PUBLIC_SITE_API_BASE || 'http://localhost:8080/api/site/v1',
      appUrl: process.env.NUXT_PUBLIC_APP_URL || 'http://localhost:3000',
      useMockData: process.env.NUXT_PUBLIC_USE_MOCK_DATA !== 'false',
    },
  },

  app: {
    head: {
      charset: 'utf-8',
      viewport: 'width=device-width, initial-scale=1',
      link: [{ rel: 'icon', type: 'image/svg+xml', href: '/favicon.svg' }],
    },
  },

  image: {
    quality: 80,
    format: ['webp'],
    provider: 'ipx',
    domains: ['images.unsplash.com'],
  },

  i18n: {
    strategy: 'no_prefix',
    defaultLocale: 'en',
    langDir: 'locales',
    locales: [
      {
        code: 'en',
        iso: 'en-US',
        name: 'English',
        file: 'en.json',
        dir: 'ltr',
      },
      {
        code: 'ar',
        iso: 'ar-SA',
        name: 'العربية',
        file: 'ar.json',
        dir: 'rtl',
      },
    ],
    detectBrowserLanguage: {
      useCookie: true,
      cookieKey: 'locale',
      redirectOn: 'root',
      fallbackLocale: 'en',
    },
    bundle: {
      optimizeTranslationDirective: false,
    },
  },

  nitro: {
    routeRules: {
      '/': { redirect: '/en' },
    },
  },
})
