<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Service;
use App\Models\Stationery;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Payroll;
use App\Models\Bonus;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\Activity;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        // For now, use counts. Later, can add more stats (totals, recent, etc.)
        $stats = [
            'users' => User::count(),
            'roles' => Role::count(),
            'permissions' => Permission::count(),
            'clients' => Client::count(),
            'employees' => Employee::count(),
            'orders' => Order::count(),
            'services' => Service::count(),
            'stationeries' => Stationery::count(),
            'categories' => Category::count(),
            'expenses' => Expense::count(),
            'payrolls' => Payroll::count(),
            'bonuses' => Bonus::count(),
            'payments' => Payment::count(),
            'invoices' => Invoice::count(),
        ];
        $recentActivities = Activity::with('user')->orderByDesc('created_at')->limit(8)->get();

        // Income (Payments) by day for current month
        $currentMonth = now()->format('Y-m');
        $incomeData = Payment::selectRaw('DATE(payment_date) as full_date, DAY(payment_date) as label, SUM(amount) as value')
            ->whereRaw('DATE_FORMAT(payment_date, "%Y-%m") = ?', [$currentMonth])
            ->groupBy('full_date', 'label')
            ->orderBy('full_date', 'asc')
            ->get(['label', 'value']);
        // Expenses by day for current month
        $expenseData = Expense::selectRaw('DATE(date) as full_date, DAY(date) as label, SUM(amount) as value')
            ->whereRaw('DATE_FORMAT(date, "%Y-%m") = ?', [$currentMonth])
            ->groupBy('full_date', 'label')
            ->orderBy('full_date', 'asc')
            ->get(['label', 'value']);

        return Inertia::render('Dashboard/Admin', [
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'incomeData' => $incomeData,
            'expenseData' => $expenseData,
        ]);
    }
}
