<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref, computed } from 'vue'

const props = defineProps({
    message: {
        type: Object,
        required: true
    }
})

const technicalDetailsOpen = ref(false)

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    }).format(date);
};

const getStatusClass = (status) => {
    switch ((status || '').toLowerCase()) {
        case 'sent':
            return 'bg-blue-100 text-blue-800';
        case 'delivered':
            return 'bg-green-100 text-green-800';
        case 'failed':
            return 'bg-red-100 text-red-800';
        case 'pending':
            return 'bg-yellow-100 text-yellow-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

const resendMessage = () => {
    // TODO: Implement resend functionality
    alert('Resend functionality will be implemented soon');
};

const recipientType = computed(() => {
    if (!props.message.messageable.type) return 'N/A';
    return props.message.messageable.type.split('\\').pop();
});
</script>

<template>
    <Head title="Message Details" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    Message Details
                </h2>
                <div class="flex items-center space-x-3">
                    <Link
                        :href="route('messages.index')"
                        class="inline-flex items-center px-3 py-1.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <svg class="-ml-1 mr-1 h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Back to Messages
                    </Link>
                    <button
                        v-if="message.status === 'failed'"
                        @click="resendMessage"
                        class="inline-flex items-center px-3 py-1.5 bg-indigo-600 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <svg class="-ml-1 mr-1 h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Resend Message
                    </button>
                </div>
            </div>
        </template>

        <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Message Information</h3>
                        <span :class="[getStatusClass(message.status), 'px-3 py-1 text-sm font-medium rounded-full border']">
                            {{ message.status || 'N/A' }}
                        </span>
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-4 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 mb-1">Recipient Type</h4>
                                <p class="text-gray-900 dark:text-gray-100" aria-label="Recipient type">{{ recipientType }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 mb-1">Sent Date</h4>
                                <p class="text-gray-900 dark:text-gray-100">{{ formatDate(message.created_at) }}</p>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <h4 class="text-sm font-medium text-gray-500 mb-3">Message Content</h4>
                            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg border border-gray-200 dark:border-gray-700 whitespace-pre-line">
                                <p class="text-gray-900 dark:text-gray-100">{{ message.message }}</p>
                            </div>
                            <div class="mt-2 flex justify-between text-sm text-gray-500 dark:text-gray-400">
                                <span>{{ message.message.length || 0 }} characters</span>
                                <button
                                    class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 focus:outline-none focus:underline"
                                    @click="navigator.clipboard.writeText(message.message)"
                                >
                                    Copy text
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Technical details -->
            <div class="mt-6 bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
                <div
                    class="border-b border-gray-200 dark:border-gray-700 px-6 py-4 flex justify-between items-center cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-800"
                    @click="technicalDetailsOpen = !technicalDetailsOpen"
                >
                    <h3 class="text-base font-medium text-gray-900 dark:text-gray-100">Technical Details</h3>
                    <svg
                        class="h-5 w-5 text-gray-500 dark:text-gray-400"
                        :class="{ 'transform rotate-180': technicalDetailsOpen }"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <div v-show="technicalDetailsOpen" class="p-6">
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">System Information</h4>
                            <dl class="grid grid-cols-1 gap-x-4 gap-y-2 text-sm">
                                <div class="grid grid-cols-2">
                                    <dt class="text-gray-500">Message ID</dt>
                                    <dd class="text-gray-900 dark:text-gray-100 font-mono">{{ message.message_id }}</dd>
                                </div>
                                <div class="grid grid-cols-2">
                                    <dt class="text-gray-500">Created At</dt>
                                    <dd class="text-gray-900 dark:text-gray-100">{{ formatDate(message.created_at) }}</dd>
                                </div>
                                <div class="grid grid-cols-2">
                                    <dt class="text-gray-500">Last Updated</dt>
                                    <dd class="text-gray-900 dark:text-gray-100">{{ formatDate(message.updated_at) }}</dd>
                                </div>
                                <div class="grid grid-cols-2">
                                    <dt class="text-gray-500">Recipient Type</dt>
                                    <dd class="text-gray-900 dark:text-gray-100">{{ message.messageable.type || 'N/A' }}</dd>
                                </div>
                                <div class="grid grid-cols-2">
                                    <dt class="text-gray-500">Recipient ID</dt>
                                    <dd class="text-gray-900 dark:text-gray-100">{{ message.messageable.id || 'N/A' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
