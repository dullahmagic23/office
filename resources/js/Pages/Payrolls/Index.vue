<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Payrolls</h2>
    </template>
    <div class="p-6">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Payrolls</h1>
        <Link href="/payrolls/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Payroll</Link>
      </div>
      <table class="min-w-full border">
        <thead>
          <tr>
            <th class="px-4 py-2 border">Employee</th>
            <th class="px-4 py-2 border">Month</th>
            <th class="px-4 py-2 border">Salary</th>
            <th class="px-4 py-2 border">Bonuses</th>
            <th class="px-4 py-2 border">Deductions</th>
            <th class="px-4 py-2 border">Total Amount</th>
            <th class="px-4 py-2 border">Paid</th>
            <th class="px-4 py-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="payroll in payrolls.data" :key="payroll.id">
            <td class="px-4 py-2 border">{{ payroll.employee?.name || '' }}</td>
            <td class="px-4 py-2 border">{{ payroll.month }}</td>
            <td class="px-4 py-2 border">{{ formatTZS(payroll.salary) }}</td>
            <td class="px-4 py-2 border">
              <div v-if="payroll.bonuses && payroll.bonuses.length > 0">
                <div v-for="bonus in payroll.bonuses" :key="bonus.id" class="text-sm">
                  {{ bonus.type }}: {{ formatTZS(bonus.amount) }}
                </div>
                <div class="font-semibold text-green-600">
                  Total: {{ formatTZS(payroll.total_bonuses || calculateTotalBonuses(payroll)) }}
                </div>
              </div>
              <span v-else class="text-gray-500">No bonuses</span>
            </td>
            <td class="px-4 py-2 border">{{ formatTZS(payroll.deductions) }}</td>
            <td class="px-4 py-2 border font-semibold">
              {{ formatTZS(payroll.total_amount || calculateTotalAmount(payroll)) }}
            </td>
            <td class="px-4 py-2 border">{{ formatTZS(payroll.paid_amount) }}</td>
            <td class="px-4 py-2 border space-x-2">
              <Link :href="`/payrolls/${payroll.id}`" class="text-blue-600 hover:underline">View</Link>
              <Link :href="`/payrolls/${payroll.id}/edit`" class="text-yellow-600 hover:underline">Edit</Link>
              <Link :href="`/payrolls/${payroll.id}/print`" class="text-green-600 hover:underline" target="_blank">Print</Link>
              <button @click="deletePayroll(payroll.id)" class="text-red-600 hover:underline">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <Pagination :links="payrolls.links" />
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import Pagination from '@/components/Pagination.vue';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { defineProps } from 'vue';
import { formatTZS } from '@/utils.js';

const props = defineProps({
  payrolls: Object
});

function deletePayroll(id) {
  if (confirm('Are you sure you want to delete this payroll?')) {
    router.delete(`/payrolls/${id}`);
  }
}

function calculateTotalBonuses(payroll) {
  return payroll.bonuses ? payroll.bonuses.reduce((total, bonus) => total + parseFloat(bonus.amount || 0), 0).toFixed(2) : '0.00';
}

function calculateTotalAmount(payroll) {
  const salary = parseFloat(payroll.salary) || 0;
  const deductions = parseFloat(payroll.deductions) || 0;
  const totalBonuses = payroll.bonuses ? payroll.bonuses.reduce((total, bonus) => total + parseFloat(bonus.amount || 0), 0) : 0;
  return (salary + totalBonuses - deductions).toFixed(2);
}
</script>
