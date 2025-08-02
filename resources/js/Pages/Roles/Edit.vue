<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Edit Role</h1>
    </template>
    <form @submit.prevent="submit" class="space-y-4 max-w-lg p-6">
      <div>
        <InputLabel for="name" value="Name" />
        <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" required />
        <InputError :message="form.errors.name" />
      </div>
      <div>
        <InputLabel for="permissions" value="Permissions" />
        <select id="permissions" v-model="form.permissions" multiple class="mt-1 block w-full">
          <option v-for="permission in permissions" :key="permission.id" :value="permission.name">{{ permission.name }}</option>
        </select>
        <InputError :message="form.errors.permissions" />
      </div>
      <div class="flex gap-2 mt-4">
        <PrimaryButton type="submit" :disabled="form.processing">Update</PrimaryButton>
        <Link :href="route('roles.index')">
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
  role: Object,
  permissions: Array,
});

const form = useForm({
  name: props.role.name,
  permissions: props.role.permissions.map(p => p.name),
});

function submit() {
  form.put(route('roles.update', props.role.id));
}
</script>
