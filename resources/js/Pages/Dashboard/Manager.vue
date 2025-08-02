<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Manager Dashboard</h1>
    </template>
    <div class="p-6">
      <div class="mb-6 text-lg">Welcome, Manager! Here is your overview.</div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white shadow rounded p-4">Orders</div>
        <div class="bg-white shadow rounded p-4">Employees</div>
        <div class="bg-white shadow rounded p-4">Services</div>
        <div class="bg-white shadow rounded p-4">Clients</div>
        <div class="bg-white shadow rounded p-4">Expenses</div>
        <div class="bg-white shadow rounded p-4">Payrolls</div>
        <div class="bg-white shadow rounded p-4">Bonuses</div>
        <div class="bg-white shadow rounded p-4">Payments</div>
        <div class="bg-white shadow rounded p-4">Invoices</div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
</script>
