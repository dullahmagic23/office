<script setup lang='ts'>
import { ref, computed, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Button } from '@/Components/ui/button';
import { Inertia } from '@inertiajs/inertia';

type Message = {
    id: number;
    message: string;
    status: string;
    created_at: string;
    messageable: {
        name: string;
        phone: string;
        type: string;
    };
};

const props = defineProps<{
    messages: {
        data: Message[];
        meta?: {
            from: number;
            to: number;
            total: number;
        };
        links: {
            url: string | null;
            label: string;
            active: boolean;
        }[];
    };
    filters: {
        search?: string;
        status?: string;
        date_range?: string;
        recipient_type?: string;
    };
}>();

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const dateRange = ref(props.filters.date_range || '');
const recipientType = ref(props.filters.recipient_type || '');
const isLoading = ref(false);
const debouncedSearch = ref('');
let timeoutId: number | null = null;

const statusOptions = [
    { value: '', label: 'All Statuses' },
    { value: 'sent', label: 'Sent', color: 'text-blue-600' },
    { value: 'delivered', label: 'Delivered', color: 'text-green-600' },
    { value: 'failed', label: 'Failed', color: 'text-red-600' },
    { value: 'pending', label: 'Pending', color: 'text-yellow-600' }
];

const dateOptions = [
    { value: '', label: 'All Time' },
    { value: 'today', label: 'Today' },
    { value: 'yesterday', label: 'Yesterday' },
    { value: 'last_7_days', label: 'Last 7 Days' },
    { value: 'last_30_days', label: 'Last 30 Days' },
    { value: 'this_month', label: 'This Month' },
    { value: 'last_month', label: 'Last Month' }
];

const typeOptions = [
    { value: '', label: 'All Recipients' },
    { value: 'employee', label: 'Employee' },
    { value: 'client', label: 'Client' },
    { value: 'supplier', label: 'Supplier' },
    { value: 'vendor', label: 'Vendor' }
];

const applyFilters = () => {
    isLoading.value = true;
    router.get(route('messages.index'), {
        search: debouncedSearch.value,
        status: status.value,
        date_range: dateRange.value,
        recipient_type: recipientType.value
    }, {
        preserveState: true,
        replace: true,
        onFinish: () => isLoading.value = false
    });
};

const onSearchInput = () => {
    if (timeoutId) clearTimeout(timeoutId);
    timeoutId = window.setTimeout(() => {
        debouncedSearch.value = search.value;
        applyFilters();
    }, 500);
};

const reset = () => {
    search.value = '';
    status.value = '';
    dateRange.value = '';
    recipientType.value = '';
    debouncedSearch.value = '';
    applyFilters();
};

const totalLabel = computed(() => {
    const meta = props.messages.meta || {};
    const { from = 0, to = 0, total = 0 } = meta;
    if (total === 0) return 'No results found';
    return `Showing ${from}–${to} of ${total}`;
});

onMounted(() => {
    debouncedSearch.value = search.value;
});

