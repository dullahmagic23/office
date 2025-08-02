<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use App\Models\Activity;
use Illuminate\Support\Facades\Log;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Expense::query();
        if ($request->search) {
            $query->where('type', 'like', '%'.$request->search.'%');
        }
        $perPage = $request->input('perPage', 10);
        $expenses = $query->paginate($perPage)->appends($request->all());
        return inertia('Expenses/Index', [
            'expenses' => $expenses,
            'filters' => [
                'search' => $request->search,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $purchases = \App\Models\Purchase::orderBy('purchase_date', 'desc')->get(['id', 'purchase_number', 'purchase_date']);
        return inertia('Expenses/Create', [
            'purchases' => $purchases
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'purchase_id' => 'nullable|exists:purchases,id',
            'description' => 'nullable|string',
        ]);
        try {
            $expense = Expense::create($validated);

            // Send SMS to managers/approvers if expense type is 'purchase' or status is 'pending'
            if (($expense->type === 'purchase') || (isset($expense->status) && $expense->status === 'pending')) {
                try {
                    $managers = \App\Models\User::role(['manager', 'approver'])->whereNotNull('phone')->pluck('phone')->unique()->toArray();
                    if (!empty($managers)) {
                        $msg = "Approval required: New expense #{$expense->id} (" . number_format($expense->amount,2) . " TZS) is pending approval.";
                        app(\App\Services\SmsGatewayService::class)->send($managers, $msg);
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to send expense approval SMS', ['error' => $e->getMessage()]);
                }
            }

            Activity::log([
                'action' => 'created',
                'description' => 'Created expense #' . $expense->id,
                'subject' => $expense,
                'request' => $request,
            ]);
            return redirect()->route('expenses.index')->with('success', 'Expense created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to create expense.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(\App\Models\Expense $expense)
    {
        $expense->load('order');
        return inertia('Expenses/Show', [
            'expense' => $expense
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\Expense $expense)
    {
        $purchases = \App\Models\Purchase::orderBy('purchase_date', 'desc')->get(['id', 'purchase_number', 'purchase_date']);
        return inertia('Expenses/Edit', [
            'expense' => $expense,
            'purchases' => $purchases
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Expense $expense)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'purchase_id' => 'nullable|exists:purchases,id',
            'description' => 'nullable|string',
        ]);
        try {
            $expense->update($validated);
            Activity::log([
                'action' => 'updated',
                'description' => 'Updated expense #' . $expense->id,
                'subject' => $expense,
                'request' => $request,
            ]);
            return redirect()->route('expenses.index')->with('success', 'Expense updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update expense.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Expense $expense)
    {
        $expenseId = $expense->id;
        try {
            $expense->delete();
            Activity::log([
                'action' => 'deleted',
                'description' => 'Deleted expense #' . $expenseId,
                'subject' => $expense,
                'request' => request(),
            ]);
            return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete expense.');
        }
    }
}
