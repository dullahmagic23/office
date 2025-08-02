<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Purchase
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <form @submit.prevent="submit">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <InputLabel for="type" value="Type" />
                                    <select id="type" v-model="form.purchasable_type" class="mt-1 block w-full border-gray-300 dark:border-gray-700 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-800 dark:text-gray-100" required>
                                        <option value="">Select Type</option>
                                        <option value="vendor">Vendor</option>
                                        <option value="supplier">Supplier</option>
                                    </select>
                                    <InputError :message="form.errors.purchasable_type" class="mt-2" />
                                </div>
                                <div v-if="form.purchasable_type === 'vendor'">
                                    <InputLabel for="vendor_id" value="Vendor" />
                                    <select id="vendor_id" v-model="form.purchasable_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-800 dark:text-gray-100">
                                        <option value="">Select Vendor</option>
                                        <option v-for="vendor in props.vendors" :key="vendor.id" :value="vendor.id">{{ vendor.name }}</option>
                                    </select>
                                    <InputError :message="form.errors.purchasable_id" class="mt-2" />
                                </div>
                                <div v-if="form.purchasable_type === 'supplier'">
                                    <InputLabel for="supplier_id" value="Supplier" />
                                    <select id="supplier_id" v-model="form.purchasable_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-800 dark:text-gray-100">
                                        <option value="">Select Supplier</option>
                                        <option v-for="supplier in props.suppliers" :key="supplier.id" :value="supplier.id">{{ supplier.name }}</option>
                                    </select>
                                    <InputError :message="form.errors.purchasable_id" class="mt-2" />
                                </div>
                                <div>
                                    <InputLabel for="purchase_date" value="Purchase Date" />
                                    <TextInput id="purchase_date" type="date" class="mt-1 block w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" v-model="form.purchase_date" required />
                                    <InputError :message="form.errors.purchase_date" class="mt-2" />
                                </div>
                                <div>
                                    <InputLabel for="status" value="Status" />
                                    <select id="status" v-model="form.status" class="mt-1 block w-full border-gray-300 dark:border-gray-700 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-800 dark:text-gray-100" required>
                                        <option value="pending">Pending</option>
                                        <option value="completed">Completed</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                    <InputError :message="form.errors.status" class="mt-2" />
                                </div>
                            </div>

                            <div class="mb-6">
                                <InputLabel for="notes" value="Notes" />
                                <textarea
                                    id="notes"
                                    v-model="form.notes"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-gray-800 dark:text-gray-100"
                                    rows="3"
                                ></textarea>
                                <InputError :message="form.errors.notes" class="mt-2" />
                            </div>

                            <!-- Purchase Items -->
                            <div class="mb-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-semibold">Purchase Items</h3>
                                    <button
                                        type="button"
                                        @click="addItem"
                                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                    >
                                        Add Item
                                    </button>
                                </div>

                                <div v-for="(item, index) in form.items" :key="index" class="border border-gray-300 dark:border-gray-700 rounded-lg p-4 mb-4 bg-white dark:bg-gray-900">
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <div>
                                            <InputLabel :value="`Item ${index + 1} Name`" />
                                            <TextInput
                                                type="text"
                                                class="mt-1 block w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700"
                                                v-model="item.item_name"
                                                required
                                            />
                                        </div>
                                        <div>
                                            <InputLabel :value="`Description`" />
                                            <TextInput
                                                type="text"
                                                class="mt-1 block w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700"
                                                v-model="item.description"
                                            />
                                        </div>
                                        <div>
                                            <InputLabel :value="`Quantity`" />
                                            <TextInput
                                                type="number"
                                                class="mt-1 block w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700"
                                                v-model="item.quantity"
                                                min="1"
                                                required
                                            />
                                        </div>
                                        <div>
                                            <InputLabel :value="`Unit Price`" />
                                            <TextInput
                                                type="number"
                                                class="mt-1 block w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700"
                                                v-model="item.unit_price"
                                                min="0"
                                                step="0.01"
                                                required
                                            />
                                        </div>
                                    </div>
                                    <div class="mt-2 flex justify-between items-center">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">
                                            Total: {{ formatTZS(calculateItemTotal(item)) }}
                                        </span>
                                        <button
                                            type="button"
                                            @click="removeItem(index)"
                                            class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300 text-sm"
                                            v-if="form.items.length > 1"
                                        >
                                            Remove Item
                                        </button>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <p class="text-lg font-semibold dark:text-gray-100">
                                        Total Amount: {{ formatTZS(calculateTotal()) }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <Link
                                    :href="route('purchases.show', purchase.id)"
                                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2"
                                >
                                    Cancel
                                </Link>
                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Update Purchase
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import InputError from '@/components/InputError.vue';
import InputLabel from '@/components/InputLabel.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import TextInput from '@/components/TextInput.vue';
import { formatTZS } from '@/utils.js';

const props = defineProps({
    purchase: Object,
    vendors: Array,
    suppliers: Array,
    types: Object,
    selectedType: String,
});

const form = useForm({
    purchasable_type: props.selectedType || '',
    purchasable_id: props.purchase.purchasable_id || '',
    purchase_date: props.purchase.purchase_date,
    status: props.purchase.status,
    notes: props.purchase.notes || '',
    items: props.purchase.items.map(item => ({
        item_name: item.item_name,
        description: item.description || '',
        quantity: item.quantity,
        unit_price: item.unit_price
    }))
});

const addItem = () => {
    form.items.push({
        item_name: '',
        description: '',
        quantity: 1,
        unit_price: 0
    });
};

const removeItem = (index) => {
    form.items.splice(index, 1);
};

const calculateItemTotal = (item) => {
    return (item.quantity || 0) * (item.unit_price || 0);
};

const calculateTotal = () => {
    return form.items.reduce((total, item) => {
        return total + calculateItemTotal(item);
    }, 0);
};

const submit = () => {
    form.put(route('purchases.update', props.purchase.id));
};
</script>
