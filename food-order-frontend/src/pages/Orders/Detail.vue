<template>
  <AppLayout>
    <div v-if="loading" class="text-center py-12">
      <p class="text-gray-500">Loading order...</p>
    </div>

    <div v-else-if="order">
      <!-- Order Header -->
      <div class="card mb-8">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h1 class="text-3xl font-bold text-gray-900">Order #{{ order.id }}</h1>
            <p class="text-gray-600">{{ formatDate(order.created_at) }}</p>
          </div>
          <span
            :class="getStatusColor(order.status)"
            class="badge text-lg px-4 py-2"
          >
            {{ order.status.charAt(0).toUpperCase() + order.status.slice(1) }}
          </span>
        </div>

        <!-- Status Timeline -->
        <div class="mt-8">
          <div class="flex items-center gap-4">
            <div :class="order.status !== 'pending' ? 'bg-green-500' : 'bg-gray-300'" class="w-3 h-3 rounded-full"></div>
            <span class="text-gray-700">Order Placed</span>
          </div>
          <div class="ml-1.5 h-4 w-0.5 bg-gray-300 my-2"></div>
          <div :class="['pending', 'preparing', 'ready', 'delivered'].includes(order.status) ? 'bg-green-500' : 'bg-gray-300'" class="w-3 h-3 rounded-full"></div>
          <span class="text-gray-700">Being Prepared</span>
          <div class="ml-1.5 h-4 w-0.5 bg-gray-300 my-2"></div>
          <div :class="['ready', 'delivered'].includes(order.status) ? 'bg-green-500' : 'bg-gray-300'" class="w-3 h-3 rounded-full"></div>
          <span class="text-gray-700">Ready for Pickup</span>
          <div class="ml-1.5 h-4 w-0.5 bg-gray-300 my-2"></div>
          <div :class="order.status === 'delivered' ? 'bg-green-500' : 'bg-gray-300'" class="w-3 h-3 rounded-full"></div>
          <span class="text-gray-700">Delivered</span>
        </div>
      </div>

      <!-- Order Details -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Items & Restaurant -->
        <div class="lg:col-span-2 space-y-8">
          <!-- Restaurant Info -->
          <div class="card">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Restaurant</h2>
            <div class="flex justify-between items-start">
              <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ order.restaurant?.name }}</h3>
                <p class="text-gray-600">{{ order.restaurant?.description }}</p>
              </div>
              <span class="text-3xl">🍽️</span>
            </div>
          </div>

          <!-- Order Items -->
          <div class="card">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Order Items</h2>
            <div class="space-y-4">
              <div
                v-for="item in order.order_items"
                :key="item.id"
                class="flex justify-between items-center p-4 bg-gray-50 rounded-lg"
              >
                <div>
                  <p class="font-semibold text-gray-900">{{ item.menu_item?.name }}</p>
                  <p class="text-gray-600 text-sm">Qty: {{ item.quantity }}</p>
                </div>
                <p class="font-semibold text-amber-600">${{ (item.price * item.quantity).toFixed(2) }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Delivery & Summary -->
        <div class="space-y-8">
          <!-- Delivery Address -->
          <div class="card">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Delivery Address</h2>
            <div class="text-gray-700 space-y-1">
              <p class="font-semibold">{{ order.address?.name }}</p>
              <p>{{ order.address?.street }}</p>
              <p>{{ order.address?.city }}, {{ order.address?.state }} {{ order.address?.zip }}</p>
            </div>
          </div>

          <!-- Order Summary -->
          <div class="card">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Summary</h2>
            <div class="space-y-3 pb-4 border-b border-gray-200">
              <div class="flex justify-between text-gray-600">
                <span>Subtotal</span>
                <span>${{ (order.subtotal || 0).toFixed(2) }}</span>
              </div>
              <div class="flex justify-between text-gray-600">
                <span>Tax</span>
                <span>${{ (order.tax || 0).toFixed(2) }}</span>
              </div>
              <div class="flex justify-between text-gray-600">
                <span>Delivery</span>
                <span>Free</span>
              </div>
            </div>
            <div class="flex justify-between items-center mt-4">
              <span class="font-bold text-gray-900">Total</span>
              <span class="text-2xl font-bold text-amber-600">${{ (order.total || 0).toFixed(2) }}</span>
            </div>
          </div>

          <!-- Special Instructions -->
          <div v-if="order.special_instructions" class="card">
            <h2 class="text-lg font-bold text-gray-900 mb-3">Special Instructions</h2>
            <p class="text-gray-700">{{ order.special_instructions }}</p>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <p class="text-gray-500">Order not found</p>
      <router-link to="/orders" class="btn btn-primary mt-4">
        Back to Orders
      </router-link>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useOrderStore } from '@/stores/order'
import AppLayout from '@/layouts/AppLayout.vue'

const route = useRoute()
const router = useRouter()
const orderStore = useOrderStore()

const loading = ref(false)
const order = computed(() => orderStore.currentOrder)

onMounted(async () => {
  loading.value = true
  try {
    await orderStore.fetchOrder(route.params.id)
  } finally {
    loading.value = false
  }
})

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

const getStatusColor = (status) => {
  const colors = {
    pending: 'badge-warning',
    confirmed: 'badge-primary',
    preparing: 'badge-warning',
    ready: 'badge-success',
    delivered: 'badge-success',
    cancelled: 'badge-error',
  }
  return colors[status] || 'badge-primary'
}
</script>
