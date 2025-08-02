<template>
  <div class="p-6 max-w-2xl mx-auto bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 rounded shadow">
  <h1 class="text-2xl font-bold mb-4 dark:text-gray-100">Employee Details</h1>
    <div class="mb-4">
      <strong class="dark:text-gray-100">Name:</strong> {{ employee.name }}
    </div>
    <div class="mb-4">
      <strong class="dark:text-gray-100">Role:</strong> {{ employee.role }}
    </div>
    <div class="mb-4">
      <strong class="dark:text-gray-100">Department:</strong> {{ employee.department }}
    </div>
    <div class="mb-4">
      <strong class="dark:text-gray-100">Phone:</strong> {{ employee.phone }}
    </div>
    <div class="mb-4">
      <strong class="dark:text-gray-100">Email:</strong> {{ employee.email }}
    </div>
    <div class="mb-4" v-if="employee.documents && employee.documents.length">
      <strong class="dark:text-gray-100">Documents:</strong>
      <ul class="list-disc ml-6">
        <li v-for="doc in employee.documents" :key="doc.id">
          <a :href="doc.url" target="_blank" class="text-blue-600 dark:text-blue-400 underline">{{ doc.name }}</a>
        </li>
      </ul>
    </div>
    <div class="flex space-x-2">
      <Link :href="`/employees/${employee.id}/edit`" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Edit</Link>
      <Link href="/employees" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded">Back</Link>
    </div>
  </div>
</template>

<script setup>
import { defineProps } from 'vue';
import { Link } from '@inertiajs/vue3';

defineProps({
  employee: Object
});
</script>
