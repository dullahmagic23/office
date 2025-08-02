<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-2xl mx-auto">
      <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-6 border border-gray-100 dark:border-gray-800">
        <h1 class="text-2xl font-bold mb-6 text-green-700 dark:text-green-300">Unit Details</h1>
        <div class="mb-4 text-gray-800 dark:text-gray-100"><span class="font-semibold">Name:</span> {{ unit.name }}</div>
        <div class="flex space-x-2 mt-6">
          <inertia-link :href="`/units/${unit.id}/edit`" class="bg-yellow-500 text-white px-4 py-2 rounded shadow hover:bg-yellow-600">Edit</inertia-link>
          <inertia-link href="/units" class="bg-gray-500 dark:bg-gray-700 text-white px-4 py-2 rounded shadow hover:bg-gray-600 dark:hover:bg-gray-800">Back</inertia-link>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { defineProps } from 'vue';
defineProps({ unit: Object });
</script>
