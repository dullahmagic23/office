<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Edit Company Details</h1>
    </template>
    <div class="p-6 max-w-2xl mx-auto">
      <form @submit.prevent="submit" enctype="multipart/form-data">
        <div class="mb-4">
          <label class="block font-semibold mb-1">Name</label>
          <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2" required />
          <InputError :message="form.errors.name" />
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Address</label>
          <input v-model="form.address" type="text" class="w-full border rounded px-3 py-2" />
          <InputError :message="form.errors.address" />
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Phone</label>
          <input v-model="form.phone" type="text" class="w-full border rounded px-3 py-2" />
          <InputError :message="form.errors.phone" />
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Email</label>
          <input v-model="form.email" type="email" class="w-full border rounded px-3 py-2" />
          <InputError :message="form.errors.email" />
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Logo</label>
          <input type="file" @change="onFileChange" class="w-full border rounded px-3 py-2" accept="image/*" />
          <div v-if="form.logo_url" class="mt-2">
            <img :src="form.logo_url" alt="Current Logo" class="h-16 w-16 rounded" />
          </div>
          <InputError :message="form.errors.logo" />
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Website</label>
          <input v-model="form.website" type="text" class="w-full border rounded px-3 py-2" />
          <InputError :message="form.errors.website" />
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Tax ID</label>
          <input v-model="form.tax_id" type="text" class="w-full border rounded px-3 py-2" />
          <InputError :message="form.errors.tax_id" />
        </div>
        <div class="flex space-x-2">
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
          <Link :href="route('company.index')" class="bg-gray-300 px-4 py-2 rounded">Cancel</Link>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
  company: Object,
});

const form = useForm({
  name: props.company?.name || '',
  address: props.company?.address || '',
  phone: props.company?.phone || '',
  email: props.company?.email || '',
  logo: null,
  logo_url: props.company?.logo ? `/storage/${props.company.logo}` : '',
  website: props.company?.website || '',
  tax_id: props.company?.tax_id || '',
});

function onFileChange(e) {
  form.logo = e.target.files[0];
}

function submit() {
  form.post(route('company.update', props.company.id),{
    forceFormData:true
  });
}
</script>
