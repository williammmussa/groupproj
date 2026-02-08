<template>
  <div class="flex flex-col min-h-screen bg-gray-100">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md">
      <div class="container-main">
        <div class="flex justify-between items-center h-16">
          <!-- Logo -->
          <router-link to="/" class="text-2xl font-bold text-amber-600">
            🍽️ Food Order
          </router-link>

          <!-- Menu -->
          <div v-if="authStore.isAuthenticated" class="flex items-center gap-6">
            <!-- Navigation Links -->
            <router-link
              to="/restaurants"
              class="text-gray-700 hover:text-amber-600 transition"
            >
              Restaurants
            </router-link>
            <router-link
              to="/favorites"
              class="text-gray-700 hover:text-amber-600 transition"
            >
              ⭐ Favorites
            </router-link>
            <router-link
              to="/orders"
              class="text-gray-700 hover:text-amber-600 transition"
            >
              Orders
            </router-link>

            <!-- Admin Links -->
            <div v-if="authStore.isAdmin" class="flex items-center gap-6 border-l pl-6">
              <router-link
                to="/admin"
                class="text-gray-700 hover:text-amber-600 transition"
              >
                Dashboard
              </router-link>
            </div>

            <!-- Cart Icon -->
            <router-link to="/cart" class="relative">
              <span class="text-2xl">🛒</span>
              <span
                v-if="cartStore.itemCount > 0"
                class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"
              >
                {{ cartStore.itemCount }}
              </span>
            </router-link>

            <!-- User Menu -->
            <div class="relative" @click="toggleUserMenu">
              <button class="flex items-center gap-2 text-gray-700 hover:text-amber-600">
                <span>👤</span>
                <span>{{ authStore.user?.name?.split(' ')[0] }}</span>
              </button>
              <div
                v-if="userMenuOpen"
                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50"
              >
                <router-link
                  to="/profile"
                  class="block px-4 py-2 text-gray-700 hover:bg-gray-100"
                >
                  Profile
                </router-link>
                <router-link
                  to="/addresses"
                  class="block px-4 py-2 text-gray-700 hover:bg-gray-100"
                >
                  My Addresses
                </router-link>
                <button
                  @click="logout"
                  class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100"
                >
                  Logout
                </button>
              </div>
            </div>
          </div>

          <!-- Auth Links -->
          <div v-else class="flex items-center gap-4">
            <router-link to="/login" class="btn btn-secondary">
              Login
            </router-link>
            <router-link to="/register" class="btn btn-primary">
              Sign Up
            </router-link>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 container-main py-8">
      <slot />
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
      <div class="container-main py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div>
            <h3 class="text-lg font-bold mb-4">About Us</h3>
            <p class="text-gray-400">
              Your favorite food ordering platform. Fast, reliable, and delicious.
            </p>
          </div>
          <div>
            <h3 class="text-lg font-bold mb-4">Quick Links</h3>
            <ul class="text-gray-400 space-y-2">
              <li><router-link to="/restaurants" class="hover:text-white">Restaurants</router-link></li>
              <li><router-link to="/orders" class="hover:text-white">My Orders</router-link></li>
              <li><router-link to="/favorites" class="hover:text-white">Favorites</router-link></li>
            </ul>
          </div>
          <div>
            <h3 class="text-lg font-bold mb-4">Contact</h3>
            <p class="text-gray-400">
              Email: support@foodorder.com<br>
              Phone: +1 (555) 123-4567
            </p>
          </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
          <p>&copy; 2026 Food Order. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'

const router = useRouter()
const authStore = useAuthStore()
const cartStore = useCartStore()
const userMenuOpen = ref(false)

const toggleUserMenu = () => {
  userMenuOpen.value = !userMenuOpen.value
}

const logout = async () => {
  await authStore.logout()
  router.push('/login')
}
</script>
