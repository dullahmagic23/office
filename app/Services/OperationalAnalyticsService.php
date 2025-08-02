<?php

namespace App\Services;

use App\Models\Stationery;
use App\Models\Order;
use App\Models\Employee;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OperationalAnalyticsService
{
    /**
     * Get comprehensive inventory insights
     */
    public function getInventoryInsights()
    {
        return (object) [
            'low_stock_alerts' => $this->getLowStockItems(),
            'overstock_items' => $this->getOverstockItems(),
            'optimal_reorder_points' => $this->getOptimalReorderPoints(),
            'inventory_turnover' => $this->getInventoryTurnover(),
            'inventory_value' => $this->getInventoryValue(),
            'stockout_risk' => $this->getStockoutRisk()
        ];
    }

    /**
     * Get workflow efficiency metrics
     */
    public function getWorkflowEfficiency($period = 'month')
    {
        return (object) [
            'bottlenecks' => $this->identifyBottlenecks($period),
            'process_optimization' => $this->getProcessOptimizationOpportunities($period),
            'resource_utilization' => $this->getResourceUtilization($period),
            'cycle_times' => $this->getCycleTimes($period),
            'throughput_analysis' => $this->getThroughputAnalysis($period)
        ];
    }

    /**
     * Get low stock items
     */
    public function getLowStockItems()
    {
        return Stationery::with('unit')
            ->where('stock', '<=', DB::raw('low_stock_alert'))
            ->get()
            ->map(function ($item) {
                $item->stockout_risk = $this->calculateStockoutRisk($item);
                $item->days_until_stockout = $this->calculateDaysUntilStockout($item);
                return (object) $item;
            })
            ->sortBy('days_until_stockout');
    }

    /**
     * Get overstock items
     */
    public function getOverstockItems()
    {
        return Stationery::with('unit')
            ->where('stock', '>', DB::raw('low_stock_alert * 3'))
            ->get()
            ->map(function ($item) {
                $item->overstock_value = $item->stock * ($item->price ?? 0);
                $item->turnover_rate = $this->calculateTurnoverRate($item);
                return (object) $item;
            })
            ->sortByDesc('overstock_value');
    }

    /**
     * Get optimal reorder points
     */
    public function getOptimalReorderPoints()
    {
        return Stationery::with('unit')->get()->map(function ($item) {
            $dailyUsage = $this->calculateDailyUsage($item);
            $leadTime = $this->getLeadTime($item);
            $safetyStock = $this->calculateSafetyStock($item);

            $reorderPoint = ($dailyUsage * $leadTime) + $safetyStock;

            return (object) [
                'item' => $item,
                'daily_usage' => $dailyUsage,
                'lead_time' => $leadTime,
                'safety_stock' => $safetyStock,
                'optimal_reorder_point' => $reorderPoint,
                'current_stock' => $item->stock,
                'needs_reorder' => $item->stock <= $reorderPoint
            ];
        })->filter(function ($item) {
            return $item->needs_reorder;
        })->sortBy('optimal_reorder_point');
    }

    /**
     * Get inventory turnover
     */
    public function getInventoryTurnover()
    {
        $items = Stationery::with('unit')->get();

        return $items->map(function ($item) {
            $turnoverRate = $this->calculateTurnoverRate($item);
            $avgInventory = $item->stock;
            $costOfGoodsSold = $this->calculateCostOfGoodsSold($item);

            return (object) [
                'item' => $item,
                'turnover_rate' => $turnoverRate,
                'avg_inventory' => $avgInventory,
                'cost_of_goods_sold' => $costOfGoodsSold,
                'turnover_period' => $turnoverRate > 0 ? 365 / $turnoverRate : 0,
                'performance' => $this->getTurnoverPerformance($turnoverRate)
            ];
        })->sortByDesc('turnover_rate');
    }

    /**
     * Get inventory value
     */
    public function getInventoryValue()
    {
        $items = Stationery::with('unit')->get();

        $totalValue = $items->sum(function ($item) {
            return $item->stock * ($item->price ?? 0);
        });

        $valueByCategory = $items->groupBy('unit_id')->map(function ($group) {
            return (object) [
                'unit' => $group->first()->unit,
                'total_value' => $group->sum(function ($item) {
                    return $item->stock * ($item->price ?? 0);
                }),
                'item_count' => $group->count(),
                'avg_value_per_item' => $group->avg(function ($item) {
                    return $item->stock * ($item->price ?? 0);
                })
            ];
        });

        return (object) [
            'total_value' => $totalValue,
            'value_by_category' => $valueByCategory,
            'top_value_items' => $items->sortByDesc(function ($item) {
                return $item->stock * ($item->price ?? 0);
            })->take(10)
        ];
    }

    /**
     * Get stockout risk
     */
    public function getStockoutRisk()
    {
        return Stationery::with('unit')->get()->map(function ($item) {
            $risk = $this->calculateStockoutRisk($item);
            $daysUntilStockout = $this->calculateDaysUntilStockout($item);

            return (object) [
                'item' => $item,
                'stockout_risk' => $risk,
                'days_until_stockout' => $daysUntilStockout,
                'risk_level' => $this->getRiskLevel($risk, $daysUntilStockout),
                'recommended_action' => $this->getRecommendedAction($risk, $daysUntilStockout)
            ];
        })->filter(function ($item) {
            return $item->stockout_risk > 0.3; // High risk items
        })->sortByDesc('stockout_risk');
    }

    /**
     * Identify workflow bottlenecks
     */
    public function identifyBottlenecks($period = 'month')
    {
        $startDate = $this->getStartDate($period);

        // Analyze order processing times by service
        $serviceBottlenecks = DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->join('services', 'order_service_employee.service_id', '=', 'services.id')
            ->where('orders.created_at', '>=', $startDate)
            ->selectRaw('
                services.name as service_name,
                AVG(DATEDIFF(orders.updated_at, orders.created_at)) as avg_processing_time,
                COUNT(*) as order_count,
                SUM(CASE WHEN orders.status = "complete" THEN 1 ELSE 0 END) as completed_count
            ')
            ->groupBy('services.id', 'services.name')
            ->get()
            ->map(function ($service) {
                $completionRate = $service->order_count > 0 ? ($service->completed_count / $service->order_count) * 100 : 0;
                $bottleneckScore = $this->calculateBottleneckScore($service->avg_processing_time, $completionRate);

                return (object) [
                    'service_name' => $service->service_name,
                    'avg_processing_time' => $service->avg_processing_time,
                    'completion_rate' => $completionRate,
                    'bottleneck_score' => $bottleneckScore,
                    'severity' => $this->getBottleneckSeverity($bottleneckScore)
                ];
            })
            ->sortByDesc('bottleneck_score');

        // Analyze employee workload bottlenecks
        $employeeBottlenecks = $this->getEmployeeBottlenecks($startDate);

        return (object) [
            'service_bottlenecks' => $serviceBottlenecks,
            'employee_bottlenecks' => $employeeBottlenecks,
            'overall_bottleneck_score' => $serviceBottlenecks->avg('bottleneck_score')
        ];
    }

    /**
     * Get process optimization opportunities
     */
    public function getProcessOptimizationOpportunities($period = 'month')
    {
        $startDate = $this->getStartDate($period);

        $opportunities = [];

        // Analyze order flow efficiency
        $orderFlow = $this->analyzeOrderFlow($startDate);
        if ($orderFlow->efficiency < 0.8) {
            $opportunities[] = (object) [
                'type' => 'order_flow',
                'description' => 'Order processing efficiency can be improved',
                'current_efficiency' => $orderFlow->efficiency,
                'potential_improvement' => 0.8 - $orderFlow->efficiency,
                'recommendations' => $this->getOrderFlowRecommendations($orderFlow)
            ];
        }

        // Analyze resource allocation
        $resourceAllocation = $this->analyzeResourceAllocation($startDate);
        if ($resourceAllocation->utilization_variance > 0.3) {
            $opportunities[] = (object) [
                'type' => 'resource_allocation',
                'description' => 'Resource allocation can be optimized',
                'utilization_variance' => $resourceAllocation->utilization_variance,
                'recommendations' => $this->getResourceAllocationRecommendations($resourceAllocation)
            ];
        }

        return $opportunities;
    }

    /**
     * Get resource utilization
     */
    public function getResourceUtilization($period = 'month')
    {
        $startDate = $this->getStartDate($period);

        $employees = Employee::with(['orders' => function ($q) use ($startDate) {
            $q->where('orders.created_at', '>=', $startDate);
        }])->get();

        $totalOrders = $employees->sum(function ($employee) {
            return $employee->orders->count();
        });

        return $employees->map(function ($employee) use ($totalOrders) {
            $orderCount = $employee->orders->count();
            $utilization = $totalOrders > 0 ? ($orderCount / $totalOrders) * 100 : 0;

            return (object) [
                'employee' => $employee,
                'order_count' => $orderCount,
                'utilization_percentage' => $utilization,
                'utilization_status' => $this->getUtilizationStatus($utilization),
                'capacity_available' => $this->calculateAvailableCapacity($employee, $orderCount)
            ];
        })->sortByDesc('utilization_percentage');
    }

    /**
     * Get cycle times
     */
    public function getCycleTimes($period = 'month')
    {
        $startDate = $this->getStartDate($period);

        return (object) DB::table('orders')
            ->where('orders.created_at', '>=', $startDate)
            ->where('status', 'complete')
            ->selectRaw('
                AVG(DATEDIFF(updated_at, created_at)) as avg_cycle_time,
                MIN(DATEDIFF(updated_at, created_at)) as min_cycle_time,
                MAX(DATEDIFF(updated_at, created_at)) as max_cycle_time,
                COUNT(*) as completed_orders
            ')
            ->first();
    }

    /**
     * Get throughput analysis
     */
    public function getThroughputAnalysis($period = 'month')
    {
        $startDate = $this->getStartDate($period);

        $monthlyThroughput = DB::table('orders')
            ->where('orders.created_at', '>=', $startDate)
            ->selectRaw('
                DATE_FORMAT(created_at, "%Y-%m") as month,
                COUNT(*) as orders_processed,
                SUM(price) as revenue_generated
            ')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $avgThroughput = $monthlyThroughput->avg('orders_processed');
        $throughputTrend = $this->calculateTrend($monthlyThroughput->pluck('orders_processed'));

        return (object) [
            'monthly_throughput' => $monthlyThroughput,
            'avg_throughput' => $avgThroughput,
            'throughput_trend' => $throughputTrend,
            'capacity_utilization' => $this->calculateCapacityUtilization($avgThroughput)
        ];
    }

    // Helper methods

    private function calculateStockoutRisk($item)
    {
        $dailyUsage = $this->calculateDailyUsage($item);
        $daysUntilStockout = $this->calculateDaysUntilStockout($item);

        if ($daysUntilStockout <= 7) return 0.9;
        if ($daysUntilStockout <= 14) return 0.7;
        if ($daysUntilStockout <= 30) return 0.5;
        return 0.1;
    }

    private function calculateDaysUntilStockout($item)
    {
        $dailyUsage = $this->calculateDailyUsage($item);
        return $dailyUsage > 0 ? $item->stock / $dailyUsage : 999;
    }

    private function calculateDailyUsage($item)
    {
        // Calculate average daily usage based on historical data
        $usage = DB::table('material_order')
            ->where('stationery_id', $item->id)
            ->where('material_order.created_at', '>=', Carbon::now()->subMonths(3))
            ->sum('quantity');

        return $usage / 90; // Average daily usage over 3 months
    }

    private function calculateTurnoverRate($item)
    {
        $costOfGoodsSold = $this->calculateCostOfGoodsSold($item);
        $avgInventory = $item->stock * ($item->price ?? 0);

        return $avgInventory > 0 ? $costOfGoodsSold / $avgInventory : 0;
    }

    private function calculateCostOfGoodsSold($item)
    {
        // Simplified calculation - would need actual cost data
        $usage = DB::table('material_order')
            ->where('stationery_id', $item->id)
            ->where('material_order.created_at', '>=', Carbon::now()->subYear())
            ->sum('quantity');

        return $usage * ($item->price ?? 0);
    }

    private function getLeadTime($item)
    {
        // Default lead time - would be configured per item
        return 7; // 7 days
    }

    private function calculateSafetyStock($item)
    {
        $dailyUsage = $this->calculateDailyUsage($item);
        $usageVariance = $dailyUsage * 0.2; // 20% variance
        $leadTime = $this->getLeadTime($item);

        return $usageVariance * sqrt($leadTime);
    }

    private function getTurnoverPerformance($turnoverRate)
    {
        if ($turnoverRate >= 12) return 'excellent';
        if ($turnoverRate >= 8) return 'good';
        if ($turnoverRate >= 4) return 'fair';
        return 'poor';
    }

    private function getRiskLevel($risk, $daysUntilStockout)
    {
        if ($risk > 0.7 || $daysUntilStockout <= 7) return 'critical';
        if ($risk > 0.5 || $daysUntilStockout <= 14) return 'high';
        if ($risk > 0.3 || $daysUntilStockout <= 30) return 'medium';
        return 'low';
    }

    private function getRecommendedAction($risk, $daysUntilStockout)
    {
        if ($risk > 0.7 || $daysUntilStockout <= 7) return 'Immediate reorder required';
        if ($risk > 0.5 || $daysUntilStockout <= 14) return 'Reorder within 3 days';
        if ($risk > 0.3 || $daysUntilStockout <= 30) return 'Monitor closely';
        return 'Stock levels adequate';
    }

    private function calculateBottleneckScore($processingTime, $completionRate)
    {
        $timeScore = min($processingTime / 7, 1); // Normalize to 7 days
        $completionScore = (100 - $completionRate) / 100;

        return ($timeScore * 0.6) + ($completionScore * 0.4);
    }

    private function getBottleneckSeverity($score)
    {
        if ($score > 0.8) return 'critical';
        if ($score > 0.6) return 'high';
        if ($score > 0.4) return 'medium';
        return 'low';
    }

    private function getEmployeeBottlenecks($startDate)
    {
        return Employee::with(['orders' => function ($q) use ($startDate) {
            $q->where('orders.created_at', '>=', $startDate);
        }])->get()->map(function ($employee) {
            $orders = $employee->orders;
            $avgProcessingTime = $orders->avg(function ($order) {
                return Carbon::parse($order->created_at)->diffInDays($order->updated_at);
            });

            return (object) [
                'employee' => $employee,
                'avg_processing_time' => $avgProcessingTime,
                'order_count' => $orders->count(),
                'bottleneck_score' => $this->calculateBottleneckScore($avgProcessingTime, 100)
            ];
        })->sortByDesc('bottleneck_score');
    }

    private function analyzeOrderFlow($startDate)
    {
        $orders = Order::where('orders.created_at', '>=', $startDate)->get();
        $completedOrders = $orders->where('status', 'complete');

        return (object) [
            'total_orders' => $orders->count(),
            'completed_orders' => $completedOrders->count(),
            'efficiency' => $orders->count() > 0 ? $completedOrders->count() / $orders->count() : 0,
            'avg_processing_time' => $completedOrders->avg(function ($order) {
                return Carbon::parse($order->created_at)->diffInDays($order->updated_at);
            })
        ];
    }

    private function analyzeResourceAllocation($startDate)
    {
        $employees = Employee::with(['orders' => function ($q) use ($startDate) {
            $q->where('orders.created_at', '>=', $startDate);
        }])->get();

        $orderCounts = $employees->pluck('orders')->map->count();
        $mean = $orderCounts->avg();
        $variance = $orderCounts->map(function ($count) use ($mean) {
            return pow($count - $mean, 2);
        })->avg();

        return (object) [
            'utilization_variance' => $mean > 0 ? sqrt($variance) / $mean : 0,
            'employee_distribution' => $employees->map(function ($employee) use ($mean) {
                return (object) [
                    'employee' => $employee,
                    'order_count' => $employee->orders->count(),
                    'deviation_from_mean' => $employee->orders->count() - $mean
                ];
            })
        ];
    }

    private function getOrderFlowRecommendations($orderFlow)
    {
        $recommendations = [];

        if ($orderFlow->efficiency < 0.8) {
            $recommendations[] = 'Implement order tracking system';
            $recommendations[] = 'Set up automated status updates';
        }

        if ($orderFlow->avg_processing_time > 5) {
            $recommendations[] = 'Optimize workflow processes';
            $recommendations[] = 'Add parallel processing where possible';
        }

        return $recommendations;
    }

    private function getResourceAllocationRecommendations($resourceAllocation)
    {
        $recommendations = [];

        if ($resourceAllocation->utilization_variance > 0.3) {
            $recommendations[] = 'Redistribute workload more evenly';
            $recommendations[] = 'Cross-train employees on multiple services';
            $recommendations[] = 'Implement load balancing system';
        }

        return $recommendations;
    }

    private function getUtilizationStatus($utilization)
    {
        if ($utilization >= 80) return 'overloaded';
        if ($utilization >= 60) return 'busy';
        if ($utilization >= 40) return 'moderate';
        return 'underutilized';
    }

    private function calculateAvailableCapacity($employee, $currentOrders)
    {
        $maxCapacity = 50; // Assume max 50 orders per month
        return max(0, $maxCapacity - $currentOrders);
    }

    private function calculateTrend($values)
    {
        if ($values->count() < 2) return 'stable';

        $firstHalf = $values->take(ceil($values->count() / 2))->avg();
        $secondHalf = $values->slice(ceil($values->count() / 2))->avg();

        if ($secondHalf > $firstHalf * 1.1) return 'increasing';
        if ($secondHalf < $firstHalf * 0.9) return 'decreasing';
        return 'stable';
    }

    private function calculateCapacityUtilization($avgThroughput)
    {
        $maxCapacity = 100; // Assume max 100 orders per month
        return min(100, ($avgThroughput / $maxCapacity) * 100);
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
}
