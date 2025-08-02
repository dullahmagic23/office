<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { defineProps } from 'vue';

const props = defineProps({
  categories: Object
});

function deleteCategory(id) {
  if (confirm('Are you sure you want to delete this category?')) {
    router.delete(`/categories/${id}`);
  }
}
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
  <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">Categories</h2>
    </template>
    <div class="p-6 bg-white dark:bg-gray-900 rounded-lg shadow border border-gray-100 dark:border-gray-800">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Categories</h1>
        <Link href="/categories/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Category</Link>
      </div>
      <table class="min-w-full bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
        <thead>
          <tr>
            <th class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300">Name</th>
            <th class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300">Description</th>
            <th class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="category in categories.data" :key="category.id" class="hover:bg-gray-50 dark:hover:bg-gray-800">
            <td class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-100">{{ category.name }}</td>
            <td class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300">{{ category.description }}</td>
            <td class="px-4 py-2 border space-x-2 border-gray-200 dark:border-gray-800">
              <Link :href="`/categories/${category.id}`" class="text-blue-600 dark:text-blue-400 hover:underline">View</Link>
              <Link :href="`/categories/${category.id}/edit`" class="text-yellow-600 dark:text-yellow-400 hover:underline">Edit</Link>
              <button @click="deleteCategory(category.id)" class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <div class="mt-4 flex justify-center">
        <span v-if="categories.total > categories.per_page" class="text-gray-700 dark:text-gray-300">
          Showing {{ categories.from }}-{{ categories.to }} of {{ categories.total }}
        </span>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
