<script setup lang="ts">
import type { Listing } from '~/types/api'

const props = withDefaults(
  defineProps<{
    listing: Listing
    variant?: 'default' | 'marketplace'
  }>(),
  { variant: 'default' },
)

const { t, locale } = useI18n()
const { localePath } = useAppPath()

const liked = ref(false)

const primaryImage = computed(() =>
  props.listing.images?.find((i) => i.is_primary) ?? props.listing.images?.[0],
)

const categoryName = computed(() => {
  const cat = props.listing.category
  if (!cat) return ''
  return locale.value === 'ar' && cat.name_ar ? cat.name_ar : cat.name
})

const formattedPrice = computed(() => {
  if (!props.listing.price) return t('common.free')
  return new Intl.NumberFormat(locale.value === 'ar' ? 'ar-SA' : 'en-US', {
    style: 'currency',
    currency: props.listing.currency || 'SAR',
    maximumFractionDigits: 0,
  }).format(props.listing.price)
})

const conditionLabel = computed(() =>
  t(`listing.condition.${props.listing.condition}`),
)

const sellerName = computed(() =>
  props.listing.vendor?.name ?? props.listing.user?.name ?? '',
)

const rating = computed(() => props.listing.vendor?.rating ?? 4.5)

const reviewCount = computed(() =>
  props.listing.views_count ? Math.max(1, Math.floor(props.listing.views_count / 10)) : 12,
)

const isTrusted = computed(() => props.listing.vendor?.verified ?? props.listing.featured)

function toggleLike(event: Event) {
  event.preventDefault()
  event.stopPropagation()
  liked.value = !liked.value
}
</script>

<template>
  <!-- Marketplace card (homepage design) -->
  <article
    v-if="variant === 'marketplace'"
    class="card flex flex-col overflow-hidden"
  >
    <div class="relative aspect-square overflow-hidden bg-surface-100">
      <NuxtLink :to="localePath(`/listings/${listing.slug}`)">
        <NuxtImg
          v-if="primaryImage"
          :src="primaryImage.url"
          :alt="primaryImage.alt || listing.title"
          class="h-full w-full object-cover transition duration-300 hover:scale-105"
          loading="lazy"
          sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 25vw"
        />
        <div
          v-else
          class="flex h-full items-center justify-center text-surface-200"
        >
          <svg class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
      </NuxtLink>

      <span
        v-if="isTrusted"
        class="absolute start-2 top-2 rounded bg-navy-700 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-white"
      >
        {{ t('home.trustedSeller') }}
      </span>

      <button
        type="button"
        class="absolute end-2 top-2 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 shadow-sm transition hover:bg-white"
        :aria-label="t('home.like')"
        @click="toggleLike"
      >
        <svg
          class="h-4 w-4 transition"
          :class="liked ? 'fill-brand-500 text-brand-500' : 'fill-none text-brand-500'"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
        </svg>
      </button>
    </div>

    <div class="flex flex-1 flex-col p-4">
      <NuxtLink
        :to="localePath(`/listings/${listing.slug}`)"
        class="line-clamp-2 text-sm font-semibold text-navy-800 hover:text-brand-600"
      >
        {{ listing.title }}
      </NuxtLink>

      <div class="mt-1.5 flex items-center gap-1 text-xs text-navy-500">
        <span class="flex text-brand-500">
          <svg v-for="n in 5" :key="n" class="h-3.5 w-3.5" :class="n <= Math.round(rating) ? 'fill-current' : 'fill-surface-200 text-surface-200'" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
          </svg>
        </span>
        <span>({{ reviewCount }})</span>
      </div>

      <p v-if="sellerName" class="mt-1 text-xs text-navy-500">
        {{ t('home.soldBy', { name: sellerName }) }}
      </p>

      <p class="mt-2 text-lg font-bold text-navy-800">{{ formattedPrice }}</p>

      <div class="mt-auto flex gap-2 pt-4">
        <button
          type="button"
          class="flex flex-1 items-center justify-center gap-1 rounded-lg border border-brand-300 py-2 text-xs font-semibold text-brand-600 transition hover:bg-brand-50"
          :class="liked ? 'bg-brand-50 border-brand-500' : ''"
          @click="toggleLike"
        >
          <svg
            class="h-3.5 w-3.5"
            :class="liked ? 'fill-brand-500 text-brand-500' : 'fill-none text-brand-500'"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
          </svg>
          {{ t('home.like') }}
        </button>
        <NuxtLink
          :to="localePath(`/listings/${listing.slug}`)"
          class="btn-accent flex-[2] py-2 text-xs"
        >
          {{ t('home.viewDetails') }}
        </NuxtLink>
      </div>
    </div>
  </article>

  <!-- Default card (search & category pages) -->
  <NuxtLink
    v-else
    :to="localePath(`/listings/${listing.slug}`)"
    class="card group flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md"
  >
    <div class="relative aspect-[4/3] overflow-hidden bg-surface-100">
      <NuxtImg
        v-if="primaryImage"
        :src="primaryImage.url"
        :alt="primaryImage.alt || listing.title"
        class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
        loading="lazy"
        sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 25vw"
      />
      <div
        v-else
        class="flex h-full items-center justify-center text-surface-200"
      >
        <svg class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
      </div>
      <span
        v-if="listing.featured"
        class="absolute start-2 top-2 rounded bg-brand-500 px-2 py-0.5 text-xs font-semibold text-white"
      >
        ★
      </span>
    </div>

    <div class="flex flex-1 flex-col p-4">
      <p class="line-clamp-2 text-sm font-semibold text-surface-900 group-hover:text-brand-600">
        {{ listing.title }}
      </p>
      <p class="mt-1 text-lg font-bold text-brand-600">{{ formattedPrice }}</p>
      <div class="mt-auto flex flex-wrap items-center gap-2 pt-3 text-xs text-surface-800/60">
        <span v-if="categoryName">{{ categoryName }}</span>
        <span v-if="listing.city">· {{ listing.city }}</span>
        <span class="rounded-full bg-surface-100 px-2 py-0.5">{{ conditionLabel }}</span>
      </div>
      <VendorBadge
        v-if="listing.vendor"
        :vendor="listing.vendor"
        class="mt-2"
        compact
      />
    </div>
  </NuxtLink>
</template>
