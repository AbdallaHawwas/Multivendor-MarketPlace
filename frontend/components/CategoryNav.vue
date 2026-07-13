<script setup lang="ts">
import type { Category } from '~/types/api'

defineProps<{
  categories: Category[]
}>()

const { t, locale } = useI18n()
const { localePath } = useAppPath()

const openSlug = ref<string | null>(null)

function label(cat: Category) {
  return locale.value === 'ar' && cat.name_ar ? cat.name_ar : cat.name
}
</script>

<template>
  <nav class="relative" aria-label="Categories">
    <ul class="flex flex-wrap items-center gap-1">
      <li
        v-for="cat in categories"
        :key="cat.id"
        class="relative"
        @mouseenter="openSlug = cat.slug"
        @mouseleave="openSlug = null"
      >
        <NuxtLink
          :to="localePath(`/categories/${cat.slug}`)"
          class="flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-navy-700 transition hover:bg-brand-50 hover:text-brand-600"
        >
          <NuxtImg
            v-if="cat.icons"
            :src="cat.icons"
            :alt="label(cat)"
            class="h-5 w-5 rounded-full object-cover"
            width="20"
            height="20"
          />
          {{ label(cat) }}
          <svg
            v-if="cat.children?.length"
            class="h-4 w-4 text-surface-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </NuxtLink>

        <div
          v-if="cat.children?.length && openSlug === cat.slug"
          class="absolute start-0 top-full z-50 mt-0 min-w-[520px] rounded-xl border border-surface-200 bg-white p-6 shadow-xl"
        >
          <div class="mb-3 flex items-center justify-between">
            <p class="font-semibold text-surface-900">{{ label(cat) }}</p>
            <NuxtLink
              :to="localePath(`/categories/${cat.slug}`)"
              class="text-sm font-medium text-brand-500 hover:underline"
            >
              {{ t('nav.viewAll') }}
            </NuxtLink>
          </div>
          <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
            <NuxtLink
              v-for="child in cat.children"
              :key="child.id"
              :to="localePath(`/categories/${cat.slug}/${child.slug}`)"
              class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-surface-800 transition hover:bg-surface-50 hover:text-brand-500"
            >
              <NuxtImg
                v-if="child.icons"
                :src="child.icons"
                :alt="label(child)"
                class="h-6 w-6 rounded-full object-cover"
                width="24"
                height="24"
              />
              <span>{{ label(child) }}</span>
              <span
                v-if="child.listings_count"
                class="text-xs text-surface-400"
              >({{ child.listings_count }})</span>
            </NuxtLink>
          </div>
        </div>
      </li>

      <li>
        <NuxtLink
          :to="localePath('/search')"
          class="rounded-lg px-3 py-2 text-sm font-medium text-brand-500 hover:bg-brand-50"
        >
          {{ t('nav.allCategories') }}
        </NuxtLink>
      </li>
    </ul>
  </nav>
</template>
