import { defineStore } from 'pinia'
import { ref } from 'vue'
import { favoriteService } from '@/services/api'

export const useFavoriteStore = defineStore('favorite', () => {
  const favoriteRestaurants = ref([])
  const favoriteDishes = ref([])
  const loading = ref(false)
  const error = ref(null)

  async function fetchFavoriteRestaurants() {
    loading.value = true
    error.value = null
    try {
      const response = await favoriteService.getFavoriteRestaurants()
      favoriteRestaurants.value = response.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch favorite restaurants'
    } finally {
      loading.value = false
    }
  }

  async function fetchFavoriteDishes() {
    loading.value = true
    error.value = null
    try {
      const response = await favoriteService.getFavoriteDishes()
      favoriteDishes.value = response.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch favorite dishes'
    } finally {
      loading.value = false
    }
  }

  async function toggleRestaurant(restaurantId) {
    try {
      const response = await favoriteService.toggleRestaurant(restaurantId)
      await fetchFavoriteRestaurants()
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to toggle favorite'
      throw err
    }
  }

  async function toggleDish(menuItemId) {
    try {
      const response = await favoriteService.toggleDish(menuItemId)
      await fetchFavoriteDishes()
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to toggle favorite'
      throw err
    }
  }

  function isFavoriteRestaurant(restaurantId) {
    return favoriteRestaurants.value.some(r => r.id === restaurantId)
  }

  function isFavoriteDish(dishId) {
    return favoriteDishes.value.some(d => d.id === dishId)
  }

  function clearError() {
    error.value = null
  }

  return {
    favoriteRestaurants,
    favoriteDishes,
    loading,
    error,
    fetchFavoriteRestaurants,
    fetchFavoriteDishes,
    toggleRestaurant,
    toggleDish,
    isFavoriteRestaurant,
    isFavoriteDish,
    clearError,
  }
})
