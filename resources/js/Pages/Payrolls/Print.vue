<template>
  <div class="print-container bg-white p-8 max-w-4xl mx-auto min-h-screen">
    <!-- Print Header -->
    <div class="print-header mb-8">
      <div class="flex justify-between items-start">
        <div class="company-info">
          <div class="flex items-center mb-4">
            <img v-if="company?.logo" :src="`/storage/${company.logo}`" :alt="company.name" class="h-16 w-auto mr-4" />
            <h1 class="text-3xl font-bold text-gray-800">{{ company?.name || 'Company Name' }}</h1>
          </div>
          <div class="text-gray-600 space-y-1">
            <p v-if="company?.address">{{ company.address }}</p>
            <p v-if="company?.phone">Phone: {{ company.phone }}</p>
            <p v-if="company?.email">Email: {{ company.email }}</p>
            <p v-if="company?.website">Website: {{ company.website }}</p>
            <p v-if="company?.tax_id">Tax ID: {{ company.tax_id }}</p>
          </div>
        </div>
        <div class="document-info text-right">
          <h2 class="text-2xl font-bold text-blue-600 mb-2">PAYROLL STATEMENT</h2>
          <p class="text-gray-600">Date: {{ formatDate(new Date()) }}</p>
          <p class="text-gray-600">Payroll ID: #{{ payroll.id }}</p>
        </div>
      </div>
    </div>

    <!-- Employee Information -->
    <div class="employee-section mb-8 p-6 bg-gray-50 rounded-lg">
      <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Employee Information</h3>
      <div class="grid grid-cols-2 gap-6">
        <div>
          <p class="text-sm text-gray-600">Employee Name</p>
          <p class="font-semibold text-lg">{{ payroll.employee?.name || 'N/A' }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Employee ID</p>
          <p class="font-semibold">{{ payroll.employee?.id || 'N/A' }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Department</p>
          <p class="font-semibold">{{ payroll.employee?.department || 'N/A' }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Position</p>
          <p class="font-semibold">{{ payroll.employee?.role || 'N/A' }}</p>
        </div>
        <div v-if="payroll.employee?.contact_info" class="col-span-2">
          <p class="text-sm text-gray-600">Contact Information</p>
          <p class="font-semibold">{{ formatContactInfo(payroll.employee.contact_info) }}</p>
        </div>
      </div>
    </div>

    <!-- Payroll Period -->
    <div class="payroll-period mb-8 p-6 bg-blue-50 rounded-lg">
      <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Payroll Period</h3>
      <div class="grid grid-cols-2 gap-6">
        <div>
          <p class="text-sm text-gray-600">Month/Period</p>
          <p class="font-semibold text-lg">{{ payroll.month }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Generated Date</p>
          <p class="font-semibold">{{ formatDate(payroll.created_at) }}</p>
        </div>
      </div>
    </div>

    <!-- Payroll Breakdown -->
    <div class="payroll-breakdown mb-8">
      <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Payroll Breakdown</h3>

      <!-- Earnings Section -->
      <div class="earnings-section mb-6">
        <h4 class="text-lg font-semibold text-green-700 mb-3">Earnings</h4>
        <div class="space-y-3">
          <div class="flex justify-between items-center p-3 bg-green-50 rounded">
            <span class="font-medium">Base Salary</span>
            <span class="font-bold text-green-700">{{ formatCurrency(payroll.salary) }}</span>
          </div>

          <!-- Bonuses -->
          <div v-if="payroll.bonuses && payroll.bonuses.length > 0">
            <div class="text-sm text-gray-600 mb-2">Bonuses:</div>
            <div v-for="bonus in payroll.bonuses" :key="bonus.id" class="flex justify-between items-center p-2 bg-green-50 rounded ml-4">
              <span class="text-sm">{{ bonus.type }} ({{ formatDate(bonus.date) }})</span>
              <span class="font-semibold text-green-700">{{ formatCurrency(bonus.amount) }}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-green-100 rounded mt-2">
              <span class="font-semibold">Total Bonuses</span>
              <span class="font-bold text-green-700">{{ formatCurrency(payroll.total_bonuses) }}</span>
            </div>
          </div>

          <div class="flex justify-between items-center p-3 bg-green-100 rounded border-t-2 border-green-300">
            <span class="font-bold text-lg">Total Earnings</span>
            <span class="font-bold text-xl text-green-700">{{ formatCurrency(parseFloat(payroll.salary) + parseFloat(payroll.total_bonuses || 0)) }}</span>
          </div>
        </div>
      </div>

      <!-- Deductions Section -->
      <div class="deductions-section mb-6" v-if="payroll.deductions && parseFloat(payroll.deductions) > 0">
        <h4 class="text-lg font-semibold text-red-700 mb-3">Deductions</h4>
        <div class="flex justify-between items-center p-3 bg-red-50 rounded">
          <span class="font-medium">Total Deductions</span>
          <span class="font-bold text-red-700">-{{ formatCurrency(payroll.deductions) }}</span>
        </div>
      </div>

      <!-- Net Pay Section -->
      <div class="net-pay-section p-6 bg-blue-100 rounded-lg border-2 border-blue-300">
        <div class="flex justify-between items-center">
          <span class="text-xl font-bold text-blue-800">NET PAY</span>
          <span class="text-2xl font-bold text-blue-800">{{ formatCurrency(payroll.total_amount) }}</span>
        </div>
      </div>
    </div>

    <!-- Additional Information -->
    <div class="additional-info mb-8 p-6 bg-gray-50 rounded-lg">
      <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Additional Information</h3>
      <div class="grid grid-cols-2 gap-6">
        <div>
          <p class="text-sm text-gray-600">Paid Amount</p>
          <p class="font-semibold text-lg">{{ formatCurrency(payroll.paid_amount) }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Payment Status</p>
          <p class="font-semibold" :class="getPaymentStatusClass()">
            {{ getPaymentStatus() }}
          </p>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div class="footer mt-12 pt-8 border-t border-gray-300">
      <div class="grid grid-cols-3 gap-8 text-center text-sm text-gray-600">
        <div>
          <p class="font-semibold mb-2">Employee Signature</p>
          <div class="border-t border-gray-400 pt-8 h-16"></div>
        </div>
        <div>
          <p class="font-semibold mb-2">Manager Signature</p>
          <div class="border-t border-gray-400 pt-8 h-16"></div>
        </div>
        <div>
          <p class="font-semibold mb-2">HR Signature</p>
          <div class="border-t border-gray-400 pt-8 h-16"></div>
        </div>
      </div>

      <div class="text-center mt-8 text-xs text-gray-500">
        <p>This is a computer-generated document. No signature is required for electronic copies.</p>
        <p>Generated on {{ formatDate(new Date()) }} at {{ formatTime(new Date()) }}</p>
      </div>
    </div>

    <!-- Security Watermark (only visible when printing) -->
    <div class="security-watermark print:block hidden">
      <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
        <div class="text-gray-200 text-6xl font-bold transform -rotate-45 opacity-20">
          OFFICIAL DOCUMENT
        </div>
      </div>
    </div>

    <!-- Print Button (hidden when printing) -->
    <div class="print-actions mt-8 text-center print:hidden">
      <button @click="printDocument" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 mr-4">
        <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
        </svg>
        Print Payroll
      </button>
      <button @click="downloadPDF" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700">
        <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Download PDF
      </button>
    </div>
  </div>
</template>

<script setup>
import { defineProps } from 'vue';
import { formatTZS } from '@/utils.js';

const props = defineProps({
  payroll: Object,
  company: Object
});

function formatCurrency(amount) {
  if (!amount) return formatTZS(0);
  return formatTZS(amount);
}

function formatDate(dateString) {
  if (!dateString) return 'N/A';
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
}

function formatTime(date) {
  return date.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit'
  });
}

function formatContactInfo(contactInfo) {
  if (!contactInfo) return 'N/A';
  try {
    const info = typeof contactInfo === 'string' ? JSON.parse(contactInfo) : contactInfo;
    return Object.values(info).join(', ');
  } catch {
    return contactInfo;
  }
}

function getPaymentStatus() {
  const paidAmount = parseFloat(props.payroll.paid_amount) || 0;
  const totalAmount = parseFloat(props.payroll.total_amount) || 0;

  if (paidAmount === 0) return 'Pending';
  if (paidAmount >= totalAmount) return 'Paid';
  if (paidAmount > 0) return 'Partially Paid';
  return 'Unpaid';
}

function getPaymentStatusClass() {
  const status = getPaymentStatus();
  switch (status) {
    case 'Paid': return 'text-green-600';
    case 'Partially Paid': return 'text-yellow-600';
    case 'Pending': return 'text-blue-600';
    default: return 'text-red-600';
  }
}

function printDocument() {
  window.print();
}

function downloadPDF() {
  // This would typically use a library like jsPDF or make an API call
  // For now, we'll just trigger the print dialog
  window.print();
}
</script>

<style scoped>
.print-container {
  font-family: 'Arial', sans-serif;
  position: relative;
}

.security-watermark {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  z-index: 1;
}

@media print {
  .print-actions {
    display: none !important;
  }

  .print-container {
    padding: 0 !important;
    max-width: none !important;
    position: relative;
  }

  body {
    margin: 0 !important;
    padding: 0 !important;
  }

  .security-watermark {
    display: block !important;
  }

  /* Ensure proper page breaks */
  .print-container {
    page-break-inside: avoid;
  }

  .employee-section,
  .payroll-period,
  .payroll-breakdown,
  .additional-info {
    page-break-inside: avoid;
  }

  /* Ensure content is above watermark */
  .print-header,
  .employee-section,
  .payroll-period,
  .payroll-breakdown,
  .additional-info,
  .footer {
    position: relative;
    z-index: 2;
  }
}
</style>
