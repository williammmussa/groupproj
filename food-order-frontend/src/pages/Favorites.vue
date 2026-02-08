<template>
  <AppLayout>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">My Favorites ⭐</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <!-- Favorite Restaurants -->
      <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Favorite Restaurants</h2>

        <div v-if="favoriteRestaurants.length === 0" class="card py-12 text-center">
          <p class="text-gray-500">No favorite restaurants yet</p>
          <router-link to="/restaurants" class="btn btn-primary mt-4">
            Explore Restaurants
          </router-link>
        </div>

        <div v-else class="space-y-4">
          <div
            v-for="restaurant in favoriteRestaurants"
            :key="restaurant.id"
            class="card cursor-pointer hover:shadow-lg transition"
            @click="goToRestaurant(restaurant.id)"
          >
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <h3 class="text-lg font-bold text-gray-900">{{ restaurant.name }}</h3>
                <p class="text-gray-600 text-sm line-clamp-2">{{ restaurant.description }}</p>
                <div class="mt-3 flex items-center gap-2">
                  <span class="text-amber-600 font-semibold">⭐ 4.5</span>
                </div>
              </div>
              <button
                @click.stop="toggleFavoriteRestaurant(restaurant.id)"
                class="text-3xl hover:scale-110 transition text-red-500"
              >
                ❤️
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Favorite Dishes -->
      <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Favorite Dishes</h2>

        <div v-if="favoriteDishes.length === 0" class="card py-12 text-center">
          <p class="text-gray-500">No favorite dishes yet</p>
          <router-link to="/restaurants" class="btn btn-primary mt-4">
            Browse Menus
          </router-link>
        </div>

        <div v-else class="space-y-4">
          <div
            v-for="dish in favoriteDishes"
            :key="dish.id"
            class="card cursor-pointer hover:shadow-lg transition"
          >
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <h3 class="text-lg font-bold text-gray-900">{{ dish.name }}</h3>
                <p class="text-gray-600 text-sm">{{ dish.restaurant?.name }}</p>
                <p class="text-amber-600 font-semibold mt-2">${{ dish.price }}</p>
              </div>
              <div class="flex gap-2">
                <button
                  @click.stop="addToCart(dish.id)"
                  class="btn btn-primary text-sm"
                >
                  Add
                </button>
                <button
                  @click.stop="toggleFavoriteDish(dish.id)"
                  class="text-2xl hover:scale-110 transition text-red-500"
                >
                  ❤️
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useFavoriteStore } from '@/stores/favorite'
import { useCartStore } from '@/stores/cart'
import AppLayout from '@/layouts/AppLayout.vue'

const router = useRouter()
const favoriteStore = useFavoriteStore()
const cartStore = useCartStore()

const favoriteRestaurants = computed(() => favoriteStore.favoriteRestaurants)
const favoriteDishes = computed(() => favoriteStore.favoriteDishes)

onMounted(async () => {
  await favoriteStore.fetchFavoriteRestaurants()
  await favoriteStore.fetchFavoriteDishes()
})

const goToRestaurant = (id) => {
  router.push(`/restaurants/${id}`)
}

const toggleFavoriteRestaurant = async (id) => {
  try {
    await favoriteStore.toggleRestaurant(id)
  } catch (err) {
    console.error(err)
  }
}

const toggleFavoriteDish = async (id) => {
  try {
    await favoriteStore.toggleDish(id)
  } catch (err) {
    console.error(err)
  }
}

const addToCart = async (menuItemId) => {
  try {
    await cartStore.addToCart(menuItemId, 1)
    alert('Added to cart!')
  } catch (err) {
    alert('Failed to add to cart')
  }
}
</script>
