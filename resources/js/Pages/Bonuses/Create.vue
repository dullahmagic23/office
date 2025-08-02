<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-4">Add Bonus</h1>
      <form @submit.prevent="submit">
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Employee</label>
          <select v-model="form.employee_id" class="w-full border rounded px-3 py-2" required>
            <option value="" disabled>Select employee</option>
            <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
          </select>
          <InputError :message="form.errors.employee_id" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Type</label>
          <input type="text" v-model="form.type" class="w-full border rounded px-3 py-2" required />
          <InputError :message="form.errors.type" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Amount</label>
          <input type="number" v-model="form.amount" class="w-full border rounded px-3 py-2" required min="0" step="0.01" />
          <InputError :message="form.errors.amount" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Date</label>
          <input type="date" v-model="form.date" class="w-full border rounded px-3 py-2" required />
          <InputError :message="form.errors.date" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Order (optional)</label>
          <select v-model="form.order_id" class="w-full border rounded px-3 py-2">
            <option value="">None</option>
            <option v-for="order in orders" :key="order.id" :value="order.id">#{{ order.id }}</option>
          </select>
          <InputError :message="form.errors.order_id" />
        </div>
        <div class="flex justify-end">
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save</button>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { defineProps } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
  employees: Array,
  orders: Array
});

const form = useForm({
  employee_id: '',
  type: '',
  amount: '',
  date: '',
  order_id: ''
});

function submit() {
  form.post('/bonuses');
}
</script>
