import type {
  Category,
  Listing,
  ListingFilters,
  PaginatedResponse,
  PaginationMeta,
} from '~/types/api'
import {
  demoCategories,
  demoListings,
  demoUsers,
  demoVendors,
} from '~/mocks/demo-data'

function paginate<T>(items: T[], page = 1, perPage = 12, metaExtra: Partial<PaginationMeta> = {}): PaginatedResponse<T> {
  const total = items.length
  const last_page = Math.max(1, Math.ceil(total / perPage))
  const current_page = Math.min(Math.max(1, page), last_page)
  const start = (current_page - 1) * perPage

  return {
    data: items.slice(start, start + perPage),
    meta: { current_page, last_page, per_page: perPage, total, ...metaExtra },
  }
}

function extractKeywords(query: string): string[] {
  return [...new Set(
    query
      .toLowerCase()
      .split(/\s+/)
      .filter((word) => word.length >= 2),
  )]
}

function keywordScore(listing: Listing, keywords: string[]): number {
  const haystack = [
    listing.title,
    listing.description,
    listing.city,
    listing.category?.name,
    listing.category?.name_ar,
  ]
    .filter(Boolean)
    .join(' ')
    .toLowerCase()

  return keywords.reduce(
    (score, keyword) => score + (haystack.includes(keyword) ? 1 : 0),
    0,
  )
}

function filterListings(filters: ListingFilters = {}, options: { keywords?: string[] } = {}): Listing[] {
  let results = [...demoListings]

  if (filters.featured) {
    results = results.filter((l) => l.featured)
  }

  if (filters.category) {
    const slug = filters.category.split('/')[0]
    results = results.filter((l) => l.category?.slug === slug)
  }

  if (filters.city) {
    const city = filters.city.toLowerCase()
    results = results.filter((l) => l.city.toLowerCase().includes(city))
  }

  if (filters.q && !options.keywords) {
    const q = filters.q.toLowerCase()
    results = results.filter(
      (l) =>
        l.title.toLowerCase().includes(q)
        || l.description?.toLowerCase().includes(q)
        || l.city.toLowerCase().includes(q),
    )
  }

  if (options.keywords?.length) {
    results = results
      .map((listing) => ({ listing, score: keywordScore(listing, options.keywords!) }))
      .filter(({ score }) => score > 0)
      .sort((a, b) => b.score - a.score)
      .map(({ listing }) => listing)
  }

  if (filters.price_min != null) {
    results = results.filter((l) => l.price >= filters.price_min!)
  }

  if (filters.price_max != null) {
    results = results.filter((l) => l.price <= filters.price_max!)
  }

  if (filters.condition) {
    results = results.filter((l) => l.condition === filters.condition)
  }

  switch (filters.sort) {
    case 'priceAsc':
      results.sort((a, b) => a.price - b.price)
      break
    case 'priceDesc':
      results.sort((a, b) => b.price - a.price)
      break
    default:
      results.sort(
        (a, b) => new Date(b.created_at).getTime() - new Date(a.created_at).getTime(),
      )
  }

  return results
}

function findCategoryByPath(slugPath: string): Category | undefined {
  const parts = slugPath.split('/').filter(Boolean)
  if (!parts.length) return undefined

  const parent = demoCategories.find((c) => c.slug === parts[0])
  if (!parent) return undefined
  if (parts.length === 1) return parent

  const child = parent.children?.find((c) => c.slug === parts[1])
  return child ?? parent
}

