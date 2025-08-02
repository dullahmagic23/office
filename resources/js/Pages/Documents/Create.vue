<script setup>
import DocumentManager from '@/components/DocumentManager.vue';
import { ref } from 'vue';

const type = ref('App\\Models\\Order');
const id = ref(1);
</script>

<template>
  <div class="max-w-xl mx-auto py-8 bg-white dark:bg-gray-900 dark:text-gray-100 rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Upload Document</h1>
    <div class="mb-4 flex gap-4">
      <input v-model="type.value" class="border rounded px-2 py-1 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" placeholder="Type (e.g. App\\Models\\Order)" />
      <input v-model.number="id.value" type="number" class="border rounded px-2 py-1 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" placeholder="ID" />
    </div>
    <DocumentManager :type="type.value" :id="id.value" />
  </div>
</template>

<style scoped>
</style>
