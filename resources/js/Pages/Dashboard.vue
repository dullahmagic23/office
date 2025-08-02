<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100"
            >
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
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
                    <div class="bg-white shadow rounded-lg p-6 flex items-center dark:bg-gray-900 dark:text-gray-100">
                        <span class="bg-teal-100 text-teal-600 rounded-full p-3 mr-4 dark:bg-teal-900 dark:text-teal-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 17v-2a4 4 0 018 0v2m4-4V7a4 4 0 10-8 0v6m8 4v2a4 4 0 01-8 0v-2"/></svg>
                        </span>
                        <div>
                            <div class="text-lg font-semibold">Payrolls</div>
                            <div class="text-2xl font-bold">15</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
