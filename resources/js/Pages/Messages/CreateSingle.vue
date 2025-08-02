<script setup>
import { ref, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Button } from '@/Components/ui/button';
import { Textarea } from '@/Components/ui/textarea';
import { Label } from '@/Components/ui/label';
import {
    Select,
    SelectTrigger,
    SelectValue,
    SelectContent,
    SelectItem
} from '@/Components/ui/select';

const props = defineProps({
    employees: Array,
    clients: Array
    // You can add suppliers/vendors here too
});

const selectedRecipientId = ref(null);

const form = useForm({
    numbers: '',
    message: '',
    messageable_id: null,
    messageable_type: ''
});

// Combine clients and employees with their type
const allRecipients = computed(() => [
    ...props.clients.map(c => ({ ...c, type: 'client' })),
    ...props.employees.map(e => ({ ...e, type: 'employee' }))
]);

// When a recipient is selected, update form fields
const updateRecipient = (recipientId) => {
    const recipient = allRecipients.value.find(r => r.id === recipientId);
    if (!recipient) return;

    selectedRecipientId.value = recipientId;
    form.numbers = recipient.phone;
    form.messageable_id = recipient.id;
    form.messageable_type =
        recipient.type === 'client'
            ? 'App\\Models\\Client'
            : 'App\\Models\\Employee';
};

const submit = () => {
    if (!form.numbers || !form.message || !form.messageable_id || !form.messageable_type) return;
    form.post(route('messages.store'));
};
</script>

<template>
    <Head title="Send Message" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">Send Message</h2>
        </template>

        <div class="py-8 px-6 max-w-2xl mx-auto">
            <form @submit.prevent="submit" class="space-y-8 bg-white dark:bg-gray-900 p-6 rounded-lg shadow-sm">
                <!-- Recipient -->
                <div class="space-y-2">
                    <Label for="recipient" class="text-sm font-medium dark:text-gray-200">Select Recipient</Label>
                    <Select v-model="selectedRecipientId" @update:modelValue="updateRecipient" class="w-full">
                        <SelectTrigger class="w-full h-10 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
                            <SelectValue placeholder="Choose a recipient..." />
                        </SelectTrigger>
                        <SelectContent class="w-full dark:bg-gray-800 dark:border-gray-700">
                            <SelectItem
                                v-for="recipient in allRecipients"
                                :key="`${recipient.type}-${recipient.id}`"
                                :value="recipient.id"
                                class="py-2 dark:text-gray-100"
                            >
                                {{ recipient.name }}
                                <span class="text-sm text-gray-500 dark:text-gray-300">({{ recipient.phone }})</span>
                                <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-gray-100 dark:bg-gray-700">({{ recipient.type }})</span>
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <!-- Phone (read-only) -->
                <div class="space-y-2">
                    <Label for="numbers" class="text-sm font-medium dark:text-gray-200">Phone Number</Label>
                    <Textarea
                        id="numbers"
                        v-model="form.numbers"
                        rows="1"
                        placeholder="Selected recipient's phone number"
                        class="resize-none bg-gray-50 dark:bg-gray-800 dark:text-gray-100"
                        readonly
                    />
                </div>

                <!-- Message -->
                <div class="space-y-2">
                    <Label for="message" class="text-sm font-medium dark:text-gray-200">Message Content</Label>
                    <Textarea
                        id="message"
                        v-model="form.message"
                        rows="5"
                        placeholder="Type your message here..."
                        class="min-h-[120px] dark:bg-gray-800 dark:text-gray-100"
                    />
                </div>

                <!-- Submit -->
                <Button
                    type="submit"
                    class="w-full sm:w-auto"
                    :disabled="form.processing || !form.message || !form.numbers"
                    :class="{ 'opacity-50 cursor-not-allowed': form.processing || !form.message || !form.numbers }"
                >
                    <span v-if="form.processing">Sending...</span>
                    <span v-else>Send Message</span>
                </Button>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
