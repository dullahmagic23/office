<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { defineProps } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  category: Object
});
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
  <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">Category Details</h2>
    </template>
    <div class="p-6 max-w-2xl mx-auto bg-white dark:bg-gray-900 rounded-lg shadow border border-gray-100 dark:border-gray-800">
      <h1 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">{{ category.name }}</h1>
      <div class="mb-4">
        <strong>Description:</strong> <span class="text-gray-700 dark:text-gray-300">{{ category.description }}</span>
      </div>
      <div class="flex space-x-2">
        <Link href="/categories" class="bg-gray-500 dark:bg-gray-700 text-white px-4 py-2 rounded">Back</Link>
        <Link :href="`/categories/${category.id}/edit`" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</Link>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
