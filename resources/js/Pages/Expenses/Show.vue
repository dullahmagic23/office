<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Expense Details</h1>
    </template>
    <div class="bg-white shadow rounded p-6 max-w-lg dark:bg-gray-900 dark:text-gray-100">
      <div class="mb-2"><strong>Type:</strong> {{ expense.type }}</div>
      <div class="mb-2"><strong>Amount:</strong> {{ expense.amount }}</div>
      <div class="mb-2"><strong>Date:</strong> {{ expense.date }}</div>
      <div class="mb-2"><strong>Order:</strong> {{ expense.order ? 'Order #' + expense.order.id : '-' }}</div>
      <div class="mb-2"><strong>Description:</strong> {{ expense.description }}</div>
      <div class="mt-4 flex gap-2">
        <inertia-link :href="route('expenses.edit', expense.id)">
          <PrimaryButton>Edit</PrimaryButton>
        </inertia-link>
        <inertia-link :href="route('expenses.index')">
          <SecondaryButton>Back</SecondaryButton>
        </inertia-link>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import SecondaryButton from '@/components/SecondaryButton.vue';

const props = defineProps({
  expense: Object,
});
</script>
