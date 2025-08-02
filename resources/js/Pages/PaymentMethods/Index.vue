<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-2xl mx-auto">
      <h1 class="text-2xl font-bold mb-4">Payment Methods</h1>
      <div class="mb-4 flex justify-end">
        <button @click="showCreate = true" class="bg-blue-600 text-white px-4 py-2 rounded">Add Payment Method</button>
      </div>
      <table class="min-w-full bg-white border rounded shadow-sm">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-2 border">Name</th>
            <th class="px-4 py-2 border">Description</th>
            <th class="px-4 py-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="method in paymentMethods" :key="method.id">
            <td class="px-4 py-2 border">{{ method.name }}</td>
            <td class="px-4 py-2 border">{{ method.description }}</td>
            <td class="px-4 py-2 border space-x-2">
              <button @click="editMethod(method)" class="text-yellow-600 hover:underline">Edit</button>
              <button @click="deleteMethod(method.id)" class="text-red-600 hover:underline">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Create Modal -->
      <div v-if="showCreate" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded shadow max-w-md w-full">
          <h2 class="text-lg font-bold mb-2">Add Payment Method</h2>
          <form @submit.prevent="createMethod">
            <div class="mb-4">
              <label class="block mb-1 font-semibold">Name</label>
              <input v-model="createForm.name" class="w-full border rounded px-3 py-2" required />
            </div>
            <div class="mb-4">
              <label class="block mb-1 font-semibold">Description</label>
              <input v-model="createForm.description" class="w-full border rounded px-3 py-2" />
            </div>
            <div class="flex justify-end space-x-2">
              <button type="button" @click="showCreate = false" class="px-4 py-2 rounded bg-gray-300">Cancel</button>
              <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white">Save</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Edit Modal -->
      <div v-if="showEdit" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded shadow max-w-md w-full">
          <h2 class="text-lg font-bold mb-2">Edit Payment Method</h2>
          <form @submit.prevent="updateMethod">
            <div class="mb-4">
              <label class="block mb-1 font-semibold">Name</label>
              <input v-model="editForm.name" class="w-full border rounded px-3 py-2" required />
            </div>
            <div class="mb-4">
              <label class="block mb-1 font-semibold">Description</label>
              <input v-model="editForm.description" class="w-full border rounded px-3 py-2" />
            </div>
            <div class="flex justify-end space-x-2">
              <button type="button" @click="showEdit = false" class="px-4 py-2 rounded bg-gray-300">Cancel</button>
              <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white">Update</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  paymentMethods: Array
});

const showCreate = ref(false);
const showEdit = ref(false);
const createForm = ref({ name: '', description: '' });
const editForm = ref({ id: null, name: '', description: '' });

function createMethod() {
  router.post('/payment-methods', createForm.value, {
    onSuccess: () => {
      showCreate.value = false;
      createForm.value = { name: '', description: '' };
    }
  });
}

function editMethod(method) {
  editForm.value = { ...method };
  showEdit.value = true;
}

function updateMethod() {
  router.put(`/payment-methods/${editForm.value.id}`, editForm.value, {
    onSuccess: () => {
      showEdit.value = false;
      editForm.value = { id: null, name: '', description: '' };
    }
  });
}

function deleteMethod(id) {
  if (confirm('Are you sure you want to delete this payment method?')) {
    router.delete(`/payment-methods/${id}`);
  }
}
</script>
