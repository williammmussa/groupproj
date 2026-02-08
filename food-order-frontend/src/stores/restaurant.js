import { defineStore } from 'pinia'
import { ref } from 'vue'
import { restaurantService, menuService } from '@/services/api'

export const useRestaurantStore = defineStore('restaurant', () => {
  const restaurants = ref([])
  const currentRestaurant = ref(null)
  const menuItems = ref([])
  const loading = ref(false)
  const error = ref(null)

  async function fetchRestaurants() {
    loading.value = true
    error.value = null
    try {
      const response = await restaurantService.getRestaurants()
      restaurants.value = response.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch restaurants'
    } finally {
      loading.value = false
    }
  }

  async function fetchRestaurant(id) {
    loading.value = true
    error.value = null
    try {
      const response = await restaurantService.getRestaurant(id)
      currentRestaurant.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch restaurant'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function fetchMenuItems() {
    loading.value = true
    error.value = null
    try {
      const response = await menuService.getMenuItems()
      menuItems.value = response.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch menu items'
    } finally {
      loading.value = false
    }
  }

  async function createRestaurant(data) {
    loading.value = true
    error.value = null
    try {
      const response = await restaurantService.createRestaurant(data)
      restaurants.value.push(response.data)
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create restaurant'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function updateRestaurant(id, data) {
    loading.value = true
    error.value = null
    try {
      const response = await restaurantService.updateRestaurant(id, data)
      const index = restaurants.value.findIndex(r => r.id === id)
      if (index !== -1) {
        restaurants.value[index] = response.data
      }
      currentRestaurant.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update restaurant'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function deleteRestaurant(id) {
    loading.value = true
    error.value = null
    try {
      await restaurantService.deleteRestaurant(id)
      restaurants.value = restaurants.value.filter(r => r.id !== id)
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete restaurant'
      throw err
    } finally {
      loading.value = false
    }
  }

  function clearError() {
    error.value = null
  }

  return {
    restaurants,
    currentRestaurant,
    menuItems,
    loading,
    error,
    fetchRestaurants,
    fetchRestaurant,
    fetchMenuItems,
    createRestaurant,
    updateRestaurant,
    deleteRestaurant,
    clearError,
  }
})