export function createMockApi() {
  const listings = {
    list: (filters: ListingFilters = {}) => {
      const perPage = filters.per_page ?? 12
      const page = filters.page ?? 1
      return Promise.resolve(paginate(filterListings(filters), page, perPage))
    },

    featured: (limit = 8) => {
      const items = filterListings({ featured: true }).slice(0, limit)
      return Promise.resolve({
        data: items,
        meta: {
          current_page: 1,
          last_page: 1,
          per_page: limit,
          total: items.length,
        } satisfies PaginationMeta,
      })
    },

    get: (slug: string) => {
      const listing = demoListings.find((l) => l.slug === slug)
      if (!listing) {
        return Promise.reject(createError({ statusCode: 404, message: 'Listing not found' }))
      }
      return Promise.resolve({ data: listing })
    },

    search: (filters: ListingFilters) => {
      const perPage = filters.per_page ?? 12
      const page = filters.page ?? 1
      const exact = filterListings(filters)

      if (exact.length > 0 || !filters.q) {
        return Promise.resolve(paginate(exact, page, perPage))
      }

      const keywords = extractKeywords(filters.q)
      if (!keywords.length) {
        return Promise.resolve(paginate(exact, page, perPage))
      }

      const { q: _q, ...rest } = filters
      const related = filterListings(rest, { keywords })

      return Promise.resolve(
        paginate(related, page, perPage, { related: related.length > 0 }),
      )
    },

    create: () => Promise.resolve({ data: { slug: 'new-listing' } }),
  }

  const categories = {
    tree: () => Promise.resolve({ data: demoCategories }),

    home: () => Promise.resolve({
      data: demoCategories.filter((category) => category.home_page),
    }),

    get: (slugPath: string) => {
      const category = findCategoryByPath(slugPath)
      if (!category) {
        return Promise.reject(createError({ statusCode: 404, message: 'Category not found' }))
      }

      const parentSlug = slugPath.split('/')[0]
      const filtered = filterListings({ category: parentSlug })
      const page = 1
      const perPage = 12

      return Promise.resolve({
        data: category,
        listings: paginate(filtered, page, perPage),
      })
    },
  }

  const vendors = {
    get: (slug: string) => {
      const vendor = demoVendors.find((v) => v.slug === slug)
      if (!vendor) {
        return Promise.reject(createError({ statusCode: 404, message: 'Vendor not found' }))
      }

      const filtered = demoListings.filter((l) => l.vendor?.slug === slug)
      return Promise.resolve({
        data: vendor,
        listings: paginate(filtered),
      })
    },
  }

  const users = {
    get: (id: string | number) => {
      const user = demoUsers.find((u) => String(u.id) === String(id))
      if (!user) {
        return Promise.reject(createError({ statusCode: 404, message: 'User not found' }))
      }

      const filtered = demoListings.filter((l) => l.user?.id === user.id)
      return Promise.resolve({
        data: user,
        listings: paginate(filtered),
      })
    },
  }

  const locations = {
    cities: () =>
      Promise.resolve({
        data: [
          { id: 1, slug: 'riyadh', name_en: 'Riyadh', name_ar: 'الرياض' },
          { id: 2, slug: 'jeddah', name_en: 'Jeddah', name_ar: 'جدة' },
          { id: 3, slug: 'dammam', name_en: 'Dammam', name_ar: 'الدمام' },
          { id: 4, slug: 'khobar', name_en: 'Khobar', name_ar: 'الخبر' },
          { id: 5, slug: 'abha', name_en: 'Abha', name_ar: 'أبها' },
        ],
      }),
  }

  const auth = {
    login: () =>
      Promise.resolve({
        message: 'Authenticated successfully.',
        user: { id: 1, name: 'Demo User', email: 'demo@example.com', role: 'user' },
      }),
    register: () =>
      Promise.resolve({
        message: 'Account created successfully.',
        user: { id: 1, name: 'Demo User', email: 'demo@example.com', role: 'user' },
      }),
    me: () => Promise.reject(createError({ statusCode: 401 })),
    logout: () => Promise.resolve({ message: 'Logged out successfully.' }),
  }

  const sitemap = {
    listings: (page: number) =>
      Promise.resolve(
        paginate(
          demoListings.map((l) => ({ slug: l.slug, updated_at: l.updated_at ?? l.created_at })),
          page,
          100,
        ),
      ),

    categories: () =>
      Promise.resolve({
        data: demoCategories.map((c) => ({ slug: c.slug, updated_at: '2026-06-01' })),
      }),
  }

  return {
    base: '/mock',
    writeBase: '/mock',
    apiOrigin: '/mock',
    ensureCsrf: () => Promise.resolve(),
    fetchApi: <T>() => Promise.reject(new Error('fetchApi not available in mock mode')) as Promise<T>,
    buildQuery: () => '',
    auth,
    listings,
    categories,
    locations,
    vendors,
    users,
    sitemap,
  }
}

export type MockApi = ReturnType<typeof createMockApi>

export function getDemoData() {
  return {
    categories: demoCategories,
    listings: demoListings,
    vendors: demoVendors,
    users: demoUsers,
  }
}
