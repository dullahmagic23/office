<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Purchase Details
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-semibold">Purchase #{{ purchase.purchase_number }}</h3>
                            <div class="flex space-x-2">
                                <Link
                                    :href="route('purchases.edit', purchase.id)"
                                    class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                >
                                    Edit
                                </Link>
                                <Link
                                    :href="route('purchases.index')"
                                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                                >
                                    Back to List
                                </Link>
                            </div>
                        </div>

                        <!-- Purchase Information -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                                <h4 class="font-semibold mb-4">Purchase Information</h4>
                                <div class="space-y-2">
                                    <div>
                                        <span class="font-medium">Purchase Number:</span>
                                        <span class="ml-2">{{ purchase.purchase_number }}</span>
                                    </div>
                                    <div v-if="purchase.vendor"><span class="font-medium">Vendor:</span> <span class="ml-2">{{ purchase.vendor.name }}</span></div>
                                    <div v-if="purchase.supplier"><span class="font-medium">Supplier:</span> <span class="ml-2">{{ purchase.supplier.name }}</span></div>
                                    <div>
                                        <span class="font-medium">Date:</span>
                                        <span class="ml-2">{{ formatDate(purchase.purchase_date) }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium">Status:</span>
                                        <span :class="getStatusClass(purchase.status)" class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                            {{ purchase.status }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="font-medium">Total Amount:</span>
                                        <span class="ml-2 font-semibold text-lg">{{ formatTZS(purchase.total_amount) }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                                <h4 class="font-semibold mb-4">Expense Information</h4>
                                <div v-if="purchase.expense" class="space-y-2">
                                    <div>
                                        <span class="font-medium">Expense Type:</span>
                                        <span class="ml-2">{{ purchase.expense.type }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium">Expense Amount:</span>
                                        <span class="ml-2">{{ formatTZS(purchase.expense.amount) }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium">Expense Date:</span>
                                        <span class="ml-2">{{ formatDate(purchase.expense.date) }}</span>
                                    </div>
                                    <div v-if="purchase.expense.description">
                                        <span class="font-medium">Description:</span>
                                        <span class="ml-2">{{ purchase.expense.description }}</span>
                                    </div>
                                </div>
                                <div v-else class="text-gray-500">
                                    No expense record found
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div v-if="purchase.notes" class="mb-8">
                            <h4 class="font-semibold mb-2 dark:text-gray-100">Notes</h4>
                            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                                {{ purchase.notes }}
                            </div>
                        </div>

                        <!-- Purchase Items -->
                        <div>
                            <h4 class="font-semibold mb-4">Purchase Items</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700">
                                    <thead>
                                        <tr>
                                            <th class="px-6 py-3 border-b border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-left text-xs leading-4 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                Item Name
                                            </th>
                                            <th class="px-6 py-3 border-b border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-left text-xs leading-4 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                Description
                                            </th>
                                            <th class="px-6 py-3 border-b border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-left text-xs leading-4 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                Quantity
                                            </th>
                                            <th class="px-6 py-3 border-b border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-left text-xs leading-4 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                Unit Price
                                            </th>
                                            <th class="px-6 py-3 border-b border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-left text-xs leading-4 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                Total
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white dark:bg-gray-900">
                                        <tr v-for="item in purchase.items" :key="item.id" class="hover:bg-gray-50 dark:hover:bg-gray-800">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ item.item_name }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                                                {{ item.description || '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                {{ item.quantity }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                {{ formatTZS(item.unit_price) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ formatTZS(item.total_price) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr class="bg-gray-50 dark:bg-gray-800">
                                            <td colspan="4" class="px-6 py-4 text-right font-semibold">
                                                Total:
                                            </td>
                                            <td class="px-6 py-4 font-semibold text-lg">
                                                {{ formatTZS(purchase.total_amount) }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { formatTZS } from '@/utils.js';

const props = defineProps({
    purchase: Object,
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString();
};

const getStatusClass = (status) => {
    switch (status) {
        case 'completed':
            return 'bg-green-100 text-green-800';
        case 'pending':
            return 'bg-yellow-100 text-yellow-800';
        case 'cancelled':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};
</script>
