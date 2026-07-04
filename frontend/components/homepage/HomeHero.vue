<script setup lang="ts">
const { t } = useI18n()
const { localePath } = useAppPath()

const slides = [
  {
    bg: 'bg-navy-800',
    image: 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&q=80',
  },
  {
    bg: 'bg-sage-200',
    image: 'https://images.unsplash.com/photo-15233812143-4742f9cdd6e4?w=800&q=80',
    light: false,
  },
  {
    bg: 'bg-navy-700',
    image: 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=800&q=80',
  },
]

const activeSlide = ref(0)
let timer: ReturnType<typeof setInterval> | undefined

function next() {
  activeSlide.value = (activeSlide.value + 1) % slides.length
}

function prev() {
  activeSlide.value = (activeSlide.value - 1 + slides.length) % slides.length
}

onMounted(() => {
  timer = setInterval(next, 6000)
})

onUnmounted(() => {
  if (timer) clearInterval(timer)
})

const isLightText = computed(() => activeSlide.value !== 1)
</script>

<template>
  <section class="relative overflow-hidden">
    <div
      v-for="(slide, index) in slides"
      :key="index"
      class="transition-opacity duration-700"
      :class="[
        slide.bg,
        index === activeSlide ? 'relative opacity-100' : 'pointer-events-none absolute inset-0 opacity-0',
      ]"
    >
      <div class="mx-auto flex max-w-7xl flex-col items-center gap-8 px-4 py-14 sm:py-20 lg:flex-row lg:gap-12 lg:py-24">
        <div class="flex-1 text-center lg:text-start">
          <h1
            class="text-3xl font-bold uppercase leading-tight tracking-wide sm:text-4xl lg:text-5xl"
            :class="isLightText ? 'text-white' : 'text-navy-800'"
          >
            {{ t('home.heroTitle') }}
          </h1>
          <p
            class="mx-auto mt-4 max-w-lg text-base sm:text-lg lg:mx-0"
            :class="isLightText ? 'text-white/80' : 'text-navy-600'"
          >
            {{ t('home.heroSubtitle') }}
          </p>
          <div class="mt-8 flex flex-wrap items-center justify-center gap-3 lg:justify-start">
            <NuxtLink
              :to="localePath('/search')"
              :class="isLightText ? 'btn-outline-white' : 'btn-accent'"
            >
              {{ t('home.browseCollections') }}
            </NuxtLink>
          </div>
        </div>

        <div class="relative w-full max-w-md shrink-0 lg:max-w-lg">
          <div
            class="overflow-hidden rounded-3xl shadow-2xl"
            :class="index === 1 ? 'rounded-[2rem]' : ''"
          >
            <NuxtImg
              :src="slide.image"
              :alt="t('home.heroImageAlt')"
              class="aspect-[4/3] w-full object-cover"
              width="600"
              height="450"
              sizes="(max-width: 1024px) 100vw, 40vw"
            />
          </div>
        </div>
      </div>
    </div>

    <div class="absolute inset-y-0 start-2 flex items-center sm:start-4">
      <button
        type="button"
        class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20 text-white backdrop-blur transition hover:bg-white/30"
        :aria-label="t('home.prevSlide')"
        @click="prev"
      >
        <svg class="h-5 w-5 flip-rtl" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
      </button>
    </div>
    <div class="absolute inset-y-0 end-2 flex items-center sm:end-4">
      <button
        type="button"
        class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20 text-white backdrop-blur transition hover:bg-white/30"
        :aria-label="t('home.nextSlide')"
        @click="next"
      >
        <svg class="h-5 w-5 flip-rtl" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>
    </div>

    <div class="absolute bottom-4 start-1/2 flex -translate-x-1/2 gap-2">
      <button
        v-for="(_, index) in slides"
        :key="index"
        type="button"
        class="h-2 rounded-full transition-all"
        :class="index === activeSlide ? 'w-6 bg-brand-500' : 'w-2 bg-white/40'"
        :aria-label="t('home.goToSlide', { n: index + 1 })"
        @click="activeSlide = index"
      />
    </div>
  </section>
</template>
