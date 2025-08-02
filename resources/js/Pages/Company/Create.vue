<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Create Company Details</h1>
    </template>
    <div class="p-6 max-w-2xl mx-auto">
      <form @submit.prevent="submit" enctype="multipart/form-data">
        <div class="mb-4">
          <label class="block font-semibold mb-1">Name</label>
          <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2" required />
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Address</label>
          <input v-model="form.address" type="text" class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Phone</label>
          <input v-model="form.phone" type="text" class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Email</label>
          <input v-model="form.email" type="email" class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Logo</label>
          <input type="file" @change="onFileChange" class="w-full border rounded px-3 py-2" accept="image/*" />
          <div v-if="logoPreview" class="mt-2">
            <img :src="logoPreview" alt="Logo Preview" class="h-16 w-16 rounded" />
          </div>
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Website</label>
          <input v-model="form.website" type="text" class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
          <label class="block font-semibold mb-1">Tax ID</label>
          <input v-model="form.tax_id" type="text" class="w-full border rounded px-3 py-2" />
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

const form = useForm({
  name: '',
  address: '',
  phone: '',
  email: '',
  logo: null,
  website: '',
  tax_id: '',
});

const logoPreview = ref('');

function onFileChange(e) {
  const file = e.target.files[0];
  form.logo = file;
  if (file) {
    logoPreview.value = URL.createObjectURL(file);
  } else {
    logoPreview.value = '';
  }
}

function submit() {
  form.post(route('company.store'),{
    forceFormData:true
  })
}
</script>
