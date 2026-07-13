import type { ApiValidationError } from '~/types/api'

export function getApiOrigin(apiBase: string): string {
  try {
    const url = new URL(apiBase)
    return `${url.protocol}//${url.host}`
  } catch {
    return 'http://localhost:8080'
  }
}

export function readCsrfToken(): string | null {
  if (!import.meta.client) {
    return null
  }

  const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/)
  return match ? decodeURIComponent(match[1]) : null
}

export function formatApiError(error: unknown, fallback: string): string {
  const apiError = error as ApiValidationError & { data?: ApiValidationError; statusCode?: number }
  const payload = apiError.data ?? apiError

  if (payload.errors) {
    const firstField = Object.keys(payload.errors)[0]
    const firstMessage = firstField ? payload.errors[firstField]?.[0] : undefined
    if (firstMessage) {
      return firstMessage
    }
  }

  if (payload.message) {
    return payload.message
  }

  return fallback
}

export function getApiStatus(error: unknown): number | undefined {
  return (error as { statusCode?: number })?.statusCode
}
