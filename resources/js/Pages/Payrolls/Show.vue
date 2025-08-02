<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-4">Payroll Details</h1>
      <div class="mb-4"><strong>Employee:</strong> {{ payroll.employee?.name || '' }}</div>
      <div class="mb-4"><strong>Month:</strong> {{ payroll.month }}</div>
      <div class="mb-4"><strong>Salary:</strong> {{ formatTZS(payroll.salary) }}</div>
      <div class="mb-4">
        <strong>Bonuses:</strong>
        <div v-if="payroll.bonuses && payroll.bonuses.length > 0" class="mt-2">
                      <div v-for="bonus in payroll.bonuses" :key="bonus.id" class="ml-4 mb-1">
              • {{ bonus.type }}: {{ formatTZS(bonus.amount) }} ({{ bonus.employee?.name }})
            </div>
                      <div class="ml-4 font-semibold text-green-600">
              Total Bonuses: {{ formatTZS(payroll.total_bonuses) }}
            </div>
        </div>
        <span v-else class="text-gray-500">No bonuses</span>
      </div>
              <div class="mb-4"><strong>Deductions:</strong> {{ formatTZS(payroll.deductions) }}</div>
      <div class="mb-4"><strong>Total Amount:</strong> <span class="font-semibold text-blue-600">{{ formatTZS(payroll.total_amount) }}</span></div>
      <div class="mb-4"><strong>Paid Amount:</strong> {{ formatTZS(payroll.paid_amount) }}</div>
      <div class="flex space-x-2 mt-6">
        <Link href="/payrolls" class="bg-gray-200 px-4 py-2 rounded">Back</Link>
        <Link :href="`/payrolls/${payroll.id}/edit`" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</Link>
        <Link :href="`/payrolls/${payroll.id}/print`" class="bg-green-500 text-white px-4 py-2 rounded" target="_blank">Print Payroll</Link>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { defineProps } from 'vue';
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatTZS } from '@/utils.js';

const props = defineProps({
  payroll: Object
});
</script>
