<script setup lang="ts">
defineProps<{
  light?: boolean
  compact?: boolean
}>()

const { t } = useI18n()
const { localePath } = useAppPath()
</script>

<template>
  <NuxtLink
    :to="localePath('/')"
    class="flex shrink-0 items-center gap-2.5"
    :class="light ? 'text-white' : 'text-navy-800'"
  >
    <span
      class="flex items-center justify-center rounded-lg bg-brand-500 shadow-sm"
      :class="compact ? 'h-8 w-8' : 'h-10 w-10'"
    >
      <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.75"
        class="text-white"
        :class="compact ? 'h-5 w-5' : 'h-6 w-6'"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6 0V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v6m-3 0V11"
        />
      </svg>
    </span>
    <span
      class="font-bold uppercase tracking-wide"
      :class="compact ? 'text-sm' : 'text-base sm:text-lg'"
    >
      {{ t('app.name') }}
    </span>
  </NuxtLink>
</template>
