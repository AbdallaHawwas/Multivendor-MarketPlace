export interface Category {
  id: number
  parent_id?: number | null
  slug: string
  name: string
  name_ar?: string
  icons?: string
  home_page?: boolean
  children?: Category[]
  listings_count?: number
}

export interface City {
  id: number
  slug: string
  name_en: string
  name_ar: string
}

export interface AuthUser {
  id: number
  name: string
  email?: string
  phone?: string
  avatar?: string | null
  avatar_url?: string | null
  role?: string
  type?: string
  phone_verified_at?: string | null
}

export interface Vendor {
  id: number
  slug: string
  name: string
  logo_url?: string
  verified?: boolean
  listings_count?: number
  rating?: number
}

export interface UserProfile {
  id: number
  name: string
  avatar_url?: string
  member_since?: string
  listings_count?: number
}

export interface ListingImage {
  id?: number
  url: string
  alt?: string
  is_primary?: boolean
}

export type ListingCondition = 'new' | 'used' | 'refurbished'

export interface Listing {
  id: number
  slug: string
  title: string
  description?: string
  price: number
  currency: string
  condition: ListingCondition
  city: string
  area?: string
  latitude?: number
  longitude?: number
  featured?: boolean
  created_at: string
  updated_at?: string
  images: ListingImage[]
  category?: Category
  vendor?: Vendor
  user?: UserProfile
  views_count?: number
}

export interface PaginationMeta {
  current_page: number
  last_page: number
  per_page: number
  total: number
  related?: boolean
}

export interface PaginatedResponse<T> {
  data: T[]
  meta: PaginationMeta
  links?: {
    first?: string
    last?: string
    prev?: string | null
    next?: string | null
  }
}

export interface ListingFilters {
  q?: string
  category?: string
  city?: string
  price_min?: number
  price_max?: number
  condition?: ListingCondition | ''
  page?: number
  per_page?: number
  featured?: boolean
  sort?: string
}

export interface SitemapEntry {
  loc: string
  lastmod?: string
  changefreq?: string
  priority?: number
}

export interface ApiValidationError {
  message?: string
  errors?: Record<string, string[]>
}
