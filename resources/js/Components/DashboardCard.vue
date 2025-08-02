<template>
  <Link :href="to" class="block bg-white shadow rounded p-6 hover:bg-gray-50 transition">
    <div class="flex items-center space-x-4">
      <span class="inline-block w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
        <component :is="icon" class="w-6 h-6 text-gray-500" />
      </span>
      <div>
        <div class="text-2xl font-bold">{{ count }}</div>
        <div class="text-gray-600">{{ label }}</div>
      </div>
    </div>
  </Link>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
const props = defineProps({
  count: Number,
  label: String,
  icon: null, // Accept any type
  to: String,
});
</script>

<style scoped>
/* Add any custom styles for dashboard cards here */
</style>
