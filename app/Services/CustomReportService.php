<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Service;
use App\Models\Stationery;
use App\Models\Payment;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CustomReportService
{
    /**
     * Build custom report based on user parameters
     */
    public function buildReport($filters, $metrics, $groupBy, $sortBy = null, $limit = null, $page = 1)
    {
        $data = $this->getData($filters, $metrics, $groupBy);

        if ($sortBy) {
            $data = $this->sortData($data, $sortBy);
        }

        // Handle pagination
        $perPage = $limit ?: 15;
        $total = $data->count();
        $data = $data->forPage($page, $perPage);

        // Prepare rows data
        $rows = $groupBy ? $data->values() : $this->formatRawData($data);

        return [
            'columns' => $this->getColumns($filters, $metrics),
            'rows' => $rows,
            'summary' => $this->generateSummary($data, $metrics),
            'pagination' => [
                'current_page' => (int)$page,
                'last_page' => ceil($total / $perPage),
                'per_page' => $perPage,
                'total' => $total,
                'from' => ($page - 1) * $perPage + 1,
                'to' => min($page * $perPage, $total)
            ],
            'filters_applied' => $filters,
            'generated_at' => Carbon::now()
        ];
    }

    /**
     * Get available data sources
     */
    public function getAvailableDataSources()
    {
        return [
            'orders' => [
                'name' => 'Orders',
                'fields' => [
                    'id' => 'Order ID',
                    'client_id' => 'Client ID',
                    'price' => 'Order Amount',
                    'status' => 'Order Status',
                    'payment_status' => 'Payment Status',
                    'created_at' => 'Order Date',
                    'deadline' => 'Deadline',
                    'priority' => 'Priority'
                ]
            ],
            'clients' => [
                'name' => 'Clients',
                'fields' => [
                    'id' => 'Client ID',
                    'name' => 'Client Name',
                    'email' => 'Email',
                    'phone' => 'Phone',
                    'created_at' => 'Registration Date'
                ]
            ],
            'employees' => [
                'name' => 'Employees',
                'fields' => [
                    'id' => 'Employee ID',
                    'name' => 'Employee Name',
                    'contact_info' => 'Contact Info',
                    'position' => 'Position',
                    'created_at' => 'Hire Date'
                ]
            ],
            'services' => [
                'name' => 'Services',
                'fields' => [
                    'id' => 'Service ID',
                    'name' => 'Service Name',
                    'description' => 'Description',
                    'created_at' => 'Created Date'
                ]
            ],
            'payments' => [
                'name' => 'Payments',
                'fields' => [
                    'id' => 'Payment ID',
                    'order_id' => 'Order ID',
                    'amount' => 'Payment Amount',
                    'payment_method_id' => 'Payment Method',
                    'created_at' => 'Payment Date'
                ]
            ],
            'expenses' => [
                'name' => 'Expenses',
                'fields' => [
                    'id' => 'Expense ID',
                    'type' => 'Expense Type',
                    'amount' => 'Amount',
                    'description' => 'Description',
                    'date' => 'Expense Date'
                ]
            ],
            'stationeries' => [
                'name' => 'Inventory',
                'fields' => [
                    'id' => 'Item ID',
                    'name' => 'Item Name',
                    'stock' => 'Current Stock',
                    'low_stock_alert' => 'Low Stock Alert',
                    'price' => 'Unit Price'
                ]
            ]
        ];
    }

    /**
     * Get available metrics
     */
    public function getAvailableMetrics()
    {
        return [
            'count' => 'Count',
            'sum' => 'Sum',
            'average' => 'Average',
            'min' => 'Minimum',
            'max' => 'Maximum',
            'percentage' => 'Percentage'
        ];
    }

    /**
     * Get available grouping options
     */
    public function getAvailableGroupings()
    {
        return [
            'date' => 'By Date',
            'month' => 'By Month',
            'year' => 'By Year',
            'client' => 'By Client',
            'employee' => 'By Employee',
            'service' => 'By Service',
            'status' => 'By Status',
            'payment_status' => 'By Payment Status',
            'priority' => 'By Priority'
        ];
    }

    /**
     * Get columns for the report
     */
    private function getColumns($filters, $metrics)
    {
        $dataSource = $filters['data_source'] ?? 'orders';
        $columns = [];

        switch ($dataSource) {
            case 'orders':
                $columns = ['ID', 'Client', 'Amount', 'Status', 'Date'];
                break;
            case 'clients':
                $columns = ['ID', 'Name', 'Email', 'Phone', 'Registration Date'];
                break;
            case 'employees':
                $columns = ['ID', 'Name', 'Position', 'Contact', 'Hire Date'];
                break;
            case 'services':
                $columns = ['ID', 'Name', 'Description', 'Created Date'];
                break;
            case 'payments':
                $columns = ['ID', 'Order ID', 'Amount', 'Method', 'Date'];
                break;
            case 'expenses':
                $columns = ['ID', 'Type', 'Amount', 'Description', 'Date'];
                break;
            case 'stationeries':
                $columns = ['ID', 'Name', 'Stock', 'Price', 'Alert Level'];
                break;
            default:
                $columns = ['ID', 'Name', 'Created Date'];
        }

        return $columns;
    }

    /**
     * Format raw data for display
     */
    private function formatRawData($data)
    {
        return $data->map(function ($item) {
            return [
                'ID' => $item->id ?? $item->getKey(),
                'Name' => $item->name ?? $item->title ?? '-',
                'Amount' => $item->price ?? $item->amount ?? '-',
                'Status' => $item->status ?? '-',
                'Date' => $item->created_at ? $item->created_at->format('Y-m-d') : '-',
                'Client' => $item->client->name ?? '-',
                'Email' => $item->email ?? '-',
                'Phone' => $item->phone ?? '-',
                'Position' => $item->position ?? '-',
                'Contact' => $item->contact_info ?? '-',
                'Description' => $item->description ?? '-',
                'Method' => $item->paymentMethod->name ?? '-',
                'Type' => $item->type ?? '-',
                'Stock' => $item->stock ?? '-',
                'Price' => $item->price ?? '-',
                'Alert Level' => $item->low_stock_alert ?? '-',
                'Registration Date' => $item->created_at ? $item->created_at->format('Y-m-d') : '-',
                'Hire Date' => $item->created_at ? $item->created_at->format('Y-m-d') : '-',
                'Created Date' => $item->created_at ? $item->created_at->format('Y-m-d') : '-',
            ];
        });
    }

    /**
     * Get data based on filters and metrics
     */
    private function getData($filters, $metrics, $groupBy)
    {
        $query = $this->buildQuery($filters);

        if ($groupBy) {
            return $this->getGroupedData($query, $metrics, $groupBy);
        }

        // If no grouping, return the raw query results as a collection
        return $query->get();
    }

    /**
     * Build base query from filters
     */
    private function buildQuery($filters)
    {
        $dataSource = $filters['data_source'] ?? 'orders';

        switch ($dataSource) {
            case 'orders':
                return $this->buildOrderQuery($filters);
            case 'clients':
                return $this->buildClientQuery($filters);
            case 'employees':
                return $this->buildEmployeeQuery($filters);
            case 'services':
                return $this->buildServiceQuery($filters);
            case 'payments':
                return $this->buildPaymentQuery($filters);
            case 'expenses':
                return $this->buildExpenseQuery($filters);
            case 'stationeries':
                return $this->buildStationeryQuery($filters);
            default:
                return Order::query();
        }
    }

    /**
     * Build order query
     */
    private function buildOrderQuery($filters)
    {
        $query = Order::with(['client', 'services', 'payments']);

        if (isset($filters['date_from'])) {
            $query->where('orders.created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('orders.created_at', '<=', $filters['date_to']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (isset($filters['client_id'])) {
            $query->where('client_id', $filters['client_id']);
        }

        if (isset($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        return $query;
    }

    /**
     * Build client query
     */
    private function buildClientQuery($filters)
    {
        $query = Client::with(['orders']);

        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        return $query;
    }

    /**
     * Build employee query
     */
    private function buildEmployeeQuery($filters)
    {
        $query = Employee::with(['orders']);

        if (isset($filters['position'])) {
            $query->where('position', $filters['position']);
        }

        return $query;
    }

    /**
     * Build service query
     */
    private function buildServiceQuery($filters)
    {
        $query = Service::with(['orders']);

        return $query;
    }

    /**
     * Build payment query
     */
    private function buildPaymentQuery($filters)
    {
        $query = Payment::with(['order', 'paymentMethod']);

        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        if (isset($filters['payment_method_id'])) {
            $query->where('payment_method_id', $filters['payment_method_id']);
        }

        return $query;
    }

    /**
     * Build expense query
     */
    private function buildExpenseQuery($filters)
    {
        $query = Expense::query();

        if (isset($filters['date_from'])) {
            $query->where('date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('date', '<=', $filters['date_to']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        return $query;
    }

    /**
     * Build stationery query
     */
    private function buildStationeryQuery($filters)
    {
        $query = Stationery::with('unit');

        if (isset($filters['low_stock'])) {
            $query->where('stock', '<=', DB::raw('low_stock_alert'));
        }

        if (isset($filters['out_of_stock'])) {
            $query->where('stock', 0);
        }

        return $query;
    }

    /**
     * Get grouped data
     */
    private function getGroupedData($query, $metrics, $groupBy)
    {
        switch ($groupBy) {
            case 'date':
                return $this->groupByDate($query, $metrics);
            case 'month':
                return $this->groupByMonth($query, $metrics);
            case 'year':
                return $this->groupByYear($query, $metrics);
            case 'client':
                return $this->groupByClient($query, $metrics);
            case 'employee':
                return $this->groupByEmployee($query, $metrics);
            case 'service':
                return $this->groupByService($query, $metrics);
            case 'status':
                return $this->groupByStatus($query, $metrics);
            case 'payment_status':
                return $this->groupByPaymentStatus($query, $metrics);
            case 'priority':
                return $this->groupByPriority($query, $metrics);
            default:
                return collect();
        }
    }

    /**
     * Group by date
     */
    private function groupByDate($query, $metrics)
    {
        return $query->get()->groupBy(function ($item) {
            return Carbon::parse($item->created_at)->format('Y-m-d');
        })->map(function ($group) use ($metrics) {
            return $this->calculateMetrics($group, $metrics);
        });
    }

    /**
     * Group by month
     */
    private function groupByMonth($query, $metrics)
    {
        return $query->get()->groupBy(function ($item) {
            return Carbon::parse($item->created_at)->format('Y-m');
        })->map(function ($group) use ($metrics) {
            return $this->calculateMetrics($group, $metrics);
        });
    }

    /**
     * Group by year
     */
    private function groupByYear($query, $metrics)
    {
        return $query->get()->groupBy(function ($item) {
            return Carbon::parse($item->created_at)->format('Y');
        })->map(function ($group) use ($metrics) {
            return $this->calculateMetrics($group, $metrics);
        });
    }

    /**
     * Group by client
     */
    private function groupByClient($query, $metrics)
    {
        return $query->get()->groupBy('client_id')->map(function ($group) use ($metrics) {
            $client = $group->first()->client;
            $metrics = $this->calculateMetrics($group, $metrics);
            $metrics['client_name'] = $client ? $client->name : 'Unknown';
            return $metrics;
        });
    }

    /**
     * Group by employee
     */
    private function groupByEmployee($query, $metrics)
    {
        return $query->get()->groupBy('employee_id')->map(function ($group) use ($metrics) {
            $employee = $group->first()->employee;
            $metrics = $this->calculateMetrics($group, $metrics);
            $metrics['employee_name'] = $employee ? $employee->name : 'Unknown';
            return $metrics;
        });
    }

    /**
     * Group by service
     */
    private function groupByService($query, $metrics)
    {
        return $query->get()->groupBy('service_id')->map(function ($group) use ($metrics) {
            $service = $group->first()->service;
            $metrics = $this->calculateMetrics($group, $metrics);
            $metrics['service_name'] = $service ? $service->name : 'Unknown';
            return $metrics;
        });
    }

    /**
     * Group by status
     */
    private function groupByStatus($query, $metrics)
    {
        return $query->get()->groupBy('status')->map(function ($group) use ($metrics) {
            $metrics = $this->calculateMetrics($group, $metrics);
            $metrics['status'] = $group->first()->status;
            return $metrics;
        });
    }

    /**
     * Group by payment status
     */
    private function groupByPaymentStatus($query, $metrics)
    {
        return $query->get()->groupBy('payment_status')->map(function ($group) use ($metrics) {
            $metrics = $this->calculateMetrics($group, $metrics);
            $metrics['payment_status'] = $group->first()->payment_status;
            return $metrics;
        });
    }

    /**
     * Group by priority
     */
    private function groupByPriority($query, $metrics)
    {
        return $query->get()->groupBy('priority')->map(function ($group) use ($metrics) {
            $metrics = $this->calculateMetrics($group, $metrics);
            $metrics['priority'] = $group->first()->priority;
            return $metrics;
        });
    }

    /**
     * Get raw data
     */
    private function getRawData($query, $metrics)
    {
        $data = $query->get();
        return $this->calculateMetrics($data, $metrics);
    }

    /**
     * Calculate metrics for a collection
     */
    private function calculateMetrics($collection, $metrics)
    {
        $result = [];

        foreach ($metrics as $metric) {
            switch ($metric) {
                case 'count':
                    $result['count'] = $collection->count();
                    break;
                case 'sum':
                    $result['sum'] = $collection->sum('price') ?? $collection->sum('amount') ?? 0;
                    break;
                case 'average':
                    $result['average'] = $collection->avg('price') ?? $collection->avg('amount') ?? 0;
                    break;
                case 'min':
                    $result['min'] = $collection->min('price') ?? $collection->min('amount') ?? 0;
                    break;
                case 'max':
                    $result['max'] = $collection->max('price') ?? $collection->max('amount') ?? 0;
                    break;
            }
        }

        return $result;
    }

    /**
     * Sort data
     */
    private function sortData($data, $sortBy)
    {
        if (is_array($sortBy)) {
            foreach ($sortBy as $field => $direction) {
                $data = $data->sortBy($field, SORT_REGULAR, $direction === 'desc');
            }
        }

        return $data;
    }

    /**
     * Generate summary
     */
    private function generateSummary($data, $metrics)
    {
        $summary = [];

        foreach ($metrics as $metric) {
            switch ($metric) {
                case 'count':
                    $summary[] = [
                        'label' => 'Total Count',
                        'value' => $data->count()
                    ];
                    break;
                case 'sum':
                    $summary[] = [
                        'label' => 'Total Amount',
                        'value' => $data->sum('price') ?? $data->sum('amount') ?? 0
                    ];
                    break;
                case 'average':
                    $summary[] = [
                        'label' => 'Average Amount',
                        'value' => $data->avg('price') ?? $data->avg('amount') ?? 0
                    ];
                    break;
            }
        }

        return $summary;
    }

    /**
     * Generate charts
     */
    private function generateCharts($data, $groupBy, $metrics)
    {
        $charts = [];

        // Line chart for time-based groupings
        if (in_array($groupBy, ['date', 'month', 'year'])) {
            $charts['line'] = $this->generateLineChart($data, $groupBy, $metrics);
        }

        // Bar chart for categorical groupings
        if (in_array($groupBy, ['client', 'employee', 'service', 'status', 'payment_status', 'priority'])) {
            $charts['bar'] = $this->generateBarChart($data, $groupBy, $metrics);
        }

        // Pie chart for distribution
        if (in_array($groupBy, ['status', 'payment_status', 'priority'])) {
            $charts['pie'] = $this->generatePieChart($data, $groupBy, $metrics);
        }

        return $charts;
    }

    /**
     * Generate line chart
     */
    private function generateLineChart($data, $groupBy, $metrics)
    {
        $labels = $data->keys()->toArray();
        $datasets = [];

        foreach ($metrics as $metric) {
            $values = $data->pluck($metric)->toArray();
            $datasets[] = [
                'label' => ucfirst($metric),
                'data' => $values,
                'borderColor' => $this->getChartColor($metric),
                'backgroundColor' => $this->getChartColor($metric, 0.1)
            ];
        }

        return [
            'type' => 'line',
            'labels' => $labels,
            'datasets' => $datasets
        ];
    }

    /**
     * Generate bar chart
     */
    private function generateBarChart($data, $groupBy, $metrics)
    {
        $labels = $data->pluck($groupBy . '_name')->toArray();
        $datasets = [];

        foreach ($metrics as $metric) {
            $values = $data->pluck($metric)->toArray();
            $datasets[] = [
                'label' => ucfirst($metric),
                'data' => $values,
                'backgroundColor' => $this->getChartColor($metric, 0.8)
            ];
        }

        return [
            'type' => 'bar',
            'labels' => $labels,
            'datasets' => $datasets
        ];
    }

    /**
     * Generate pie chart
     */
    private function generatePieChart($data, $groupBy, $metrics)
    {
        $labels = $data->pluck($groupBy)->toArray();
        $values = $data->pluck($metrics[0])->toArray();
        $colors = $this->generateChartColors(count($labels));

        return [
            'type' => 'pie',
            'labels' => $labels,
            'datasets' => [[
                'data' => $values,
                'backgroundColor' => $colors
            ]]
        ];
    }

    /**
     * Get chart color
     */
    private function getChartColor($metric, $alpha = 1)
    {
        $colors = [
            'count' => 'rgb(59, 130, 246)',
            'sum' => 'rgb(16, 185, 129)',
            'average' => 'rgb(245, 158, 11)',
            'min' => 'rgb(239, 68, 68)',
            'max' => 'rgb(139, 92, 246)'
        ];

        $color = $colors[$metric] ?? 'rgb(107, 114, 128)';

        if ($alpha < 1) {
            $color = str_replace('rgb(', 'rgba(', $color);
            $color = str_replace(')', ", {$alpha})", $color);
        }

        return $color;
    }

    /**
     * Generate chart colors
     */
    private function generateChartColors($count)
    {
        $colors = [
            'rgb(59, 130, 246)',
            'rgb(16, 185, 129)',
            'rgb(245, 158, 11)',
            'rgb(239, 68, 68)',
            'rgb(139, 92, 246)',
            'rgb(236, 72, 153)',
            'rgb(14, 165, 233)',
            'rgb(34, 197, 94)'
        ];

        $result = [];
        for ($i = 0; $i < $count; $i++) {
            $result[] = $colors[$i % count($colors)];
        }

        return $result;
    }
}
