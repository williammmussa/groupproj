<template>
  <AppLayout>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">My Profile</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <div class="lg:col-span-2">
        <!-- User Info -->
        <div class="card mb-8">
          <h2 class="text-2xl font-bold text-gray-900 mb-6">Account Information</h2>

          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
              <p class="text-gray-900 font-semibold">{{ authStore.user?.name }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
              <p class="text-gray-900 font-semibold">{{ authStore.user?.email }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
              <p class="text-gray-900 font-semibold capitalize">{{ authStore.user?.role }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Member Since</label>
              <p class="text-gray-900 font-semibold">
                {{ formatDate(authStore.user?.created_at) }}
              </p>
            </div>
          </div>
        </div>

        <!-- Order History Summary -->
        <div class="card">
          <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Summary</h2>

          <div class="grid grid-cols-3 gap-4">
            <div class="p-4 bg-amber-50 rounded-lg">
              <p class="text-gray-600 text-sm">Total Orders</p>
              <p class="text-2xl font-bold text-amber-600">{{ orderStore.orders.length }}</p>
            </div>
            <div class="p-4 bg-green-50 rounded-lg">
              <p class="text-gray-600 text-sm">Delivered</p>
              <p class="text-2xl font-bold text-green-600">
                {{ orderStore.orders.filter(o => o.status === 'delivered').length }}
              </p>
            </div>
            <div class="p-4 bg-blue-50 rounded-lg">
              <p class="text-gray-600 text-sm">Pending</p>
              <p class="text-2xl font-bold text-blue-600">
                {{ orderStore.orders.filter(o => ['pending', 'confirmed', 'preparing', 'ready'].includes(o.status)).length }}
              </p>
            </div>
          </div>

          <router-link to="/orders" class="btn btn-primary w-full mt-6">
            View All Orders
          </router-link>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="space-y-4">
        <router-link to="/cart" class="card p-4 text-center hover:shadow-lg transition cursor-pointer block">
          <span class="text-4xl mb-2 block">🛒</span>
          <p class="font-semibold text-gray-900">Shopping Cart</p>
        </router-link>

        <router-link to="/addresses" class="card p-4 text-center hover:shadow-lg transition cursor-pointer block">
          <span class="text-4xl mb-2 block">📍</span>
          <p class="font-semibold text-gray-900">My Addresses</p>
        </router-link>

        <router-link to="/favorites" class="card p-4 text-center hover:shadow-lg transition cursor-pointer block">
          <span class="text-4xl mb-2 block">⭐</span>
          <p class="font-semibold text-gray-900">Favorites</p>
        </router-link>

        <div v-if="authStore.isAdmin" class="space-y-4 border-t border-gray-200 pt-4 mt-4">
          <p class="font-semibold text-gray-900">Admin Panel</p>
          <router-link to="/admin" class="card p-4 text-center hover:shadow-lg transition cursor-pointer block">
            <span class="text-4xl mb-2 block">📊</span>
            <p class="font-semibold text-gray-900">Dashboard</p>
          </router-link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useOrderStore } from '@/stores/order'
import AppLayout from '@/layouts/AppLayout.vue'

const authStore = useAuthStore()
const orderStore = useOrderStore()

onMounted(async () => {
  await orderStore.fetchOrders()
})

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}
</script>
