<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-xl mx-auto">
      <div class="bg-white rounded-lg shadow p-6 border border-gray-100">
        <h1 class="text-2xl font-bold mb-6 text-blue-700">Edit Stationery Item</h1>
        <form @submit.prevent="submit">
          <div v-if="Object.keys(errors).length" class="mb-4">
            <ul class="bg-red-50 border border-red-200 text-red-700 rounded p-3 text-sm">
              <li v-for="(msg, key) in errors" :key="key">{{ msg }}</li>
            </ul>
          </div>
          <div class="mb-4">
            <label class="block mb-1 font-semibold">Name</label>
            <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2" required />
          </div>
          <div class="mb-4">
            <label class="block mb-1 font-semibold">Stock</label>
            <input v-model="form.stock" type="number" min="0" class="w-full border rounded px-3 py-2" required />
          </div>
          <div class="mb-4">
            <label class="block mb-1 font-semibold">Unit</label>
            <select v-model="form.unit_id" class="w-full border rounded px-3 py-2" required>
              <option value="" disabled>Select unit</option>
              <option v-for="unit in units" :key="unit.id" :value="unit.id">{{ unit.name }}</option>
            </select>
          </div>
          <div class="mb-4">
            <label class="block mb-1 font-semibold">Price</label>
            <input v-model="form.price" type="number" step="0.01" class="w-full border rounded px-3 py-2" required />
            <div v-if="form.price" class="text-xs text-gray-500 mt-1">Preview: {{ formatTZS(form.price) }}<span v-if="form.unit_id"> / {{ units.find(u => u.id == form.unit_id)?.name }}</span></div>
          </div>
          <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700 transition">Update</button>
          </div>
        </form>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { reactive, watchEffect } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import { defineProps } from 'vue';
import { formatTZS } from '@/utils';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { usePage } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
const { props: pageProps } = usePage();
const errors = pageProps.errors || {};

const props = defineProps({ stationery: Object, units: Array });
const form = useForm({
  name: '',
  stock: '',
  unit_id: '',
  price: ''
});

watchEffect(() => {
  if (props.stationery) {
    form.name = props.stationery.name;
    form.stock = props.stationery.stock;
    form.unit_id = props.stationery.unit_id || '';
    form.price = props.stationery.price;
  }
});

function submit() {
  Inertia.put(`/stationeries/${props.stationery.id}`, form);
}
</script>
