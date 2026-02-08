<template>
  <AppLayout>
    <div class="card py-12 text-center">
      <div class="text-6xl mb-4">😕</div>
      <h1 class="text-4xl font-bold text-gray-900 mb-4">Page Not Found</h1>
      <p class="text-gray-600 mb-8">The page you're looking for doesn't exist</p>
      <router-link to="/" class="btn btn-primary">
        Back to Home
      </router-link>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
</script>
