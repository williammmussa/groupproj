<template>
  <AppLayout>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Create Restaurant</h1>

    <div class="max-w-2xl mx-auto">
      <div class="card">
        <form @submit.prevent="handleCreate" class="space-y-6">
          <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
            {{ error }}
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Restaurant Name</label>
            <input
              v-model="form.name"
              type="text"
              class="input"
              placeholder="e.g., Pizza Palace"
              required
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
            <textarea
              v-model="form.description"
              class="input h-32"
              placeholder="Describe your restaurant..."
              required
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
            <input
              v-model="form.address"
              type="text"
              class="input"
              placeholder="Street address"
              required
            />
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
              <input
                v-model="form.phone"
                type="tel"
                class="input"
                placeholder="+1 (555) 123-4567"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
              <input
                v-model="form.email"
                type="email"
                class="input"
                placeholder="contact@restaurant.com"
              />
            </div>
          </div>

          <div class="flex gap-4">
            <button type="submit" :disabled="loading" class="btn btn-primary flex-1">
              {{ loading ? 'Creating...' : 'Create Restaurant' }}
            </button>
            <router-link to="/admin/restaurants" class="btn btn-secondary flex-1 text-center">
              Cancel
            </router-link>
          </div>
        </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useRestaurantStore } from '@/stores/restaurant'
import AppLayout from '@/layouts/AppLayout.vue'

const router = useRouter()
const restaurantStore = useRestaurantStore()

const loading = ref(false)
const error = ref(null)
const form = ref({
  name: '',
  description: '',
  address: '',
  phone: '',
  email: '',
})

const handleCreate = async () => {
  loading.value = true
  error.value = null

  try {
    await restaurantStore.createRestaurant(form.value)
    router.push('/admin/restaurants')
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to create restaurant'
  } finally {
    loading.value = false
  }
}
</script>
