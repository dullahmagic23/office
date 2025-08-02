<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Custom Reports
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h1 class="text-2xl font-bold mb-4">Custom Reports</h1>

                        <!-- Report Builder Form -->
                        <div class="bg-white dark:bg-gray-800 rounded shadow p-6 mb-8">
                            <h2 class="font-semibold mb-4">
                                Build Custom Report
                            </h2>

                            <div
                                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6"
                            >
                                <!-- Report Type -->
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                        >Report Type</label
                                    >
                                    <select
                                        v-model="reportConfig.type"
                                        class="w-full border rounded px-3 py-2"
                                    >
                                        <option value="">
                                            Select Report Type
                                        </option>
                                        <option value="revenue">
                                            Revenue Analysis
                                        </option>
                                        <option value="orders">
                                            Order Analysis
                                        </option>
                                        <option value="clients">
                                            Client Analysis
                                        </option>
                                        <option value="employees">
                                            Employee Analysis
                                        </option>
                                        <option value="expenses">
                                            Expense Analysis
                                        </option>
                                        <option value="inventory">
                                            Inventory Analysis
                                        </option>
                                        <option value="custom">
                                            Custom Query
                                        </option>
                                    </select>
                                </div>

                                <!-- Date Range -->
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                        >Date Range</label
                                    >
                                    <select
                                        v-model="reportConfig.dateRange"
                                        class="w-full border rounded px-3 py-2"
                                    >
                                        <option value="today">Today</option>
                                        <option value="yesterday">
                                            Yesterday
                                        </option>
                                        <option value="week">This Week</option>
                                        <option value="month">
                                            This Month
                                        </option>
                                        <option value="quarter">
                                            This Quarter
                                        </option>
                                        <option value="year">This Year</option>
                                        <option value="custom">
                                            Custom Range
                                        </option>
                                    </select>
                                </div>

                                <!-- Custom Date Range -->
                                <div
                                    v-if="reportConfig.dateRange === 'custom'"
                                    class="md:col-span-2"
                                >
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 mb-2"
                                                >Start Date</label
                                            >
                                            <input
                                                type="date"
                                                v-model="reportConfig.startDate"
                                                class="w-full border rounded px-3 py-2"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 mb-2"
                                                >End Date</label
                                            >
                                            <input
                                                type="date"
                                                v-model="reportConfig.endDate"
                                                class="w-full border rounded px-3 py-2"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Metrics Selection -->
                            <div class="mb-6">
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Metrics to Include</label
                                >
                                <div
                                    class="grid grid-cols-2 md:grid-cols-4 gap-2"
                                >
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            v-model="reportConfig.metrics"
                                            value="revenue"
                                            class="mr-2"
                                        />
                                        Revenue
                                    </label>
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            v-model="reportConfig.metrics"
                                            value="orders"
                                            class="mr-2"
                                        />
                                        Orders
                                    </label>
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            v-model="reportConfig.metrics"
                                            value="clients"
                                            class="mr-2"
                                        />
                                        Clients
                                    </label>
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            v-model="reportConfig.metrics"
                                            value="employees"
                                            class="mr-2"
                                        />
                                        Employees
                                    </label>
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            v-model="reportConfig.metrics"
                                            value="expenses"
                                            class="mr-2"
                                        />
                                        Expenses
                                    </label>
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            v-model="reportConfig.metrics"
                                            value="profit"
                                            class="mr-2"
                                        />
                                        Profit
                                    </label>
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            v-model="reportConfig.metrics"
                                            value="efficiency"
                                            class="mr-2"
                                        />
                                        Efficiency
                                    </label>
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            v-model="reportConfig.metrics"
                                            value="quality"
                                            class="mr-2"
                                        />
                                        Quality
                                    </label>
                                </div>
                            </div>

                            <!-- Filters -->
                            <div class="mb-6">
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Filters</label
                                >
                                <div
                                    class="grid grid-cols-1 md:grid-cols-3 gap-4"
                                >
                                    <div>
                                        <label
                                            class="block text-sm text-gray-600 mb-1"
                                            >Status</label
                                        >
                                        <select
                                            v-model="
                                                reportConfig.filters.status
                                            "
                                            class="w-full border rounded px-3 py-2"
                                        >
                                            <option value="">
                                                All Statuses
                                            </option>
                                            <option value="completed">
                                                Completed
                                            </option>
                                            <option value="pending">
                                                Pending
                                            </option>
                                            <option value="cancelled">
                                                Cancelled
                                            </option>
                                        </select>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-sm text-gray-600 mb-1"
                                            >Service Type</label
                                        >
                                        <select
                                            v-model="
                                                reportConfig.filters.serviceType
                                            "
                                            class="w-full border rounded px-3 py-2"
                                        >
                                            <option value="">
                                                All Services
                                            </option>
                                            <option
                                                v-for="service in services"
                                                :key="service.id"
                                                :value="service.id"
                                            >
                                                {{ service.name }}
                                            </option>
                                        </select>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-sm text-gray-600 mb-1"
                                            >Employee</label
                                        >
                                        <select
                                            v-model="
                                                reportConfig.filters.employee
                                            "
                                            class="w-full border rounded px-3 py-2"
                                        >
                                            <option value="">
                                                All Employees
                                            </option>
                                            <option
                                                v-for="employee in employees"
                                                :key="employee.id"
                                                :value="employee.id"
                                            >
                                                {{ employee.name }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Group By -->
                            <div class="mb-6">
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                    >Group By</label
                                >
                                <select
                                    v-model="reportConfig.groupBy"
                                    class="w-full border rounded px-3 py-2"
                                >
                                    <option value="">No Grouping</option>
                                    <option value="date">Date</option>
                                    <option value="service">Service</option>
                                    <option value="employee">Employee</option>
                                    <option value="client">Client</option>
                                    <option value="status">Status</option>
                                </select>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <button
                                        @click="generateReport"
                                        :disabled="loading"
                                        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 disabled:opacity-50"
                                    >
                                        {{
                                            loading
                                                ? "Generating..."
                                                : "Generate Report"
                                        }}
                                    </button>
                                    <button
                                        @click="saveReport"
                                        class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600"
                                    >
                                        Save Report
                                    </button>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <label class="text-sm font-medium"
                                        >Export Format:</label
                                    >
                                    <select
                                        v-model="exportFormat"
                                        class="border rounded px-2 py-1"
                                    >
                                        <option value="excel">Excel</option>
                                        <option value="pdf">PDF</option>
                                        <option value="csv">CSV</option>
                                    </select>
                                    <button
                                        @click="exportReport"
                                        :disabled="!reportData"
                                        class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600 disabled:opacity-50"
                                    >
                                        Export
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Report Results -->
                        <div
                            v-if="reportData"
                            class="bg-white rounded shadow p-6"
                        >
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="font-semibold">Report Results</h2>
                                <div class="text-sm text-gray-500">
                                    Generated on
                                    {{ new Date().toLocaleString() }}
                                </div>
                            </div>

                            <!-- Summary Cards -->
                            <div
                                class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6"
                            >
                                <div
                                    v-for="summary in (reportData && reportData.summary ? reportData.summary : [])"
                                    :key="summary.label"
                                    class="bg-gray-50 dark:bg-gray-700 rounded p-4"
                                >
                                    <h3
                                        class="text-sm font-medium text-gray-500 dark:text-gray-300"
                                    >
                                        {{ summary.label }}
                                    </h3>
                                    <p class="text-xl font-bold text-gray-900 dark:text-gray-100">
                                        {{ summary.value }}
                                    </p>
                                </div>
                            </div>

                            <!-- Data Table -->
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="bg-gray-50 dark:bg-gray-800">
                                            <th
                                                v-for="column in (reportData && reportData.columns ? reportData.columns : [])"
                                                :key="column"
                                                class="text-left p-3 font-medium"
                                            >
                                                {{ column }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(
                                                row, index
                                            ) in (reportData && reportData.rows ? reportData.rows : [])"
                                            :key="index"
                                            class="border-b"
                                        >
                                            <td
                                                v-for="column in (reportData && reportData.columns ? reportData.columns : [])"
                                                :key="column"
                                                class="p-3 dark:text-gray-100"
                                            >
                                                {{
                                                    formatCellValue(row[column])
                                                }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div
                                v-if="reportData && reportData.pagination"
                                class="flex items-center justify-between mt-4"
                            >
                                <div class="text-sm text-gray-500">
                                    Showing {{ reportData && reportData.pagination && typeof reportData.pagination.from === 'number' ? reportData.pagination.from : '-' }} to
                                    {{ reportData && reportData.pagination && typeof reportData.pagination.to === 'number' ? reportData.pagination.to : '-' }} of
                                    {{ reportData && reportData.pagination && typeof reportData.pagination.total === 'number' ? reportData.pagination.total : '-' }} results
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button
                                        @click="
                                            changePage(
                                                reportData && reportData.pagination && typeof reportData.pagination.current_page === 'number' ? reportData.pagination.current_page - 1 : 1
                                            )
                                        "
                                        :disabled="
                                            !reportData || !reportData.pagination || typeof reportData.pagination.current_page !== 'number' || reportData.pagination.current_page <= 1
                                        "
                                        class="px-3 py-1 border rounded disabled:opacity-50"
                                    >
                                        Previous
                                    </button>
                                    <span class="px-3 py-1"
                                        >{{
                                            reportData && reportData.pagination && typeof reportData.pagination.current_page === 'number' ? reportData.pagination.current_page : '-'
                                        }}
                                        of
                                        {{
                                            reportData && reportData.pagination && typeof reportData.pagination.last_page === 'number' ? reportData.pagination.last_page : '-'
                                        }}</span
                                    >
                                    <button
                                        @click="
                                            changePage(
                                                reportData && reportData.pagination && typeof reportData.pagination.current_page === 'number' ? reportData.pagination.current_page + 1 : 1
                                            )
                                        "
                                        :disabled="
                                            !reportData || !reportData.pagination || typeof reportData.pagination.current_page !== 'number' || typeof reportData.pagination.last_page !== 'number' || reportData.pagination.current_page >= reportData.pagination.last_page
                                        "
                                        class="px-3 py-1 border rounded disabled:opacity-50"
                                    >
                                        Next
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Saved Reports -->
                        <div
                            v-if="savedReports && savedReports.length > 0"
                            class="bg-white rounded shadow p-6 mt-8"
                        >
                            <h2 class="font-semibold mb-4">Saved Reports</h2>
                            <div class="space-y-2">
                                <div
                                    v-for="report in (savedReports || [])"
                                    :key="report.id"
                                    class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded"
                                >
                                    <div>
                                        <span class="font-medium">{{
                                            report.name
                                        }}</span>
                                        <div class="text-sm text-gray-500">
                                            {{ report.type }} -
                                            {{ report.created_at }}
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <button
                                            @click="loadReport(report)"
                                            class="text-blue-600 hover:text-blue-800"
                                        >
                                            Load
                                        </button>
                                        <button
                                            @click="deleteReport(report.id)"
                                            class="text-red-600 hover:text-red-800"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, reactive, onMounted } from "vue";
import { router } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { formatTZS } from "@/utils.js";

const props = defineProps({
    services: Array,
    employees: Array,
    savedReports: Array,
});

const loading = ref(false);
const exportFormat = ref("excel");
const reportData = ref(null);

const reportConfig = reactive({
    type: "",
    dateRange: "month",
    startDate: "",
    endDate: "",
    metrics: [],
    filters: {
        status: "",
        serviceType: "",
        employee: "",
    },
    groupBy: "",
});

onMounted(() => {
    // Initialize with default values
    reportConfig.metrics = ["revenue", "orders"];
});

function generateReport() {
    loading.value = true;

    const params = {
        ...reportConfig,
        filters: JSON.stringify(reportConfig.filters),
        metrics: JSON.stringify(reportConfig.metrics),
    };

    router.get(route("bi.custom-reports.generate"), params, {
        preserveState: true,
        onSuccess: (page) => {
            reportData.value = page.props.reportData;
        },
        onFinish: () => {
            loading.value = false;
        },
    });
}

function saveReport() {
    const reportName = prompt("Enter report name:");
    if (!reportName) return;

    router.post(route("bi.custom-reports.save"), {
        name: reportName,
        config: JSON.stringify(reportConfig),
    });
}

function loadReport(report) {
    const config = JSON.parse(report.config);
    Object.assign(reportConfig, config);
    generateReport();
}

function deleteReport(reportId) {
    if (confirm("Are you sure you want to delete this report?")) {
        router.delete(route("bi.custom-reports.delete", reportId));
    }
}

function exportReport() {
    const params = {
        format: exportFormat.value,
        config: JSON.stringify(reportConfig),
    };

    router.get(route("bi.custom-reports.export"), params);
}

function changePage(page) {
    const params = {
        ...reportConfig,
        filters: JSON.stringify(reportConfig.filters),
        metrics: JSON.stringify(reportConfig.metrics),
        page: page,
    };

    router.get(route("bi.custom-reports.generate"), params, {
        preserveState: true,
        onSuccess: (page) => {
            reportData.value = page.props.reportData;
        },
    });
}

function formatCellValue(value) {
    if (typeof value === "number") {
        if (value >= 1000) {
            return formatTZS(value);
        }
        return value.toFixed(2);
    }
    return value;
}
</script>
