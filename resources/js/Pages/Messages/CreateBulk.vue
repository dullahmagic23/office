<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Textarea } from '@/Components/ui/textarea/index.js';

const props = defineProps({
    clients: Array,
    employees: Array
});

// We keep arrays of selected client and employee objects, not just phones
const selectedClients = ref([]);
const selectedEmployees = ref([]);
const markAll = ref(false);

// Watch markAll to toggle selection of all clients and employees
watch(markAll, (newValue) => {
    if (newValue) {
        selectedClients.value = [...props.clients];
        selectedEmployees.value = [...props.employees];
    } else {
        selectedClients.value = [];
        selectedEmployees.value = [];
    }
});

// Build a multiline string of all selected phone numbers for display only
const phoneNumbers = ref('');
watch([selectedClients, selectedEmployees], () => {
    phoneNumbers.value = [
        ...selectedClients.value.map(c => c.phone),
        ...selectedEmployees.value.map(e => e.phone)
    ].join('\n');
});

const form = useForm({
    message: '',
    recipients: [],  // We'll set this before submit
});

const submit = () => {
    // Build the recipients array of objects with phone, type, and id
    form.recipients = [
        ...selectedClients.value.map(client => ({
            phone: client.phone,
            type: 'client',
            id: client.id,
        })),
        ...selectedEmployees.value.map(employee => ({
            phone: employee.phone,
            type: 'employee',
            id: employee.id,
        })),
    ];

    form.post(route('messages.bulk.store'), {
        onSuccess: () => {
            selectedClients.value = [];
            selectedEmployees.value = [];
            markAll.value = false;
            phoneNumbers.value = '';
            form.reset('message');
        }
    });
};
</script>

<template>
    <AuthenticatedLayout title="Send Bulk SMS">
        <Head title="Send Bulk SMS" />
        <div class="max-w-4xl mx-auto py-10">
            <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-lg rounded-lg">
                <div class="p-8 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-6">Send Bulk SMS</h2>

                    <div class="flex items-center space-x-4 mb-8">
                        <label class="inline-flex items-center space-x-3 cursor-pointer hover:text-blue-600 transition">
                            <input type="checkbox" v-model="markAll"
                                   class="form-checkbox h-5 w-5 text-blue-600 rounded border-gray-300 dark:border-gray-700" />
                            <span class="text-base font-medium text-gray-700 dark:text-gray-200">Select All Recipients</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                            <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-100">Clients</h3>
                            <div class="h-56 overflow-y-auto border rounded-lg bg-white dark:bg-gray-900 p-3">
                                <label v-for="client in clients" :key="'client-' + client.id"
                                       class="flex items-center space-x-3 p-2 hover:bg-gray-50 dark:hover:bg-gray-700 rounded cursor-pointer">
                                    <input
                                        type="checkbox"
                                        :value="client"
                                        v-model="selectedClients"
                                        class="form-checkbox h-5 w-5 text-blue-600 rounded border-gray-300 dark:border-gray-700"
                                    />
                                    <span class="text-gray-800 dark:text-gray-100">{{ client.name }} <span class="text-gray-500 text-sm dark:text-gray-300">({{ client.phone }})</span></span>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                            <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-100">Employees</h3>
                            <div class="h-56 overflow-y-auto border rounded-lg bg-white dark:bg-gray-900 p-3">
                                <label v-for="employee in employees" :key="'employee-' + employee.id"
                                       class="flex items-center space-x-3 p-2 hover:bg-gray-50 dark:hover:bg-gray-700 rounded cursor-pointer">
                                    <input
                                        type="checkbox"
                                        :value="employee"
                                        v-model="selectedEmployees"
                                        class="form-checkbox h-5 w-5 text-blue-600 rounded border-gray-300 dark:border-gray-700"
                                    />
                                    <span class="text-gray-800 dark:text-gray-100">{{ employee.name }} <span class="text-gray-500 text-sm dark:text-gray-300">({{ employee.phone }})</span></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-base font-semibold text-gray-700 dark:text-gray-200 mb-2">Selected Phone Numbers</label>
                        <Textarea
                            v-model="phoneNumbers"
                            rows="4"
                            class="w-full border-gray-300 dark:border-gray-700 rounded-lg shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:bg-gray-800 dark:text-gray-100"
                            placeholder="Phone numbers will appear here..."
                            readonly
                        ></Textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-base font-semibold text-gray-700 dark:text-gray-200 mb-2">Message Content</label>
                        <Textarea
                            v-model="form.message"
                            rows="4"
                            class="w-full border-gray-300 dark:border-gray-700 rounded-lg shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:bg-gray-800 dark:text-gray-100"
                            placeholder="Type your message here..."
                        ></Textarea>
                        <div v-if="form.errors.message" class="text-red-600 text-sm mt-2">{{ form.errors.message }}</div>
                    </div>

                    <div class="mt-8">
                        <button
                            @click="submit"
                            :disabled="form.processing"
                            class="px-6 py-3 bg-blue-600 text-white text-lg font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200"
                        >
                            {{ form.processing ? 'Sending...' : 'Send Messages' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
