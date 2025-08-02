<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RevenueForecastService
{
    /**
     * Predict revenue for the next month
     */
    public function predictNextMonth()
    {
        $historicalData = $this->getHistoricalRevenueData();
        $seasonalFactors = $this->calculateSeasonalFactors();
        $trendFactor = $this->calculateTrendFactor();

        $lastMonthRevenue = $historicalData->last()->revenue ?? 0;
        $predictedRevenue = $lastMonthRevenue * $seasonalFactors['next_month'] * $trendFactor;

        return [
            'predicted_revenue' => $predictedRevenue,
            'confidence_interval' => $this->calculateConfidenceInterval($predictedRevenue),
            'factors' => [
                'seasonal_factor' => $seasonalFactors['next_month'],
                'trend_factor' => $trendFactor,
                'historical_average' => $historicalData->avg('revenue')
            ],
            'historical_data' => $historicalData
        ];
    }

    /**
     * Predict revenue for the next 3 months
     */
    public function predictNextQuarter()
    {
        $predictions = [];
        $currentMonth = Carbon::now();

        for ($i = 1; $i <= 3; $i++) {
            $targetMonth = $currentMonth->copy()->addMonths($i);
            $prediction = $this->predictForMonth($targetMonth);
            $predictions[] = [
                'month' => $targetMonth->format('Y-m'),
                'predicted_revenue' => $prediction['predicted_revenue'],
                'confidence_interval' => $prediction['confidence_interval']
            ];
        }

        return [
            'predictions' => $predictions,
            'total_predicted_revenue' => collect($predictions)->sum('predicted_revenue'),
            'monthly_average' => collect($predictions)->avg('predicted_revenue')
        ];
    }

    /**
     * Predict revenue for a specific month
     */
    public function predictForMonth($targetMonth)
    {
        $historicalData = $this->getHistoricalRevenueData();
        $seasonalFactors = $this->calculateSeasonalFactors();
        $trendFactor = $this->calculateTrendFactor();

        $monthNumber = $targetMonth->month;
        $seasonalFactor = $seasonalFactors[$monthNumber] ?? 1.0;

        $lastMonthRevenue = $historicalData->last()->revenue ?? 0;
        $monthsAhead = Carbon::now()->diffInMonths($targetMonth);
        $trendAdjustedFactor = pow($trendFactor, $monthsAhead);

        $predictedRevenue = $lastMonthRevenue * $seasonalFactor * $trendAdjustedFactor;

        return [
            'predicted_revenue' => $predictedRevenue,
            'confidence_interval' => $this->calculateConfidenceInterval($predictedRevenue),
            'factors' => [
                'seasonal_factor' => $seasonalFactor,
                'trend_factor' => $trendAdjustedFactor,
                'months_ahead' => $monthsAhead
            ]
        ];
    }

    /**
     * Get order volume forecast
     */
    public function predictOrderVolume($months = 3)
    {
        $historicalOrders = $this->getHistoricalOrderData();
        $seasonalFactors = $this->calculateOrderSeasonalFactors();
        $trendFactor = $this->calculateOrderTrendFactor();

        $predictions = [];
        $currentMonth = Carbon::now();

        for ($i = 1; $i <= $months; $i++) {
            $targetMonth = $currentMonth->copy()->addMonths($i);
            $monthNumber = $targetMonth->month;
            $seasonalFactor = $seasonalFactors[$monthNumber] ?? 1.0;

            $lastMonthOrders = $historicalOrders->last()->order_count ?? 0;
            $monthsAhead = Carbon::now()->diffInMonths($targetMonth);
            $trendAdjustedFactor = pow($trendFactor, $monthsAhead);

            $predictedOrders = $lastMonthOrders * $seasonalFactor * $trendAdjustedFactor;

            $predictions[] = [
                'month' => $targetMonth->format('Y-m'),
                'predicted_orders' => round($predictedOrders),
                'seasonal_factor' => $seasonalFactor,
                'trend_factor' => $trendAdjustedFactor
            ];
        }

        return $predictions;
    }

    /**
     * Get revenue growth rate
     */
    public function getRevenueGrowthRate()
    {
        $historicalData = $this->getHistoricalRevenueData();

        if ($historicalData->count() < 2) {
            return 0;
        }

        $currentMonth = $historicalData->last()->revenue;
        $previousMonth = $historicalData->get($historicalData->count() - 2)->revenue;

        if ($previousMonth == 0) {
            return 0;
        }

        return (($currentMonth - $previousMonth) / $previousMonth) * 100;
    }

    /**
     * Get historical revenue data
     */
    private function getHistoricalRevenueData()
    {
        return DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->selectRaw('
                DATE_FORMAT(orders.created_at, "%Y-%m") as month,
                SUM(order_service_employee.price * order_service_employee.quantity) as revenue,
                COUNT(DISTINCT orders.id) as order_count
            ')
            ->where('orders.created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    /**
     * Get historical order data
     */
    private function getHistoricalOrderData()
    {
        return DB::table('orders')
            ->selectRaw('
                DATE_FORMAT(created_at, "%Y-%m") as month,
                COUNT(*) as order_count
            ')
            ->where('orders.created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    /**
     * Calculate seasonal factors for revenue
     */
    private function calculateSeasonalFactors()
    {
        $subQuery = '(
            SELECT
                MONTH(orders.created_at) as month,
                YEAR(orders.created_at) as year,
                SUM(order_service_employee.price * order_service_employee.quantity) as monthly_revenue
            FROM orders
            INNER JOIN order_service_employee ON orders.id = order_service_employee.order_id
            WHERE orders.created_at >= "' . Carbon::now()->subMonths(24)->toDateTimeString() . '"
            GROUP BY year, month
        ) as monthly_totals';

        $monthlyData = DB::table(DB::raw($subQuery))
            ->selectRaw('month, AVG(monthly_revenue) as avg_revenue')
            ->groupBy('month')
            ->get()
            ->keyBy('month');

        $overallAverage = $monthlyData->avg('avg_revenue');

        $seasonalFactors = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthData = $monthlyData->get($month);
            $seasonalFactors[$month] = $monthData && $overallAverage > 0
                ? $monthData->avg_revenue / $overallAverage
                : 1.0;
        }

        // Add next month factor
        $nextMonth = Carbon::now()->addMonth()->month;
        $seasonalFactors['next_month'] = $seasonalFactors[$nextMonth] ?? 1.0;

        return $seasonalFactors;
    }

    /**
     * Calculate seasonal factors for orders
     */
    private function calculateOrderSeasonalFactors()
    {
        $monthlyData = DB::table('orders')
            ->selectRaw('
                month,
                AVG(monthly_orders) as avg_orders
            ')
            ->fromSub(
                DB::table('orders')
                    ->selectRaw('
                        MONTH(created_at) as month,
                        YEAR(created_at) as year,
                        COUNT(*) as monthly_orders
                    ')
                    ->where('orders.created_at', '>=', Carbon::now()->subMonths(24))
                    ->groupBy('year', 'month'),
                'monthly_totals'
            )
            ->groupBy('month')
            ->get()
            ->keyBy('month');

        $overallAverage = $monthlyData->avg('avg_orders');

        $seasonalFactors = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthData = $monthlyData->get($month);
            $seasonalFactors[$month] = $monthData && $overallAverage > 0
                ? $monthData->avg_orders / $overallAverage
                : 1.0;
        }

        return $seasonalFactors;
    }

    /**
     * Calculate trend factor for revenue
     */
    private function calculateTrendFactor()
    {
        $historicalData = $this->getHistoricalRevenueData();

        if ($historicalData->count() < 3) {
            return 1.0;
        }

        $recentMonths = $historicalData->take(-3);
        $olderMonths = $historicalData->take(-6)->take(3);

        $recentAverage = $recentMonths->avg('revenue');
        $olderAverage = $olderMonths->avg('revenue');

        if ($olderAverage == 0) {
            return 1.0;
        }

        $growthRate = ($recentAverage - $olderAverage) / $olderAverage;
        return 1 + ($growthRate / 12); // Monthly growth factor
    }

    /**
     * Calculate trend factor for orders
     */
    private function calculateOrderTrendFactor()
    {
        $historicalData = $this->getHistoricalOrderData();

        if ($historicalData->count() < 3) {
            return 1.0;
        }

        $recentMonths = $historicalData->take(-3);
        $olderMonths = $historicalData->take(-6)->take(3);

        $recentAverage = $recentMonths->avg('order_count');
        $olderAverage = $olderMonths->avg('order_count');

        if ($olderAverage == 0) {
            return 1.0;
        }

        $growthRate = ($recentAverage - $olderAverage) / $olderAverage;
        return 1 + ($growthRate / 12); // Monthly growth factor
    }

    /**
     * Calculate confidence interval
     */
    private function calculateConfidenceInterval($predictedValue)
    {
        $historicalData = $this->getHistoricalRevenueData();

        if ($historicalData->count() < 3) {
            return [
                'lower' => $predictedValue * 0.8,
                'upper' => $predictedValue * 1.2
            ];
        }

        $revenues = $historicalData->pluck('revenue');
        $stdDev = $this->calculateStandardDeviation($revenues);
        $margin = $stdDev * 1.96; // 95% confidence interval

        return [
            'lower' => max(0, $predictedValue - $margin),
            'upper' => $predictedValue + $margin
        ];
    }

    /**
     * Calculate standard deviation
     */
    private function calculateStandardDeviation($values)
    {
        $mean = $values->avg();
        $variance = $values->map(function ($value) use ($mean) {
            return pow($value - $mean, 2);
        })->avg();

        return sqrt($variance);
    }
}
