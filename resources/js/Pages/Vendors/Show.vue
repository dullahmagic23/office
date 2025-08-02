<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                Vendor Details
            </h2>
        </template>
        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ vendor.name }}</h3>
                            <div class="flex space-x-2">
                                <Link :href="route('vendors.edit', vendor.id)" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Edit</Link>
                                <Link :href="route('vendors.index')" class="bg-gray-500 hover:bg-gray-700 dark:bg-gray-700 text-white font-bold py-2 px-4 rounded">Back to List</Link>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                                <div class="space-y-2">
                                    <div><span class="font-medium">Name:</span> <span class="ml-2">{{ vendor.name }}</span></div>
                                    <div v-if="vendor.contact_person"><span class="font-medium">Contact Person:</span> <span class="ml-2">{{ vendor.contact_person }}</span></div>
                                    <div v-if="vendor.phone"><span class="font-medium">Phone:</span> <span class="ml-2">{{ vendor.phone }}</span></div>
                                    <div v-if="vendor.email"><span class="font-medium">Email:</span> <span class="ml-2">{{ vendor.email }}</span></div>
                                    <div v-if="vendor.address"><span class="font-medium">Address:</span> <span class="ml-2">{{ vendor.address }}</span></div>
                                </div>
                            </div>
                        </div>
                        <div v-if="vendor.notes" class="mb-8">
                            <h4 class="font-semibold mb-2">Notes</h4>
                            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">{{ vendor.notes }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
const props = defineProps({ vendor: Object });
</script>
