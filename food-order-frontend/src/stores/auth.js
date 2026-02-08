import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { authService } from '@/services/api'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const token = ref(localStorage.getItem('auth_token') || null)
  const loading = ref(false)
  const error = ref(null)

  const isAuthenticated = computed(() => !!token.value && !!user.value)

  const isAdmin = computed(() => user.value?.role === 'admin')

  const isRestaurantOwner = computed(() => user.value?.role === 'restaurant')

  async function register(name, email, password, passwordConfirm) {
    loading.value = true
    error.value = null
    try {
      const response = await authService.register({
        name,
        email,
        password,
        password_confirmation: passwordConfirm,
      })
      token.value = response.data.token
      user.value = response.data.user
      authService.setToken(token.value)
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Registration failed'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function login(email, password) {
    loading.value = true
    error.value = null
    try {
      const response = await authService.login(email, password)
      token.value = response.data.token
      user.value = response.data.user
      authService.setToken(token.value)
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Login failed'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function restoreSession() {
    if (!token.value) return
    
    loading.value = true
    try {
      const response = await authService.getUser()
      user.value = response.data.user
    } catch (err) {
      token.value = null
      user.value = null
      authService.clearToken()
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    loading.value = true
    try {
      await authService.logout()
      token.value = null
      user.value = null
      authService.clearToken()
    } catch (err) {
      console.error(err)
    } finally {
      loading.value = false
    }
  }

  function clearError() {
    error.value = null
  }

  return {
    user,
    token,
    loading,
    error,
    isAuthenticated,
    isAdmin,
    isRestaurantOwner,
    register,
    login,
    restoreSession,
    logout,
    clearError,
  }
})
