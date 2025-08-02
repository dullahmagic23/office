<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Add Expense</h1>
    </template>
    <form @submit.prevent="submit" class="space-y-4 max-w-lg p-6 dark:bg-gray-900 dark:text-gray-100">
      <div>
        <InputLabel for="type" value="Type" />
        <TextInput id="type" v-model="form.type" type="text" class="mt-1 block w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" required />
        <InputError :message="form.errors.type" />
      </div>
      <div>
        <InputLabel for="amount" value="Amount" />
        <TextInput id="amount" v-model="form.amount" type="number" step="0.01" class="mt-1 block w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" required />
        <InputError :message="form.errors.amount" />
      </div>
      <div>
        <InputLabel for="date" value="Date" />
        <TextInput id="date" v-model="form.date" type="date" class="mt-1 block w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" required />
        <InputError :message="form.errors.date" />
      </div>
      <div>
        <InputLabel for="description" value="Description" />
        <textarea id="description" v-model="form.description" class="mt-1 block w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700"></textarea>
        <InputError :message="form.errors.description" />
      </div>
      <div class="flex gap-2 mt-4">
        <PrimaryButton type="submit" :disabled="form.processing">Save</PrimaryButton>
        <Link :href="route('expenses.index')">
          <SecondaryButton type="button">Cancel</SecondaryButton>
        </Link>
      </div>
    </form>
  </AuthenticatedLayout>
</template>

<script setup>
import { useForm,Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
  purchases: Array,
});

const form = useForm({
  type: '',
  amount: '',
  date: '',
  purchase_id: '',
  description: '',
});

function submit() {
  form.post(route('expenses.store'));
}
</script>
