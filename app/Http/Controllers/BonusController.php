<?php

namespace App\Http\Controllers;

use App\Models\Bonus;
use Illuminate\Http\Request;
use App\Models\Activity;

class BonusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Bonus::query();
        if ($request->search) {
            $query->where('type', 'like', '%'.$request->search.'%');
        }
        $perPage = $request->input('perPage', 10);
        $bonuses = $query->paginate($perPage)->appends($request->all());
        return inertia('Bonuses/Index', [
            'bonuses' => $bonuses,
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
        $employees = \App\Models\Employee::all();
        $orders = \App\Models\Order::all();
        return inertia('Bonuses/Create', [
            'employees' => $employees,
            'orders' => $orders
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'order_id' => 'nullable|exists:orders,id',
        ]);
        try {
            $bonus = Bonus::create($validated);
            Activity::log([
                'action' => 'created',
                'description' => 'Created bonus #' . $bonus->id,
                'subject' => $bonus,
                'request' => $request,
            ]);
            return redirect()->route('bonuses.index')->with('success', 'Bonus created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to create bonus.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(\App\Models\Bonus $bonus)
    {
        $bonus->load(['employee', 'order']);
        return inertia('Bonuses/Show', [
            'bonus' => $bonus
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\Bonus $bonus)
    {
        $employees = \App\Models\Employee::all();
        $orders = \App\Models\Order::all();
        return inertia('Bonuses/Edit', [
            'bonus' => $bonus,
            'employees' => $employees,
            'orders' => $orders
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Bonus $bonus)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'order_id' => 'nullable|exists:orders,id',
        ]);
        try {
            $bonus->update($validated);
            Activity::log([
                'action' => 'updated',
                'description' => 'Updated bonus #' . $bonus->id,
                'subject' => $bonus,
                'request' => $request,
            ]);
            return redirect()->route('bonuses.index')->with('success', 'Bonus updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update bonus.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Bonus $bonus)
    {
        try {
            $bonusId = $bonus->id;
            $bonus->delete();
            Activity::log([
                'action' => 'deleted',
                'description' => 'Deleted bonus #' . $bonusId,
                'subject' => $bonus,
                'request' => request(),
            ]);
            return redirect()->route('bonuses.index')->with('success', 'Bonus deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete bonus.');
        }
    }
}
