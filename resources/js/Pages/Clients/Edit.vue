<template>
    <AuthenticatedLayout>
  <Head title="Clients Edit" />
  <div class="p-6 max-w-xl mx-auto bg-white dark:bg-gray-900 dark:text-gray-100 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Edit Client</h1>
    <form @submit.prevent="submit">
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Name</label>
        <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Phone</label>
        <input v-model="form.phone" type="text" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Linked User (optional)</label>
        <input v-model="form.user_id" type="number" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" />
      </div>

      <div class="flex justify-end">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800">Update</button>
      </div>
    </form>
  </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { reactive, watchEffect } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import { defineProps } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
  client: Object
});

const form = reactive({
  name: '',
  phone: '',
  // user_id: null, // Uncomment if you want to support linking to a user
});

watchEffect(() => {
  if (props.client) {
    form.name = props.client.name;
    form.phone = props.client.phone;
    // form.user_id = props.client.user_id; // Uncomment if you want to support linking to a user
  }
});

function submit() {
  Inertia.put(`/clients/${props.client.id}`, form);
}
</script>
