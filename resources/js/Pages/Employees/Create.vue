<template>
    <AuthenticatedLayout>
  <div class="p-6 max-w-xl mx-auto bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 rounded shadow">
  <h1 class="text-2xl font-bold mb-4 dark:text-gray-100">Add Employee</h1>
    <form @submit.prevent="submit">
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Name</label>
        <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Role</label>
        <input v-model="form.role" type="text" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Department</label>
        <input v-model="form.department" type="text" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Phone</label>
        <input v-model="form.phone" type="tel" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Email</label>
        <input v-model="form.email" type="email" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Attach Document (optional)</label>
        <input type="file" @change="onFileChange" class="w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
      </div>
      <div class="flex justify-end">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Save</button>
      </div>
    </form>
  </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';

const form = useForm({
  name: '',
  role: '',
  department: '',
  phone: '',
  email: ''
});

const file = ref(null);

function onFileChange(e) {
  file.value = e.target.files[0];
}

function submit() {
  form.post('/employees');
}
</script>
