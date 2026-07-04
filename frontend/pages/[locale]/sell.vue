<script setup lang="ts">
import type { Category } from '~/types/api'

const { t, locale } = useI18n()
const { localePath } = useAppPath()
const api = useApi()
const config = useRuntimeConfig()

useSeo({
  title: t('sell.title'),
  description: t('sell.subtitle'),
  path: '/sell',
})

const SELL_CITIES = [
  { id: 1, name_en: 'Riyadh', name_ar: 'الرياض' },
  { id: 2, name_en: 'Jeddah', name_ar: 'جدة' },
  { id: 3, name_en: 'Dammam', name_ar: 'الدمام' },
  { id: 4, name_en: 'Khobar', name_ar: 'الخبر' },
  { id: 5, name_en: 'Abha', name_ar: 'أبها' },
] as const

const categoryId = ref<number | ''>('')
const cityId = ref<number | ''>('')
const title = ref('')
const description = ref('')
const price = ref<number | ''>('')
const condition = ref<'new' | 'used'>('used')
const contactPhone = ref('')
const contactWhatsapp = ref('')
const isNegotiable = ref(false)

const error = ref('')
const needsLogin = ref(false)
const success = ref(false)
const submitting = ref(false)

const { data: categories } = await useAsyncData(
  `sell-categories-${locale.value}`,
  async () => {
    const res = await api.categories.tree()
    return res.data
  },
  { watch: [locale] },
)

const categoryOptions = computed(() => flattenCategories(categories.value ?? []))

const cityOptions = computed(() =>
  SELL_CITIES.map((city) => ({
    id: city.id,
    label: locale.value === 'ar' ? city.name_ar : city.name_en,
  })),
)

function flattenCategories(items: Category[]) {
  const options: { id: number; label: string }[] = []

  for (const cat of items) {
    const parentName = locale.value === 'ar' && cat.name_ar ? cat.name_ar : cat.name
    options.push({ id: cat.id, label: parentName })

    for (const child of cat.children ?? []) {
      const childName = locale.value === 'ar' && child.name_ar ? child.name_ar : child.name
      options.push({ id: child.id, label: `${parentName} › ${childName}` })
    }
  }

  return options
}

async function onSubmit() {
  error.value = ''
  needsLogin.value = false
  success.value = false

  if (!categoryId.value || !cityId.value || !title.value.trim() || !description.value.trim() || price.value === '') {
    error.value = t('sell.validationRequired')
    return
  }

  submitting.value = true

  try {
    const payload = {
      category_id: Number(categoryId.value),
      city_id: Number(cityId.value),
      title: title.value.trim(),
      description: description.value.trim(),
      price: Number(price.value),
      condition: condition.value,
      is_negotiable: isNegotiable.value,
      contact_phone: contactPhone.value.trim() || undefined,
      contact_whatsapp: contactWhatsapp.value.trim() || undefined,
    }

    if (config.public.useMockData) {
      await new Promise((resolve) => setTimeout(resolve, 600))
      success.value = true
      resetForm()
      return
    }

    await api.fetchApi<{ data: { slug: string } }>('/listings', {
      method: 'POST',
      body: payload,
      credentials: 'include',
    })

    success.value = true
    resetForm()
  } catch (e: unknown) {
    const status = (e as { statusCode?: number })?.statusCode
    if (status === 401 || status === 403) {
      needsLogin.value = true
      error.value = t('sell.loginRequired')
    } else {
      error.value = t('sell.submitError')
    }
  } finally {
    submitting.value = false
  }
}

function resetForm() {
  categoryId.value = ''
  cityId.value = ''
  title.value = ''
  description.value = ''
  price.value = ''
  condition.value = 'used'
  contactPhone.value = ''
  contactWhatsapp.value = ''
  isNegotiable.value = false
}
</script>

