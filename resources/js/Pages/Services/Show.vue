<template>
  <div class="p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Service Details</h1>
    <div class="mb-4">
      <strong>Name:</strong> {{ service.name }}
    </div>
    <div class="mb-4">
      <strong>Description:</strong> {{ service.description }}
    </div>
    <div class="mb-4">
      <strong>Base Price:</strong> {{ service.base_price }}
    </div>
    <div class="mb-4">
      <strong>Category:</strong> {{ service.category?.name || '' }}
    </div>
    <div class="mb-4">
      <strong>Materials Used:</strong>
      <ul class="list-disc ml-6">
        <li v-for="material in service.materials || []" :key="material.id">{{ material.name }} ({{ material.type }}, {{ material.size }})</li>
      </ul>
    </div>
    <div class="mb-4">
      <strong>Dynamic Price Adjustments:</strong>
      <ul class="list-disc ml-6">
        <li v-for="adj in service.price_adjustments || []" :key="adj.id">{{ adj.description }}: {{ adj.amount }}</li>
      </ul>
    </div>
    <div class="mb-4">
      <strong>Customer Files/Artwork:</strong>
      <ul class="list-disc ml-6">
        <li v-for="file in service.files || []" :key="file.id">
          <a :href="file.url" target="_blank" class="text-blue-600 underline">{{ file.name }}</a>
        </li>
      </ul>
      <form @submit.prevent="uploadFile" class="mt-2">
        <input type="file" @change="onFileChange" />
        <button type="submit" class="ml-2 bg-blue-600 text-white px-3 py-1 rounded">Upload</button>
      </form>
    </div>
    <div class="mb-4">
      <strong>Assigned Employee:</strong> {{ service.employee?.name || 'N/A' }}
    </div>
    <div class="flex space-x-2">
      <Link :href="`/services/${service.id}/edit`" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</Link>
      <Link href="/services" class="bg-gray-500 text-white px-4 py-2 rounded">Back</Link>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import { defineProps } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  service: Object
});

const file = ref(null);

function onFileChange(e) {
  file.value = e.target.files[0];
}

function uploadFile() {
  if (!file.value) return;
  const formData = new FormData();
  formData.append('file', file.value);
  Inertia.post(`/services/${props.service.id}/files`, formData);
}
</script>
