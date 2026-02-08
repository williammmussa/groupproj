import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { cartService } from '@/services/api'

export const useCartStore = defineStore('cart', () => {
  const items = ref([])
  const loading = ref(false)
  const error = ref(null)

  const itemCount = computed(() => items.value.length)

  const subTotal = computed(() => {
    return items.value.reduce((total, item) => total + (item.price * item.quantity), 0)
  })

  const tax = computed(() => {
    return subTotal.value * 0.1 // 10% tax
  })

  const total = computed(() => {
    return subTotal.value + tax.value
  })

  async function fetchCart() {
    loading.value = true
    error.value = null
    try {
      const response = await cartService.getCart()
      items.value = response.data.items || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch cart'
    } finally {
      loading.value = false
    }
  }

  async function addToCart(menuItemId, quantity = 1) {
    loading.value = true
    error.value = null
    try {
      const response = await cartService.addToCart({
        menu_item_id: menuItemId,
        quantity,
      })
      items.value = response.data.items || []
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to add item to cart'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function updateCartItem(cartItemId, quantity) {
    loading.value = true
    error.value = null
    try {
      const response = await cartService.updateCartItem(cartItemId, { quantity })
      items.value = response.data.items || []
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update cart item'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function removeFromCart(cartItemId) {
    loading.value = true
    error.value = null
    try {
      const response = await cartService.removeFromCart(cartItemId)
      items.value = response.data.items || []
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to remove item from cart'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function clearCart() {
    loading.value = true
    error.value = null
    try {
      await cartService.clearCart()
      items.value = []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to clear cart'
      throw err
    } finally {
      loading.value = false
    }
  }

  function clearError() {
    error.value = null
  }

  return {
    items,
    loading,
    error,
    itemCount,
    subTotal,
    tax,
    total,
    fetchCart,
    addToCart,
    updateCartItem,
    removeFromCart,
    clearCart,
    clearError,
  }
})
