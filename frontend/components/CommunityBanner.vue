<script setup lang="ts">
const { t } = useI18n()
const { localePath } = useAppPath()
</script>

<template>
  <section class="relative overflow-hidden bg-navy-800">
    <div class="absolute inset-0 bg-gradient-to-br from-sage-300/20 via-transparent to-brand-500/10" />
    <div class="relative mx-auto flex max-w-7xl flex-col items-center gap-8 px-4 py-14 sm:py-16 lg:flex-row lg:justify-between">
      <div class="max-w-xl text-center lg:text-start">
        <h2 class="text-2xl font-bold uppercase tracking-wide text-white sm:text-3xl">
          {{ t('home.communityTitle') }}
        </h2>
        <p class="mt-3 text-base text-white/75 sm:text-lg">
          {{ t('home.communitySubtitle') }}
        </p>
        <NuxtLink
          :to="localePath('/sell')"
          class="mt-6 inline-flex items-center justify-center rounded-lg bg-white px-6 py-2.5 text-sm font-semibold text-navy-800 transition hover:bg-white/90"
        >
          {{ t('home.learnMore') }}
        </NuxtLink>
      </div>
      <div class="relative hidden shrink-0 lg:block">
        <div class="flex h-48 w-48 items-center justify-center rounded-full bg-white/10">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-24 w-24 text-brand-500">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6 0V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v6m-3 0V11" />
          </svg>
        </div>
      </div>
    </div>
  </section>
</template>
