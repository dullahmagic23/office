<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Invoices</h2>
    </template>
    <div class="p-6">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Invoices</h1>
        <Link href="/invoices/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Invoice</Link>
      </div>
      <table class="min-w-full border">
        <thead>
          <tr>
            <th class="px-4 py-2 border">Invoice #</th>
            <th class="px-4 py-2 border">Order ID</th>
            <th class="px-4 py-2 border">Amount</th>
            <th class="px-4 py-2 border">Status</th>
            <th class="px-4 py-2 border">Issued</th>
            <th class="px-4 py-2 border">Due</th>
            <th class="px-4 py-2 border">Notes</th>
            <th class="px-4 py-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="invoice in invoices.data" :key="invoice.id">
            <td class="px-4 py-2 border">{{ invoice.invoice_number }}</td>
            <td class="px-4 py-2 border">{{ invoice.order_id }}</td>
            <td class="px-4 py-2 border">{{ formatTZS(invoice.amount) }}</td>
            <td class="px-4 py-2 border">{{ invoice.status }}</td>
            <td class="px-4 py-2 border">{{ invoice.issued_date }}</td>
            <td class="px-4 py-2 border">{{ invoice.due_date }}</td>
            <td class="px-4 py-2 border">{{ invoice.notes }}</td>
            <td class="px-4 py-2 border space-x-2">
              <Link :href="`/invoices/${invoice.id}`" class="text-blue-600 hover:underline">View</Link>
              <Link :href="`/invoices/${invoice.id}/edit`" class="text-yellow-600 hover:underline">Edit</Link>
              <button @click="deleteInvoice(invoice.id)" class="text-red-600 hover:underline">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <Pagination :links="invoices.links" />
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import Pagination from '@/Components/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { defineProps } from 'vue';
import { formatTZS } from '@/utils';

const props = defineProps({
  invoices: Object
});

function deleteInvoice(id) {
  if (confirm('Are you sure you want to delete this invoice?')) {
    router.delete(`/invoices/${id}`);
  }
}
</script>
