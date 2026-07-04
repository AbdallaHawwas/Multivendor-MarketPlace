<script setup lang="ts">
import type { Category, Listing, ListingFilters } from '~/types/api'

const { t, locale } = useI18n()
const route = useRoute()
const router = useRouter()
const api = useApi()

const filters = reactive<ListingFilters>({
  q: (route.query.q as string) || '',
  category: (route.query.category as string) || '',
  city: (route.query.city as string) || '',
  price_min: route.query.price_min ? Number(route.query.price_min) : undefined,
  price_max: route.query.price_max ? Number(route.query.price_max) : undefined,
  condition: (route.query.condition as ListingFilters['condition']) || '',
  sort: (route.query.sort as string) || 'newest',
  page: route.query.page ? Number(route.query.page) : 1,
})

useSeo({
  title: t('search.title'),
  description: filters.q ? `${t('search.title')}: ${filters.q}` : t('app.tagline'),
  path: '/search',
})

const { data: categories } = await useAsyncData(
  `search-cats-${locale.value}`,
  () => api.categories.tree().then((r) => r.data),
)

const searchKey = computed(() => `search-${locale.value}-${JSON.stringify(route.query)}`)

const { data: results, pending, refresh } = await useAsyncData(
  searchKey,
  () => api.listings.search(filters),
  { watch: [() => route.query, locale] },
)

function applyFilters() {
  const query: Record<string, string> = {}
  if (filters.q) query.q = filters.q
  if (filters.category) query.category = filters.category
  if (filters.city) query.city = filters.city
  if (filters.price_min != null) query.price_min = String(filters.price_min)
  if (filters.price_max != null) query.price_max = String(filters.price_max)
  if (filters.condition) query.condition = filters.condition
  if (filters.sort) query.sort = filters.sort
  router.push({ query })
}

function onPageChange(page: number) {
  filters.page = page
  router.push({ query: { ...route.query, page: String(page) } })
}

watch(
  () => route.query,
  (q) => {
    filters.q = (q.q as string) || ''
    filters.category = (q.category as string) || ''
    filters.city = (q.city as string) || ''
    filters.price_min = q.price_min ? Number(q.price_min) : undefined
    filters.price_max = q.price_max ? Number(q.price_max) : undefined
    filters.condition = (q.condition as ListingFilters['condition']) || ''
    filters.sort = (q.sort as string) || 'newest'
    filters.page = q.page ? Number(q.page) : 1
    refresh()
  },
)
</script>

<template>
  <div class="mx-auto max-w-7xl px-4 py-8">
    <h1 class="section-title mb-6">{{ t('search.title') }}</h1>

    <div class="mb-6">
      <SearchBar :initial-query="filters.q" />
    </div>

    <div class="grid gap-8 lg:grid-cols-[280px_1fr]">
      <FilterPanel
        v-model="filters"
        :categories="categories"
        @apply="applyFilters"
      />

      <div>
        <p
          v-if="results?.meta?.related && filters.q"
          class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900"
        >
          {{ t('search.relatedResults', { query: filters.q }) }}
        </p>

        <p v-if="results?.meta" class="mb-4 text-sm text-surface-800/70">
          {{ t('search.results', { count: results.meta.total }) }}
        </p>

        <div v-if="pending" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
          <div v-for="n in 6" :key="n" class="card h-72 animate-pulse bg-surface-100" />
        </div>

        <div
          v-else-if="results?.data?.length"
          class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3"
        >
          <ListingCard
            v-for="listing in results.data"
            :key="listing.id"
            :listing="listing"
          />
        </div>

        <p v-else class="rounded-lg bg-surface-100 p-8 text-center text-surface-800/60">
          {{ t('search.noResults') }}
        </p>

        <Pagination
          v-if="results?.meta && results.meta.last_page > 1"
          class="mt-8"
          :meta="results.meta"
          @change="onPageChange"
        />
      </div>
    </div>
  </div>
</template>
