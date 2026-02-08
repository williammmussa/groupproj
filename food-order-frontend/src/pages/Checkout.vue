<template>
  <AppLayout>
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Checkout Form -->
      <div class="lg:col-span-2 space-y-8">
        <!-- Delivery Address -->
        <div class="card">
          <h2 class="text-xl font-bold text-gray-900 mb-4">Delivery Address</h2>

          <div class="space-y-4 mb-6">
            <div
              v-for="address in addresses"
              :key="address.id"
              @click="selectedAddress = address.id"
              :class="selectedAddress === address.id ? 'border-amber-500 bg-amber-50' : 'border-gray-200'"
              class="p-4 border-2 rounded-lg cursor-pointer transition hover:border-amber-300"
            >
              <div class="flex items-start gap-4">
                <input
                  type="radio"
                  :checked="selectedAddress === address.id"
                  :value="address.id"
                  class="mt-1"
                />
                <div>
                  <p class="font-semibold text-gray-900">{{ address.name }}</p>
                  <p class="text-gray-600">{{ address.street }}, {{ address.city }}</p>
                  <p class="text-gray-600">{{ address.state }} {{ address.zip }}</p>
                </div>
              </div>
            </div>
          </div>

          <button
            @click="showAddressForm = true"
            class="btn btn-secondary w-full"
          >
            Add New Address
          </button>
        </div>

        <!-- Add Address Form -->
        <div v-if="showAddressForm" class="card">
          <h3 class="text-lg font-bold text-gray-900 mb-4">Add New Address</h3>
          <form @submit.prevent="handleAddAddress" class="space-y-4">
            <input
              v-model="newAddress.name"
              type="text"
              class="input"
              placeholder="Address Name (e.g., Home, Work)"
              required
            />
            <input
              v-model="newAddress.street"
              type="text"
              class="input"
              placeholder="Street Address"
              required
            />
            <div class="grid grid-cols-2 gap-4">
              <input
                v-model="newAddress.city"
                type="text"
                class="input"
                placeholder="City"
                required
              />
              <input
                v-model="newAddress.state"
                type="text"
                class="input"
                placeholder="State"
                required
              />
            </div>
            <input
              v-model="newAddress.zip"
              type="text"
              class="input"
              placeholder="ZIP Code"
              required
            />
            <div class="flex gap-4">
              <button type="submit" class="btn btn-primary flex-1">
                Save Address
              </button>
              <button
                type="button"
                @click="showAddressForm = false"
                class="btn btn-secondary flex-1"
              >
                Cancel
              </button>
            </div>
          </form>
        </div>

        <!-- Payment Method -->
        <div class="card">
          <h2 class="text-xl font-bold text-gray-900 mb-4">Payment Method</h2>
          <div class="space-y-4">
            <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-amber-300">
              <input v-model="paymentMethod" type="radio" value="card" />
              <span class="font-semibold">Credit/Debit Card</span>
            </label>
            <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-amber-300">
              <input v-model="paymentMethod" type="radio" value="paypal" />
              <span class="font-semibold">PayPal</span>
            </label>
            <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-amber-300">
              <input v-model="paymentMethod" type="radio" value="cash" />
              <span class="font-semibold">Cash on Delivery</span>
            </label>
          </div>
        </div>

        <!-- Special Instructions -->
        <div class="card">
          <h2 class="text-xl font-bold text-gray-900 mb-4">Special Instructions</h2>
          <textarea
            v-model="specialInstructions"
            class="input"
            placeholder="Any special requests? (e.g., No onions, extra sauce)"
            rows="4"
          />
        </div>
      </div>

      <!-- Order Summary -->
      <div class="card h-fit sticky top-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>

        <div class="space-y-4 mb-6 pb-6 border-b border-gray-200">
          <div class="flex justify-between text-gray-600">
            <span>Subtotal</span>
            <span>${{ cartStore.subTotal.toFixed(2) }}</span>
          </div>
          <div class="flex justify-between text-gray-600">
            <span>Tax (10%)</span>
            <span>${{ cartStore.tax.toFixed(2) }}</span>
          </div>
          <div class="flex justify-between text-gray-600">
            <span>Delivery</span>
            <span>Free</span>
          </div>
        </div>

        <div class="flex justify-between items-center mb-6">
          <span class="text-lg font-bold text-gray-900">Total</span>
          <span class="text-2xl font-bold text-amber-600">${{ cartStore.total.toFixed(2) }}</span>
        </div>

        <button
          @click="handlePlaceOrder"
          :disabled="!selectedAddress || cartStore.items.length === 0 || loading"
          class="btn btn-primary w-full"
        >
          {{ loading ? 'Processing...' : 'Place Order' }}
        </button>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '@/stores/cart'
import { useOrderStore } from '@/stores/order'
import AppLayout from '@/layouts/AppLayout.vue'

const router = useRouter()
const cartStore = useCartStore()
const orderStore = useOrderStore()

const addresses = ref([])
const selectedAddress = ref(null)
const showAddressForm = ref(false)
const paymentMethod = ref('card')
const specialInstructions = ref('')
const loading = ref(false)

const newAddress = ref({
  name: '',
  street: '',
  city: '',
  state: '',
  zip: '',
})

onMounted(async () => {
  await cartStore.fetchCart()
  await orderStore.fetchAddresses()
  addresses.value = orderStore.addresses
  if (addresses.value.length > 0) {
    selectedAddress.value = addresses.value[0].id
  }
})

const handleAddAddress = async () => {
  try {
    const address = await orderStore.createAddress(newAddress.value)
    addresses.value.push(address)
    selectedAddress.value = address.id
    showAddressForm.value = false
    newAddress.value = { name: '', street: '', city: '', state: '', zip: '' }
  } catch (err) {
    alert('Failed to add address')
  }
}

const handlePlaceOrder = async () => {
  if (!selectedAddress.value) {
    alert('Please select a delivery address')
    return
  }

  loading.value = true
  try {
    const order = await orderStore.createOrder({
      address_id: selectedAddress.value,
      payment_method: paymentMethod.value,
      special_instructions: specialInstructions.value,
      items: cartStore.items,
    })

    await cartStore.clearCart()
    router.push(`/orders/${order.id}`)
  } catch (err) {
    alert('Failed to place order: ' + (err.response?.data?.message || err.message))
  } finally {
    loading.value = false
  }
}
</script>
