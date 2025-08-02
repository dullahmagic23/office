<template>
  <AuthenticatedLayout>
    <template #header class="p-6">
      <h1 class="text-2xl font-bold">Expenses</h1>
    </template>
    <div class="bg-white shadow rounded p-6 dark:bg-gray-900 dark:text-gray-100">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Expenses</h1>
        <Link :href="route('expenses.create')">
          <PrimaryButton>Add Expense</PrimaryButton>
        </Link>
      </div>
      <div class="mb-4 flex justify-between items-center">
        <form @submit.prevent="searchExpenses" class="flex gap-2">
          <input v-model="filters.search" type="text" placeholder="Search by type..." class="border rounded px-2 py-1 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
          <PrimaryButton type="submit">Search</PrimaryButton>
        </form>
      </div>
      <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-800">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Type</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Amount</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Order</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Description</th>
            <th class="px-6 py-3"></th>
          </tr>
        </thead>
        <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
          <tr v-for="expense in expenses.data" :key="expense.id" class="dark:hover:bg-gray-700">
            <td class="border px-4 py-2 dark:border-gray-700">{{ expense.type }}</td>
            <td class="border px-4 py-2 dark:border-gray-700">{{ expense.amount }}</td>
            <td class="border px-4 py-2 dark:border-gray-700">{{ expense.date }}</td>
            <td class="border px-4 py-2 dark:border-gray-700">{{ expense.order ? expense.order.id : '-' }}</td>
            <td class="border px-4 py-2 dark:border-gray-700">{{ expense.description }}</td>
            <td class="border px-4 py-2 flex gap-2 dark:border-gray-700">
              <Link :href="route('expenses.show', expense.id)">
                <PrimaryButton>View</PrimaryButton>
              </Link>
              <Link :href="route('expenses.edit', expense.id)">
                <SecondaryButton>Edit</SecondaryButton>
              </Link>
              <DangerButton @click="deleteExpense(expense.id)">Delete</DangerButton>
            </td>
          </tr>
        </tbody>
      </table>
      <Pagination :links="expenses.links" class="mt-4" />
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router, usePage, Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import Pagination from '@/Components/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  expenses: Object,
  filters: Object,
});

const filters = ref({ ...props.filters });

function searchExpenses() {
  router.get(route('expenses.index'), filters.value, { preserveState: true, replace: true });
}

function deleteExpense(id) {
  if (confirm('Are you sure you want to delete this expense?')) {
    router.delete(route('expenses.destroy', id));
  }
}
</script>
