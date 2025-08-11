<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import { Chart, registerables } from 'chart.js';
Chart.register(...registerables);

const revenueChart = ref(null);
const ordersChart = ref(null);

onMounted(() => {
    // Revenue Chart
    new Chart(revenueChart.value.getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Revenue',
                data: [30000, 35000, 25000, 45000, 40000, 50000],
                borderColor: '#4F46E5',
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Orders Chart
    new Chart(ordersChart.value.getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Orders',
                data: [65, 59, 80, 81, 56, 55],
                backgroundColor: '#818CF8'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                    Dashboard
                </h2>
                <div class="flex space-x-4">
                    <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        Generate Report
                    </button>
                    <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition dark:bg-gray-700 dark:text-gray-200">
                        Filter
                    </button>
                </div>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Quick Stats Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white shadow rounded-lg p-6 flex items-center dark:bg-gray-900 dark:text-gray-100">
                        <span class="bg-blue-100 text-blue-600 rounded-full p-3 mr-4 dark:bg-blue-900 dark:text-blue-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-2a4 4 0 10-8 0 4 4 0 008 0zm6 2a4 4 0 10-8 0 4 4 0 008 0z"/></svg>
                        </span>
                        <div>
                            <div class="text-lg font-semibold">Clients</div>
                            <div class="text-2xl font-bold">123</div>
                        </div>
                    </div>
                    <div class="bg-white shadow rounded-lg p-6 flex items-center dark:bg-gray-900 dark:text-gray-100">
                        <span class="bg-green-100 text-green-600 rounded-full p-3 mr-4 dark:bg-green-900 dark:text-green-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <div>
                            <div class="text-lg font-semibold">Employees</div>
                            <div class="text-2xl font-bold">45</div>
                        </div>
                    </div>
                    <div class="bg-white shadow rounded-lg p-6 flex items-center dark:bg-gray-900 dark:text-gray-100">
                        <span class="bg-yellow-100 text-yellow-600 rounded-full p-3 mr-4 dark:bg-yellow-900 dark:text-yellow-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 7v4a1 1 0 001 1h3m10-5h3a1 1 0 011 1v4a1 1 0 01-1 1h-3m-4 4v4m0 0H7a1 1 0 01-1-1v-4m8 5h4a1 1 0 001-1v-4m-5 5v-4"/></svg>
                        </span>
                        <div>
                            <div class="text-lg font-semibold">Orders</div>
                            <div class="text-2xl font-bold">210</div>
                        </div>
                    </div>
                    <div class="bg-white shadow rounded-lg p-6 flex items-center dark:bg-gray-900 dark:text-gray-100">
                        <span class="bg-purple-100 text-purple-600 rounded-full p-3 mr-4 dark:bg-purple-900 dark:text-purple-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 17v-2a4 4 0 018 0v2m-4-4V7a4 4 0 10-8 0v6m8 4v2a4 4 0 01-8 0v-2"/></svg>
                        </span>
                        <div>
                            <div class="text-lg font-semibold">Services</div>
                            <div class="text-2xl font-bold">32</div>
                        </div>
                    </div>
                    <div class="bg-white shadow rounded-lg p-6 flex items-center dark:bg-gray-900 dark:text-gray-100">
                        <span class="bg-pink-100 text-pink-600 rounded-full p-3 mr-4 dark:bg-pink-900 dark:text-pink-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0H4"/></svg>
                        </span>
                        <div>
                            <div class="text-lg font-semibold">Stationeries</div>
                            <div class="text-2xl font-bold">58</div>
                        </div>
                    </div>
                    <div class="bg-white shadow rounded-lg p-6 flex items-center dark:bg-gray-900 dark:text-gray-100">
                        <span class="bg-red-100 text-red-600 rounded-full p-3 mr-4 dark:bg-red-900 dark:text-red-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z"/></svg>
                        </span>
                        <div>
                            <div class="text-lg font-semibold">Expenses</div>
                            <div class="text-2xl font-bold">12</div>
                        </div>
                    </div>
                    <div class="bg-white shadow rounded-lg p-6 flex items-center dark:bg-gray-900 dark:text-gray-100">
                        <span class="bg-indigo-100 text-indigo-600 rounded-full p-3 mr-4 dark:bg-indigo-900 dark:text-indigo-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 17v-2a4 4 0 018 0v2m-4-4V7a4 4 0 10-8 0v6m8 4v2a4 4 0 01-8 0v-2"/></svg>
                        </span>
                        <div>
                            <div class="text-lg font-semibold">Bonuses</div>
                            <div class="text-2xl font-bold">7</div>
                        </div>
                    </div>
                    <!-- Stats Cards -->
                    <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 shadow rounded-xl p-6 text-white">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-indigo-100">Total Revenue</p>
                                <h3 class="text-3xl font-bold mt-1">$245,890</h3>
                                <p class="text-indigo-100 text-sm mt-2">+12.5% from last month</p>
                            </div>
                            <div class="p-3 bg-indigo-400 bg-opacity-30 rounded-lg">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2zM12 18c-4.418 0-8-1.343-8-3V7c0-1.657 3.582-3 8-3s8 1.343 8 3v8c0 1.657-3.582 3-8 3z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400">Active Orders</p>
                                <h3 class="text-3xl font-bold mt-1 text-gray-900 dark:text-white">210</h3>
                                <p class="text-green-500 text-sm mt-2">+8.1% from last month</p>
                            </div>
                            <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-lg">
                                <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400">Total Clients</p>
                                <h3 class="text-3xl font-bold mt-1 text-gray-900 dark:text-white">123</h3>
                                <p class="text-green-500 text-sm mt-2">+4.3% from last month</p>
                            </div>
                            <div class="p-3 bg-green-100 dark:bg-green-900 rounded-lg">
                                <svg class="w-8 h-8 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400">Employee Count</p>
                                <h3 class="text-3xl font-bold mt-1 text-gray-900 dark:text-white">45</h3>
                                <p class="text-green-500 text-sm mt-2">+2 this month</p>
                            </div>
                            <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-lg">
                                <svg class="w-8 h-8 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white">Revenue Overview</h3>
                        <canvas ref="revenueChart" height="200"></canvas>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white">Orders Overview</h3>
                        <canvas ref="ordersChart" height="200"></canvas>
                    </div>
                </div>

                <!-- Recent Activity Section -->
                <div class="mt-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white">Recent Activity</h3>
                            <div class="space-y-4">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <span class="inline-flex items-center justify-center h-10 w-10 rounded-lg bg-green-100 text-green-600 dark:bg-green-900 dark:text-green-300">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">New order completed</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Order #12345 was completed</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">2 hours ago</p>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <span class="inline-flex items-center justify-center h-10 w-10 rounded-lg bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">New client registered</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Client #789 joined the platform</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">4 hours ago</p>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <span class="inline-flex items-center justify-center h-10 w-10 rounded-lg bg-yellow-100 text-yellow-600 dark:bg-yellow-900 dark:text-yellow-300">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">Service scheduled</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Maintenance service #456 scheduled</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">6 hours ago</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
