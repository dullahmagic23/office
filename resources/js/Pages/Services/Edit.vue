<template>
  <div class="p-6 max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Edit Service</h1>
    <form @submit.prevent="submit">
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Name</label>
        <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Description</label>
        <textarea v-model="form.description" class="w-full border rounded px-3 py-2"></textarea>
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Base Price</label>
        <input v-model="form.base_price" type="number" step="0.01" class="w-full border rounded px-3 py-2" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Category</label>
        <select v-model="form.category_id" class="w-full border rounded px-3 py-2" required>
          <option value="" disabled>Select category</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Materials (comma separated)</label>
        <input v-model="form.materials" type="text" class="w-full border rounded px-3 py-2" />
      </div>
      <div class="flex justify-end">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { reactive, watchEffect } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import { defineProps } from 'vue';

const props = defineProps({
  service: Object,
  categories: Array
});

const form = reactive({
  name: '',
  description: '',
  base_price: '',
  category_id: '',
  materials: ''
});

watchEffect(() => {
  if (props.service) {
    form.name = props.service.name;
    form.description = props.service.description;
    form.base_price = props.service.base_price;
    form.category_id = props.service.category_id;
    form.materials = props.service.materials || '';
  }
});

function submit() {
  Inertia.put(`/services/${props.service.id}`, form);
}
</script>
