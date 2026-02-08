<template>
  <AppLayout>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Manage Restaurants</h1>

    <div class="mb-8 flex justify-between items-center">
      <input
        v-model="searchQuery"
        type="text"
        class="input w-full max-w-md"
        placeholder="Search restaurants..."
      />
      <router-link to="/restaurants/create" class="btn btn-primary ml-4">
        + Create Restaurant
      </router-link>
    </div>

    <div v-if="loading" class="text-center py-12">
      <p class="text-gray-500">Loading restaurants...</p>
    </div>

    <div v-else-if="filteredRestaurants.length === 0" class="card py-12 text-center">
      <p class="text-gray-500">No restaurants found</p>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="restaurant in filteredRestaurants"
        :key="restaurant.id"
        class="card hover:shadow-lg transition"
      >
        <div class="bg-gradient-to-br from-amber-300 to-orange-300 h-40 rounded-lg mb-4 flex items-center justify-center">
          <span class="text-5xl">🍽️</span>
        </div>

        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ restaurant.name }}</h3>
        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ restaurant.description }}</p>

        <div class="space-y-2">
          <p class="text-sm text-gray-600">
            Owner: <span class="font-semibold">{{ restaurant.owner?.name }}</span>
          </p>
          <p class="text-sm text-gray-600">
            Orders: <span class="font-semibold">{{ restaurant.orders_count || 0 }}</span>
          </p>
        </div>

        <div class="flex gap-2 mt-4">
          <router-link
            :to="`/restaurants/${restaurant.id}`"
            class="btn btn-secondary flex-1 text-center text-sm"
          >
            View
          </router-link>
          <button
            @click="deleteRestaurant(restaurant.id)"
            class="btn btn-danger flex-1 text-sm"
          >
            Delete
          </button>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRestaurantStore } from '@/stores/restaurant'
import AppLayout from '@/layouts/AppLayout.vue'

const restaurantStore = useRestaurantStore()

const searchQuery = ref('')
const loading = ref(false)

const filteredRestaurants = computed(() => {
  if (!searchQuery.value) return restaurantStore.restaurants
  return restaurantStore.restaurants.filter(r =>
    r.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
    r.description?.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
})

onMounted(async () => {
  loading.value = true
  try {
    await restaurantStore.fetchRestaurants()
  } finally {
    loading.value = false
  }
})

const deleteRestaurant = async (id) => {
  if (confirm('Are you sure you want to delete this restaurant?')) {
    try {
      await restaurantStore.deleteRestaurant(id)
    } catch (err) {
      alert('Failed to delete restaurant')
    }
  }
}
</script>
