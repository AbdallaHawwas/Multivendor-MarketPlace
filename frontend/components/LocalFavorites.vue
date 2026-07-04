<script setup lang="ts">
import type { Listing } from '~/types/api'

const props = defineProps<{
  listings: Listing[]
}>()

const { t } = useI18n()
const { localePath } = useAppPath()

const cities = computed(() => {
  const map = new Map<string, number>()
  for (const listing of props.listings) {
    if (listing.city) {
      map.set(listing.city, (map.get(listing.city) ?? 0) + 1)
    }
  }
  return [...map.entries()]
    .sort((a, b) => b[1] - a[1])
    .slice(0, 4)
    .map(([name, count]) => ({ name, count }))
})
</script>

<template>
  <section v-if="cities.length" class="bg-sage-50 py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4">
      <h2 class="section-title mb-8">{{ t('home.localFavorites') }}</h2>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <NuxtLink
          v-for="city in cities"
          :key="city.name"
          :to="{ path: localePath('/search'), query: { city: city.name } }"
          class="card group overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md"
        >
          <div class="relative aspect-[16/10] bg-sage-200">
            <div class="absolute inset-0 flex items-center justify-center">
              <svg class="h-16 w-16 text-brand-500" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z" />
              </svg>
            </div>
            <div class="absolute bottom-3 start-3 rounded-lg bg-white/95 px-3 py-1.5 shadow-sm">
              <p class="text-sm font-semibold text-navy-800">{{ city.name }}</p>
              <p class="text-xs text-navy-500">{{ t('home.listingsCount', { count: city.count }) }}</p>
            </div>
          </div>
        </NuxtLink>
      </div>
    </div>
  </section>
</template>
