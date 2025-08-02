<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-2xl mx-auto">
      <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-6 border border-gray-100 dark:border-gray-800">
        <h1 class="text-2xl font-bold mb-6 text-green-700 dark:text-green-300">Units</h1>
        <div v-if="$page.props.flash && $page.props.flash.success" class="mb-4 bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 text-green-700 dark:text-green-300 rounded p-3 text-sm">{{$page.props.flash.success}}</div>
        <div v-if="$page.props.flash && $page.props.flash.error" class="mb-4 bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 text-red-700 dark:text-red-300 rounded p-3 text-sm">{{$page.props.flash.error}}</div>
        <div class="flex justify-end mb-4">
          <Link href="/units/create" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">Add Unit</Link>
        </div>
        <table v-if="units.data.length > 0" class="min-w-full bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 text-sm rounded shadow-sm">
          <thead class="bg-gray-100 dark:bg-gray-800">
            <tr>
              <th class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300">Name</th>
              <th class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="unit in units.data" :key="unit.id" class="hover:bg-gray-50 dark:hover:bg-gray-800">
              <td class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-100">{{ unit.name }}</td>
              <td class="px-4 py-2 border border-gray-200 dark:border-gray-800 space-x-2">
                <Link :href="`/units/${unit.id}/edit`" class="bg-yellow-500 text-white px-3 py-1 rounded shadow hover:bg-yellow-600">Edit</Link>
                <button @click="confirmDelete(unit.id)" class="bg-red-600 text-white px-3 py-1 rounded shadow hover:bg-red-700">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
        <div v-else class="text-gray-500 dark:text-gray-400 text-center py-8">No units found.</div>
      </div>
      <div v-if="showDelete" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-900 p-6 rounded shadow max-w-md w-full">
          <h2 class="text-lg font-bold mb-2 text-red-700 dark:text-red-300">Delete Unit</h2>
          <p class="mb-4">Are you sure you want to delete this unit? This action cannot be undone.</p>
          <div class="flex justify-end space-x-2">
            <button @click="showDelete = false" class="px-4 py-2 rounded bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-100">Cancel</button>
            <button @click="deleteUnit(deleteId)" class="px-4 py-2 rounded bg-red-600 text-white">Delete</button>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Inertia } from '@inertiajs/inertia';
const props = defineProps({ units: Object });
import { ref } from 'vue';
let showDelete = ref(false);
let deleteId = ref(null);
function confirmDelete(id) {
  showDelete.value = true;
  deleteId.value = id;
}
function deleteUnit(id) {
  Inertia.delete(`/units/${id}`);
  showDelete.value = false;
  deleteId.value = null;
}
</script>
