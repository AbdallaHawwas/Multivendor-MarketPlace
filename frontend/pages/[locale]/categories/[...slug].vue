<script setup lang="ts">
import type { Category, Listing } from '~/types/api'

const { t, locale } = useI18n()
const route = useRoute()
const router = useRouter()
const api = useApi()

const slugPath = computed(() => {
  const raw = route.params.slug
  return Array.isArray(raw) ? raw.join('/') : String(raw ?? '')
})

const page = computed(() => Number(route.query.page) || 1)

const { data, error } = await useAsyncData(
  `category-${locale.value}-${slugPath.value}-${page.value}`,
  async () => {
    const res = await api.categories.get(slugPath.value)
    return res
  },
)

if (error.value) {
  throw createError({ statusCode: 404, message: 'Category not found' })
}

const category = computed(() => data.value?.data as Category | undefined)
const listings = computed(() => (data.value?.listings?.data ?? []) as Listing[])
const meta = computed(() => data.value?.listings?.meta)

const categoryName = computed(() => {
  const cat = category.value
  if (!cat) return ''
  return locale.value === 'ar' && cat.name_ar ? cat.name_ar : cat.name
})

watchEffect(() => {
  if (categoryName.value) {
    useSeo({
      title: t('category.listingsIn', { name: categoryName.value }),
      path: `/categories/${slugPath.value}`,
    })
  }
})

function onPageChange(p: number) {
  router.push({ query: { ...route.query, page: String(p) } })
}
</script>

<template>
  <div class="mx-auto max-w-7xl px-4 py-8">
    <h1 class="section-title mb-2">
      {{ t('category.listingsIn', { name: categoryName }) }}
    </h1>
    <p
      v-if="meta"
      class="mb-8 text-sm text-surface-800/60"
    >
      {{ t('search.results', { count: meta.total }) }}
    </p>

    <div
      v-if="listings.length"
      class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
    >
      <ListingCard
        v-for="listing in listings"
        :key="listing.id"
        :listing="listing"
      />
    </div>
    <p v-else class="rounded-lg bg-surface-100 p-8 text-center text-surface-800/60">
      {{ t('search.noResults') }}
    </p>

    <Pagination
      v-if="meta && meta.last_page > 1"
      class="mt-8"
      :meta="meta"
      @change="onPageChange"
    />
  </div>
</template>
