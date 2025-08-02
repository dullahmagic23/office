<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                Edit Vendor
            </h2>
        </template>
        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <form @submit.prevent="submit">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <InputLabel for="name" value="Name" />
                                    <TextInput id="name" type="text" class="mt-1 block w-full" v-model="form.name" required />
                                    <InputError :message="form.errors.name" class="mt-2" />
                                </div>
                                <div>
                                    <InputLabel for="contact_person" value="Contact Person" />
                                    <TextInput id="contact_person" type="text" class="mt-1 block w-full" v-model="form.contact_person" />
                                    <InputError :message="form.errors.contact_person" class="mt-2" />
                                </div>
                                <div>
                                    <InputLabel for="phone" value="Phone" />
                                    <TextInput id="phone" type="text" class="mt-1 block w-full" v-model="form.phone" />
                                    <InputError :message="form.errors.phone" class="mt-2" />
                                </div>
                                <div>
                                    <InputLabel for="email" value="Email" />
                                    <TextInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" />
                                    <InputError :message="form.errors.email" class="mt-2" />
                                </div>
                                <div class="md:col-span-2">
                                    <InputLabel for="address" value="Address" />
                                    <TextInput id="address" type="text" class="mt-1 block w-full" v-model="form.address" />
                                    <InputError :message="form.errors.address" class="mt-2" />
                                </div>
                                <div class="md:col-span-2">
                                    <InputLabel for="notes" value="Notes" />
                                    <textarea id="notes" v-model="form.notes" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3"></textarea>
                                    <InputError :message="form.errors.notes" class="mt-2" />
                                </div>
                            </div>
                            <div class="flex items-center justify-end mt-4">
                                <Link :href="route('vendors.show', vendor.id)" class="bg-gray-500 hover:bg-gray-700 dark:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2">Cancel</Link>
                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Update Vendor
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
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    vendor: Object,
});

const form = useForm({
    name: props.vendor.name,
    contact_person: props.vendor.contact_person || '',
    phone: props.vendor.phone || '',
    email: props.vendor.email || '',
    address: props.vendor.address || '',
    notes: props.vendor.notes || ''
});

const submit = () => {
    form.put(route('vendors.update', props.vendor.id));
};
</script>
