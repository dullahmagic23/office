<template>
  <AuthenticatedLayout>
    <template #header>
     
    </template>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto mb-4">
       <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-6 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex-1">
              <h1 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">Admin Dashboard</h1>
              <p class="text-blue-100 mt-2 text-sm md:text-base">Welcome back! Here's what's happening with your business.</p>
            </div>
            <div class="flex gap-3">
              <button class="inline-flex items-center px-4 py-2 border border-blue-300 text-sm font-medium rounded-md text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Export Report
              </button>
              <button class="inline-flex items-center px-4 py-2 bg-white text-sm font-medium rounded-md text-blue-600 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                </svg>
                Settings
              </button>
            </div>
          </div>
        </div>
      </div>
      <!-- Stats Overview -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6">
        <!-- Users Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 bg-blue-50 rounded-lg p-3">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-2a4 4 0 10-8 0 4 4 0 008 0z"/>
                </svg>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Total Users</dt>
                  <dd class="flex items-baseline">
                    <div class="text-2xl font-semibold text-gray-900">{{ stats.users }}</div>
                    <div class="ml-2 flex items-baseline text-sm font-semibold text-green-600">
                      <svg class="self-center flex-shrink-0 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                      </svg>
                      <span class="sr-only">Increased by</span>
                      12%
                    </div>
                  </dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 px-5 py-3">
            <div class="text-sm">
              <Link href="/users" class="font-medium text-blue-700 hover:text-blue-900">View all users</Link>
            </div>
          </div>
        </div>

        <!-- Orders Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 bg-green-50 rounded-lg p-3">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Total Orders</dt>
                  <dd class="flex items-baseline">
                    <div class="text-2xl font-semibold text-gray-900">{{ stats.orders }}</div>
                    <div class="ml-2 flex items-baseline text-sm font-semibold text-green-600">
                      <svg class="self-center flex-shrink-0 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                      </svg>
                      <span class="sr-only">Increased by</span>
                      8.1%
                    </div>
                  </dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 px-5 py-3">
            <div class="text-sm">
              <Link href="/orders" class="font-medium text-green-700 hover:text-green-900">View all orders</Link>
            </div>
          </div>
        </div>

        <!-- Payments Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 bg-yellow-50 rounded-lg p-3">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z"/>
                </svg>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Total Payments</dt>
                  <dd class="flex items-baseline">
                    <div class="text-2xl font-semibold text-gray-900">{{ stats.payments }}</div>
                    <div class="ml-2 flex items-baseline text-sm font-semibold text-yellow-600">
                      <svg class="self-center flex-shrink-0 h-5 w-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                      </svg>
                      <span class="sr-only">Increased by</span>
                      5.4%
                    </div>
                  </dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 px-5 py-3">
            <div class="text-sm">
              <Link href="/payments" class="font-medium text-yellow-700 hover:text-yellow-900">View all payments</Link>
            </div>
          </div>
        </div>

        <!-- Revenue Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0 bg-purple-50 rounded-lg p-3">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Revenue This Month</dt>
                  <dd class="flex items-baseline">
                    <div class="text-2xl font-semibold text-gray-900">TZS {{ Number(stats.revenue || 0).toLocaleString() }}</div>
                    <div class="ml-2 flex items-baseline text-sm font-semibold text-purple-600">
                      <svg class="self-center flex-shrink-0 h-5 w-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                      </svg>
                      <span class="sr-only">Increased by</span>
                      10.1%
                    </div>
                  </dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 px-5 py-3">
            <div class="text-sm">
              <Link href="/reports" class="font-medium text-purple-700 hover:text-purple-900">View financial reports</Link>
            </div>
          </div>
        </div>
      </div>
      <!-- Charts Section -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mb-6">
        <!-- Income Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Income Overview</h3>
            <div class="flex items-center">
              <select class="form-select text-sm border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500 w-full sm:w-auto">
                <option>Last 7 Days</option>
                <option>Last 30 Days</option>
                <option>Last 90 Days</option>
              </select>
            </div>
          </div>
          <div class="relative h-[250px] md:h-[300px]">
            <div v-if="incomeData && incomeData.length" class="h-full">
              <canvas ref="incomeChartRef"></canvas>
            </div>
            <div v-else class="absolute inset-0 flex items-center justify-center text-gray-400">
              <div class="text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <p class="mt-2">No income data available</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Expenses Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Expense Breakdown</h3>
            <div class="flex items-center">
              <select class="form-select text-sm border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500 w-full sm:w-auto">
                <option>Last 7 Days</option>
                <option>Last 30 Days</option>
                <option>Last 90 Days</option>
              </select>
            </div>
          </div>
          <div class="relative h-[250px] md:h-[300px]">
            <div v-if="expenseData && expenseData.length" class="h-full">
              <canvas ref="expenseChartRef"></canvas>
            </div>
            <div v-else class="absolute inset-0 flex items-center justify-center text-gray-400">
              <div class="text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <p class="mt-2">No expense data available</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Activity and Quick Actions Section -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100">
          <div class="border-b border-gray-100 p-6">
            <div class="flex items-center justify-between">
              <h2 class="text-lg font-semibold text-gray-900">Recent Activity</h2>
              <Link href="/activities" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                View all
              </Link>
            </div>
          </div>
          <div class="p-6">
            <div v-if="recentActivities && recentActivities.length" class="flow-root">
              <ul class="-mb-8">
                <li v-for="(activity, index) in recentActivities" :key="activity.id">
                  <div class="relative pb-8">
                    <span v-if="index !== recentActivities.length - 1" class="absolute top-5 left-5 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                    <div class="relative flex items-start space-x-3">
                      <!-- Activity Icon -->
                      <div class="relative">
                        <span class="h-10 w-10 rounded-full bg-blue-50 flex items-center justify-center ring-8 ring-white">
                          <svg class="h-5 w-5 text-blue-600" v-if="activity.action === 'created'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                          </svg>
                          <svg class="h-5 w-5 text-green-600" v-else-if="activity.action === 'updated'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                          </svg>
                          <svg class="h-5 w-5 text-red-600" v-else-if="activity.action === 'deleted'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                          </svg>
                        </span>
                      </div>
                      <!-- Activity Content -->
                      <div class="min-w-0 flex-1">
                        <div>
                          <div class="text-sm font-medium text-gray-900">
                            {{ activity.user?.name || 'System' }}
                          </div>
                          <p class="mt-0.5 text-sm text-gray-500">
                            {{ activity.description }}
                          </p>
                        </div>
                        <div class="mt-2 text-sm text-gray-500">
                          <time :datetime="activity.created_at">{{ formatDate(activity.created_at) }}</time>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
            <div v-else class="text-center py-6">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
              </svg>
              <h3 class="mt-2 text-sm font-medium text-gray-900">No recent activity</h3>
              <p class="mt-1 text-sm text-gray-500">Get started by creating a new resource.</p>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
          <div class="border-b border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
          </div>
          <div class="p-6">
            <nav class="space-y-3">
              <Link v-for="item in dashboardItems" :key="item.key"
                :href="item.to"
                class="flex items-center px-4 py-3 text-sm font-medium text-gray-900 rounded-lg hover:bg-gray-50 group">
                <component :is="item.icon" 
                  class="flex-shrink-0 -ml-1 mr-3 h-6 w-6 text-gray-400 group-hover:text-blue-600" />
                {{ item.label }}
                <span class="ml-auto text-gray-400 group-hover:text-blue-600" aria-hidden="true">&rarr;</span>
              </Link>
            </nav>
          </div>
        </div>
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
        maintainAspectRatio: false,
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
            ticks: {
              maxRotation: 45,
              minRotation: 45
            }
          },
          y: {
            title: { display: true, text: 'Amount (TZS)' },
            beginAtZero: true,
            grid: { color: '#f3f4f6' },
            ticks: {
              callback: value => `TZS ${value.toLocaleString()}`
            }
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
        maintainAspectRatio: false,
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
            ticks: {
              maxRotation: 45,
              minRotation: 45
            }
          },
          y: {
            title: { display: true, text: 'Amount (TZS)' },
            beginAtZero: true,
            grid: { color: '#f3f4f6' },
            ticks: {
              callback: value => `TZS ${value.toLocaleString()}`
            }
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
