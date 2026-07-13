<script setup lang="ts">
import type { Category } from '~/types/api'

const { t, locale, locales } = useI18n()
const { localePath } = useAppPath()
const route = useRoute()
const api = useApi()
const { user, isAuthenticated, logout } = useAuth()

const { data: categories } = await useAsyncData(
  'nav-categories',
  async () => {
    const res = await api.categories.tree()
    return res.data
  },
  { watch: [locale] },
)

function switchLocale(code: string) {
  const segments = route.path.split('/').filter(Boolean)
  if (segments[0] === 'en' || segments[0] === 'ar') {
    segments[0] = code
  } else {
    segments.unshift(code)
  }
  return navigateTo(`/${segments.join('/')}`)
}
</script>

<template>
  <div class="flex min-h-screen flex-col">
    <header class="sticky top-0 z-50 border-b border-surface-200 bg-white shadow-sm">
      <div class="mx-auto max-w-7xl px-4 py-3">
        <div class="flex items-center gap-4 lg:gap-6">
          <AppLogo />

          <div class="hidden flex-1 lg:block">
            <SearchBar compact :show-button="false" icon-only />
          </div>

          <div class="ms-auto flex items-center gap-2 sm:gap-4">
            <div class="hidden items-center gap-1 sm:flex">
              <button
                v-for="loc in locales"
                :key="loc.code"
                type="button"
                class="rounded px-2 py-1 text-xs font-medium text-navy-500 transition hover:bg-brand-50 hover:text-brand-600"
                :class="locale === loc.code ? 'bg-brand-50 text-brand-600' : ''"
                @click="switchLocale(loc.code)"
              >
                {{ loc.name }}
              </button>
            </div>

            <template v-if="isAuthenticated && user">
              <span class="hidden text-sm font-medium text-navy-700 sm:inline">
                {{ user.name }}
              </span>
              <button
                type="button"
                class="icon-accent-hover hidden items-center gap-1.5 text-sm font-medium sm:inline-flex"
                @click="logout()"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
                </svg>
                {{ t('auth.logout') }}
              </button>
            </template>
            <NuxtLink
              v-else
              :to="localePath('/login')"
              class="icon-accent-hover hidden items-center gap-1.5 text-sm font-medium sm:inline-flex"
            >
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
              {{ t('nav.login') }}
            </NuxtLink>

            <button
              type="button"
              class="icon-accent-hover relative flex h-9 w-9 items-center justify-center rounded-lg transition hover:bg-brand-50"
              :aria-label="t('nav.cart')"
            >
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              <span class="absolute -end-0.5 -top-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-brand-500 text-[10px] font-bold text-white">
                0
              </span>
            </button>

            <NuxtLink
              :to="localePath('/sell')"
              class="btn-accent whitespace-nowrap px-4 py-2 text-xs sm:px-5 sm:text-sm"
            >
              {{ t('nav.sellNow') }}
            </NuxtLink>
          </div>
        </div>

        <div class="mt-3 lg:hidden">
          <SearchBar compact :show-button="false" icon-only />
        </div>

        <CategoryNav
          v-if="categories?.length"
          :categories="categories"
          class="mt-3 hidden md:block"
        />
      </div>
    </header>

    <main class="flex-1">
      <slot />
    </main>

    <footer class="mt-auto bg-navy-900 text-white">
      <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:grid-cols-2 lg:grid-cols-5">
        <div class="lg:col-span-2">
          <AppLogo light />
          <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/60">
            {{ t('footer.about') }}
          </p>
          <div class="mt-5 flex gap-3">
            <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-brand-500 hover:text-white" aria-label="Facebook">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-brand-500 hover:text-white" aria-label="Instagram">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.226-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
            </a>
            <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-brand-500 hover:text-white" aria-label="Twitter">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
          </div>
        </div>

        <div>
          <p class="text-sm font-semibold uppercase tracking-wide">{{ t('footer.aboutHeading') }}</p>
          <ul class="mt-4 space-y-2.5 text-sm text-white/60">
            <li><a href="#" class="transition hover:text-white">{{ t('footer.ourStory') }}</a></li>
            <li><a href="#" class="transition hover:text-white">{{ t('footer.careers') }}</a></li>
            <li><a href="#" class="transition hover:text-white">{{ t('footer.press') }}</a></li>
          </ul>
        </div>

        <div>
          <p class="text-sm font-semibold uppercase tracking-wide">{{ t('footer.helpHeading') }}</p>
          <ul class="mt-4 space-y-2.5 text-sm text-white/60">
            <li><a href="#" class="transition hover:text-white">{{ t('footer.faq') }}</a></li>
            <li><a href="#" class="transition hover:text-white">{{ t('footer.shipping') }}</a></li>
            <li><a href="#" class="transition hover:text-white">{{ t('footer.returns') }}</a></li>
          </ul>
        </div>

        <div>
          <p class="text-sm font-semibold uppercase tracking-wide">{{ t('nav.categories') }}</p>
          <ul class="mt-4 space-y-2.5 text-sm text-white/60">
            <li v-for="cat in (categories ?? []).slice(0, 5)" :key="cat.id">
              <NuxtLink
                :to="localePath(`/categories/${cat.slug}`)"
                class="transition hover:text-white"
              >
                {{ locale === 'ar' && cat.name_ar ? cat.name_ar : cat.name }}
              </NuxtLink>
            </li>
          </ul>
        </div>
      </div>

      <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-6 sm:flex-row">
          <p class="text-xs text-white/40">
            © {{ new Date().getFullYear() }} {{ t('app.name') }}. {{ t('footer.rights') }}
          </p>
          <div class="flex items-center gap-3 text-white/40">
            <span class="rounded border border-white/20 px-2 py-0.5 text-[10px] font-semibold uppercase">Visa</span>
            <span class="rounded border border-white/20 px-2 py-0.5 text-[10px] font-semibold uppercase">MC</span>
            <span class="rounded border border-white/20 px-2 py-0.5 text-[10px] font-semibold uppercase">PayPal</span>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>
