<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-4">Edit Payment</h1>
      <form @submit.prevent="submit">
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Order</label>
          <select v-model="form.order_id" class="w-full border rounded px-3 py-2" required>
            <option value="" disabled>Select order</option>
            <option v-for="order in orders" :key="order.id" :value="order.id">#{{ order.id }}</option>
          </select>
          <InputError :message="form.errors.order_id" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Amount</label>
          <input type="number" v-model="form.amount" class="w-full border rounded px-3 py-2" required min="0.01" step="0.01" />
          <InputError :message="form.errors.amount" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Payment Date</label>
          <input type="date" v-model="form.payment_date" class="w-full border rounded px-3 py-2" required />
          <InputError :message="form.errors.payment_date" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Method</label>
          <input type="text" v-model="form.method" class="w-full border rounded px-3 py-2" required />
          <InputError :message="form.errors.method" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Notes</label>
          <textarea v-model="form.notes" class="w-full border rounded px-3 py-2"></textarea>
          <InputError :message="form.errors.notes" />
        </div>
        <div class="flex justify-end">
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { defineProps, watchEffect } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
  payment: Object,
  orders: Array
});

const form = useForm({
  order_id: '',
  amount: '',
  payment_date: '',
  method: '',
  notes: ''
});

watchEffect(() => {
  if (props.payment) {
    form.order_id = props.payment.order_id;
    form.amount = props.payment.amount;
    form.payment_date = props.payment.payment_date;
    form.method = props.payment.method;
    form.notes = props.payment.notes;
  }
});

function submit() {
  form.put(`/payments/${props.payment.id}`);
}
</script>
