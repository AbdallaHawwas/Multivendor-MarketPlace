<script setup lang="ts">
import type { Listing } from '~/types/api'

const { t, locale } = useI18n()
const route = useRoute()
const api = useApi()
const { localePath } = useAppPath()
const { postAdUrl } = useAppLinks()

const slug = computed(() => route.params.slug as string)

const { data: listingRes, error } = await useAsyncData(
  `listing-${locale.value}-${slug.value}`,
  () => api.listings.get(slug.value),
)

if (error.value) {
  throw createError({ statusCode: 404, message: 'Listing not found' })
}

const listing = computed(() => listingRes.value?.data as Listing | undefined)

const listingData = listingRes.value?.data
if (listingData) {
  const config = useRuntimeConfig()
  useSeo({
    title: listingData.title,
    description: listingData.description?.slice(0, 160) ?? listingData.title,
    image: listingData.images?.[0]?.url,
    path: `/listings/${listingData.slug}`,
    type: 'website',
  })

  useSchemaOrg([
    defineProduct({
      name: listingData.title,
      description: listingData.description,
      image: listingData.images?.map((i) => i.url),
      sku: String(listingData.id),
      offers: {
        '@type': 'Offer',
        price: listingData.price || 0,
        priceCurrency: listingData.currency || 'SAR',
        availability: 'https://schema.org/InStock',
        url: `${config.public.appUrl}${localePath(`/listings/${listingData.slug}`)}`,
      },
    }),
  ])
}

const formattedPrice = computed(() => {
  if (!listing.value?.price) return t('common.free')
  return new Intl.NumberFormat(locale.value === 'ar' ? 'ar-SA' : 'en-US', {
    style: 'currency',
    currency: listing.value.currency || 'SAR',
    maximumFractionDigits: 0,
  }).format(listing.value.price)
})

const postedDate = computed(() => {
  if (!listing.value?.created_at) return ''
  return new Intl.DateTimeFormat(locale.value === 'ar' ? 'ar-SA' : 'en-US', {
    dateStyle: 'medium',
  }).format(new Date(listing.value.created_at))
})

const { data: similar } = await useAsyncData(
  `similar-${slug.value}`,
  async () => {
    if (!listing.value?.category?.slug) return []
    const res = await api.listings.list({
      category: listing.value.category.slug,
      per_page: 4,
    })
    return res.data.filter((l) => l.slug !== slug.value)
  },
  { watch: [listing] },
)
</script>

<template>
  <div v-if="listing" class="mx-auto max-w-7xl px-4 py-8">
    <nav class="mb-6 text-sm text-surface-800/60">
      <NuxtLink :to="localePath('/')" class="hover:text-brand-600">{{ t('nav.home') }}</NuxtLink>
      <span class="mx-2">/</span>
      <NuxtLink
        v-if="listing.category"
        :to="localePath(`/categories/${listing.category.slug}`)"
        class="hover:text-brand-600"
      >
        {{ listing.category.name }}
      </NuxtLink>
    </nav>

    <div class="grid gap-8 lg:grid-cols-2">
      <ListingGallery :images="listing.images" :title="listing.title" />

      <div>
        <h1 class="text-2xl font-bold text-surface-900 sm:text-3xl">{{ listing.title }}</h1>
        <p class="mt-2 text-3xl font-bold text-brand-600">{{ formattedPrice }}</p>

        <div class="mt-4 flex flex-wrap gap-2 text-sm">
          <span class="rounded-full bg-surface-100 px-3 py-1">
            {{ t(`listing.condition.${listing.condition}`) }}
          </span>
          <span v-if="listing.city" class="rounded-full bg-surface-100 px-3 py-1">{{ listing.city }}</span>
          <span class="text-surface-800/50">{{ t('listing.posted', { date: postedDate }) }}</span>
        </div>

        <VendorBadge
          v-if="listing.vendor"
          :vendor="listing.vendor"
          class="mt-4"
        />

        <div class="mt-6 flex flex-wrap gap-3">
          <a :href="postAdUrl" class="btn-accent">{{ t('listing.contactSeller') }}</a>
        </div>

        <article class="card mt-8 p-6">
          <h2 class="font-semibold text-surface-900">{{ t('listing.description') }}</h2>
          <p class="mt-3 whitespace-pre-line text-surface-800/80 leading-relaxed">
            {{ listing.description }}
          </p>
        </article>
      </div>
    </div>

    <section class="mt-10">
      <h2 class="section-title mb-4">{{ t('listing.location') }}</h2>
      <MapView
        :latitude="listing.latitude"
        :longitude="listing.longitude"
        :city="listing.city"
        :area="listing.area"
      />
    </section>

    <section v-if="similar?.length" class="mt-12">
      <h2 class="section-title mb-6">{{ t('listing.similar') }}</h2>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <ListingCard
          v-for="item in similar"
          :key="item.id"
          :listing="item"
        />
      </div>
    </section>
  </div>
</template>
