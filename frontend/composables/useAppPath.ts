const LOCALES = ['en', 'ar'] as const

export function useAppPath() {
  const { locale } = useI18n()

  function localePath(path: string): string {
    const normalized = path.startsWith('/') ? path : `/${path}`
    if (LOCALES.some((l) => normalized.startsWith(`/${l}/`) || normalized === `/${l}`)) {
      return normalized
    }
    return `/${locale.value}${normalized === '/' ? '' : normalized}`
  }

  return { localePath }
}
