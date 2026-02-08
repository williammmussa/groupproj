<template>
  <AppLayout>
    <!-- Hero Section -->
    <div v-if="!authStore.isAuthenticated" class="bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-lg p-12 mb-12">
      <h1 class="text-4xl font-bold mb-4">Order Your Favorite Food</h1>
      <p class="text-lg mb-6">Fast delivery, fresh food, best prices</p>
      <router-link to="/register" class="btn btn-secondary">
        Get Started
      </router-link>
    </div>

    <!-- Welcome Section -->
    <div v-else class="mb-12">
      <h1 class="text-4xl font-bold text-gray-900 mb-2">
        Welcome, {{ authStore.user?.name }}! 👋
      </h1>
      <p class="text-xl text-gray-600 mb-6">Choose a restaurant and start ordering</p>
    </div>

    <!-- Featured Restaurants -->
    <div class="mb-12">
      <h2 class="text-2xl font-bold text-gray-900 mb-6">Featured Restaurants</h2>

      <div v-if="loading" class="text-center py-12">
        <p class="text-gray-500">Loading restaurants...</p>
      </div>

      <div
        v-else-if="restaurants.length > 0"
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
      >
        <div
          v-for="restaurant in restaurants.slice(0, 6)"
          :key="restaurant.id"
          class="card hover:shadow-lg transition cursor-pointer"
          @click="goToRestaurant(restaurant.id)"
        >
          <div class="bg-gray-200 h-48 rounded-lg mb-4 flex items-center justify-center">
            <span class="text-6xl">🍕</span>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">{{ restaurant.name }}</h3>
          <p class="text-gray-600 mb-4 line-clamp-2">{{ restaurant.description }}</p>
          <div class="flex justify-between items-center">
            <span class="text-amber-600 font-semibold">⭐ 4.5</span>
            <button
              v-if="authStore.isAuthenticated"
              @click.stop="toggleFavoriteRestaurant(restaurant.id)"
              :class="isFavoriteRestaurant(restaurant.id) ? 'text-red-500' : 'text-gray-400'"
              class="text-2xl hover:scale-110 transition"
            >
              ❤️
            </button>
          </div>
        </div>
      </div>

      <div v-else class="text-center py-12">
        <p class="text-gray-500">No restaurants available</p>
      </div>
    </div>

    <!-- Call to Action -->
    <div v-if="!authStore.isAuthenticated" class="bg-amber-50 border-2 border-amber-200 rounded-lg p-8 text-center">
      <h2 class="text-2xl font-bold text-gray-900 mb-4">Ready to Order?</h2>
      <p class="text-gray-600 mb-6">Sign up today and enjoy fast food delivery</p>
      <router-link to="/register" class="btn btn-primary">
        Create Account
      </router-link>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useRestaurantStore } from '@/stores/restaurant'
import { useFavoriteStore } from '@/stores/favorite'
import AppLayout from '@/layouts/AppLayout.vue'

const router = useRouter()
const authStore = useAuthStore()
const restaurantStore = useRestaurantStore()
const favoriteStore = useFavoriteStore()

const restaurants = ref([])
const loading = ref(false)

onMounted(async () => {
  loading.value = true
  try {
    await restaurantStore.fetchRestaurants()
    restaurants.value = restaurantStore.restaurants
    if (authStore.isAuthenticated) {
      await favoriteStore.fetchFavoriteRestaurants()
    }
  } finally {
    loading.value = false
  }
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
