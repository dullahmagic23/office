<template>
  <AuthenticatedLayout>
    <template #header>
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 sticky top-0 z-30 bg-white/80 dark:bg-gray-900/80 backdrop-blur border-b border-gray-200 dark:border-gray-800 pb-2 shadow-sm">
        <div class="flex items-center gap-3">
          <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
          <div>
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-gray-100 tracking-tight">BI Dashboard</h1>
            <p class="text-gray-500 dark:text-gray-300 mt-1 text-sm">Comprehensive analytics and insights for your print business</p>
          </div>
        </div>
        <div class="flex items-center gap-4">
          <select v-model="selectedPeriod" @change="updatePeriod" class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
            <option value="week">This Week</option>
            <option value="month">This Month</option>
            <option value="quarter">This Quarter</option>
            <option value="year">This Year</option>
          </select>
          <button @click="refreshData" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 transition focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-900">Refresh</button>
        </div>
      </div>
    </template>

  <div class="py-8 max-w-7xl mx-auto mt-0">
      <!-- Live Metrics Cards -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <BICard accent="blue" class="hover:shadow-lg transition-shadow duration-200">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-gradient-to-br from-blue-100 to-blue-300 dark:from-blue-900 dark:to-blue-700 rounded-full shadow-inner">
              <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
              </svg>
            </div>
            <div>
              <p class="text-xs uppercase tracking-wide text-blue-500 font-semibold">Orders Today</p>
              <p class="text-3xl font-bold text-blue-900 animate-pulse">{{ liveMetrics.metrics?.orders_today || 0 }}</p>
            </div>
          </div>
        </BICard>
        <BICard accent="green" class="hover:shadow-lg transition-shadow duration-200">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-gradient-to-br from-green-100 to-green-300 dark:from-green-900 dark:to-green-700 rounded-full shadow-inner">
              <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z"/>
              </svg>
            </div>
            <div>
              <p class="text-xs uppercase tracking-wide text-green-500 font-semibold">Revenue Today</p>
              <p class="text-3xl font-bold text-green-900 animate-pulse">{{ formatTZS(liveMetrics.metrics?.revenue_today || 0) }}</p>
            </div>
          </div>
        </BICard>
        <BICard accent="yellow" class="hover:shadow-lg transition-shadow duration-200">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-gradient-to-br from-yellow-100 to-yellow-300 dark:from-yellow-900 dark:to-yellow-700 rounded-full shadow-inner">
              <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div>
              <p class="text-xs uppercase tracking-wide text-yellow-500 font-semibold">Pending Orders</p>
              <p class="text-3xl font-bold text-yellow-900 animate-pulse">{{ liveMetrics.metrics?.pending_orders || 0 }}</p>
            </div>
          </div>
        </BICard>
        <BICard accent="red" class="hover:shadow-lg transition-shadow duration-200">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-gradient-to-br from-red-100 to-red-300 dark:from-red-900 dark:to-red-700 rounded-full shadow-inner">
              <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
              </svg>
            </div>
            <div>
              <p class="text-xs uppercase tracking-wide text-red-500 font-semibold">Overdue Payments</p>
              <p class="text-3xl font-bold text-red-900 animate-pulse">{{ liveMetrics.metrics?.overdue_payments || 0 }}</p>
            </div>
          </div>
        </BICard>
      </div>

      <!-- Alerts Section -->
  <BICard v-if="flatAlerts.length" class="mb-8">
        <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
          <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
          </svg>
          Alerts
        </h2>
        <div class="space-y-3">
          <div v-for="alert in flatAlerts" :key="alert.id || alert.timestamp" :class="['flex items-start p-3 rounded-lg border-l-4', getAlertContainerClass(alert.level), 'dark:bg-gray-900 dark:border-gray-800']">
            <div class="flex-shrink-0 mt-1">
              <svg v-if="alert.level === 'critical'" class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
              <svg v-else-if="alert.level === 'warning'" class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              <svg v-else class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div class="ml-3">
              <p class="text-sm font-medium flex items-center gap-2" :class="[getAlertTextColor(alert.level), 'dark:text-gray-200']">
                {{ alert.message }}
                <span class="inline-block bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-300 text-xs px-2 py-0.5 rounded ml-2">{{ formatDate(alert.timestamp) }}</span>
              </p>
            </div>
          </div>
        </div>
      </BICard>
  <BICard v-else class="mb-8 text-center text-gray-400 dark:text-gray-500">
  <div class="py-8 flex flex-col items-center">
          <svg class="mx-auto w-10 h-10 mb-2 text-gray-300 dark:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
          <div>No alerts at this time.</div>
        </div>
      </BICard>

      <!-- Analytics Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
  <BICard accent="blue" class="hover:shadow-md transition-shadow duration-200">
          <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-2a4 4 0 10-8 0 4 4 0 008 0z"/>
            </svg>
            Client Insights
          </h3>
          <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div class="text-center p-3 bg-blue-50 dark:bg-blue-900 rounded-lg">
                <p class="text-2xl font-bold text-blue-600">{{ clientInsights.segments?.vip?.length || 0 }}</p>
                <p class="text-sm text-gray-600">VIP Clients</p>
              </div>
              <div class="text-center p-3 bg-green-50 dark:bg-green-900 rounded-lg">
                <p class="text-2xl font-bold text-green-600">{{ clientInsights.segments?.regular?.length || 0 }}</p>
                <p class="text-sm text-gray-600">Regular Clients</p>
              </div>
            </div>
            <div class="text-center p-3 bg-red-50 dark:bg-red-900 rounded-lg">
              <p class="text-2xl font-bold text-red-600">{{ clientInsights.atRiskClients?.length || 0 }}</p>
              <p class="text-sm text-gray-600">At Risk Clients</p>
            </div>
          </div>
        </BICard>

        <!-- Revenue Insights -->
  <BICard accent="green" class="hover:shadow-md transition-shadow duration-200">
          <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z"/>
            </svg>
            Revenue Insights
          </h3>
          <div class="space-y-4">
            <div class="text-center p-3 bg-green-50 dark:bg-green-900 rounded-lg">
              <p class="text-2xl font-bold text-green-600">
                {{ revenueData && revenueData.total_revenue != null ? formatTZS(Number(revenueData.total_revenue)) : '-' }}
              </p>
              <p class="text-sm text-gray-600">Total Revenue</p>
            </div>
            <div class="text-center p-3 bg-blue-50 dark:bg-blue-900 rounded-lg">
              <p class="text-2xl font-bold text-blue-600">{{ revenueData && typeof revenueData.growth_rate === 'number' ? (revenueData.growth_rate * 100).toFixed(1) + '%' : '-' }}</p>
              <p class="text-sm text-gray-600">Growth Rate</p>
            </div>
          </div>
        </BICard>

        <!-- Employee Insights -->
  <BICard accent="purple" class="hover:shadow-md transition-shadow duration-200">
          <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Employee Insights
          </h3>
          <div class="space-y-4">
            <div class="text-center p-3 bg-purple-50 dark:bg-purple-900 rounded-lg">
              <p class="text-2xl font-bold text-purple-600">{{ employeeInsights.topPerformers?.length || 0 }}</p>
              <p class="text-sm text-gray-600">Top Performers</p>
            </div>
            <div class="text-center p-3 bg-yellow-50 dark:bg-yellow-900 rounded-lg">
              <p class="text-2xl font-bold text-yellow-600">{{ employeeInsights.workloadDistribution?.length || 0 }}</p>
              <p class="text-sm text-gray-600">Active Employees</p>
            </div>
          </div>
        </BICard>

        <!-- Financial Insights -->
  <BICard accent="red" class="hover:shadow-md transition-shadow duration-200">
          <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            Financial Insights
          </h3>
          <div class="space-y-4">
            <div class="text-center p-3 bg-red-50 dark:bg-red-900 rounded-lg">
              <p class="text-2xl font-bold text-red-600">
                {{ formatTZS(financialInsights.cashFlowMetrics?.accounts_receivable?.outstanding_amount || 0) }}
              </p>
              <p class="text-sm text-gray-600">Outstanding Receivables</p>
            </div>
            <div class="text-center p-3 bg-green-50 dark:bg-green-900 rounded-lg">
              <p class="text-2xl font-bold text-green-600">
                {{ financialInsights.cashFlowMetrics?.payment_collection_rate?.toFixed(1) || 0 }}%
              </p>
              <p class="text-sm text-gray-600">Collection Rate</p>
            </div>
          </div>
        </BICard>
      </div>

      <!-- Quick Actions Polished -->
  <BICard class="mt-8">
        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
          <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
          Quick Actions
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <Link :href="route('bi.clients')" class="p-4 border rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900 transition flex items-center gap-3 group">
            <svg class="w-8 h-8 text-blue-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-2a4 4 0 10-8 0 4 4 0 008 0z"/>
            </svg>
            <div>
              <p class="font-medium">Client Analytics</p>
              <p class="text-sm text-gray-600">View detailed client insights</p>
            </div>
          </Link>
    <Link :href="route('bi.revenue')" class="p-4 border rounded-lg hover:bg-green-50 dark:hover:bg-green-900 transition flex items-center gap-3 group">
            <svg class="w-8 h-8 text-green-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z"/>
            </svg>
            <div>
              <p class="font-medium">Revenue Analytics</p>
              <p class="text-sm text-gray-600">Forecast and trends</p>
            </div>
          </Link>
    <Link :href="route('bi.custom-reports')" class="p-4 border rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900 transition flex items-center gap-3 group">
            <svg class="w-8 h-8 text-purple-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <div>
              <p class="font-medium">Custom Reports</p>
              <p class="text-sm text-gray-600">Build your own reports</p>
            </div>
          </Link>
        </div>
      </BICard>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatTZS } from '@/utils.js';
