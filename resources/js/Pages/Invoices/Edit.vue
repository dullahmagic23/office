<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-4">Edit Invoice</h1>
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
          <label class="block mb-1 font-semibold">Invoice Number</label>
          <input type="text" v-model="form.invoice_number" class="w-full border rounded px-3 py-2" required />
          <InputError :message="form.errors.invoice_number" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Amount</label>
          <input type="number" v-model="form.amount" class="w-full border rounded px-3 py-2" required min="0.01" step="0.01" />
          <InputError :message="form.errors.amount" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Status</label>
          <select v-model="form.status" class="w-full border rounded px-3 py-2" required>
            <option value="draft">Draft</option>
            <option value="sent">Sent</option>
            <option value="paid">Paid</option>
            <option value="overdue">Overdue</option>
          </select>
          <InputError :message="form.errors.status" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Issued Date</label>
          <input type="date" v-model="form.issued_date" class="w-full border rounded px-3 py-2" required />
          <InputError :message="form.errors.issued_date" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Due Date</label>
          <input type="date" v-model="form.due_date" class="w-full border rounded px-3 py-2" required />
          <InputError :message="form.errors.due_date" />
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
  invoice: Object,
  orders: Array
});

const form = useForm({
  order_id: '',
  invoice_number: '',
  amount: '',
  status: 'draft',
  issued_date: '',
  due_date: '',
  notes: ''
});

watchEffect(() => {
  if (props.invoice) {
    form.order_id = props.invoice.order_id;
    form.invoice_number = props.invoice.invoice_number;
    form.amount = props.invoice.amount;
    form.status = props.invoice.status;
    form.issued_date = props.invoice.issued_date;
    form.due_date = props.invoice.due_date;
    form.notes = props.invoice.notes;
  }
});

function submit() {
  form.put(`/invoices/${props.invoice.id}`);
}
</script>
