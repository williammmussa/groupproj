import { defineStore } from 'pinia'
import { ref } from 'vue'
import { adminService } from '@/services/api'

export const useAdminStore = defineStore('admin', () => {
  const allOrders = ref([])
  const restaurantOrders = ref([])
  const loading = ref(false)
  const error = ref(null)

  async function fetchAllOrders(params = {}) {
    loading.value = true
    error.value = null
    try {
      const response = await adminService.getAllOrders(params)
      allOrders.value = response.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch orders'
    } finally {
      loading.value = false
    }
  }

  async function fetchRestaurantOrders(restaurantId) {
    loading.value = true
    error.value = null
    try {
      const response = await adminService.getRestaurantOrders(restaurantId)
      restaurantOrders.value = response.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch restaurant orders'
    } finally {
      loading.value = false
    }
  }

  async function updateOrderStatus(orderId, status) {
    loading.value = true
    error.value = null
    try {
      const response = await adminService.updateOrderStatus(orderId, { status })
      // Update in both arrays
      const index1 = allOrders.value.findIndex(o => o.id === orderId)
      if (index1 !== -1) {
        allOrders.value[index1].status = status
      }
      const index2 = restaurantOrders.value.findIndex(o => o.id === orderId)
      if (index2 !== -1) {
        restaurantOrders.value[index2].status = status
      }
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update order status'
      throw err
    } finally {
      loading.value = false
    }
  }

  function clearError() {
    error.value = null
  }

  return {
    allOrders,
    restaurantOrders,
    loading,
    error,
    fetchAllOrders,
    fetchRestaurantOrders,
    updateOrderStatus,
    clearError,
  }
})