import BICard from '@/Components/BICard.vue';

const props = defineProps({
  liveMetrics: Object,
  clientInsights: Object,
  revenueData: Object,
  employeeInsights: Object,
  financialInsights: Object,
  operationalInsights: Object,
  period: String
});

const selectedPeriod = ref(props.period || 'month');

const updatePeriod = () => {
  router.get(route('bi.dashboard'), { period: selectedPeriod.value }, { preserveState: true });
};

const refreshData = () => {
  router.reload();
};

const getAlertClasses = (level) => {
  switch (level) {
    case 'critical':
      return 'bg-red-50 border-red-400';
    case 'warning':
      return 'bg-yellow-50 border-yellow-400';
    case 'info':
      return 'bg-blue-50 border-blue-400';
    default:
      return 'bg-gray-50 border-gray-400';
  }
};

const getAlertTextClasses = (level) => {
  switch (level) {
    case 'critical':
      return 'text-red-800';
    case 'warning':
      return 'text-yellow-800';
    case 'info':
      return 'text-blue-800';
    default:
      return 'text-gray-800';
  }
};

const alertTextColorMap = {
  critical: 'text-red-700',
  warning: 'text-yellow-700',
  info: 'text-blue-700',
  default: 'text-gray-700'
};
const getAlertTextColor = (level) => alertTextColorMap[level] || alertTextColorMap.default;

const alertBorderColorMap = {
  critical: 'border-red-400 bg-red-50',
  warning: 'border-yellow-400 bg-yellow-50',
  info: 'border-blue-400 bg-blue-50',
  default: 'border-gray-400 bg-gray-50'
};
const getAlertContainerClass = (level) => alertBorderColorMap[level] || alertBorderColorMap.default;

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleString();
};

// Flatten alerts if grouped by level
const flatAlerts = computed(() => {
  const alerts = props.liveMetrics?.alerts;
  if (Array.isArray(alerts)) return alerts;
  if (typeof alerts === 'object' && alerts !== null) {
    return Object.values(alerts).flat();
  }
  return [];
});

onMounted(() => {
  // Auto-refresh data every 5 minutes
  setInterval(() => {
    refreshData();
  }, 5 * 60 * 1000);
});
</script>
