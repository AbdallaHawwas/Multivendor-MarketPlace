<script setup lang="ts">
import type { ListingImage } from '~/types/api'

const props = defineProps<{
  images: ListingImage[]
  title: string
}>()

const activeIndex = ref(0)

const activeImage = computed(() => props.images[activeIndex.value])

watch(
  () => props.images,
  () => {
    activeIndex.value = 0
  },
)
</script>

<template>
  <div class="space-y-3">
    <div class="card relative aspect-[16/10] overflow-hidden bg-surface-100">
      <NuxtImg
        v-if="activeImage"
        :src="activeImage.url"
        :alt="activeImage.alt || title"
        class="h-full w-full object-contain"
        sizes="(max-width: 1024px) 100vw, 60vw"
        priority
      />
      <div
        v-else
        class="flex h-full min-h-[240px] items-center justify-center text-surface-300"
      >
        <svg class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
      </div>

      <button
        v-if="images.length > 1"
        type="button"
        class="absolute start-2 top-1/2 -translate-y-1/2 rounded-full bg-black/40 p-2 text-white backdrop-blur hover:bg-black/60"
        :aria-label="'Previous'"
        @click="activeIndex = (activeIndex - 1 + images.length) % images.length"
      >
        <svg class="h-5 w-5 flip-rtl" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
      </button>
      <button
        v-if="images.length > 1"
        type="button"
        class="absolute end-2 top-1/2 -translate-y-1/2 rounded-full bg-black/40 p-2 text-white backdrop-blur hover:bg-black/60"
        :aria-label="'Next'"
        @click="activeIndex = (activeIndex + 1) % images.length"
      >
        <svg class="h-5 w-5 flip-rtl" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>
    </div>

    <div
      v-if="images.length > 1"
      class="flex gap-2 overflow-x-auto pb-1"
    >
      <button
        v-for="(img, idx) in images"
        :key="img.id ?? idx"
        type="button"
        class="h-16 w-20 shrink-0 overflow-hidden rounded-lg border-2 transition"
        :class="idx === activeIndex ? 'border-brand-600' : 'border-transparent opacity-70 hover:opacity-100'"
        @click="activeIndex = idx"
      >
        <NuxtImg
          :src="img.url"
          :alt="img.alt || title"
          class="h-full w-full object-cover"
          loading="lazy"
          width="80"
          height="64"
        />
      </button>
    </div>
  </div>
</template>
