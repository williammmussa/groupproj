<template>
  <AppLayout>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">My Addresses</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Address List -->
      <div class="lg:col-span-2">
        <div v-if="orderStore.addresses.length === 0" class="card py-12 text-center">
          <p class="text-gray-500 mb-4">No saved addresses</p>
          <button @click="showForm = true" class="btn btn-primary">
            Add Address
          </button>
        </div>

        <div v-else class="space-y-4">
          <div
            v-for="address in orderStore.addresses"
            :key="address.id"
            class="card flex justify-between items-start"
          >
            <div>
              <h3 class="text-lg font-bold text-gray-900">{{ address.name }}</h3>
              <p class="text-gray-600">{{ address.street }}</p>
              <p class="text-gray-600">{{ address.city }}, {{ address.state }} {{ address.zip }}</p>
            </div>
            <div class="flex gap-2">
              <button
                @click="editAddress(address)"
                class="btn btn-secondary p-2"
              >
                ✏️
              </button>
              <button
                @click="deleteAddress(address.id)"
                class="btn btn-danger p-2"
              >
                🗑️
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Add/Edit Form -->
      <div class="card h-fit sticky top-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">
          {{ editingId ? 'Edit Address' : 'Add New Address' }}
        </h2>

        <form @submit.prevent="handleSave" class="space-y-4">
          <input
            v-model="form.name"
            type="text"
            class="input"
            placeholder="Address Name (e.g., Home, Work)"
            required
          />
          <input
            v-model="form.street"
            type="text"
            class="input"
            placeholder="Street Address"
            required
          />
          <input
            v-model="form.city"
            type="text"
            class="input"
            placeholder="City"
            required
          />
          <input
            v-model="form.state"
            type="text"
            class="input"
            placeholder="State"
            required
          />
          <input
            v-model="form.zip"
            type="text"
            class="input"
            placeholder="ZIP Code"
            required
          />

          <div class="flex gap-2">
            <button type="submit" class="btn btn-primary flex-1">
              {{ editingId ? 'Update' : 'Add' }}
            </button>
            <button
              type="button"
              @click="resetForm"
              class="btn btn-secondary flex-1"
            >
              Cancel
            </button>
          </div>
        </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useOrderStore } from '@/stores/order'
import AppLayout from '@/layouts/AppLayout.vue'

const orderStore = useOrderStore()
const showForm = ref(false)
const editingId = ref(null)
const form = ref({
  name: '',
  street: '',
  city: '',
  state: '',
  zip: '',
})

onMounted(async () => {
  await orderStore.fetchAddresses()
})

const handleSave = async () => {
  try {
    if (editingId.value) {
      await orderStore.updateAddress(editingId.value, form.value)
    } else {
      await orderStore.createAddress(form.value)
    }
    resetForm()
  } catch (err) {
    alert('Failed to save address')
  }
}

const editAddress = (address) => {
  editingId.value = address.id
  form.value = { ...address }
}

const deleteAddress = async (id) => {
  if (confirm('Are you sure you want to delete this address?')) {
    try {
      await orderStore.deleteAddress(id)
    } catch (err) {
      alert('Failed to delete address')
    }
  }
}

const resetForm = () => {
  editingId.value = null
  form.value = {
    name: '',
    street: '',
    city: '',
    state: '',
    zip: '',
  }
  showForm.value = false
}
</script>
