<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Payments</h2>
    </template>
    <div class="p-6">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Payments</h1>
        <Link href="/payments/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Payment</Link>
      </div>
      <table class="min-w-full border">
        <thead>
          <tr>
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">Order ID</th>
            <th class="px-4 py-2 border">Amount</th>
            <th class="px-4 py-2 border">Payment Date</th>
            <th class="px-4 py-2 border">Payment Method</th>
            <th class="px-4 py-2 border">Notes</th>
            <th class="px-4 py-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="payment in payments.data" :key="payment.id">
            <td class="px-4 py-2 border">{{ payment.id }}</td>
            <td class="px-4 py-2 border">{{ payment.order_id }}</td>
            <td class="px-4 py-2 border">{{ payment.amount }}</td>
            <td class="px-4 py-2 border">{{ payment.payment_date }}</td>
            <td class="px-4 py-2 border">{{ payment.payment_method?.name || payment.payment_method_name || payment.paymentMethod?.name || 'N/A' }}</td>
            <td class="px-4 py-2 border">{{ payment.notes }}</td>
            <td class="px-4 py-2 border space-x-2">
              <Link :href="`/payments/${payment.id}`" class="text-blue-600 hover:underline">View</Link>
              <Link :href="`/payments/${payment.id}/edit`" class="text-yellow-600 hover:underline">Edit</Link>
              <button @click="deletePayment(payment.id)" class="text-red-600 hover:underline">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <Pagination :links="payments.links" />
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import Pagination from '@/components/Pagination.vue';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { defineProps } from 'vue';

const props = defineProps({
  payments: Object
});

function deletePayment(id) {
  if (confirm('Are you sure you want to delete this payment?')) {
    router.delete(`/payments/${id}`);
  }
}
</script>
