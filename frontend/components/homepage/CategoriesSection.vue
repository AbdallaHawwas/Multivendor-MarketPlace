<script setup lang="ts">
import type { Category } from '~/types/api'

defineProps<{
  categories: Category[]
}>()

const { t, locale } = useI18n()
const { localePath } = useAppPath()

const circleStyles = [
  'bg-sky-100',
  'bg-sage-200',
  'bg-sage-200',
  'bg-orange-100',
  'bg-beige-200',
  'bg-orange-100',
]

const slugIcons: Record<string, string> = {
  fashion: 'dress',
  electronics: 'phone',
  'home-living': 'home',
  home: 'home',
  collectibles: 'palette',
  vintage: 'clock',
  sports: 'bike',
  'sports-outdoors': 'bike',
}

function label(cat: Category) {
  return locale.value === 'ar' && cat.name_ar ? cat.name_ar : cat.name
}

function iconKey(cat: Category, index: number) {
  const keys = ['dress', 'phone', 'home', 'palette', 'clock', 'bike']
  return slugIcons[cat.slug] ?? keys[index % keys.length]
}
</script>

<template>
  <section class="mx-auto max-w-7xl px-4 py-12 sm:py-16">
    <h2 class="mb-10 text-center text-xl font-bold uppercase tracking-wide text-surface-900 sm:text-2xl">
      {{ t('home.browseCategories') }}
    </h2>

    <div class="flex flex-wrap items-start justify-center gap-x-8 gap-y-10 sm:gap-x-12 lg:gap-x-16">
      <NuxtLink
        v-for="(cat, index) in categories.slice(0, 6)"
        :key="cat.id"
        :to="localePath(`/categories/${cat.slug}`)"
        class="group flex w-28 flex-col items-center gap-4 sm:w-32"
      >
        <span
          class="flex h-24 w-24 items-center justify-center rounded-full transition group-hover:scale-105 sm:h-28 sm:w-28"
          :class="circleStyles[index % circleStyles.length]"
        >
          <!-- Fashion -->
          <svg
            v-if="iconKey(cat, index) === 'dress'"
            class="h-10 w-10 text-navy-800 sm:h-11 sm:w-11"
            viewBox="0 0 24 24"
            fill="currentColor"
          >
            <path d="M12 2l2.5 4h3.5l-1 8.5L12 22l-5-7.5L6 6h3.5L12 2zm0 3.2L10.8 6H8.4l.8 6.2L12 18.5l2.8-6.3.8-6.2h-2.4L12 5.2z" />
          </svg>
          <!-- Electronics -->
          <svg
            v-else-if="iconKey(cat, index) === 'phone'"
            class="h-10 w-10 text-navy-800 sm:h-11 sm:w-11"
            viewBox="0 0 24 24"
            fill="currentColor"
          >
            <path d="M7 2a2 2 0 00-2 2v16a2 2 0 002 2h10a2 2 0 002-2V4a2 2 0 00-2-2H7zm0 2h10v16H7V4zm5 14a1.5 1.5 0 100 3 1.5 1.5 0 000-3z" />
          </svg>
          <!-- Home & Living -->
          <svg
            v-else-if="iconKey(cat, index) === 'home'"
            class="h-10 w-10 text-navy-800 sm:h-11 sm:w-11"
            viewBox="0 0 24 24"
            fill="currentColor"
          >
            <path d="M12 3l9 8h-2v10H5V11H3l9-8zm0 2.8L7 12v9h10v-9l-5-6.2z" />
          </svg>
          <!-- Collectibles -->
          <svg
            v-else-if="iconKey(cat, index) === 'palette'"
            class="h-10 w-10 text-navy-800 sm:h-11 sm:w-11"
            viewBox="0 0 24 24"
            fill="currentColor"
          >
            <path d="M12 2C6.48 2 2 6.25 2 11.5c0 2.9 1.4 5.5 3.6 7.2.3.2.5.6.5 1 0 .6-.4 1.3-1 1.3-.3 0-.5.2-.5.5 0 .3.2.5.5.5 3.9 0 7-2.8 7.7-6.5.1-.5.5-.9 1-.9h1.2c2.8 0 5-2.2 5-5C20 6.25 16.3 2 12 2zm-4 6a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm3-3a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm5 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm3 4a1.5 1.5 0 110 3 1.5 1.5 0 010-3z" />
          </svg>
          <!-- Vintage -->
          <svg
            v-else-if="iconKey(cat, index) === 'clock'"
            class="h-10 w-10 text-navy-800 sm:h-11 sm:w-11"
            viewBox="0 0 24 24"
            fill="currentColor"
          >
            <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm0 2a8 8 0 110 16 8 8 0 010-16zm-.5 3v5.25l4.5 2.67.75-1.23-3.75-2.22V7H11.5z" />
          </svg>
          <!-- Sports & Outdoors -->
          <svg
            v-else
            class="h-10 w-10 text-navy-800 sm:h-11 sm:w-11"
            viewBox="0 0 24 24"
            fill="currentColor"
          >
            <path d="M5 20.5a3.5 3.5 0 110-7 3.5 3.5 0 010 7zm14 0a3.5 3.5 0 110-7 3.5 3.5 0 010 7zM6 17h1.5l1.2-2.4 2.3-1.2-1.5-3H8V9h3.5l1.5 3 2.5 1.3 1.5-2.8H19v2h-2.3l-2.2 4.1L12 15.5 9.8 17H6z" />
          </svg>
        </span>

        <span class="text-center text-sm font-bold text-surface-900 sm:text-base">
          {{ label(cat) }}
        </span>
      </NuxtLink>
    </div>
  </section>
</template>
