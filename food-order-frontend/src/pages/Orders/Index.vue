<template>
  <AppLayout>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">My Orders</h1>

    <div v-if="loading" class="text-center py-12">
      <p class="text-gray-500">Loading orders...</p>
    </div>

    <div v-else-if="orderStore.orders.length === 0" class="card py-12 text-center">
      <p class="text-gray-500 mb-4">No orders yet</p>
      <router-link to="/restaurants" class="btn btn-primary">
        Start Ordering
      </router-link>
    </div>

    <div v-else class="space-y-6">
      <div
        v-for="order in orderStore.orders"
        :key="order.id"
        class="card cursor-pointer hover:shadow-lg transition"
        @click="goToOrder(order.id)"
      >
        <div class="flex justify-between items-start mb-4">
          <div>
            <h3 class="text-lg font-bold text-gray-900">Order #{{ order.id }}</h3>
            <p class="text-gray-600 text-sm">{{ formatDate(order.created_at) }}</p>
          </div>
          <span
            :class="getStatusColor(order.status)"
            class="badge"
          >
            {{ order.status.charAt(0).toUpperCase() + order.status.slice(1) }}
          </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 py-4 border-y border-gray-200">
          <div>
            <p class="text-gray-600 text-sm">Items</p>
            <p class="font-semibold">{{ order.order_items?.length || 0 }}</p>
          </div>
          <div>
            <p class="text-gray-600 text-sm">Total</p>
            <p class="font-semibold text-amber-600">${{ order.total?.toFixed(2) || '0.00' }}</p>
          </div>
          <div>
            <p class="text-gray-600 text-sm">Restaurant</p>
            <p class="font-semibold">{{ order.restaurant?.name || 'N/A' }}</p>
          </div>
          <div>
            <p class="text-gray-600 text-sm">Delivery</p>
            <p class="font-semibold">{{ order.address?.city || 'N/A' }}</p>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useOrderStore } from '@/stores/order'
import AppLayout from '@/layouts/AppLayout.vue'

const router = useRouter()
const orderStore = useOrderStore()
const loading = ref(false)

onMounted(async () => {
  loading.value = true
  try {
    await orderStore.fetchOrders()
  } finally {
    loading.value = false
  }
})

const goToOrder = (id) => {
  router.push(`/orders/${id}`)
}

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
