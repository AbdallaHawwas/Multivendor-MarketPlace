import type { AuthUser } from '~/types/api'
import { formatApiError, getApiStatus } from '~/utils/api'

export function useAuth() {
  const api = useApi()
  const { localePath } = useAppPath()
  const { t } = useI18n()
  const router = useRouter()

  const user = useState<AuthUser | null>('auth-user', () => null)
  const loading = useState('auth-loading', () => false)
  const initialized = useState('auth-initialized', () => false)

  const isAuthenticated = computed(() => user.value !== null)

  async function fetchUser() {
    if (useRuntimeConfig().public.useMockData) {
      initialized.value = true
      return null
    }

    loading.value = true

    try {
      const response = await api.auth.me()
      user.value = response.user
      return response.user
    } catch {
      user.value = null
      return null
    } finally {
      loading.value = false
      initialized.value = true
    }
  }

  async function login(email: string, password: string, remember = false) {
    loading.value = true

    try {
      const response = await api.auth.login({ email, password, remember })
      user.value = response.user
      return response.user
    } catch (error) {
      throw new Error(formatApiError(error, t('auth.loginFailed')))
    } finally {
      loading.value = false
    }
  }

  async function register(payload: {
    name: string
    email: string
    phone: string
    password: string
    password_confirmation: string
  }) {
    loading.value = true

    try {
      const response = await api.auth.register(payload)
      user.value = response.user
      return response.user
    } catch (error) {
      throw new Error(formatApiError(error, t('auth.signupFailed')))
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    loading.value = true

    try {
      await api.auth.logout()
    } catch {
      // Session may already be expired.
    } finally {
      user.value = null
      loading.value = false
      await router.push(localePath('/'))
    }
  }

  function requireAuth(redirectTo = '/login') {
    if (!isAuthenticated.value) {
      return navigateTo(localePath(redirectTo))
    }
  }

  return {
    user,
    loading,
    initialized,
    isAuthenticated,
    fetchUser,
    login,
    register,
    logout,
    requireAuth,
    getApiStatus,
  }
}
