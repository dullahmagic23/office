<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-4">Payment Details</h1>
      <div class="mb-4"><strong>ID:</strong> {{ payment.id }}</div>
      <div class="mb-4"><strong>Order ID:</strong> {{ payment.order_id }}</div>
      <div class="mb-4"><strong>Amount:</strong> {{ payment.amount }}</div>
      <div class="mb-4"><strong>Payment Date:</strong> {{ payment.payment_date }}</div>
      <div class="mb-4"><strong>Payment Method:</strong> {{ payment.payment_method?.name || payment.paymentMethod?.name || 'N/A' }}</div>
      <div class="mb-4"><strong>Notes:</strong> {{ payment.notes }}</div>
      <div class="flex space-x-2 mt-6">
        <Link href="/payments" class="bg-gray-200 px-4 py-2 rounded">Back</Link>
        <Link :href="`/payments/${payment.id}/edit`" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</Link>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { defineProps } from 'vue';
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  payment: Object
});
</script>
