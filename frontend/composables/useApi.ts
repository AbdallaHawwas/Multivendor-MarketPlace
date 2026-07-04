import type { ListingFilters, PaginatedResponse } from '~/types/api'
import { createMockApi } from '~/mocks/mock-api'

export function useApi() {
  const config = useRuntimeConfig()
  const useMock = config.public.useMockData as boolean

  if (useMock) {
    return createMockApi()
  }

  const siteBase = config.public.siteApiBase as string
  const writeBase = config.public.apiBase as string
  const requestFetch = useRequestFetch()

  async function fetchApi<T>(
    path: string,
    options?: Parameters<typeof $fetch>[1],
  ): Promise<T> {
    const method = (options?.method ?? 'GET').toString().toUpperCase()
    const root = ['POST', 'PUT', 'PATCH', 'DELETE'].includes(method) ? writeBase : siteBase
    const url = path.startsWith('http') ? path : `${root.replace(/\/$/, '')}${path.startsWith('/') ? path : `/${path}`}`

    return requestFetch<T>(url, {
      ...options,
      headers: {
        Accept: 'application/json',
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

  const listings = {
    list: (filters: ListingFilters = {}) =>
      fetchApi<PaginatedResponse<import('~/types/api').Listing>>(`/listings${buildQuery(filters as Record<string, string | number | boolean | undefined>)}`),
    featured: (limit = 8) =>
      fetchApi<PaginatedResponse<import('~/types/api').Listing>>(`/listings${buildQuery({ featured: true, per_page: limit })}`),
    get: (slug: string) =>
      fetchApi<{ data: import('~/types/api').Listing }>(`/listings/${slug}`),
    search: (filters: ListingFilters) =>
      fetchApi<PaginatedResponse<import('~/types/api').Listing>>(`/listings/search${buildQuery(filters as Record<string, string | number | boolean | undefined>)}`),
  }

  const categories = {
    tree: () => fetchApi<{ data: import('~/types/api').Category[] }>('/categories'),
    get: (slug: string) =>
      fetchApi<{ data: import('~/types/api').Category; listings: PaginatedResponse<import('~/types/api').Listing> }>(`/categories/${slug}`),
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
    fetchApi,
    buildQuery,
    listings,
    categories,
    vendors,
    users,
    sitemap,
  }
}
