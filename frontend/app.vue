<script setup lang="ts">
const { locale, locales, t } = useI18n()
const { fetchUser } = useAuth()

const currentLocale = computed(() =>
  locales.value.find((l) => l.code === locale.value),
)

const dir = computed(() => currentLocale.value?.dir ?? 'ltr')
const lang = computed(() => locale.value)

onMounted(() => {
  fetchUser()
})

useHead({
  htmlAttrs: {
    dir,
    lang,
  },
  link: [
    {
      rel: 'preconnect',
      href: 'https://fonts.googleapis.com',
    },
    {
      rel: 'preconnect',
      href: 'https://fonts.gstatic.com',
      crossorigin: '',
    },
    {
      rel: 'stylesheet',
      href: 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Arabic:wght@400;500;600;700&display=swap',
    },
  ],
})

useSchemaOrg([
  defineWebSite({
    name: () => t('app.name'),
    description: () => t('app.tagline'),
  }),
  defineOrganization({
    name: () => t('app.name'),
  }),
])
</script>

<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
</template>
