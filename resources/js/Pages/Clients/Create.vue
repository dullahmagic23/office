<template>
    <AuthenticatedLayout>
  <div class="p-6 max-w-xl mx-auto bg-white dark:bg-gray-900 dark:text-gray-100 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Add Client</h1>
    <form @submit.prevent="submit">
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Name</label>
        <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Phone</label>
        <input v-model="form.phone" type="tel" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" required />
      </div>
      <!-- Optionally add a user selector if you want to link to a user -->
      <!--
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Linked User (optional)</label>
        <input v-model="form.user_id" type="number" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" />
      </div>
      -->
      <div class="flex justify-end">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800">Save</button>
      </div>
    </form>
  </div>
</AuthenticatedLayout>
</template>


<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const form = useForm({
  name: '',
  phone: '',
  // user_id: null, // Uncomment if you want to support linking to a user
});

function submit() {
 form.post('/clients');
}
</script>
