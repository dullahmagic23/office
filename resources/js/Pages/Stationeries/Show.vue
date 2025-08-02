<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-2xl mx-auto">
  <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-6 border border-gray-100 dark:border-gray-800">
        <div class="flex items-center mb-4">
          <svg class="h-7 w-7 text-pink-500 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0H4"/></svg>
          <h1 class="text-2xl font-bold text-pink-700 dark:text-pink-300">Stationery Item Details</h1>
        </div>
        <div class="mb-4"><span class="font-semibold">Name:</span> {{ stationery.name }}</div>
              <div class="mb-4"><span class="font-semibold">Stock:</span> {{ stationery.stock }}</div>
        <div class="mb-4"><span class="font-semibold">Unit:</span> {{ stationery.unit?.name || 'N/A' }}</div>
        <div class="mb-4"><span class="font-semibold">Price:</span> {{ formatTZS(stationery.price) }}<span v-if="stationery.unit"> / {{ stationery.unit.name }}</span></div>
        <div class="flex space-x-2 mt-6">
          <Link :href="`/stationeries/${stationery.id}/edit`" class="bg-yellow-500 text-white px-4 py-2 rounded shadow hover:bg-yellow-600">Edit</Link>
          <Link href="/stationeries" class="bg-gray-500 dark:bg-gray-700 text-white px-4 py-2 rounded shadow hover:bg-gray-600 dark:hover:bg-gray-800">Back</Link>
          <button @click="confirmDelete" class="bg-red-600 text-white px-4 py-2 rounded shadow hover:bg-red-700">Delete</button>
        </div>
      </div>
    </div>
    <div v-if="showDelete" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
      <div class="bg-white dark:bg-gray-900 p-6 rounded shadow max-w-md w-full">
        <h2 class="text-lg font-bold mb-2 text-red-700 dark:text-red-300">Delete Stationery Item</h2>
        <p class="mb-4">Are you sure you want to delete this item? This action cannot be undone.</p>
        <div class="flex justify-end space-x-2">
          <button @click="showDelete = false" class="px-4 py-2 rounded bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-100">Cancel</button>
          <button @click="deleteItem" class="px-4 py-2 rounded bg-red-600 text-white">Delete</button>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { defineProps, ref } from 'vue';
import { formatTZS } from '@/utils';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Inertia } from '@inertiajs/inertia';
import { Link } from '@inertiajs/vue3';

defineProps({
  stationery: Object
});

let showDelete = ref(false);
function confirmDelete() { showDelete.value = true; }
function deleteItem() {
  Inertia.delete(`/stationeries/${stationery.id}`);
}
</script>
