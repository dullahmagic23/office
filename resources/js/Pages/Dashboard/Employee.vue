<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Employee Dashboard</h1>
    </template>
    <div class="p-6">
      <div class="mb-6 text-lg">Welcome, Employee! Here is your overview.</div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white shadow rounded p-4">Orders</div>
        <div class="bg-white shadow rounded p-4">Services</div>
        <div class="bg-white shadow rounded p-4">Payrolls</div>
        <div class="bg-white shadow rounded p-4">Bonuses</div>
        <div class="bg-white shadow rounded p-4">Expenses</div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
</script>
