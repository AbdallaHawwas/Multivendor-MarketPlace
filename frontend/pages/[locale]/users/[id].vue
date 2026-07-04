<script setup lang="ts">
import type { Listing, UserProfile } from '~/types/api'

const { t, locale } = useI18n()
const route = useRoute()
const router = useRouter()
const api = useApi()

const userId = computed(() => route.params.id as string)
const page = computed(() => Number(route.query.page) || 1)

const { data, error } = await useAsyncData(
  `user-${locale.value}-${userId.value}-${page.value}`,
  () => api.users.get(userId.value),
)

if (error.value) {
  throw createError({ statusCode: 404, message: 'User not found' })
}

const user = computed(() => data.value?.data as UserProfile | undefined)
const listings = computed(() => data.value?.listings?.data ?? [])
const meta = computed(() => data.value?.listings?.meta)

const memberSince = computed(() => {
  if (!user.value?.member_since) return ''
  return new Intl.DateTimeFormat(locale.value === 'ar' ? 'ar-SA' : 'en-US', {
    year: 'numeric',
    month: 'long',
  }).format(new Date(user.value.member_since))
})

watchEffect(() => {
  if (user.value) {
    useSeo({
      title: user.value.name,
      description: t('user.listings'),
      image: user.value.avatar_url,
      path: `/users/${user.value.id}`,
      noindex: true,
    })
  }
})

function onPageChange(p: number) {
  router.push({ query: { ...route.query, page: String(p) } })
}
</script>

<template>
  <div v-if="user" class="mx-auto max-w-7xl px-4 py-8">
    <div class="card mb-8 flex items-center gap-4 p-6">
      <NuxtImg
        v-if="user.avatar_url"
        :src="user.avatar_url"
        :alt="user.name"
        class="h-16 w-16 rounded-full object-cover"
        width="64"
        height="64"
      />
      <div
        v-else
        class="flex h-16 w-16 items-center justify-center rounded-full bg-brand-100 text-xl font-bold text-brand-700"
      >
        {{ user.name.charAt(0) }}
      </div>
      <div>
        <h1 class="text-xl font-bold text-surface-900">{{ user.name }}</h1>
        <p v-if="memberSince" class="text-sm text-surface-800/60">
          {{ t('user.memberSince', { date: memberSince }) }}
        </p>
      </div>
    </div>

    <h2 class="section-title mb-6">{{ t('user.listings') }}</h2>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <ListingCard
        v-for="listing in listings"
        :key="listing.id"
        :listing="listing"
      />
    </div>

    <Pagination
      v-if="meta && meta.last_page > 1"
      class="mt-8"
      :meta="meta"
      @change="onPageChange"
    />
  </div>
</template>
