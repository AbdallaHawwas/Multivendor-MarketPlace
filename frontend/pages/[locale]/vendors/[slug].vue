<script setup lang="ts">
import type { Listing, Vendor } from '~/types/api'

const { t, locale } = useI18n()
const route = useRoute()
const router = useRouter()
const api = useApi()

const slug = computed(() => route.params.slug as string)
const page = computed(() => Number(route.query.page) || 1)

const { data, error, status } = useAsyncData(
  `vendor-${locale.value}-${slug.value}-${page.value}`,
  () => api.vendors.get(slug.value),
)

const vendor = computed(() => data.value?.data as Vendor | undefined)
const listings = computed(() => data.value?.listings?.data ?? [])
const meta = computed(() => data.value?.listings?.meta)

useSeo(computed(() => ({
  title: vendor.value?.name ?? t('app.name'),
  description: vendor.value
    ? t('vendor.listings', { count: vendor.value.listings_count ?? 0 })
    : undefined,
  image: vendor.value?.logo_url,
  path: vendor.value ? `/vendors/${vendor.value.slug}` : `/vendors/${slug.value}`,
})))

await until(status).not.toBe('pending')

if (error.value) {
  throw createError({ statusCode: 404, message: 'Vendor not found' })
}

function onPageChange(p: number) {
  router.push({ query: { ...route.query, page: String(p) } })
}
</script>

<template>
  <div v-if="vendor" class="mx-auto max-w-7xl px-4 py-8">
    <div class="card mb-8 flex flex-wrap items-center gap-6 p-6">
      <NuxtImg
        v-if="vendor.logo_url"
        :src="vendor.logo_url"
        :alt="vendor.name"
        class="h-20 w-20 rounded-xl object-cover"
        width="80"
        height="80"
      />
      <div
        v-else
        class="flex h-20 w-20 items-center justify-center rounded-xl bg-brand-100 text-2xl font-bold text-brand-700"
      >
        {{ vendor.name.charAt(0) }}
      </div>
      <div>
        <h1 class="text-2xl font-bold text-surface-900">{{ vendor.name }}</h1>
        <p class="mt-1 text-sm text-surface-800/60">
          {{ t('vendor.listings', { count: vendor.listings_count ?? listings.length }) }}
        </p>
        <span
          v-if="vendor.verified"
          class="mt-2 inline-flex items-center gap-1 text-sm font-medium text-emerald-700"
        >
          ✓ {{ t('vendor.verified') }}
        </span>
      </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <ListingCard
        v-for="listing in listings"
        :key="listing.id"
        :listing="listing"
      />
    </div>

    <Pagination
      v-if="meta && meta.last_page > 1"
      class="mt-8"
      :meta="meta"
      @change="onPageChange"
    />
  </div>
</template>