const deleteMessage = (id)=>{
   if (confirm("Proceed to delete the message?"))
   {
       Inertia.delete(route('messages.destroy',id))
   }
}
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <div class='flex justify-between items-center'>
                <h2 class='text-2xl font-semibold text-gray-800 dark:text-gray-100'>Message History</h2>
                <div class='space-x-3'>
                    <Link :href="route('messages.create')" class='btn hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors duration-200'>
                        <i class='fas fa-plus mr-2'></i>New Message
                    </Link>
                    <Link :href="route('messages.bulk')"
                          class='btn-primary hover:opacity-90 transition-opacity duration-200'>
                        <i class='fas fa-paper-plane mr-2'></i>Bulk Send
                    </Link>
                </div>
            </div>
        </template>

        <div class='space-y-6'>
            <!-- Filters -->
            <div class='p-6 bg-white dark:bg-gray-900 rounded-lg shadow-sm'>
                <div class='grid grid-cols-1 sm:grid-cols-4 gap-4'>
                    <div class='relative'>
                        <i class='fas fa-search absolute left-3 top-3 text-gray-400'></i>
                        <input
                            v-model='search'
                            @input='onSearchInput'
                            placeholder='Search messages...'
                            class='input pl-10 w-full focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100'
                        />
                    </div>

                    <select
                        v-model='status'
                        @change='applyFilters'
                        class='select focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100'
                    >
                        <option v-for='o in statusOptions' :key='o.value' :value='o.value' :class='o.color'>
                            {{ o.label }}
                        </option>
                    </select>

                    <select
                        v-model='dateRange'
                        @change='applyFilters'
                        class='select focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100'
                    >
                        <option v-for='o in dateOptions' :key='o.value' :value='o.value'>{{ o.label }}</option>
                    </select>

                    <select
                        v-model='recipientType'
                        @change='applyFilters'
                        class='select focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100'
                    >
                        <option v-for='o in typeOptions' :key='o.value' :value='o.value'>{{ o.label }}</option>
                    </select>
                </div>

                <button
                    @click='reset'
                    class='mt-4 px-4 py-2 text-sm text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 dark:hover:bg-gray-800 rounded-md transition-colors duration-200'
                >
                    <i class='fas fa-undo mr-2'></i>Reset Filters
                </button>
            </div>

            <!-- Table -->
            <div class='relative bg-white dark:bg-gray-900 rounded-lg shadow-sm overflow-hidden'>
                <div v-if='isLoading'
                     class='absolute inset-0 bg-white/75 dark:bg-gray-900/75 backdrop-blur-sm flex justify-center items-center z-10'>
                    <div class='loader w-10 h-10 border-4 border-indigo-500 border-t-transparent'></div>
                </div>

                <div class='overflow-x-auto'>
                    <table class='w-full'>
                        <thead class='bg-gray-50 dark:bg-gray-800'>
                        <tr>
                            <th class='px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider'>
                                Recipient
                            </th>
                            <th class='px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider'>
                                Message
                            </th>
                            <th class='px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider'>
                                Status
                            </th>
                            <th class='px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider'>
                                Date
                            </th>
                            <th class='px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider'>
                                Actions
                            </th>
                        </tr>
                        </thead>
                        <tbody class='divide-y divide-gray-200 dark:divide-gray-800'>
                        <tr v-if='props.messages.data.length === 0'>
                            <td colspan='5' class='px-6 py-8 text-center text-gray-500 dark:text-gray-400'>
                                <i class='fas fa-inbox text-4xl mb-4'></i>
                                <p>No messages found matching your criteria</p>
                            </td>
                        </tr>

                        <tr v-for='msg in props.messages.data'
                            :key='msg.id'
                            class='hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors duration-150'
                        >
                            <td class='px-6 py-4'>
                                <div class='font-medium text-gray-900 dark:text-gray-100'>{{ msg.messageable.name }}</div>
                                <div class='text-sm text-gray-500 dark:text-gray-400'>
                                    <i class='fas fa-phone-alt mr-1'></i>{{ msg.messageable.phone }}
                                    <span class='mx-2'>·</span>
                                    <i class='fas fa-user-tag mr-1'></i>{{ msg.messageable.type }}
                                </div>
                            </td>
                            <td class='px-6 py-4'>
                                <div class='text-sm text-gray-900 dark:text-gray-100'>
                                    {{ msg.message.slice(0, 50) }}<span v-if='msg.message.length > 50'>…</span>
                                </div>
                            </td>
                            <td class='px-6 py-4'>
                                    <span
                                        class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium'
                                        :class="{
                                              'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300': msg.status === 'delivered',
                                              'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300': msg.status === 'sent',
                                              'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300': msg.status === 'pending',
                                              'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300': msg.status === 'failed',
                                          }"
                                    >
                                        <i class='fas mr-1'
                                           :class="{
                                               'fa-check-circle': msg.status === 'delivered',
                                               'fa-paper-plane': msg.status === 'sent',
                                               'fa-clock': msg.status === 'pending',
                                               'fa-exclamation-circle': msg.status === 'failed',
                                           }"
                                        ></i>
                                        {{ msg.status }}
                                    </span>
                            </td>
                            <td class='px-6 py-4 text-sm text-gray-500 dark:text-gray-400'>
                                {{ new Date(msg.created_at).toLocaleString('en-GB') }}
                            </td>
                            <td class='px-6 py-4 text-right space-x-3'>
                                <Link
                                    :href="route('messages.show', msg.id)"
                                    class='text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-200 font-medium text-sm inline-flex items-center'
                                >
                                    <i class='fas fa-eye mr-1'></i>
                                    View Details
                                </Link>

                                <Button @click='deleteMessage(msg.id)' variant='destructive' size='sm' role='link'>
                                    Delete
                                </Button>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if='props.messages.meta && props.messages.links.length'
                     class='px-6 py-4 bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center'
                >
                    <div class='text-sm text-gray-700 dark:text-gray-300'>{{ totalLabel }}</div>
                    <nav class='flex space-x-1'>
                        <Link v-for='l in props.messages.links'
                              :key='l.label'
                              :href='l.url'
                              v-html='l.label'
                              class='px-3 py-1 border rounded-md text-sm'
                              :class="[
                                  l.active ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white dark:bg-gray-900 text-gray-500 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800',
                                  !l.url && 'opacity-50 cursor-not-allowed'
                              ]"
                              preserve-state
                              v-if='l.url !== null'
                        >
                        </Link>
                    </nav>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
