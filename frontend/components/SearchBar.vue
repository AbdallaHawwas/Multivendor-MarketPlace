<script setup lang="ts">
const props = withDefaults(
  defineProps<{
    compact?: boolean
    initialQuery?: string
    showButton?: boolean
    iconOnly?: boolean
  }>(),
  { compact: false, initialQuery: '', showButton: true, iconOnly: false },
)

const { t } = useI18n()
const { localePath } = useAppPath()
const router = useRouter()

const query = ref(props.initialQuery)

function submit() {
  router.push({
    path: localePath('/search'),
    query: query.value ? { q: query.value } : {},
  })
}
</script>

<template>
  <form
    class="flex w-full gap-2"
    :class="compact ? '' : 'max-w-2xl'"
    @submit.prevent="submit"
  >
    <div class="relative flex-1">
      <svg
        class="pointer-events-none absolute start-3 top-1/2 h-5 w-5 -translate-y-1/2 text-brand-500"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
      >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
      </svg>
      <input
        v-model="query"
        type="search"
        class="input-field ps-10"
        :class="[
          compact ? 'py-2 pe-12' : '',
          iconOnly ? 'pe-12' : '',
        ]"
        :placeholder="t('home.searchPlaceholder')"
      />
      <button
        v-if="iconOnly || (compact && !showButton)"
        type="submit"
        class="absolute end-1.5 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-md bg-brand-500 text-white transition hover:bg-brand-600"
        :aria-label="t('nav.search')"
      >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
      </button>
    </div>
    <button
      v-if="showButton && !iconOnly"
      type="submit"
      class="btn-accent shrink-0 px-5"
    >
      {{ t('nav.search') }}
    </button>
  </form>
</template>
