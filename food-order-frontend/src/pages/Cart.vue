<template>
  <AppLayout>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Cart Items -->
      <div class="lg:col-span-2">
        <div v-if="cartStore.items.length === 0" class="card py-12 text-center">
          <p class="text-gray-500 mb-4">Your cart is empty</p>
          <router-link to="/restaurants" class="btn btn-primary">
            Continue Shopping
          </router-link>
        </div>

        <div v-else class="space-y-4">
          <div
            v-for="item in cartStore.items"
            :key="item.id"
            class="card flex justify-between items-center"
          >
            <div class="flex-1">
              <h3 class="text-lg font-bold text-gray-900">{{ item.menu_item?.name }}</h3>
              <p class="text-gray-600">{{ item.restaurant?.name }}</p>
              <p class="text-amber-600 font-semibold mt-2">${{ item.price }}</p>
            </div>

            <div class="flex items-center gap-4">
              <div class="flex items-center border border-gray-300 rounded">
                <button
                  @click="updateQuantity(item.id, item.quantity - 1)"
                  class="px-3 py-1 text-gray-600 hover:bg-gray-100"
                >
                  −
                </button>
                <span class="px-4 py-1">{{ item.quantity }}</span>
                <button
                  @click="updateQuantity(item.id, item.quantity + 1)"
                  class="px-3 py-1 text-gray-600 hover:bg-gray-100"
                >
                  +
                </button>
              </div>

              <button
                @click="removeFromCart(item.id)"
                class="btn btn-danger p-2"
              >
                🗑️
              </button>
            </div>
          </div>

          <div class="mt-6">
            <button
              @click="clearCart"
              class="btn btn-secondary w-full"
            >
              Clear Cart
            </button>
          </div>
        </div>
      </div>

      <!-- Order Summary -->
      <div v-if="cartStore.items.length > 0" class="card h-fit sticky top-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>

        <div class="space-y-4 mb-6 pb-6 border-b border-gray-200">
          <div class="flex justify-between text-gray-600">
            <span>Subtotal</span>
            <span>${{ cartStore.subTotal.toFixed(2) }}</span>
          </div>
          <div class="flex justify-between text-gray-600">
            <span>Tax (10%)</span>
            <span>${{ cartStore.tax.toFixed(2) }}</span>
          </div>
          <div class="flex justify-between text-gray-600">
            <span>Delivery</span>
            <span>Free</span>
          </div>
        </div>

        <div class="flex justify-between items-center mb-6">
          <span class="text-lg font-bold text-gray-900">Total</span>
          <span class="text-2xl font-bold text-amber-600">${{ cartStore.total.toFixed(2) }}</span>
        </div>

        <router-link to="/checkout" class="btn btn-primary w-full text-center block">
          Proceed to Checkout
        </router-link>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { onMounted } from 'vue'
import { useCartStore } from '@/stores/cart'
import AppLayout from '@/layouts/AppLayout.vue'

const cartStore = useCartStore()

onMounted(async () => {
  await cartStore.fetchCart()
})

const updateQuantity = async (itemId, quantity) => {
  if (quantity <= 0) {
    removeFromCart(itemId)
    return
  }
  try {
    await cartStore.updateCartItem(itemId, quantity)
  } catch (err) {
    console.error(err)
  }
}

const removeFromCart = async (itemId) => {
  try {
    await cartStore.removeFromCart(itemId)
  } catch (err) {
    console.error(err)
  }
}

const clearCart = async () => {
  if (confirm('Are you sure you want to clear your cart?')) {
    try {
      await cartStore.clearCart()
    } catch (err) {
      console.error(err)
    }
  }
}
</script>
