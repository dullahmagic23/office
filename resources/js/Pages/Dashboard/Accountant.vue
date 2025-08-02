<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Accountant Dashboard</h1>
    </template>
    <div class="p-6">
      <div class="mb-6 text-lg">Welcome, Accountant! Here is your overview.</div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white shadow rounded p-4">Expenses</div>
        <div class="bg-white shadow rounded p-4">Payrolls</div>
        <div class="bg-white shadow rounded p-4">Payments</div>
        <div class="bg-white shadow rounded p-4">Invoices</div>
        <div class="bg-white shadow rounded p-4">Bonuses</div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
</script>
