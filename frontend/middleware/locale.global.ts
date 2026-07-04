const VALID_LOCALES = ['en', 'ar'] as const

export default defineNuxtRouteMiddleware((to) => {
  const localeParam = to.params.locale as string | undefined

  if (!localeParam) return

  if (!VALID_LOCALES.includes(localeParam as (typeof VALID_LOCALES)[number])) {
    return navigateTo(`/en${to.fullPath.replace(/^\/[^/]+/, '') || ''}`, { redirectCode: 302 })
  }

  const { $i18n } = useNuxtApp()
  if ($i18n.locale.value !== localeParam) {
    $i18n.locale.value = localeParam
  }
})
