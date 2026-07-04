<script setup lang="ts">
import type { Vendor } from '~/types/api'

defineProps<{
  vendor: Vendor
  compact?: boolean
}>()

const { t } = useI18n()
const { localePath } = useAppPath()
</script>

<template>
  <NuxtLink
    :to="localePath(`/vendors/${vendor.slug}`)"
    class="inline-flex items-center gap-2 rounded-lg transition hover:bg-surface-50"
    :class="compact ? 'text-xs' : 'text-sm'"
    @click.stop
  >
    <NuxtImg
      v-if="vendor.logo_url"
      :src="vendor.logo_url"
      :alt="vendor.name"
      class="rounded-full object-cover"
      :class="compact ? 'h-6 w-6' : 'h-8 w-8'"
      width="32"
      height="32"
    />
    <span
      v-else
      class="flex items-center justify-center rounded-full bg-brand-100 font-semibold text-brand-700"
      :class="compact ? 'h-6 w-6 text-[10px]' : 'h-8 w-8 text-xs'"
    >
      {{ vendor.name.charAt(0) }}
    </span>
    <span class="font-medium text-surface-800">{{ vendor.name }}</span>
    <span
      v-if="vendor.verified"
      class="inline-flex items-center gap-0.5 rounded-full bg-emerald-50 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-700"
      :title="t('vendor.verified')"
    >
      <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
      </svg>
      <span v-if="!compact">{{ t('vendor.verified') }}</span>
    </span>
  </NuxtLink>
</template>
