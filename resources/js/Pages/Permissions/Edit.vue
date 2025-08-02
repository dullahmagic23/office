<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Edit Permission</h1>
    </template>
    <form @submit.prevent="submit" class="space-y-4 max-w-lg p-6">
      <div>
        <InputLabel for="name" value="Name" />
        <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" required />
        <InputError :message="form.errors.name" />
      </div>
      <div>
        <InputLabel for="guard_name" value="Guard Name" />
        <TextInput id="guard_name" v-model="form.guard_name" type="text" class="mt-1 block w-full" placeholder="web" />
        <InputError :message="form.errors.guard_name" />
      </div>
      <div class="flex gap-2 mt-4">
        <PrimaryButton type="submit" :disabled="form.processing">Update</PrimaryButton>
        <Link :href="route('permissions.index')">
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
  permission: Object,
});

const form = useForm({
  name: props.permission.name,
  guard_name: props.permission.guard_name,
});

function submit() {
  form.put(route('permissions.update', props.permission.id));
}
</script>
