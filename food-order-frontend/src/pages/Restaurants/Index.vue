<template>
  <AppLayout>
    <div v-if="loading" class="text-center py-12">
      <p class="text-gray-500">Loading restaurants...</p>
    </div>

    <div v-else>
      <!-- Filters -->
      <div class="mb-8">
        <input
          v-model="searchQuery"
          type="text"
          class="input w-full md:w-64"
          placeholder="Search restaurants..."
        />
      </div>

      <!-- Restaurants Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="restaurant in filteredRestaurants"
          :key="restaurant.id"
          class="card hover:shadow-lg transition cursor-pointer"
          @click="goToRestaurant(restaurant.id)"
        >
          <div class="bg-gradient-to-br from-amber-300 to-orange-300 h-48 rounded-lg mb-4 flex items-center justify-center">
            <span class="text-6xl">🍽️</span>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">{{ restaurant.name }}</h3>
          <p class="text-gray-600 mb-4 line-clamp-2">{{ restaurant.description }}</p>
          <div class="flex justify-between items-center">
            <div class="flex items-center gap-2">
              <span class="text-amber-600 font-semibold">⭐ 4.5</span>
              <span class="text-gray-500 text-sm">({{ Math.floor(Math.random() * 500) + 50 }} reviews)</span>
            </div>
            <button
              @click.stop="toggleFavoriteRestaurant(restaurant.id)"
              :class="isFavoriteRestaurant(restaurant.id) ? 'text-red-500' : 'text-gray-400'"
              class="text-2xl hover:scale-110 transition"
            >
              ❤️
            </button>
          </div>
        </div>
      </div>

      <div v-if="filteredRestaurants.length === 0" class="text-center py-12">
        <p class="text-gray-500">No restaurants found</p>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useRestaurantStore } from '@/stores/restaurant'
import { useFavoriteStore } from '@/stores/favorite'
import AppLayout from '@/layouts/AppLayout.vue'

const router = useRouter()
const restaurantStore = useRestaurantStore()
const favoriteStore = useFavoriteStore()

const restaurants = computed(() => restaurantStore.restaurants)
const loading = computed(() => restaurantStore.loading)
const searchQuery = ref('')

const filteredRestaurants = computed(() => {
  if (!searchQuery.value) return restaurants.value
  return restaurants.value.filter(r =>
    r.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
    r.description?.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
})

onMounted(async () => {
  await restaurantStore.fetchRestaurants()
  await favoriteStore.fetchFavoriteRestaurants()
})

const goToRestaurant = (id) => {
  router.push(`/restaurants/${id}`)
}

const isFavoriteRestaurant = (id) => {
  return favoriteStore.isFavoriteRestaurant(id)
}

const toggleFavoriteRestaurant = async (id) => {
  try {
    await favoriteStore.toggleRestaurant(id)
  } catch (err) {
    console.error(err)
  }
}
</script>
