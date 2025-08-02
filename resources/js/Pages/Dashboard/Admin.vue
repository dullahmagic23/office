<template>
  <AuthenticatedLayout>
    <template #header>
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gradient-to-r from-blue-50 via-purple-50 to-pink-50 rounded-b-2xl shadow-md p-6 border-b border-blue-100">
        <div>
          <h1 class="text-3xl font-extrabold text-blue-800 tracking-tight drop-shadow">Admin Dashboard</h1>
          <p class="text-gray-500 mt-1">Welcome, Admin! Here is a quick overview and recent activity.</p>
        </div>
      </div>
    </template>
    <div class="p-6 max-w-7xl mx-auto mt-6">
      <div class="mb-10">
        <h2 class="text-xl font-bold mb-4 tracking-tight text-blue-700">Quick Access</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
          <div class="bg-gradient-to-br from-blue-100 to-blue-300 text-blue-900 rounded-2xl px-6 py-6 text-center shadow-lg border border-blue-200 flex flex-col items-center justify-center gap-2 hover:scale-105 transition">
            <svg class="w-8 h-8 mb-2 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-2a4 4 0 10-8 0 4 4 0 008 0z"/></svg>
            <div class="text-xs uppercase font-semibold tracking-wider">Users</div>
            <div class="text-2xl font-extrabold">{{ stats.users }}</div>
          </div>
          <div class="bg-gradient-to-br from-green-100 to-green-300 text-green-900 rounded-2xl px-6 py-6 text-center shadow-lg border border-green-200 flex flex-col items-center justify-center gap-2 hover:scale-105 transition">
            <svg class="w-8 h-8 mb-2 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <div class="text-xs uppercase font-semibold tracking-wider">Orders</div>
            <div class="text-2xl font-extrabold">{{ stats.orders }}</div>
          </div>
          <div class="bg-gradient-to-br from-yellow-100 to-yellow-300 text-yellow-900 rounded-2xl px-6 py-6 text-center shadow-lg border border-yellow-200 flex flex-col items-center justify-center gap-2 hover:scale-105 transition">
            <svg class="w-8 h-8 mb-2 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z"/></svg>
            <div class="text-xs uppercase font-semibold tracking-wider">Payments</div>
            <div class="text-2xl font-extrabold">{{ stats.payments }}</div>
          </div>
        </div>
      </div>
      <!-- Charts Section -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10 bg-gradient-to-br from-gray-50 to-white rounded-2xl p-6 shadow-md border border-gray-100">
        <div class=" rounded-xl shadow p-6 flex flex-col justify-between min-h-[320px]">
          <h3 class="text-lg font-bold mb-4">Income (Payments) - {{ monthYearTitle }}</h3>
          <div v-if="incomeData && incomeData.length">
            <canvas ref="incomeChartRef" height="120"></canvas>
          </div>
          <div v-else class="flex-1 flex items-center justify-center text-gray-400">No income data for this month.</div>
        </div>
        <div class=" rounded-xl shadow p-6 flex flex-col justify-between min-h-[320px]">
          <h3 class="text-lg font-bold mb-4">Expenses - {{ expenseMonthYearTitle }}</h3>
          <div v-if="expenseData && expenseData.length">
            <canvas ref="expenseChartRef" height="120"></canvas>
          </div>
          <div v-else class="flex-1 flex items-center justify-center text-gray-400">No expense data for this month.</div>
        </div>
      </div>
      <div class=" rounded-2xl shadow p-6 border border-gray-100">
        <h2 class="text-lg font-bold mb-4 flex items-center justify-between">
          Recent Activity
          <Link href="/activities" class="text-blue-600 text-sm hover:underline">View All</Link>
        </h2>
        <div v-if="recentActivities && recentActivities.length">
          <ul class="divide-y divide-gray-100">
            <li v-for="activity in recentActivities" :key="activity.id" class="py-3 flex items-center justify-between">
              <div>
                <span class="font-semibold text-gray-800">{{ activity.user?.name || 'System' }}</span>
                <span class="mx-2 text-gray-400">•</span>
                <span class="text-blue-700 font-semibold">{{ activity.action }}</span>
                <span class="mx-2 text-gray-400">•</span>
                <span class="text-gray-600">{{ activity.description }}</span>
              </div>
              <div class="text-xs text-gray-400">{{ formatDate(activity.created_at) }}</div>
            </li>
          </ul>
        </div>
        <div v-else class="text-gray-400 text-center py-8">No recent activity.</div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';
