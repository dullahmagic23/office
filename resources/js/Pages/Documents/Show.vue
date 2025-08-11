<script setup>
import DocumentManager from '@/Components/DocumentManager.vue';

const props = defineProps({
  type: String,
  id: Number
});
</script>

<template>
  <div class="max-w-2xl mx-auto py-8 bg-white dark:bg-gray-900 dark:text-gray-100 rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Document Details</h1>
    <DocumentManager :type="props.type" :id="props.id" />
  </div>
</template>

<style scoped>
</style>
