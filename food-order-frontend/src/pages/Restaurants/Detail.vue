<template>
  <AppLayout>
    <div v-if="loading" class="text-center py-12">
      <p class="text-gray-500">Loading restaurant...</p>
    </div>

    <div v-else-if="restaurant">
      <!-- Restaurant Header -->
      <div class="bg-gradient-to-r from-amber-400 to-orange-400 rounded-lg p-8 text-white mb-8">
        <div class="flex justify-between items-start">
          <div>
            <h1 class="text-4xl font-bold mb-2">{{ restaurant.name }}</h1>
            <p class="text-lg opacity-90">{{ restaurant.description }}</p>
            <div class="mt-4 flex items-center gap-4">
              <span class="text-2xl">⭐ 4.5</span>
              <span>Delivery in ~30 mins</span>
            </div>
          </div>
          <div class="flex gap-4 items-start">
            <button
              v-if="authStore.isAdmin"
              @click="goToAddMenuItem"
              class="px-4 py-2 bg-white text-orange-500 font-semibold rounded-lg hover:bg-gray-100 transition text-sm"
            >
              + Add Menu Item
            </button>
            <button
              @click="toggleFavorite"
              :class="isFavorite ? 'text-red-500' : 'text-gray-200'"
              class="text-5xl hover:scale-110 transition"
            >
              ❤️
            </button>
          </div>
        </div>
      </div>

      <!-- Menu Items -->
      <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Menu</h2>

        <div v-if="menuItems.length === 0" class="text-center py-12">
          <p class="text-gray-500">No menu items available</p>
        </div>

        <div
          v-else
          class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
        >
          <div
            v-for="item in menuItems"
            :key="item.id"
            class="card hover:shadow-lg transition"
          >
            <div class="bg-gray-200 h-40 rounded-lg mb-4 flex items-center justify-center">
              <span class="text-5xl">🍕</span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ item.name }}</h3>
            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ item.description }}</p>
            <div class="flex justify-between items-center">
              <span class="text-xl font-bold text-amber-600">${{ item.price }}</span>
              <button
                @click="addToCart(item.id)"
                class="btn btn-primary"
              >
                Add
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <p class="text-gray-500">Restaurant not found</p>
      <router-link to="/restaurants" class="btn btn-primary mt-4">
        Back to Restaurants
      </router-link>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useRestaurantStore } from '@/stores/restaurant'
import { useCartStore } from '@/stores/cart'
import { useFavoriteStore } from '@/stores/favorite'
import { useAuthStore } from '@/stores/auth'
import { menuService } from '@/services/api'
import AppLayout from '@/layouts/AppLayout.vue'

const route = useRoute()
const router = useRouter()
const restaurantStore = useRestaurantStore()
const cartStore = useCartStore()
const favoriteStore = useFavoriteStore()
const authStore = useAuthStore()

const restaurant = computed(() => restaurantStore.currentRestaurant)
const loading = computed(() => restaurantStore.loading)
const menuItems = ref([])

const isFavorite = computed(() => {
  return favoriteStore.isFavoriteRestaurant(restaurant.value?.id)
})

onMounted(async () => {
  const id = route.params.id
  try {
    await restaurantStore.fetchRestaurant(id)
    const response = await menuService.getMenuItems({ restaurant_id: id })
    menuItems.value = response.data || []
  } catch (err) {
    console.error(err)
  }
})

const addToCart = async (menuItemId) => {
  try {
    await cartStore.addToCart(menuItemId, 1)
    alert('Added to cart!')
  } catch (err) {
    alert('Failed to add to cart')
  }
}

const toggleFavorite = async () => {
  try {
    await favoriteStore.toggleRestaurant(restaurant.value.id)
  } catch (err) {
    console.error(err)
  }
}

const goToAddMenuItem = () => {
  // Navigate to the create menu item page with restaurant pre-filled
  router.push({
    name: 'CreateMenuItem',
    query: { restaurant_id: restaurant.value.id }
  })
}
</script>
