<script setup lang="ts">
const { t, locale } = useI18n()
const { localePath } = useAppPath()
const api = useApi()

useSeo({
  title: t('app.name'),
  description: t('app.tagline'),
  path: '/',
})

const { data: homeData, pending, error, refresh } = await useAsyncData(
  `home-${locale.value}`,
  async () => {
    const [featured, recent, trending, categories] = await Promise.all([
      api.listings.featured(8),
      api.listings.list({ per_page: 12, sort: 'newest' }),
      api.listings.list({ per_page: 8, sort: 'newest' }),
      api.categories.tree(),
    ])
    return {
      featured: featured.data,
      recent: recent.data,
      trending: trending.data,
      categories: categories.data,
    }
  },
  { watch: [locale] },
)
</script>

<template>
  <div>
    <HomepageHomeHero />

    <HomepageCategoriesSection
      v-if="homeData?.categories?.length"
      :categories="homeData.categories"
    />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:py-16">
      <div class="mb-8 flex items-center justify-between">
        <h2 class="section-title">{{ t('home.discoverFinds') }}</h2>
        <NuxtLink :to="localePath('/search')" class="text-sm font-medium text-brand-500 hover:text-brand-600 hover:underline">
          {{ t('nav.viewAll') }}
        </NuxtLink>
      </div>

      <div v-if="pending" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div v-for="n in 4" :key="n" class="card h-80 animate-pulse bg-surface-100" />
      </div>
      <div v-else-if="error" class="rounded-lg bg-red-50 p-4 text-sm text-red-700">
        {{ t('common.error') }}
        <button type="button" class="ms-2 font-semibold underline" @click="() => refresh()">{{ t('common.retry') }}</button>
      </div>
      <div
        v-else-if="homeData?.featured?.length"
        class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4"
      >
        <ListingCard
          v-for="listing in homeData.featured"
          :key="listing.id"
          :listing="listing"
          variant="marketplace"
        />
      </div>
      <p v-else class="text-sm text-surface-800/60">{{ t('search.noResults') }}</p>
    </section>

    <LocalFavorites
      v-if="homeData?.recent?.length"
      :listings="homeData.recent"
    />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:py-16">
      <div class="mb-8 flex items-center justify-between">
        <h2 class="section-title">{{ t('home.trendingToday') }}</h2>
        <NuxtLink :to="localePath('/search')" class="text-sm font-medium text-brand-500 hover:text-brand-600 hover:underline">
          {{ t('nav.viewAll') }}
        </NuxtLink>
      </div>
      <div
        v-if="homeData?.trending?.length"
        class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4"
      >
        <ListingCard
          v-for="listing in homeData.trending"
          :key="listing.id"
          :listing="listing"
          variant="marketplace"
        />
      </div>
    </section>

    <CommunityBanner />
  </div>
</template>
