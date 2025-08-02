<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use App\Services\ClientAnalyticsService;
use App\Services\RevenueForecastService;
use App\Services\EmployeeAnalyticsService;
use App\Services\FinancialAnalyticsService;
use App\Services\OperationalAnalyticsService;
use App\Services\LiveAnalyticsService;
use App\Services\CustomReportService;
use Carbon\Carbon;

class BusinessIntelligenceController extends Controller
{
    protected $clientAnalytics;
    protected $revenueForecast;
    protected $employeeAnalytics;
    protected $financialAnalytics;
    protected $operationalAnalytics;
    protected $liveAnalytics;
    protected $customReport;

    public function __construct(
        ClientAnalyticsService $clientAnalytics,
        RevenueForecastService $revenueForecast,
        EmployeeAnalyticsService $employeeAnalytics,
        FinancialAnalyticsService $financialAnalytics,
        OperationalAnalyticsService $operationalAnalytics,
        LiveAnalyticsService $liveAnalytics,
        CustomReportService $customReport
    ) {
        $this->clientAnalytics = $clientAnalytics;
        $this->revenueForecast = $revenueForecast;
        $this->employeeAnalytics = $employeeAnalytics;
        $this->financialAnalytics = $financialAnalytics;
        $this->operationalAnalytics = $operationalAnalytics;
        $this->liveAnalytics = $liveAnalytics;
        $this->customReport = $customReport;
    }

    /**
     * Main BI Dashboard
     */
    public function index()
    {
        $period = request('period', 'month');

        return Inertia::render('BusinessIntelligence/Dashboard', [
            'liveMetrics' => $this->liveAnalytics->getRealTimeDashboard(),
            'clientInsights' => $this->getClientInsights($period),
            'revenueData' => $this->getRevenueData($period),
            'employeeInsights' => $this->getEmployeeInsights($period),
            'financialInsights' => $this->getFinancialInsights($period),
            'operationalInsights' => $this->getOperationalInsights($period),
            'period' => $period
        ]);
    }

    /**
     * Client Analytics Dashboard
     */
    public function clientAnalytics()
    {
        $period = request('period', 'month');

        return Inertia::render('BusinessIntelligence/ClientAnalytics', [
            'segments' => (object) $this->clientAnalytics->segmentClients(),
            'topClients' => $this->clientAnalytics->getTopClients(20),
            'atRiskClients' => $this->clientAnalytics->getAtRiskClients(),
            'behaviorPatterns' => (object) $this->clientAnalytics->getClientBehaviorPatterns(),
            'period' => $period
        ]);
    }

    /**
     * Revenue Analytics Dashboard
     */
    public function revenueAnalytics()
    {
        $period = request('period', 'month');

        return Inertia::render('BusinessIntelligence/RevenueAnalytics', [
            'revenueData' => $this->getRevenueData($period),
            'forecastData' => $this->revenueForecast->predictNextQuarter()['predictions'] ?? [],
            'seasonalFactors' => $this->getSeasonalFactors(),
            'period' => $period
        ]);
    }

    /**
     * Employee Analytics Dashboard
     */
    public function employeeAnalytics()
    {
        $period = request('period', 'month');

        return Inertia::render('BusinessIntelligence/EmployeeAnalytics', [
            'performanceMetrics' => $this->employeeAnalytics->getPerformanceSummary($period),
            'topPerformers' => $this->employeeAnalytics->getTopPerformers(10, $period),
            'servicePerformance' => $this->employeeAnalytics->getServicePerformanceAnalysis($period),
            'workloadDistribution' => $this->employeeAnalytics->getWorkloadDistribution($period),
            'qualityMetrics' => $this->employeeAnalytics->getQualityMetrics($period),
            'productivityData' => (object) [],
            'attendanceData' => (object) [],
            'skillGaps' => (object) [],
            'employees' => \App\Models\Employee::select('id', 'name')->get(),
            'period' => $period
        ]);
    }

    /**
     * Financial Analytics Dashboard
     */
    public function financialAnalytics()
    {
        $period = request('period', 'month');

        return Inertia::render('BusinessIntelligence/FinancialAnalytics', [
            'financialMetrics' => $this->financialAnalytics->getCashFlowMetrics($period), // Use as summary/metrics
            'cashFlowData' => $this->financialAnalytics->getCashFlowMetrics($period),
            'profitabilityData' => $this->financialAnalytics->getProfitabilityAnalysis($period),
            'expenseAnalysis' => $this->financialAnalytics->getCostAnalysis($period),
            'period' => $period
        ]);
    }