<template>
  <div class="mx-auto max-w-2xl px-4 py-12 sm:py-16">
    <div class="card p-8">
      <h1 class="text-2xl font-bold text-navy-800">
        {{ t('sell.title') }}
      </h1>
      <p class="mt-2 text-sm text-surface-800/60">
        {{ t('sell.subtitle') }}
      </p>

      <div
        v-if="success"
        class="mt-6 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800"
      >
        {{ t('sell.success') }}
      </div>

      <form class="mt-6 space-y-5" @submit.prevent="onSubmit">
        <div v-if="error" class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">
          {{ error }}
          <NuxtLink
            v-if="needsLogin"
            :to="localePath('/login')"
            class="ms-1 font-semibold underline"
          >
            {{ t('auth.signIn') }}
          </NuxtLink>
        </div>

        <div>
          <label for="sell-title" class="block text-sm font-medium text-navy-700">
            {{ t('sell.productTitle') }}
          </label>
          <input
            id="sell-title"
            v-model="title"
            type="text"
            required
            maxlength="255"
            class="input-field mt-1"
            :placeholder="t('sell.productTitlePlaceholder')"
          >
        </div>

        <div>
          <label for="sell-description" class="block text-sm font-medium text-navy-700">
            {{ t('sell.description') }}
          </label>
          <textarea
            id="sell-description"
            v-model="description"
            required
            rows="5"
            maxlength="10000"
            class="input-field mt-1 resize-y"
            :placeholder="t('sell.descriptionPlaceholder')"
          />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="sell-category" class="block text-sm font-medium text-navy-700">
              {{ t('search.category') }}
            </label>
            <select
              id="sell-category"
              v-model="categoryId"
              required
              class="input-field mt-1"
            >
              <option value="" disabled>
                {{ t('sell.selectCategory') }}
              </option>
              <option
                v-for="cat in categoryOptions"
                :key="cat.id"
                :value="cat.id"
              >
                {{ cat.label }}
              </option>
            </select>
          </div>

          <div>
            <label for="sell-city" class="block text-sm font-medium text-navy-700">
              {{ t('search.city') }}
            </label>
            <select
              id="sell-city"
              v-model="cityId"
              required
              class="input-field mt-1"
            >
              <option value="" disabled>
                {{ t('sell.selectCity') }}
              </option>
              <option
                v-for="city in cityOptions"
                :key="city.id"
                :value="city.id"
              >
                {{ city.label }}
              </option>
            </select>
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="sell-price" class="block text-sm font-medium text-navy-700">
              {{ t('sell.price') }}
            </label>
            <input
              id="sell-price"
              v-model.number="price"
              type="number"
              required
              min="0"
              step="0.01"
              class="input-field mt-1"
              :placeholder="t('sell.pricePlaceholder')"
            >
          </div>

          <div>
            <label for="sell-condition" class="block text-sm font-medium text-navy-700">
              {{ t('search.condition') }}
            </label>
            <select
              id="sell-condition"
              v-model="condition"
              required
              class="input-field mt-1"
            >
              <option value="new">
                {{ t('listing.condition.new') }}
              </option>
              <option value="used">
                {{ t('listing.condition.used') }}
              </option>
            </select>
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="sell-phone" class="block text-sm font-medium text-navy-700">
              {{ t('sell.contactPhone') }}
            </label>
            <input
              id="sell-phone"
              v-model="contactPhone"
              type="tel"
              autocomplete="tel"
              class="input-field mt-1"
              :placeholder="t('auth.phonePlaceholder')"
            >
          </div>

          <div>
            <label for="sell-whatsapp" class="block text-sm font-medium text-navy-700">
              {{ t('sell.contactWhatsapp') }}
            </label>
            <input
              id="sell-whatsapp"
              v-model="contactWhatsapp"
              type="tel"
              class="input-field mt-1"
              :placeholder="t('auth.phonePlaceholder')"
            >
          </div>
        </div>

        <label class="flex items-center gap-2 text-sm text-navy-700">
          <input
            v-model="isNegotiable"
            type="checkbox"
            class="h-4 w-4 rounded border-surface-300 text-brand-500 focus:ring-brand-500"
          >
          {{ t('sell.negotiable') }}
        </label>

        <button
          type="submit"
          class="btn-accent w-full"
          :disabled="submitting"
        >
          {{ submitting ? t('sell.submitting') : t('sell.submit') }}
        </button>
      </form>
    </div>
  </div>
</template>
