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

function label(cat: Category) {
  return locale.value === 'ar' && cat.name_ar ? cat.name_ar : cat.name
}
</script>

<template>
  <section class="mx-auto max-w-7xl px-4 py-12 sm:py-16">
    <h2 class="mb-10 text-center text-xl font-bold uppercase tracking-wide text-surface-900 sm:text-2xl">
      {{ t('home.browseCategories') }}
    </h2>

    <div class="flex flex-wrap items-start justify-center gap-x-8 gap-y-10 sm:gap-x-12 lg:gap-x-16">
      <NuxtLink
        v-for="(cat, index) in categories"
        :key="cat.id"
        :to="localePath(`/categories/${cat.slug}`)"
        class="group flex w-28 flex-col items-center gap-4 sm:w-32"
      >
        <span
          class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-full transition group-hover:scale-105 sm:h-28 sm:w-28"
          :class="circleStyles[index % circleStyles.length]"
        >
          <NuxtImg
            v-if="cat.icons"
            :src="cat.icons"
            :alt="label(cat)"
            class="h-full w-full object-cover"
            width="112"
            height="112"
          />
          <span
            v-else
            class="text-3xl font-bold text-navy-800"
          >
            {{ label(cat).charAt(0) }}
          </span>
        </span>

        <span class="text-center text-sm font-bold text-surface-900 sm:text-base">
          {{ label(cat) }}
        </span>
      </NuxtLink>
    </div>
  </section>
</template>
