<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\Employee;
use App\Models\Payment;
use App\Models\User;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q', '');
        $clients = [];
        $orders = [];
        $invoices = [];
        $employees = [];
        $payments = [];
        $users = [];
        if ($q) {
            $clients = Client::where('name', 'like', "%$q%")
                ->limit(5)
                ->get(['id', 'name']);
            $orders = Order::where('id', $q)
                ->orWhere('notes', 'like', "%$q%")
                ->limit(5)
                ->get(['id', 'notes']);
            $invoices = Invoice::where('invoice_number', 'like', "%$q%")
                ->limit(5)
                ->get(['id', 'invoice_number']);
            $employees = Employee::where('name', 'like', "%$q%")
                ->orWhere('email', 'like', "%$q%")
                ->limit(5)
                ->get(['id', 'name', 'email']);
            $payments = Payment::where('id', $q)
                ->orWhere('notes', 'like', "%$q%")
                ->limit(5)
                ->get(['id', 'order_id', 'amount', 'notes']);
            $users = User::where('name', 'like', "%$q%")
                ->orWhere('email', 'like', "%$q%")
                ->limit(5)
                ->get(['id', 'name', 'email']);
        }
        return response()->json([
            'clients' => $clients,
            'orders' => $orders,
            'invoices' => $invoices,
            'employees' => $employees,
            'payments' => $payments,
            'users' => $users,
        ]);
    }
}
