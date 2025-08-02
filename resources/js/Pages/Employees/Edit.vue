<template>
       <AuthenticatedLayout>
  <div class="p-6 max-w-xl mx-auto bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 rounded shadow">
  <h1 class="text-2xl font-bold mb-4 dark:text-gray-100">Edit Employee</h1>
    <form @submit.prevent="submit">
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Name</label>
        <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Role</label>
        <input v-model="form.role" type="text" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" required />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Department</label>
        <input v-model="form.department" type="text" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Phone</label>
        <input v-model="form.phone" type="text" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Email</label>
        <input v-model="form.email" type="email" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Assign User Account</label>
        <Select v-model="form.user_id">
          <SelectTrigger class="w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700">
            <SelectValue placeholder="Select a user" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem :value="null">No user</SelectItem>
            <SelectItem v-for="user in users" :key="user.id" :value="user.id">
              {{ user.name }} ({{ user.email }})
            </SelectItem>
          </SelectContent>
        </Select>
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold dark:text-gray-100">Attach Document (optional)</label>
        <input type="file" @change="onFileChange" class="w-full dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
      </div>

      <div class="flex justify-end">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Update</button>
      </div>
    </form>
  </div>
</AuthenticatedLayout>
</template>

<script setup>
import { reactive, ref, watchEffect } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import { defineProps } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { Select } from '@/Components/ui/select';
import SelectTrigger from '@/Components/ui/select/SelectTrigger.vue';
import SelectContent from '@/Components/ui/select/SelectContent.vue';
import SelectItem from '@/Components/ui/select/SelectItem.vue';
import SelectValue from '@/Components/ui/select/SelectValue.vue';

const props = defineProps({
  employee: Object,
  users: Array
});

const form = useForm({
  name: '',
  role: '',
  department: '',
  phone: '',
  email: '',
  user_id: null
});

const file = ref(null);
const users = props.users || [];

watchEffect(() => {
  if (props.employee) {
    form.name = props.employee.name;
    form.role = props.employee.role;
    form.department = props.employee.department;
    form.phone = props.employee.phone;
    form.email = props.employee.email;
    form.user_id = props.employee.user_id || null;
  }
});

function onFileChange(e) {
  file.value = e.target.files[0];
}

function submit() {

  form.patch(`/employees/${props.employee.id}`);
}
</script>
