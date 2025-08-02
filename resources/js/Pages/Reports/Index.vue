<template>
  <Head title="Reports Dashboard" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports Dashboard</h2>
    </template>
    <div class="py-8 max-w-7xl mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="p-4 rounded shadow">
          <h3 class="font-bold mb-2">Purchases</h3>
          <div class="text-2xl font-bold">{{ purchasesSummary.total | formatTZS }}</div>
          <div class="text-sm text-gray-500">Total Purchases</div>
        </div>
  <div class="p-4 rounded shadow">
          <h3 class="font-bold mb-2">Expenses</h3>
          <div class="text-2xl font-bold">{{ expensesSummary.total | formatTZS }}</div>
          <div class="text-sm text-gray-500">Total Expenses</div>
        </div>
  <div class="p-4 rounded shadow">
          <h3 class="font-bold mb-2">Orders</h3>
          <div class="text-2xl font-bold">{{ ordersSummary.total | formatTZS }}</div>
          <div class="text-sm text-gray-500">Total Orders</div>
        </div>
  <div class="p-4 rounded shadow">
          <h3 class="font-bold mb-2">Stationeries</h3>
          <div class="text-2xl font-bold">{{ stationeriesSummary.total_stock }}</div>
          <div class="text-sm text-gray-500">Total Stock</div>
        </div>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
  <div class="p-4 rounded shadow">
          <h4 class="font-semibold mb-2">Purchases Over Time</h4>
          <canvas ref="purchasesChart"></canvas>
        </div>
  <div class="p-4 rounded shadow">
          <h4 class="font-semibold mb-2">Expenses Over Time</h4>
          <canvas ref="expensesChart"></canvas>
        </div>
  <div class="p-4 rounded shadow">
          <h4 class="font-semibold mb-2">Orders Over Time</h4>
          <canvas ref="ordersChart"></canvas>
        </div>
  <div class="p-4 rounded shadow">
          <h4 class="font-semibold mb-2">Stationeries Stock Over Time</h4>
          <canvas ref="stationeriesChart"></canvas>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { formatTZS } from '@/utils.js';
import Chart from 'chart.js/auto';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
  purchases: Array,
  purchasesSummary: Object,
  expenses: Array,
  expensesSummary: Object,
  orders: Array,
  ordersSummary: Object,
  stationeries: Array,
  stationeriesSummary: Object,
});

const purchasesSummary = ref(props.purchasesSummary);
const expensesSummary = ref(props.expensesSummary);
const ordersSummary = ref(props.ordersSummary);
const stationeriesSummary = ref(props.stationeriesSummary);

const purchasesChart = ref(null);
const expensesChart = ref(null);
const ordersChart = ref(null);
const stationeriesChart = ref(null);

function renderChart(canvasRef, label, data, color) {
  if (!canvasRef.value) return;
  new Chart(canvasRef.value, {
    type: 'line',
    data: {
      labels: data.map(d => d.month),
      datasets: [{
        label,
        data: data.map(d => d.total || d.total_stock),
        borderColor: color,
        backgroundColor: color + '33',
        fill: true,
        tension: 0.3,
      }],
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } },
    },
  });
}

onMounted(() => {
  renderChart(purchasesChart, 'Purchases', props.purchases, '#2563eb');
  renderChart(expensesChart, 'Expenses', props.expenses, '#dc2626');
  renderChart(ordersChart, 'Orders', props.orders, '#059669');
  renderChart(stationeriesChart, 'Stock', props.stationeries, '#f59e42');
});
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
