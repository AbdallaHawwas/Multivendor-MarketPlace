<script setup lang="ts">
import type { Category, ListingCondition, ListingFilters } from '~/types/api'

const props = defineProps<{
  categories?: Category[]
  modelValue: ListingFilters
}>()

const emit = defineEmits<{
  'update:modelValue': [value: ListingFilters]
  apply: []
}>()

const { t } = useI18n()

const local = reactive({ ...props.modelValue })

watch(
  () => props.modelValue,
  (v) => Object.assign(local, v),
  { deep: true },
)

const conditions = computed(() => [
  { value: '' as const, label: '—' },
  { value: 'new' as const, label: t('listing.condition.new') },
  { value: 'used' as const, label: t('listing.condition.used') },
  { value: 'refurbished' as const, label: t('listing.condition.refurbished') },
])

function apply() {
  emit('update:modelValue', { ...local })
  emit('apply')
}

function clear() {
  Object.assign(local, {
    category: '',
    city: '',
    price_min: undefined,
    price_max: undefined,
    condition: '',
  })
  apply()
}
</script>

<template>
  <aside class="card p-5">
    <div class="mb-4 flex items-center justify-between">
      <h2 class="font-semibold text-surface-900">{{ t('search.filters') }}</h2>
      <button type="button" class="text-sm text-brand-600 hover:underline" @click="clear">
        {{ t('search.clearFilters') }}
      </button>
    </div>

    <div class="space-y-4">
      <div>
        <label class="mb-1 block text-sm font-medium text-surface-800">{{ t('search.category') }}</label>
        <select v-model="local.category" class="input-field">
          <option value="">—</option>
          <option
            v-for="cat in categories ?? []"
            :key="cat.id"
            :value="cat.slug"
          >
            {{ cat.name }}
          </option>
        </select>
      </div>

      <div>
        <label class="mb-1 block text-sm font-medium text-surface-800">{{ t('search.city') }}</label>
        <input v-model="local.city" type="text" class="input-field" placeholder="Riyadh" />
      </div>

      <div>
        <label class="mb-1 block text-sm font-medium text-surface-800">{{ t('search.priceRange') }}</label>
        <div class="grid grid-cols-2 gap-2">
          <input
            v-model.number="local.price_min"
            type="number"
            min="0"
            class="input-field"
            :placeholder="t('search.minPrice')"
          />
          <input
            v-model.number="local.price_max"
            type="number"
            min="0"
            class="input-field"
            :placeholder="t('search.maxPrice')"
          />
        </div>
      </div>

      <div>
        <label class="mb-1 block text-sm font-medium text-surface-800">{{ t('search.condition') }}</label>
        <select v-model="local.condition" class="input-field">
          <option
            v-for="c in conditions"
            :key="c.value || 'any'"
            :value="c.value"
          >
            {{ c.value ? c.label : '—' }}
          </option>
        </select>
      </div>

      <button type="button" class="btn-accent w-full" @click="apply">
        {{ t('search.apply') }}
      </button>
    </div>
  </aside>
</template>
