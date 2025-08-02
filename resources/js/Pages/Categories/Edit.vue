<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref, watchEffect } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import { defineProps } from 'vue';

const props = defineProps({
  category: Object
});

const form = ref({
  name: '',
  description: ''
});

watchEffect(() => {
  if (props.category) {
    form.value.name = props.category.name;
    form.value.description = props.category.description;
  }
});

function submit() {
  router.put(`/categories/${props.category.id}`, form.value);
}
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
  <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">Edit Category</h2>
    </template>
    <div class="p-6 max-w-xl mx-auto bg-white dark:bg-gray-900 rounded-lg shadow border border-gray-100 dark:border-gray-800">
      <form @submit.prevent="submit">
        <div class="mb-4">
          <label class="block mb-1 font-semibold text-gray-700 dark:text-gray-200">Name</label>
          <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border-gray-300 dark:border-gray-700" required />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold text-gray-700 dark:text-gray-200">Description</label>
          <textarea v-model="form.description" class="w-full border rounded px-3 py-2 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border-gray-300 dark:border-gray-700"></textarea>
        </div>
        <div class="flex justify-end space-x-2">
          <Link href="/categories" class="bg-gray-500 dark:bg-gray-700 text-white px-4 py-2 rounded">Cancel</Link>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
