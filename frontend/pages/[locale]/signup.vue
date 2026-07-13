<script setup lang="ts">
const { t } = useI18n()
const { localePath } = useAppPath()
const { register, loading } = useAuth()

useSeo({
  title: t('auth.signupTitle'),
  description: t('auth.signupSubtitle'),
  path: '/signup',
})

const name = ref('')
const email = ref('')
const phone = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const error = ref('')

async function onSubmit() {
  error.value = ''

  if (password.value !== passwordConfirmation.value) {
    error.value = t('auth.passwordMismatch')
    return
  }

  try {
    await register({
      name: name.value.trim(),
      email: email.value.trim(),
      phone: phone.value.trim(),
      password: password.value,
      password_confirmation: passwordConfirmation.value,
    })
    await navigateTo(localePath('/'))
  } catch (e) {
    error.value = e instanceof Error ? e.message : t('auth.signupFailed')
  }
}
</script>

<template>
  <div class="mx-auto flex max-w-md flex-col justify-center px-4 py-12 sm:py-16">
    <div class="card p-8">
      <h1 class="text-2xl font-bold text-navy-800">
        {{ t('auth.signupTitle') }}
      </h1>
      <p class="mt-2 text-sm text-surface-800/60">
        {{ t('auth.signupSubtitle') }}
      </p>

      <form class="mt-6 space-y-4" @submit.prevent="onSubmit">
        <div v-if="error" class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">
          {{ error }}
        </div>

        <div>
          <label for="signup-name" class="block text-sm font-medium text-navy-700">
            {{ t('auth.name') }}
          </label>
          <input
            id="signup-name"
            v-model="name"
            type="text"
            required
            autocomplete="name"
            class="input-field mt-1"
            :placeholder="t('auth.namePlaceholder')"
          >
        </div>

        <div>
          <label for="signup-email" class="block text-sm font-medium text-navy-700">
            {{ t('auth.email') }}
          </label>
          <input
            id="signup-email"
            v-model="email"
            type="email"
            required
            autocomplete="email"
            class="input-field mt-1"
            :placeholder="t('auth.emailPlaceholder')"
          >
        </div>

        <div>
          <label for="signup-phone" class="block text-sm font-medium text-navy-700">
            {{ t('auth.phone') }}
          </label>
          <input
            id="signup-phone"
            v-model="phone"
            type="tel"
            required
            autocomplete="tel"
            class="input-field mt-1"
            :placeholder="t('auth.phonePlaceholder')"
          >
        </div>

        <div>
          <label for="signup-password" class="block text-sm font-medium text-navy-700">
            {{ t('auth.password') }}
          </label>
          <input
            id="signup-password"
            v-model="password"
            type="password"
            required
            minlength="8"
            autocomplete="new-password"
            class="input-field mt-1"
            :placeholder="t('auth.passwordPlaceholder')"
          >
        </div>

        <div>
          <label for="signup-password-confirm" class="block text-sm font-medium text-navy-700">
            {{ t('auth.confirmPassword') }}
          </label>
          <input
            id="signup-password-confirm"
            v-model="passwordConfirmation"
            type="password"
            required
            minlength="8"
            autocomplete="new-password"
            class="input-field mt-1"
            :placeholder="t('auth.confirmPasswordPlaceholder')"
          >
        </div>

        <button type="submit" class="btn-primary w-full" :disabled="loading">
          {{ loading ? t('auth.creatingAccount') : t('auth.createAccount') }}
        </button>
      </form>

      <p class="mt-6 text-center text-sm text-surface-800/60">
        {{ t('auth.hasAccount') }}
        <NuxtLink
          :to="localePath('/login')"
          class="font-medium text-brand-500 hover:text-brand-600 hover:underline"
        >
          {{ t('auth.signIn') }}
        </NuxtLink>
      </p>
    </div>
  </div>
</template>
