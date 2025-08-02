<template>
  <Head title="Orders Create" />
  <AuthenticatedLayout>
    <div class="p-6 max-w-2xl mx-auto bg-white dark:bg-gray-900 dark:text-gray-100 rounded shadow">
      <h1 class="text-2xl font-bold mb-4">Add Order</h1>
      <form @submit.prevent="submit">
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Client</label>
          <select v-model="form.client_id" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" required>
            <option value="" disabled>Select client</option>
            <option v-for="client in clients" :key="client.id" :value="client.id">{{ client.name }}</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Deadline</label>
          <input type="date" v-model="form.deadline" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Priority</label>
          <select v-model="form.priority" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
            <option value="">Select priority</option>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
            <option value="urgent">Urgent</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Notes</label>
          <textarea v-model="form.notes" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100"></textarea>
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold text-lg">Services</label>
          <div v-for="(service, idx) in form.services" :key="idx" class="border p-3 mb-2 rounded dark:bg-gray-800 dark:border-gray-700">
            <div class="mb-2">
              <label>Service</label>
              <select v-model="service.service_id" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" required>
                <option value="" disabled>Select service</option>
                <option v-for="srv in services" :key="srv.id" :value="srv.id">
                    {{ srv.name }} || {{ srv.description }}
                </option>
              </select>
            </div>
            <div class="mb-2">
              <label>Assigned Employee</label>
              <select v-model="service.employee_id" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
                <option value="" disabled>Select employee</option>
                <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
              </select>
            </div>
            <div class="mb-2">
              <label>Status</label>
              <select v-model="service.status" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" required>
                <option value="queued">Queued</option>
                <option value="in_progress">In Progress</option>
                <option value="complete">Complete</option>
              </select>
            </div>
            <div class="mb-2">
              <label>Price</label>
              <input type="number" v-model="service.price" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" required />
            </div>
            <div class="mb-2">
              <label>Service Quantity</label>
              <input type="number" min="1" v-model="service.quantity" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" required />
              <div class="text-xs text-gray-500 dark:text-gray-400">Number of times this service is performed for the order.</div>
            </div>
            <button type="button" @click="removeService(idx)" class="text-red-600 hover:underline dark:text-red-400">Remove</button>
          </div>
          <button type="button" @click="addService" class="bg-green-600 text-white px-3 py-1 rounded dark:bg-green-700 dark:hover:bg-green-800">Add Service</button>
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold text-lg">Materials / Stationery</label>
          <div v-for="(material, idx) in form.materials" :key="idx" class="border p-3 mb-2 rounded dark:bg-gray-800 dark:border-gray-700">
            <div class="mb-2">
              <label>Stationery</label>
              <select v-model="material.stationery_id" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" required>
                <option value="" disabled>Select stationery</option>
                <option v-for="item in stationeries" :key="item.id" :value="item.id">{{ item.name }}</option>
              </select>
            </div>
            <div class="mb-2">
              <label>Material Quantity</label>
              <input type="number" min="1" v-model="material.quantity" class="w-full border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" required />
              <div class="text-xs text-gray-500 dark:text-gray-400">Number of items of this material/stationery used for the order.</div>
            </div>
            <div class="mb-2 text-gray-500 text-sm dark:text-gray-400" v-if="material.stationery_id">
              Unit: {{ stationeries.find(s => s.id === material.stationery_id)?.unit?.name || 'N/A' }}
            </div>
            <button type="button" @click="removeMaterial(idx)" class="text-red-600 hover:underline dark:text-red-400">Remove</button>
          </div>
          <button type="button" @click="addMaterial" class="bg-green-600 text-white px-3 py-1 rounded dark:bg-green-700 dark:hover:bg-green-800">Add Material</button>
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Attach File (optional)</label>
          <input type="file" @change="onFileChange" class="w-full dark:bg-gray-800 dark:text-gray-100" />
        </div>
        <div class="flex justify-end">
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800">Save</button>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { defineProps } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { formatTZS } from '@/utils';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
  clients: Array,
  services: Array,
  employees: Array,
  stationeries: Array
});

const form = useForm({
  client_id: '',
  deadline: '',
  priority: '',
  notes: '',
  services: [
    { service_id: '', employee_id: '', status: 'queued', price: 0, quantity: 1 }
  ],
  materials: [
    { stationery_id: '', quantity: 1 }
  ],
  files: []
});

function addService() {
  form.services.push({ service_id: '', employee_id: '', status: 'queued', price: 0, quantity: 1 });
}
function removeService(idx) {
  form.services.splice(idx, 1);
}
function addMaterial() {
  form.materials.push({ stationery_id: '', quantity: 1 });
}
function removeMaterial(idx) {
  form.materials.splice(idx, 1);
}
function onFileChange(e) {
  form.files = Array.from(e.target.files);
}
function submit() {
  form.post('/orders');
}
</script>
