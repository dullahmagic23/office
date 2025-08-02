<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Edit User</h1>
    </template>
    <form @submit.prevent="submit" class="space-y-4 max-w-lg p-6 bg-white dark:bg-gray-900 rounded-lg shadow border border-gray-100 dark:border-gray-800">
      <div>
        <InputLabel for="name" value="Name" class="text-gray-700 dark:text-gray-200" />
        <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border-gray-300 dark:border-gray-700" required />
        <InputError :message="form.errors.name" />
      </div>
      <div>
        <InputLabel for="email" value="Email" class="text-gray-700 dark:text-gray-200" />
        <TextInput id="email" v-model="form.email" type="email" class="mt-1 block w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border-gray-300 dark:border-gray-700" required />
        <InputError :message="form.errors.email" />
      </div>
      <div>
        <InputLabel for="password" value="Password (leave blank to keep current)" class="text-gray-700 dark:text-gray-200" />
        <TextInput id="password" v-model="form.password" type="password" class="mt-1 block w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border-gray-300 dark:border-gray-700" />
        <InputError :message="form.errors.password" />
      </div>
      <div>
        <InputLabel for="password_confirmation" value="Confirm Password" class="text-gray-700 dark:text-gray-200" />
        <TextInput id="password_confirmation" v-model="form.password_confirmation" type="password" class="mt-1 block w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border-gray-300 dark:border-gray-700" />
      </div>
      <div>
        <InputLabel for="roles" value="Roles" class="text-gray-700 dark:text-gray-200" />
        <select id="roles" v-model="form.roles" multiple class="mt-1 block w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border-gray-300 dark:border-gray-700">
          <option v-for="role in roles" :key="role.id" :value="role.name">{{ role.name }}</option>
        </select>
        <InputError :message="form.errors.roles" />
      </div>
      <div class="flex gap-2 mt-4">
        <PrimaryButton type="submit" :disabled="form.processing">Update</PrimaryButton>
        <Link :href="route('users.index')">
          <SecondaryButton type="button">Cancel</SecondaryButton>
        </Link>
      </div>
    </form>
  </AuthenticatedLayout>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
  user: Object,
  roles: Array,
});

const form = useForm({
  name: props.user.name,
  email: props.user.email,
  password: '',
  password_confirmation: '',
  roles: props.user.roles.map(r => r.name),
});

function submit() {
  form.put(route('users.update', props.user.id));
}
</script>
