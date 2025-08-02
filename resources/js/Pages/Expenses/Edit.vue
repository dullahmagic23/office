<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Edit Expense</h1>
    </template>
    <form @submit.prevent="submit" class="space-y-4 max-w-lg dark:bg-gray-900 dark:text-gray-100">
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
      <div class="flex gap-2">
        <PrimaryButton type="submit" :disabled="form.processing">Update</PrimaryButton>
        <inertia-link :href="route('expenses.index')">
          <SecondaryButton type="button">Cancel</SecondaryButton>
        </inertia-link>
      </div>
    </form>
  </AuthenticatedLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
  expense: Object,
  purchases: Array,
});

const form = useForm({
  type: props.expense.type,
  amount: props.expense.amount,
  date: props.expense.date,
  purchase_id: props.expense.purchase_id,
  description: props.expense.description,
});

function submit() {
  form.put(route('expenses.update', props.expense.id));
}
</script>
