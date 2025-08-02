<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Purchase;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Stationery;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PurchasesExport;
use App\Exports\ExpensesExport;
use App\Exports\OrdersExport;
use App\Exports\StationeriesExport;

class ReportController extends Controller
{
    public function index()
    {
        // Optionally, load summary data for dashboard
        $purchases = Purchase::select(DB::raw('DATE_FORMAT(purchase_date, "%Y-%m") as month'), DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('month')->orderBy('month')->get();
        $purchasesSummary = [
            'total' => Purchase::sum('total_amount'),
            'count' => Purchase::count(),
        ];
        $expenses = Expense::select(DB::raw('DATE_FORMAT(date, "%Y-%m") as month'), DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('month')->orderBy('month')->get();
        $expensesSummary = [
            'total' => Expense::sum('amount'),
            'count' => Expense::count(),
        ];
        $orders = Order::select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('SUM(price) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('month')->orderBy('month')->get();
        $ordersSummary = [
            'total' => Order::sum('price'),
            'count' => Order::count(),
        ];
        $stationeries = Stationery::select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('SUM(stock) as total_stock'), DB::raw('COUNT(*) as count'))
            ->groupBy('month')->orderBy('month')->get();
        $stationeriesSummary = [
            'total_stock' => Stationery::sum('stock'),
            'count' => Stationery::count(),
        ];
        return Inertia::render('Reports/Index', [
            'purchases' => $purchases,
            'purchasesSummary' => $purchasesSummary,
            'expenses' => $expenses,
            'expensesSummary' => $expensesSummary,
            'orders' => $orders,
            'ordersSummary' => $ordersSummary,
            'stationeries' => $stationeries,
            'stationeriesSummary' => $stationeriesSummary,
        ]);
    }

    public function purchases(Request $request)
    {
        $query = Purchase::with(['purchasable']);
        if ($request->start_date) {
            $query->whereDate('purchase_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('purchase_date', '<=', $request->end_date);
        }
        $perPage = $request->input('perPage', 20);
        $purchases = $query->orderBy('purchase_date', 'desc')->paginate($perPage)->appends($request->all());
        $summary = [
            'total' => $query->sum('total_amount'),
            'count' => $query->count(),
        ];
        return Inertia::render('Reports/Purchases', [
            'purchases' => $purchases,
            'summary' => $summary,
            'filters' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ],
        ]);
    }

    public function expenses(Request $request)
    {
        $query = Expense::query();
        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        $perPage = $request->input('perPage', 20);
        $expenses = $query->orderBy('date', 'desc')->paginate($perPage)->appends($request->all());
        $summary = [
            'total' => $query->sum('amount'),
            'count' => $query->count(),
        ];
        return Inertia::render('Reports/Expenses', [
            'expenses' => $expenses,
            'summary' => $summary,
            'filters' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ],
        ]);
    }

    public function orders(Request $request)
    {
        $query = Order::with(['client']);
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        $perPage = $request->input('perPage', 20);
        $orders = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->all());
        $summary = [
            'total' => $query->sum('price'),
            'count' => $query->count(),
        ];
        return Inertia::render('Reports/Orders', [
            'orders' => $orders,
            'summary' => $summary,
            'filters' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ],
        ]);
    }

    public function stationeries(Request $request)
    {
        $query = Stationery::with(['unit']);
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        $perPage = $request->input('perPage', 20);
        $stationeries = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->all());
        $summary = [
            'total_stock' => $query->sum('stock'),
            'count' => $query->count(),
        ];
        return Inertia::render('Reports/Stationeries', [
            'stationeries' => $stationeries,
            'summary' => $summary,
            'filters' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ],
        ]);
    }

    // --- EXPORT METHODS ---
    public function exportPurchasesExcel(Request $request)
    {
        $query = Purchase::with(['purchasable']);
        if ($request->start_date) {
            $query->whereDate('purchase_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('purchase_date', '<=', $request->end_date);
        }
        $purchases = $query->orderBy('purchase_date', 'desc')->get();
        return Excel::download(new PurchasesExport($purchases), 'purchases.xlsx');
    }
    public function exportPurchasesPDF(Request $request)
    {
        $query = Purchase::with(['purchasable']);
        if ($request->start_date) {
            $query->whereDate('purchase_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('purchase_date', '<=', $request->end_date);
        }
        $purchases = $query->orderBy('purchase_date', 'desc')->get();
        $pdf = Pdf::loadView('exports.purchases', ['purchases' => $purchases]);
        return $pdf->download('purchases.pdf');
    }
    public function exportExpensesExcel(Request $request)
    {
        $query = Expense::query();
        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        $expenses = $query->orderBy('date', 'desc')->get();
        return Excel::download(new ExpensesExport($expenses), 'expenses.xlsx');
    }
    public function exportExpensesPDF(Request $request)
    {
        $query = Expense::query();
        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        $expenses = $query->orderBy('date', 'desc')->get();
        $pdf = Pdf::loadView('exports.expenses', ['expenses' => $expenses]);
        return $pdf->download('expenses.pdf');
    }
    public function exportOrdersExcel(Request $request)
    {
        $query = Order::with(['client']);
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        $orders = $query->orderBy('created_at', 'desc')->get();
        return Excel::download(new OrdersExport($orders), 'orders.xlsx');
    }
    public function exportOrdersPDF(Request $request)
    {
        $query = Order::with(['client']);
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        $orders = $query->orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('exports.orders', ['orders' => $orders]);
        return $pdf->download('orders.pdf');
    }
    public function exportStationeriesExcel(Request $request)
    {
        $query = Stationery::with(['unit']);
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        $stationeries = $query->orderBy('created_at', 'desc')->get();
        return Excel::download(new StationeriesExport($stationeries), 'stationeries.xlsx');
    }
    public function exportStationeriesPDF(Request $request)
    {
        $query = Stationery::with(['unit']);
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        $stationeries = $query->orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('exports.stationeries', ['stationeries' => $stationeries]);
        return $pdf->download('stationeries.pdf');
    }
}
