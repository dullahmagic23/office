<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-4">Edit Payroll</h1>
      <form @submit.prevent="submit">
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Employee</label>
          <select v-model="form.employee_id" class="w-full border rounded px-3 py-2" required>
            <option value="" disabled>Select employee</option>
            <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
          </select>
          <InputError :message="form.errors.employee_id" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Month</label>
          <input type="text" v-model="form.month" class="w-full border rounded px-3 py-2" required placeholder="YYYY-MM" />
          <InputError :message="form.errors.month" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Salary</label>
          <input type="number" v-model="form.salary" class="w-full border rounded px-3 py-2" required min="0" step="0.01" />
          <InputError :message="form.errors.salary" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Bonuses</label>
          <select v-model="form.bonus_ids" multiple class="w-full border rounded px-3 py-2" size="4">
            <option v-for="bonus in filteredBonuses" :key="bonus.id" :value="bonus.id">
              {{ bonus.type }} ({{ formatTZS(bonus.amount) }}) - {{ bonus.date }}
            </option>
          </select>
          <p class="text-sm text-gray-600 mt-1">Hold Ctrl/Cmd to select multiple bonuses</p>
          <InputError :message="form.errors.bonus_ids" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Deductions</label>
          <input type="number" v-model="form.deductions" class="w-full border rounded px-3 py-2" min="0" step="0.01" />
          <InputError :message="form.errors.deductions" />
        </div>

        <!-- Calculation Summary -->
        <div class="mb-4 p-4 bg-gray-50 rounded border">
          <h3 class="font-semibold mb-2">Calculation Summary</h3>
          <div class="space-y-1 text-sm">
            <div class="flex justify-between">
              <span>Base Salary:</span>
              <span>{{ formatTZS(parseFloat(form.salary) || 0) }}</span>
            </div>
            <div class="flex justify-between">
              <span>Selected Bonuses:</span>
              <span>{{ formatTZS(totalBonuses) }}</span>
            </div>
            <div v-if="selectedBonuses.length > 0" class="ml-4 text-xs text-gray-600">
                              <div v-for="bonus in selectedBonuses" :key="bonus.id">
                  • {{ bonus.type }}: {{ formatTZS(bonus.amount) }}
                </div>
            </div>
            <div class="flex justify-between">
              <span>Deductions:</span>
              <span>-{{ formatTZS(parseFloat(form.deductions) || 0) }}</span>
            </div>
            <div class="border-t pt-1 mt-1">
                          <div class="flex justify-between font-semibold">
              <span>Total Amount:</span>
              <span class="text-blue-600">{{ formatTZS(calculatedPaidAmount) }}</span>
            </div>
            </div>
          </div>
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Paid Amount</label>
          <input type="number" v-model="calculatedPaidAmount" class="w-full border rounded px-3 py-2 bg-gray-100" readonly />
          <p class="text-sm text-gray-600 mt-1">Auto-calculated: Salary + Bonuses - Deductions</p>
          <InputError :message="form.errors.paid_amount" />
        </div>
        <div class="flex justify-end space-x-2">
          <Link :href="`/payrolls/${payroll.id}/print`" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700" target="_blank">Print</Link>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { defineProps, watchEffect, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { formatTZS } from '@/utils.js';

const props = defineProps({
  payroll: Object,
  employees: Array,
  bonuses: Array
});

const form = useForm({
  employee_id: '',
  month: '',
  salary: '',
  bonus_ids: [],
  deductions: '',
  paid_amount: ''
});

watchEffect(() => {
  if (props.payroll) {
    form.employee_id = props.payroll.employee_id;
    form.month = props.payroll.month;
    form.salary = props.payroll.salary;
    form.bonus_ids = props.payroll.bonuses ? props.payroll.bonuses.map(b => b.id) : [];
    form.deductions = props.payroll.deductions;
    form.paid_amount = props.payroll.paid_amount;
  }
});

const filteredBonuses = computed(() => {
  if (!form.employee_id) return [];
  return props.bonuses.filter(bonus => bonus.employee_id == form.employee_id);
});

const selectedBonuses = computed(() => {
  return props.bonuses.filter(bonus => form.bonus_ids.includes(bonus.id));
});

const totalBonuses = computed(() => {
  return selectedBonuses.value.reduce((total, bonus) => total + parseFloat(bonus.amount || 0), 0);
});

const calculatedPaidAmount = computed(() => {
  const salary = parseFloat(form.salary) || 0;
  const deductions = parseFloat(form.deductions) || 0;
  return (salary + totalBonuses.value - deductions).toFixed(2);
});

function submit() {
  // Set the calculated paid amount before submitting
  form.paid_amount = calculatedPaidAmount.value;
  form.put(`/payrolls/${props.payroll.id}`);
}
</script>
