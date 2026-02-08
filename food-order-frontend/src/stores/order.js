import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { orderService, addressService } from '@/services/api'

export const useOrderStore = defineStore('order', () => {
  const orders = ref([])
  const currentOrder = ref(null)
  const addresses = ref([])
  const loading = ref(false)
  const error = ref(null)

  const orderCount = computed(() => orders.value.length)

  async function fetchOrders() {
    loading.value = true
    error.value = null
    try {
      const response = await orderService.getOrders()
      orders.value = response.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch orders'
    } finally {
      loading.value = false
    }
  }

  async function fetchOrder(id) {
    loading.value = true
    error.value = null
    try {
      const response = await orderService.getOrder(id)
      currentOrder.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch order'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function createOrder(data) {
    loading.value = true
    error.value = null
    try {
      const response = await orderService.createOrder(data)
      orders.value.unshift(response.data)
      currentOrder.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create order'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function fetchAddresses() {
    loading.value = true
    error.value = null
    try {
      const response = await addressService.getAddresses()
      addresses.value = response.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch addresses'
    } finally {
      loading.value = false
    }
  }

  async function createAddress(data) {
    loading.value = true
    error.value = null
    try {
      const response = await addressService.createAddress(data)
      addresses.value.push(response.data)
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create address'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function updateAddress(id, data) {
    loading.value = true
    error.value = null
    try {
      const response = await addressService.updateAddress(id, data)
      const index = addresses.value.findIndex(a => a.id === id)
      if (index !== -1) {
        addresses.value[index] = response.data
      }
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update address'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function deleteAddress(id) {
    loading.value = true
    error.value = null
    try {
      await addressService.deleteAddress(id)
      addresses.value = addresses.value.filter(a => a.id !== id)
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete address'
      throw err
    } finally {
      loading.value = false
    }
  }

  function clearError() {
    error.value = null
  }

  return {
    orders,
    currentOrder,
    addresses,
    loading,
    error,
    orderCount,
    fetchOrders,
    fetchOrder,
    createOrder,
    fetchAddresses,
    createAddress,
    updateAddress,
    deleteAddress,
    clearError,
  }
})
