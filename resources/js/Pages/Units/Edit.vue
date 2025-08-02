<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-xl mx-auto">
      <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-6 border border-gray-100 dark:border-gray-800">
        <h1 class="text-2xl font-bold mb-6 text-green-700 dark:text-green-300">Edit Unit</h1>
        <form @submit.prevent="submit">
          <div v-if="Object.keys(errors).length" class="mb-4">
            <ul class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 text-red-700 dark:text-red-300 rounded p-3 text-sm">
              <li v-for="(msg, key) in errors" :key="key">{{ msg }}</li>
            </ul>
          </div>
          <div class="mb-4">
            <label class="block mb-1 font-semibold text-gray-700 dark:text-gray-200">Name</label>
            <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border-gray-300 dark:border-gray-700" required />
          </div>
          <div class="flex justify-between items-center">
            <Link href="/units" class="bg-gray-500 dark:bg-gray-700 text-white px-4 py-2 rounded shadow hover:bg-gray-600 dark:hover:bg-gray-800">Back</Link>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700 transition">Update</button>
          </div>
        </form>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
<script setup>
import { useForm, usePage, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
const { props: pageProps } = usePage();
const errors = pageProps.errors || {};
const props = defineProps({ unit: Object });
const form = useForm({ name: props.unit.name });
function submit() {
  form.put(`/units/${props.unit.id}`);
}
</script>