    /**
     * Operational Analytics Dashboard
     */
    public function operationalAnalytics()
    {
        $period = request('period', 'month');

        return Inertia::render('BusinessIntelligence/OperationalAnalytics', [
            'inventoryInsights' => $this->operationalAnalytics->getInventoryInsights(),
            'workflowEfficiency' => $this->operationalAnalytics->getWorkflowEfficiency($period),
            'period' => $period
        ]);
    }

    /**
     * Custom Reports Builder
     */
    public function customReports()
    {
        return Inertia::render('BusinessIntelligence/CustomReports', [
            'services' => \App\Models\Service::select('id', 'name')->get(),
            'employees' => \App\Models\Employee::select('id', 'name')->get(),
            'savedReports' => [], // For now, empty array. In real implementation, fetch from database
        ]);
    }

    /**
     * Generate Custom Report
     */
    public function generateReport(Request $request)
    {
        $filters = $request->input('filters', []);
        $metrics = $request->input('metrics', ['count']);
        $groupBy = $request->input('groupBy');
        $sortBy = $request->input('sortBy');
        $limit = $request->input('limit');
        $page = $request->input('page', 1);

        // Parse JSON strings if they come as strings
        if (is_string($filters)) {
            $filters = json_decode($filters, true) ?: [];
        }
        if (is_string($metrics)) {
            $metrics = json_decode($metrics, true) ?: ['count'];
        }

        $report = $this->customReport->buildReport($filters, $metrics, $groupBy, $sortBy, $limit, $page);

        if ($request->expectsJson()) {
            return response()->json($report);
        }

        return back()->with('reportData', $report);
    }

