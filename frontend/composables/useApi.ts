import type { AuthUser, ListingFilters, PaginatedResponse } from '~/types/api'
import { createMockApi } from '~/mocks/mock-api'
import { getApiOrigin, readCsrfToken } from '~/utils/api'

export function useApi() {
  const config = useRuntimeConfig()
  const useMock = config.public.useMockData as boolean

  if (useMock) {
    return createMockApi()
  }

  const siteBase = config.public.siteApiBase as string
  const writeBase = config.public.apiBase as string
  const apiOrigin = getApiOrigin(writeBase)
  const requestFetch = useRequestFetch()

  let csrfReady = false

  async function ensureCsrf(): Promise<void> {
    if (csrfReady) {
      return
    }

    await $fetch(`${apiOrigin}/sanctum/csrf-cookie`, {
      credentials: 'include',
    })

    csrfReady = true
  }

  async function fetchApi<T>(
    path: string,
    options?: Parameters<typeof $fetch>[1],
  ): Promise<T> {
    const method = (options?.method ?? 'GET').toString().toUpperCase()
    const isWrite = ['POST', 'PUT', 'PATCH', 'DELETE'].includes(method)
    const root = isWrite ? writeBase : siteBase
    const url = path.startsWith('http') ? path : `${root.replace(/\/$/, '')}${path.startsWith('/') ? path : `/${path}`}`

    if (isWrite) {
      await ensureCsrf()
    }

    const csrfToken = readCsrfToken()

    return requestFetch<T>(url, {
      ...options,
      credentials: 'include',
      headers: {
        Accept: 'application/json',
        ...(csrfToken ? { 'X-XSRF-TOKEN': csrfToken } : {}),
        ...(options?.headers as Record<string, string> | undefined),
      },
    })
  }

  function buildQuery(params: Record<string, string | number | boolean | undefined | null>): string {
    const search = new URLSearchParams()
    for (const [key, value] of Object.entries(params)) {
      if (value !== undefined && value !== null && value !== '') {
        search.set(key, String(value))
      }
    }
    const qs = search.toString()
    return qs ? `?${qs}` : ''
  }

  const auth = {
    login: (body: { email: string; password: string; remember?: boolean }) =>
      fetchApi<{ message: string; user: AuthUser }>('/auth/login', {
        method: 'POST',
        body,
      }),

    register: (body: {
      name: string
      email: string
      phone: string
      password: string
      password_confirmation: string
    }) =>
      fetchApi<{ message: string; user: AuthUser }>('/auth/register', {
        method: 'POST',
        body,
      }),

    me: () => fetchApi<{ user: AuthUser }>('/auth/me'),

    logout: () =>
      fetchApi<{ message: string }>('/auth/logout', {
        method: 'POST',
      }),
  }

  const listings = {
    list: (filters: ListingFilters = {}) =>
      fetchApi<PaginatedResponse<import('~/types/api').Listing>>(`/listings${buildQuery(filters as Record<string, string | number | boolean | undefined>)}`),
    featured: (limit = 8) =>
      fetchApi<PaginatedResponse<import('~/types/api').Listing>>(`/listings${buildQuery({ featured: true, per_page: limit })}`),
    get: (slug: string) =>
      fetchApi<{ data: import('~/types/api').Listing }>(`/listings/${slug}`),
    search: (filters: ListingFilters) =>
      fetchApi<PaginatedResponse<import('~/types/api').Listing>>(`/listings/search${buildQuery(filters as Record<string, string | number | boolean | undefined>)}`),
    create: (body: Record<string, unknown>) =>
      fetchApi<{ data: { slug: string } }>('/listings', {
        method: 'POST',
        body,
      }),
  }

  const categories = {
    tree: () => fetchApi<{ data: import('~/types/api').Category[] }>('/categories'),
    home: () => fetchApi<{ data: import('~/types/api').Category[] }>('/categories/home'),
    get: (slug: string) =>
      fetchApi<{ data: import('~/types/api').Category; listings: PaginatedResponse<import('~/types/api').Listing> }>(`/categories/${slug}`),
  }

  const locations = {
    cities: () => fetchApi<{ data: import('~/types/api').City[] }>('/locations/cities'),
  }

  const vendors = {
    get: (slug: string) =>
      fetchApi<{ data: import('~/types/api').Vendor; listings: PaginatedResponse<import('~/types/api').Listing> }>(`/vendors/${slug}`),
  }

  const users = {
    get: (id: string | number) =>
      fetchApi<{ data: import('~/types/api').UserProfile; listings: PaginatedResponse<import('~/types/api').Listing> }>(`/users/${id}`),
  }

  const sitemap = {
    listings: (page: number) =>
      fetchApi<{ data: { slug: string; updated_at?: string }[]; meta: import('~/types/api').PaginationMeta }>(`/sitemap/listings${buildQuery({ page })}`),
    categories: () =>
      fetchApi<{ data: { slug: string; updated_at?: string }[] }>('/sitemap/categories'),
  }

  return {
    base: siteBase,
    writeBase,
    apiOrigin,
    ensureCsrf,
    fetchApi,
    buildQuery,
    auth,
    listings,
    categories,
    locations,
    vendors,
    users,
    sitemap,
  }
}
