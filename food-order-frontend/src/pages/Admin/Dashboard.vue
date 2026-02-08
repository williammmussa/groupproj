<template>
  <AppLayout>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      <div class="card">
        <p class="text-gray-600 text-sm">Total Orders</p>
        <p class="text-3xl font-bold text-amber-600">{{ adminStore.allOrders.length }}</p>
      </div>
      <div class="card">
        <p class="text-gray-600 text-sm">Pending</p>
        <p class="text-3xl font-bold text-yellow-600">
          {{ adminStore.allOrders.filter(o => o.status === 'pending').length }}
        </p>
      </div>
      <div class="card">
        <p class="text-gray-600 text-sm">Preparing</p>
        <p class="text-3xl font-bold text-blue-600">
          {{ adminStore.allOrders.filter(o => o.status === 'preparing').length }}
        </p>
      </div>
      <div class="card">
        <p class="text-gray-600 text-sm">Delivered</p>
        <p class="text-3xl font-bold text-green-600">
          {{ adminStore.allOrders.filter(o => o.status === 'delivered').length }}
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <router-link to="/admin/orders" class="card p-8 text-center hover:shadow-lg transition cursor-pointer">
        <p class="text-5xl mb-4">📦</p>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Manage Orders</h2>
        <p class="text-gray-600">View and update order statuses</p>
      </router-link>

      <router-link to="/admin/restaurants" class="card p-8 text-center hover:shadow-lg transition cursor-pointer">
        <p class="text-5xl mb-4">🍽️</p>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Manage Restaurants</h2>
        <p class="text-gray-600">Create, edit, and manage restaurants</p>
      </router-link>

      <router-link to="/admin/menu-items" class="card p-8 text-center hover:shadow-lg transition cursor-pointer">
        <p class="text-5xl mb-4">🍕</p>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Manage Menu Items</h2>
        <p class="text-gray-600">Create and assign menu items to restaurants</p>
      </router-link>
    </div>
  </AppLayout>
</template>

<script setup>
import { onMounted } from 'vue'
import { useAdminStore } from '@/stores/admin'
import AppLayout from '@/layouts/AppLayout.vue'

const adminStore = useAdminStore()

onMounted(async () => {
  await adminStore.fetchAllOrders()
})
</script>
