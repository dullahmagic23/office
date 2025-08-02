<template>
    <AuthenticatedLayout>
        <Head title="Clients Show" />
        <div class="p-6 max-w-2xl mx-auto bg-white dark:bg-gray-900 dark:text-gray-100 rounded shadow">
            <h1 class="text-2xl font-bold mb-4">Client Details</h1>
            <div class="mb-4">
                <strong>Name:</strong> {{ client.name }}
            </div>
            <div class="mb-4">
                <strong>Email:</strong> {{ client.email }}
            </div>
            <div class="mb-4">
                <strong>Phone:</strong> {{ client.phone }}
            </div>
            <div class="mb-4">
                <strong>Address:</strong> {{ client.address }}
            </div>
            <div class="mb-4">
                <strong>Notes:</strong> <span class="text-gray-700 dark:text-gray-200">{{ client.notes }}</span>
            </div>
            <div class="mb-4" v-if="client.orders && client.orders.length">
                <strong>Previous Orders:</strong>
                <ul class="list-disc ml-6">
                    <li v-for="order in client.orders" :key="order.id">
                        Order #{{ order.id }} - {{ order.status }} - {{ formatDate(order.created_at) }}
                    </li>
                </ul>
            </div>
            <div class="flex space-x-2">
                <Link :href="`/clients/${client.id}/edit`" class="bg-yellow-500 text-white px-4 py-2 rounded dark:bg-yellow-600">Edit
                </Link>
                <Link href="/clients" class="bg-gray-500 text-white px-4 py-2 rounded dark:bg-gray-700">Back</Link>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { defineProps } from 'vue';
import { Link, Head } from '@inertiajs/vue3';
import { formatDate } from '@/utils';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
    client: Object
});
</script>
