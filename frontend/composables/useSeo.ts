import type { MaybeRefOrGetter } from 'vue'
import { computed, toValue } from 'vue'

export interface SeoOptions {
  title: string
  description?: string
  image?: string
  /** Path without locale prefix, e.g. /listings/my-ad */
  path?: string
  type?: 'website' | 'article'
  noindex?: boolean
}

const LOCALES = ['en', 'ar'] as const

export function useSeo(options: MaybeRefOrGetter<SeoOptions>) {
  const { t, locale } = useI18n()
  const config = useRuntimeConfig()
  const route = useRoute()

  const appUrl = (config.public.appUrl as string).replace(/\/$/, '')
  const resolved = computed(() => toValue(options))

  const pathWithoutLocale = computed(() => {
    const path = resolved.value.path
    if (path) return path.startsWith('/') ? path : `/${path}`
    const segments = route.path.split('/').filter(Boolean)
    if (segments[0] && LOCALES.includes(segments[0] as (typeof LOCALES)[number])) {
      return `/${segments.slice(1).join('/')}` || '/'
    }
    return route.path
  })

  const canonicalPath = computed(() => `/${locale.value}${pathWithoutLocale.value === '/' ? '' : pathWithoutLocale.value}`)
  const canonical = computed(() => `${appUrl}${canonicalPath.value}`)

  const hreflangLinks = computed(() =>
    LOCALES.map((code) => ({
      rel: 'alternate',
      hreflang: code === 'ar' ? 'ar-SA' : 'en-US',
      href: `${appUrl}/${code}${pathWithoutLocale.value === '/' ? '' : pathWithoutLocale.value}`,
    })),
  )

  const fullTitle = computed(() => {
    const siteName = t('app.name')
    const title = resolved.value.title
    if (!title) return siteName
    return title.includes(siteName) ? title : `${title} | ${siteName}`
  })

  useSeoMeta({
    title: () => fullTitle.value,
    description: () => resolved.value.description ?? t('app.tagline'),
    ogTitle: () => fullTitle.value,
    ogDescription: () => resolved.value.description ?? t('app.tagline'),
    ogImage: () => resolved.value.image,
    ogUrl: () => canonical.value,
    ogType: () => resolved.value.type ?? 'website',
    ogLocale: () => (locale.value === 'ar' ? 'ar_SA' : 'en_US'),
    twitterCard: 'summary_large_image',
    robots: () => (resolved.value.noindex ? 'noindex, nofollow' : 'index, follow'),
  })

  useHead({
    link: [
      { rel: 'canonical', href: () => canonical.value },
      ...hreflangLinks.value.map((link) => ({ ...link })),
      { rel: 'alternate', hreflang: 'x-default', href: () => `${appUrl}/en${pathWithoutLocale.value === '/' ? '' : pathWithoutLocale.value}` },
    ],
  })

  return {
    canonical,
    hreflangLinks,
    fullTitle,
  }
}

export function useAppLinks() {
  const config = useRuntimeConfig()
  const appBase = computed(() => {
    const api = config.public.apiBase as string
    try {
      const url = new URL(api)
      return `${url.protocol}//${url.host}`
    } catch {
      return 'http://localhost:8080'
    }
  })

  const loginUrl = computed(() => `${appBase.value}/app/login`)
  const postAdUrl = computed(() => `${appBase.value}/app/listings/create`)

  return { loginUrl, postAdUrl, appBase }
}
