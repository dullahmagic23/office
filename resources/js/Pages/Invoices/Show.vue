<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-xl mx-auto">
  <h1 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">Invoice Details</h1>
      <div class="mb-4"><strong>Invoice #:</strong> {{ invoice.invoice_number }}</div>
      <div class="mb-4"><strong>Order ID:</strong> {{ invoice.order_id }}</div>
      <div class="mb-4"><strong>Amount:</strong> {{ invoice.amount }}</div>
      <div class="mb-4"><strong>Status:</strong> {{ invoice.status }}</div>
      <div class="mb-4"><strong>Issued Date:</strong> {{ invoice.issued_date }}</div>
      <div class="mb-4"><strong>Due Date:</strong> {{ invoice.due_date }}</div>
      <div class="mb-4"><strong>Notes:</strong> {{ invoice.notes }}</div>
      <div class="flex space-x-2 mt-6">
        <Link href="/invoices" class="bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-100 px-4 py-2 rounded">Back</Link>
        <Link :href="`/invoices/${invoice.id}/edit`" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</Link>
        <a :href="`/invoices/${invoice.id}/print`" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded">Print Invoice</a>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { defineProps } from 'vue';
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  invoice: Object
});
</script>
