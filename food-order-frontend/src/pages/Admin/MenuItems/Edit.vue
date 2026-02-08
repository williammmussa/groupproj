<template>
  <AppLayout>
    <div class="max-w-2xl mx-auto">
      <h1 class="text-3xl font-bold text-gray-900 mb-8">
        {{ isEditMode ? 'Edit Menu Item' : 'Create Menu Item' }}
      </h1>

      <div v-if="loading" class="text-center py-12">
        <p class="text-gray-500">Loading...</p>
      </div>

      <form v-else @submit.prevent="handleSubmit" class="card space-y-6">
        <!-- Name Field -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Menu Item Name *</label>
          <input
            v-model="form.name"
            type="text"
            class="input w-full"
            placeholder="e.g., Margherita Pizza"
            required
          />
        </div>

        <!-- Description Field -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Description *</label>
          <textarea
            v-model="form.description"
            class="input w-full"
            rows="4"
            placeholder="Describe your menu item..."
            required
          ></textarea>
        </div>

        <!-- Price Field -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Price ($) *</label>
          <input
            v-model.number="form.price"
            type="number"
            class="input w-full"
            placeholder="19.99"
            step="0.01"
            required
          />
        </div>

        <!-- Restaurant Selection -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Assign to Restaurant *
          </label>
          <select
            v-model="form.restaurant_id"
            class="input w-full"
            required
          >
            <option value="">-- Select a Restaurant --</option>
            <option v-for="restaurant in restaurants" :key="restaurant.id" :value="restaurant.id">
              {{ restaurant.name }}
            </option>
          </select>
        </div>

        <!-- Image Upload -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Menu Item Photo</label>
          <div class="flex gap-4">
            <div class="flex-1">
              <input
                @change="handleImageChange"
                type="file"
                accept="image/*"
                class="input w-full"
                ref="imageInput"
              />
              <p class="text-xs text-gray-500 mt-2">Recommended: JPG or PNG, max 5MB</p>
            </div>
            <div v-if="imagePreview" class="w-24 h-24 flex-shrink-0">
              <img :src="imagePreview" alt="Preview" class="w-full h-full object-cover rounded-lg" />
            </div>
          </div>
        </div>

        <!-- Availability Toggle -->
        <div class="flex items-center gap-3">
          <input
            v-model="form.is_available"
            type="checkbox"
            id="availability"
            class="w-4 h-4"
          />
          <label for="availability" class="text-sm font-semibold text-gray-700">
            Available for ordering
          </label>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4 pt-4">
          <button
            type="submit"
            class="btn btn-primary flex-1"
            :disabled="submitting"
          >
            {{ submitting ? 'Saving...' : (isEditMode ? 'Update Item' : 'Create Item') }}
          </button>
          <router-link to="/admin/menu-items" class="btn btn-secondary flex-1 text-center">
            Cancel
          </router-link>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { menuService, restaurantService } from '@/services/api'
import AppLayout from '@/layouts/AppLayout.vue'

const route = useRoute()
const router = useRouter()

const isEditMode = computed(() => !!route.params.id)
const loading = ref(false)
const submitting = ref(false)
const restaurants = ref([])
const imageInput = ref(null)
const imagePreview = ref(null)
const imageFile = ref(null)

const form = reactive({
  name: '',
  description: '',
  price: '',
  restaurant_id: '',
  is_available: true,
})

onMounted(async () => {
  loading.value = true
  try {
    // Fetch restaurants for dropdown
    const restaurantsResponse = await restaurantService.getRestaurants()
    restaurants.value = restaurantsResponse.data || []

    // Pre-fill restaurant_id from query parameter if provided
    if (route.query.restaurant_id) {
      form.restaurant_id = String(route.query.restaurant_id)
    }

    // If editing, load the menu item data
    if (isEditMode.value) {
      const menuItemResponse = await menuService.getMenuItem(route.params.id)
      const menuItem = menuItemResponse.data
      form.name = menuItem.name
      form.description = menuItem.description
      form.price = menuItem.price
      form.restaurant_id = String(menuItem.restaurant_id)
      form.is_available = menuItem.is_available !== false
      // Load existing image preview
      if (menuItem.image) {
        imagePreview.value = menuItem.image
      }
    }
  } catch (err) {
    console.error('Failed to load data:', err)
    alert('Failed to load data')
  } finally {
    loading.value = false
  }
})

const handleImageChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    // Validate file size (5MB max)
    if (file.size > 5 * 1024 * 1024) {
      alert('File size must be less than 5MB')
      return
    }

    imageFile.value = file

    // Create preview
    const reader = new FileReader()
    reader.onload = (e) => {
      imagePreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const handleSubmit = async () => {
  if (!form.name || !form.description || !form.price || !form.restaurant_id) {
    alert('Please fill in all required fields')
    return
  }

  submitting.value = true
  try {
    const formData = new FormData()
    formData.append('name', form.name)
    formData.append('description', form.description)
    formData.append('price', parseFloat(form.price))
    formData.append('restaurant_id', parseInt(form.restaurant_id))
    formData.append('is_available', form.is_available)

    // Add image if one was selected
    if (imageFile.value) {
      formData.append('image', imageFile.value)
    }

    if (isEditMode.value) {
      await menuService.updateMenuItem(route.params.id, formData)
      alert('Menu item updated successfully')
    } else {
      await menuService.createMenuItem(formData)
      alert('Menu item created successfully')
    }

    router.push('/admin/menu-items')
  } catch (err) {
    console.error('Error saving menu item:', err)
    alert(err.response?.data?.message || 'Failed to save menu item')
  } finally {
    submitting.value = false
  }
}
</script>
