<template>
  <div class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-100 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
      <div class="bg-white rounded-lg shadow-lg p-8">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-2">🍽️ Food Order</h2>
        <p class="text-center text-gray-600 mb-8">Order your favorite food online</p>

        <slot />

        <div class="mt-6 text-center text-sm text-gray-600">
          <slot name="footer" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>
