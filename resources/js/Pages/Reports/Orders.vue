<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Orders Report</h2>
    </template>
    <div class="py-8 max-w-7xl mx-auto">
  <div class="p-4 rounded shadow mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <h3 class="font-bold mb-2">Total Orders: <span class="text-green-700">{{ summary.total | formatTZS }}</span></h3>
          <div class="text-sm text-gray-500">Total Records: {{ summary.count }}</div>
        </div>
        <div class="flex gap-2 items-end">
          <div>
            <label class="block text-xs font-semibold mb-1">Start Date</label>
            <input type="date" v-model="filters.start_date" class="border rounded px-2 py-1" />
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">End Date</label>
            <input type="date" v-model="filters.end_date" class="border rounded px-2 py-1" />
          </div>
          <button @click="applyFilters" class="bg-blue-600 text-white px-3 py-2 rounded">Filter</button>
          <button @click="resetFilters" class="bg-gray-200 text-gray-700 px-3 py-2 rounded hover:bg-gray-300">Reset</button>
          <button @click="exportExcel" class="bg-green-600 text-white px-3 py-2 rounded">Export Excel</button>
          <button @click="exportPDF" class="bg-gray-700 text-white px-3 py-2 rounded">Export PDF</button>
        </div>
      </div>
  <div class="p-4 rounded shadow">
        <table class="min-w-full text-xs md:text-sm">
          <thead>
            <tr>
              <th class="px-4 py-2 border">#</th>
              <th class="px-4 py-2 border">Client</th>
              <th class="px-4 py-2 border">Amount</th>
              <th class="px-4 py-2 border">Date</th>
              <th class="px-4 py-2 border">Status</th>
              <th class="px-4 py-2 border">Payment Status</th>
              <th class="px-4 py-2 border">Notes</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="order in orders.data" :key="order.id">
              <td class="px-4 py-2 border">{{ order.id }}</td>
              <td class="px-4 py-2 border">{{ order.client?.name || '-' }}</td>
              <td class="px-4 py-2 border">{{ formatTZS(order.price) }}</td>
              <td class="px-4 py-2 border">{{ formatDate(order.created_at) }}</td>
              <td class="px-4 py-2 border">{{ order.status }}</td>
              <td class="px-4 py-2 border">{{ order.payment_status }}</td>
              <td class="px-4 py-2 border">{{ order.notes }}</td>
            </tr>
          </tbody>
        </table>
        <Pagination :links="orders.links" class="mt-6" />
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import Pagination from '@/components/Pagination.vue';
import { formatTZS } from '@/utils.js';

const props = defineProps({
  orders: Object,
  summary: Object,
  filters: Object,
});

const filters = ref({
  start_date: props.filters?.start_date || '',
  end_date: props.filters?.end_date || '',
});

function applyFilters() {
  router.get(route('reports.orders'), { ...filters.value }, { preserveState: true, replace: true });
}
function resetFilters() {
  filters.value.start_date = '';
  filters.value.end_date = '';
  applyFilters();
}
function exportExcel() {
  const params = new URLSearchParams(filters.value).toString();
  window.open(`/reports/orders/export/excel?${params}`, '_blank');
}
function exportPDF() {
  const params = new URLSearchParams(filters.value).toString();
  window.open(`/reports/orders/export/pdf?${params}`, '_blank');
}
function formatDate(date) {
  return new Date(date).toLocaleDateString();
}
</script>

<script>
export default {
  filters: {
    formatTZS(value) {
      return formatTZS(value);
    },
  },
};
</script>
