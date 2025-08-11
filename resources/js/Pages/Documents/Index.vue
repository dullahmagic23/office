<script setup>
import DocumentManager from '@/Components/DocumentManager.vue';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
  type: String, // e.g. 'App\\Models\\Order'
  id: Number,
  documents: Array // Optional, for SSR hydration if needed
});
</script>

<template>
  <div class="max-w-2xl mx-auto py-8 bg-white dark:bg-gray-900 dark:text-gray-100 rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Documents</h1>
    <DocumentManager :type="props.type" :id="props.id" />
  </div>
</template>

<style scoped>
</style>
