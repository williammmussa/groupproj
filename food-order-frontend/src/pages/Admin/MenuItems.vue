<template>
  <AppLayout>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Manage Menu Items</h1>

    <div class="mb-8 flex justify-between items-center">
      <input
        v-model="searchQuery"
        type="text"
        class="input w-full max-w-md"
        placeholder="Search menu items..."
      />
      <router-link to="/admin/menu-items/create" class="btn btn-primary ml-4">
        + Create Menu Item
      </router-link>
    </div>

    <div v-if="loading" class="text-center py-12">
      <p class="text-gray-500">Loading menu items...</p>
    </div>

    <div v-else-if="filteredMenuItems.length === 0" class="card py-12 text-center">
      <p class="text-gray-500">No menu items found</p>
    </div>

    <div v-else class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="border-b border-gray-200">
            <th class="text-left py-3 px-4 font-semibold text-gray-900">Image</th>
            <th class="text-left py-3 px-4 font-semibold text-gray-900">Name</th>
            <th class="text-left py-3 px-4 font-semibold text-gray-900">Description</th>
            <th class="text-left py-3 px-4 font-semibold text-gray-900">Restaurant</th>
            <th class="text-left py-3 px-4 font-semibold text-gray-900">Price</th>
            <th class="text-left py-3 px-4 font-semibold text-gray-900">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in filteredMenuItems" :key="item.id" class="border-b border-gray-100 hover:bg-gray-50">
            <td class="py-3 px-4">
              <div v-if="item.image" class="w-12 h-12 rounded-lg overflow-hidden bg-gray-200">
                <img :src="item.image" :alt="item.name" class="w-full h-full object-cover" />
              </div>
              <div v-else class="w-12 h-12 rounded-lg bg-gray-200 flex items-center justify-center text-gray-400">
                🍽️
              </div>
            </td>
            <td class="py-3 px-4 text-gray-900 font-medium">{{ item.name }}</td>
            <td class="py-3 px-4 text-gray-600 text-sm max-w-xs truncate">{{ item.description }}</td>
            <td class="py-3 px-4 text-gray-600 text-sm">{{ item.restaurant?.name || 'Unassigned' }}</td>
            <td class="py-3 px-4 text-gray-900 font-semibold">${{ item.price }}</td>
            <td class="py-3 px-4">
              <div class="flex gap-2">
                <router-link
                  :to="`/admin/menu-items/${item.id}/edit`"
                  class="btn btn-secondary text-sm"
                >
                  Edit
                </router-link>
                <button
                  @click="deleteMenuItem(item.id)"
                  class="btn btn-danger text-sm"
                >
                  Delete
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { menuService } from '@/services/api'
import AppLayout from '@/layouts/AppLayout.vue'

const searchQuery = ref('')
const loading = ref(false)
const menuItems = ref([])

const filteredMenuItems = computed(() => {
  if (!searchQuery.value) return menuItems.value
  return menuItems.value.filter(item =>
    item.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
    item.description?.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
    item.restaurant?.name?.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
})

onMounted(async () => {
  loading.value = true
  try {
    const response = await menuService.getMenuItems()
    menuItems.value = response.data || []
  } catch (err) {
    console.error('Failed to load menu items:', err)
    alert('Failed to load menu items')
  } finally {
    loading.value = false
  }
})

const deleteMenuItem = async (id) => {
  if (confirm('Are you sure you want to delete this menu item?')) {
    try {
      await menuService.deleteMenuItem(id)
      menuItems.value = menuItems.value.filter(item => item.id !== id)
      alert('Menu item deleted successfully')
    } catch (err) {
      console.error('Failed to delete menu item:', err)
      alert('Failed to delete menu item')
    }
  }
}
</script>