import DashboardCard from '@/Components/DashboardCard.vue';
import {
  UserGroupIcon, KeyIcon, ShieldCheckIcon, UserIcon, IdentificationIcon, ClipboardDocumentListIcon, Cog6ToothIcon, ArchiveBoxIcon, TagIcon, CurrencyDollarIcon, BanknotesIcon, GiftIcon, CreditCardIcon, DocumentTextIcon
} from '@heroicons/vue/24/outline';
import { formatDate } from '@/utils';
import { ref, onMounted, computed, nextTick } from 'vue';
import { Chart, registerables } from 'chart.js';
Chart.register(...registerables);

const props = defineProps({
  stats: Object,
  recentActivities: Array,
  incomeData: Array,
  expenseData: Array,
});

const incomeChartRef = ref(null);
const expenseChartRef = ref(null);

const monthYearTitle = computed(() => {
  if (props.incomeData && props.incomeData.length > 0) {
    // Try to get the month and year from the first data point's full_date if available
    const first = props.incomeData[0];
    if (first.full_date) {
      const date = new Date(first.full_date);
      return date.toLocaleString('default', { month: 'long', year: 'numeric' });
    }
    // Fallback: try to get from label if it's a full date string
    if (first.label && first.label.length > 2) {
      const date = new Date(first.label);
      return date.toLocaleString('default', { month: 'long', year: 'numeric' });
    }
  }
  // Fallback to current month/year
  const now = new Date();
  return now.toLocaleString('default', { month: 'long', year: 'numeric' });
});

const expenseMonthYearTitle = computed(() => {
  if (props.expenseData && props.expenseData.length > 0) {
    const first = props.expenseData[0];
    if (first.full_date) {
      const date = new Date(first.full_date);
      return date.toLocaleString('default', { month: 'long', year: 'numeric' });
    }
    if (first.label && first.label.length > 2) {
      const date = new Date(first.label);
      return date.toLocaleString('default', { month: 'long', year: 'numeric' });
    }
  }
  const now = new Date();
  return now.toLocaleString('default', { month: 'long', year: 'numeric' });
});

const showIncomeSkeleton = computed(() => !props.incomeData || props.incomeData.length === 0);
const showExpenseSkeleton = computed(() => !props.expenseData || props.expenseData.length === 0);

onMounted(async () => {
  await nextTick();
  if (incomeChartRef.value && props.incomeData && props.incomeData.length) {
    new Chart(incomeChartRef.value, {
      type: 'line',
      data: {
        labels: props.incomeData.map(d => d.label),
        datasets: [{
          label: 'Income',
          data: props.incomeData.map(d => d.value),
          borderColor: '#2563eb',
          backgroundColor: 'rgba(37,99,235,0.1)',
          fill: true,
          tension: 0.4,
          pointRadius: 4,
          pointHoverRadius: 6,
        }],
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: ctx => `TZS ${Number(ctx.parsed.y).toLocaleString()}`
            }
          },
          title: {
            display: false
          }
        },
        scales: {
          x: {
            title: { display: true, text: 'Day' },
            grid: { display: false },
          },
          y: {
            title: { display: true, text: 'Amount (TZS)' },
            beginAtZero: true,
            grid: { color: '#f3f4f6' },
          }
        },
      },
    });
  }
  if (expenseChartRef.value && props.expenseData && props.expenseData.length) {
    new Chart(expenseChartRef.value, {
      type: 'line',
      data: {
        labels: props.expenseData.map(d => d.label),
        datasets: [{
          label: 'Expenses',
          data: props.expenseData.map(d => d.value),
          borderColor: '#f59e42',
          backgroundColor: 'rgba(245,158,66,0.1)',
          fill: true,
          tension: 0.4,
          pointRadius: 4,
          pointHoverRadius: 6,
        }],
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: ctx => `TZS ${Number(ctx.parsed.y).toLocaleString()}`
            }
          },
          title: {
            display: false
          }
        },
        scales: {
          x: {
            title: { display: true, text: 'Day' },
            grid: { display: false },
          },
          y: {
            title: { display: true, text: 'Amount (TZS)' },
            beginAtZero: true,
            grid: { color: '#f3f4f6' },
          }
        },
      },
    });
  }
});

const dashboardItems = [
  { key: 'users', label: 'Users', icon: UserGroupIcon, to: '/users' },
  { key: 'roles', label: 'Roles', icon: KeyIcon, to: '/roles' },
  { key: 'permissions', label: 'Permissions', icon: ShieldCheckIcon, to: '/permissions' },
  { key: 'clients', label: 'Clients', icon: UserIcon, to: '/clients' },
];
</script>

<style scoped>
/* Skeleton loader styles */
</style>
