<template>
  <AppLayout>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Manage Orders</h1>

    <div v-if="loading" class="text-center py-12">
      <p class="text-gray-500">Loading orders...</p>
    </div>

    <div v-else-if="filteredOrders.length === 0" class="card py-12 text-center">
      <p class="text-gray-500">No orders found</p>
    </div>

    <div v-else class="space-y-4">
      <!-- Filters -->
      <div class="flex gap-4 mb-6 flex-wrap">
        <button
          v-for="status in statuses"
          :key="status"
          @click="selectedStatus = selectedStatus === status ? null : status"
          :class="selectedStatus === status ? 'btn-primary' : 'btn-secondary'"
          class="btn"
        >
          {{ status }}
        </button>
      </div>

      <!-- Orders Table -->
      <div class="overflow-x-auto card">
        <table class="w-full">
          <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Order ID</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Customer</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Restaurant</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Total</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="order in filteredOrders" :key="order.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 text-sm font-semibold text-gray-900">#{{ order.id }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ order.user?.name }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ order.restaurant?.name }}</td>
              <td class="px-6 py-4 text-sm font-semibold text-amber-600">${{ order.total?.toFixed(2) }}</td>
              <td class="px-6 py-4 text-sm">
                <select
                  :value="order.status"
                  @change="updateStatus(order.id, $event.target.value)"
                  class="border border-gray-300 rounded px-3 py-1 text-sm"
                >
                  <option value="pending">Pending</option>
                  <option value="confirmed">Confirmed</option>
                  <option value="preparing">Preparing</option>
                  <option value="ready">Ready</option>
                  <option value="delivered">Delivered</option>
                  <option value="cancelled">Cancelled</option>
                </select>
              </td>
              <td class="px-6 py-4 text-sm">
                <router-link
                  :to="`/orders/${order.id}`"
                  class="text-amber-600 hover:text-amber-700 font-semibold"
                >
                  View
                </router-link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAdminStore } from '@/stores/admin'
import AppLayout from '@/layouts/AppLayout.vue'

const adminStore = useAdminStore()

const statuses = ['pending', 'confirmed', 'preparing', 'ready', 'delivered', 'cancelled']
const selectedStatus = ref(null)
const loading = ref(false)

const filteredOrders = computed(() => {
  if (!selectedStatus.value) return adminStore.allOrders
  return adminStore.allOrders.filter(o => o.status === selectedStatus.value)
})

onMounted(async () => {
  loading.value = true
  try {
    await adminStore.fetchAllOrders()
  } finally {
    loading.value = false
  }
})

const updateStatus = async (orderId, status) => {
  try {
    await adminStore.updateOrderStatus(orderId, status)
  } catch (err) {
    alert('Failed to update order status')
  }
}
</script>
