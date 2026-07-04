<script setup lang="ts">
import type { PaginationMeta } from '~/types/api'

const props = defineProps<{
  meta: PaginationMeta
}>()

const emit = defineEmits<{
  change: [page: number]
}>()

const { t } = useI18n()

function go(page: number) {
  if (page < 1 || page > props.meta.last_page) return
  emit('change', page)
}
</script>

<template>
  <nav
    v-if="meta.last_page > 1"
    class="flex flex-wrap items-center justify-center gap-2"
    aria-label="Pagination"
  >
    <button
      type="button"
      class="btn-secondary px-3 py-2 disabled:opacity-40"
      :disabled="meta.current_page <= 1"
      @click="go(meta.current_page - 1)"
    >
      {{ t('pagination.prev') }}
    </button>

    <span class="px-3 text-sm text-surface-800/70">
      {{ t('pagination.page', { current: meta.current_page, total: meta.last_page }) }}
    </span>

    <button
      type="button"
      class="btn-secondary px-3 py-2 disabled:opacity-40"
      :disabled="meta.current_page >= meta.last_page"
      @click="go(meta.current_page + 1)"
    >
      {{ t('pagination.next') }}
    </button>
  </nav>
</template>