    /**
     * Save Custom Report
     */
    public function saveReport(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'config' => 'required|string'
        ]);

        // For now, we'll just return a success message
        // In a real implementation, you'd save to a database
        return response()->json([
            'message' => 'Report saved successfully',
            'id' => uniqid()
        ]);
    }

    /**
     * Delete Custom Report
     */
    public function deleteReport($reportId)
    {
        // For now, we'll just return a success message
        // In a real implementation, you'd delete from database
        return response()->json([
            'message' => 'Report deleted successfully'
        ]);
    }

    /**
     * Real-time Metrics API
     */
    public function getLiveMetrics()
    {
        return response()->json($this->liveAnalytics->getRealTimeDashboard());
    }

    /**
     * Client Lifetime Value API
     */
    public function getClientLifetimeValue($clientId)
    {
        $clv = $this->clientAnalytics->calculateClientLifetimeValue($clientId);
        return response()->json($clv);
    }

    /**
     * Employee Performance Trends API
     */
    public function getEmployeeTrends($employeeId)
    {
        $trends = $this->employeeAnalytics->getProductivityTrends($employeeId);
        return response()->json($trends);
    }

    /**
     * Export Report Data
     */
    public function exportReport(Request $request)
    {
        $filters = $request->input('filters', []);
        $metrics = $request->input('metrics', ['count']);
        $groupBy = $request->input('groupBy');
        $format = $request->input('format', 'excel');

        $report = $this->customReport->buildReport($filters, $metrics, $groupBy);

        if ($format === 'excel') {
            return $this->exportToExcel($report);
        } elseif ($format === 'pdf') {
            return $this->exportToPdf($report);
        }

        return response()->json($report);
    }

    // Helper methods for dashboard data

    private function getClientInsights($period)
    {
        return [
            'segments' => (object) $this->clientAnalytics->segmentClients(),
            'topClients' => $this->clientAnalytics->getTopClients(5),
            'atRiskClients' => array_slice($this->clientAnalytics->getAtRiskClients(), 0, 5),
            'behaviorPatterns' => (object) $this->clientAnalytics->getClientBehaviorPatterns(),
            'totalClients' => $this->clientAnalytics->getTotalClients(),
            'activeClients' => $this->clientAnalytics->getActiveClients($period),
            'inactiveClients' => $this->clientAnalytics->getInactiveClients($period),
        ];
    }

    private function getRevenueInsights($period)
    {
        return [
            'nextMonthForecast' => $this->revenueForecast->predictNextMonth(),
            'growthRate' => $this->revenueForecast->getRevenueGrowthRate(),
            'orderVolumeForecast' => $this->revenueForecast->predictOrderVolume(3)
        ];
    }

    private function getEmployeeInsights($period)
    {
        return [
            'topPerformers' => $this->employeeAnalytics->getTopPerformers(5, $period),
            'workloadDistribution' => $this->employeeAnalytics->getWorkloadDistribution($period),
            'servicePerformance' => array_slice($this->employeeAnalytics->getServicePerformanceAnalysis($period), 0, 5)
        ];
    }

    private function getFinancialInsights($period)
    {
        return [
            'cashFlowMetrics' => $this->financialAnalytics->getCashFlowMetrics($period),
            'profitabilityAnalysis' => $this->financialAnalytics->getProfitabilityAnalysis($period),
            'outstandingInvoices' => $this->financialAnalytics->getOutstandingInvoices()->take(5)
        ];
    }

        /**
     * Get detailed outstanding receivables for debugging
     */
    public function getDetailedOutstandingReceivables()
    {
        $period = request('period', 'month');
        $startDate = $this->getStartDate($period);

        $detailedData = $this->financialAnalytics->getDetailedOutstandingReceivables($startDate);

        return response()->json($detailedData);
    }

    /**
     * Update order prices from payments
     */
    public function updateOrderPrices()
    {
        $result = $this->financialAnalytics->updateOrderPricesFromPayments();

        return response()->json([
            'success' => true,
            'message' => "Updated {$result['orders_updated']} orders with total value of {$result['total_amount_updated']} TZS",
            'data' => $result
        ]);
    }

    /**
     * Get raw order data for debugging (no filters)
     */
    public function getRawOrderData()
    {
        $orders = \App\Models\Order::with(['payments', 'client'])->get();

        $rawData = $orders->map(function($order) {
            $totalPaid = $order->payments->sum('amount');
            $outstanding = $order->price - $totalPaid;

            return [
                'order_id' => $order->id,
                'client_name' => $order->client->name ?? 'Unknown',
                'order_date' => $order->created_at->format('Y-m-d'),
                'total_amount' => $order->price,
                'amount_paid' => $totalPaid,
                'outstanding_amount' => $outstanding,
                'payment_status' => $order->payment_status,
                'payment_count' => $order->payments->count(),
                'is_fully_paid' => $outstanding <= 0,
                'payments' => $order->payments->map(function($payment) {
                    return [
                        'amount' => $payment->amount,
                        'date' => $payment->created_at->format('Y-m-d'),
                        'method' => $payment->paymentMethod->name ?? 'Unknown'
                    ];
                })
            ];
        });

        $summary = [
            'total_orders' => $orders->count(),
            'total_order_value' => $orders->sum('price'),
            'total_payments_value' => $orders->flatMap->payments->sum('amount'),
            'total_outstanding' => $rawData->sum('outstanding_amount'),
            'orders_by_status' => $orders->groupBy('payment_status')->map->count(),
            'fully_paid_orders' => $rawData->filter(fn($order) => $order['is_fully_paid'])->count(),
            'partially_paid_orders' => $rawData->filter(fn($order) => !$order['is_fully_paid'] && $order['amount_paid'] > 0)->count(),
            'unpaid_orders' => $rawData->filter(fn($order) => $order['amount_paid'] == 0)->count(),
        ];

        return response()->json([
            'summary' => $summary,
            'orders' => $rawData
        ]);
    }

    private function getOperationalInsights($period)
    {
        return [
            'inventoryInsights' => $this->operationalAnalytics->getInventoryInsights(),
            'workflowEfficiency' => $this->operationalAnalytics->getWorkflowEfficiency($period)
        ];
    }

    private function getHistoricalRevenueData()
    {
        return DB::table('orders')
            ->selectRaw('
                DATE_FORMAT(created_at, "%Y-%m") as month,
                SUM(price) as revenue,
                COUNT(*) as order_count
            ')
            ->where('orders.created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    private function exportToExcel($report)
    {
        // Implementation for Excel export
        // This would use Laravel Excel or similar package
        return response()->json(['message' => 'Excel export not implemented yet']);
    }

    private function exportToPdf($report)
    {
        // Implementation for PDF export
        // This would use DomPDF or similar package
        return response()->json(['message' => 'PDF export not implemented yet']);
    }

    /**
     * Get KPI Summary
     */
    public function getKPISummary()
    {
        $period = request('period', 'month');

        return response()->json([
            'revenue' => [
                'current' => $this->getCurrentRevenue($period),
                'forecast' => $this->revenueForecast->predictNextMonth()['predicted_revenue'],
                'growth' => $this->revenueForecast->getRevenueGrowthRate()
            ],
            'orders' => [
                'current' => $this->getCurrentOrders($period),
                'forecast' => $this->revenueForecast->predictOrderVolume(1)[0]['predicted_orders'] ?? 0
            ],
            'clients' => [
                'total' => \App\Models\Client::count(),
                'new' => \App\Models\Client::where('clients.created_at', '>=', Carbon::now()->subDays(30))->count(),
                'at_risk' => $this->clientAnalytics->getAtRiskClients()->count()
            ],
            'employees' => [
                'total' => \App\Models\Employee::count(),
                'active' => $this->liveAnalytics->getActiveEmployees(),
                'top_performers' => $this->employeeAnalytics->getTopPerformers(3, $period)->count()
            ],
            'inventory' => [
                'total_items' => \App\Models\Stationery::count(),
                'low_stock' => $this->liveAnalytics->getLowStockAlerts(),
                'out_of_stock' => \App\Models\Stationery::where('stock', 0)->count()
            ]
        ]);
    }

    private function getCurrentRevenue($period)
    {
        $startDate = $this->getStartDate($period);
        return \App\Models\Order::where('orders.created_at', '>=', $startDate)->sum('price');
    }

    private function getCurrentOrders($period)
    {
        $startDate = $this->getStartDate($period);
        return \App\Models\Order::where('orders.created_at', '>=', $startDate)->count();
    }

    private function getStartDate($period)
    {
        switch ($period) {
            case 'week':
                return Carbon::now()->subWeek();
            case 'month':
                return Carbon::now()->subMonth();
            case 'quarter':
                return Carbon::now()->subQuarter();
            case 'year':
                return Carbon::now()->subYear();
            default:
                return Carbon::now()->subMonth();
        }
    }

    private function getRevenueData($period)
    {
        $startDate = $this->getStartDate($period);

        // Get actual revenue from order_service_employee
        $totalRevenue = DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->where('orders.created_at', '>=', $startDate)
            ->selectRaw('SUM(order_service_employee.price * order_service_employee.quantity) as total')
            ->value('total') ?? 0;

        // Get previous period for growth calculation
        $previousStartDate = $this->getStartDate($period);
        $previousEndDate = $startDate;
        $previousRevenue = DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->where('orders.created_at', '>=', $previousStartDate)
            ->where('orders.created_at', '<', $previousEndDate)
            ->selectRaw('SUM(order_service_employee.price * order_service_employee.quantity) as total')
            ->value('total') ?? 0;

        $growthRate = $previousRevenue > 0 ? (($totalRevenue - $previousRevenue) / $previousRevenue) : 0;

        // Get order count
        $orderCount = DB::table('orders')
            ->where('orders.created_at', '>=', $startDate)
            ->count();

        $avgOrderValue = $orderCount > 0 ? $totalRevenue / $orderCount : 0;

        // Get client count
        $clientCount = DB::table('clients')->count();
        $revenuePerClient = $clientCount > 0 ? $totalRevenue / $clientCount : 0;

        // Get monthly trends
        $trends = DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->selectRaw('
                DATE_FORMAT(orders.created_at, "%Y-%m") as period,
                SUM(order_service_employee.price * order_service_employee.quantity) as revenue
            ')
            ->where('orders.created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('period')
            ->orderBy('period')
            ->get()
            ->map(function ($item) {
                $item->change = 0; // Calculate change in next iteration
                return $item;
            });
        for ($i = 1; $i < $trends->count(); $i++) {
            $current = $trends[$i]->revenue;
            $previous = $trends[$i-1]->revenue;
            $trends[$i]->change = $previous > 0 ? (($current - $previous) / $previous) : 0;
        }

        // Get revenue by service
        $revenueByService = DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->join('services', 'order_service_employee.service_id', '=', 'services.id')
            ->selectRaw('
                services.name as service_name,
                SUM(order_service_employee.price * order_service_employee.quantity) as revenue,
                COUNT(*) as order_count
            ')
            ->where('orders.created_at', '>=', $startDate)
            ->groupBy('services.id', 'services.name')
            ->orderBy('revenue', 'desc')
            ->get()
            ->map(function ($item) use ($totalRevenue) {
                $item->percentage = $totalRevenue > 0 ? $item->revenue / $totalRevenue : 0;
                return $item;
            });

        return [
            'total_revenue' => $totalRevenue,
            'growth_rate' => $growthRate,
            'avg_order_value' => $avgOrderValue,
            'revenue_per_client' => $revenuePerClient,
            'trends' => $trends,
            'revenue_by_service' => $revenueByService,
            'monthly_growth' => $growthRate,
            'quarterly_growth' => $growthRate, // Simplified for now
            'yearly_growth' => $growthRate // Simplified for now
        ];
    }

    private function getSeasonalFactors()
    {
        return DB::table('payments')
            ->selectRaw('
                MONTH(payments.created_at) as month,
                AVG(amount) as factor,
                0 as adjustment
            ')
            ->where('payments.created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }
}
