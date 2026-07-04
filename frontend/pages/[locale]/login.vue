<script setup lang="ts">
const { t } = useI18n()
const { localePath } = useAppPath()

useSeo({
  title: t('auth.loginTitle'),
  description: t('auth.loginSubtitle'),
  path: '/login',
})

const email = ref('')
const password = ref('')
const remember = ref(false)
</script>

<template>
  <div class="mx-auto flex max-w-md flex-col justify-center px-4 py-12 sm:py-16">
    <div class="card p-8">
      <h1 class="text-2xl font-bold text-navy-800">
        {{ t('auth.loginTitle') }}
      </h1>
      <p class="mt-2 text-sm text-surface-800/60">
        {{ t('auth.loginSubtitle') }}
      </p>

      <form class="mt-6 space-y-4" @submit.prevent>
        <div>
          <label for="login-email" class="block text-sm font-medium text-navy-700">
            {{ t('auth.email') }}
          </label>
          <input
            id="login-email"
            v-model="email"
            type="email"
            required
            autocomplete="email"
            class="input-field mt-1"
            :placeholder="t('auth.emailPlaceholder')"
          >
        </div>

        <div>
          <label for="login-password" class="block text-sm font-medium text-navy-700">
            {{ t('auth.password') }}
          </label>
          <input
            id="login-password"
            v-model="password"
            type="password"
            required
            autocomplete="current-password"
            class="input-field mt-1"
            :placeholder="t('auth.passwordPlaceholder')"
          >
        </div>

        <label class="flex items-center gap-2 text-sm text-surface-800/80">
          <input
            v-model="remember"
            type="checkbox"
            class="rounded border-surface-200 text-brand-500 focus:ring-brand-500/25"
          >
          {{ t('auth.rememberMe') }}
        </label>

        <button type="submit" class="btn-primary w-full">
          {{ t('auth.signIn') }}
        </button>
      </form>

      <p class="mt-6 text-center text-sm text-surface-800/60">
        {{ t('auth.noAccount') }}
        <NuxtLink
          :to="localePath('/signup')"
          class="font-medium text-brand-500 hover:text-brand-600 hover:underline"
        >
          {{ t('auth.createAccount') }}
        </NuxtLink>
      </p>
    </div>
  </div>
</template>
