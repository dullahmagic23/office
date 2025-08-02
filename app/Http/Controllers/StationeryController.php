<?php

namespace App\Http\Controllers;

use App\Models\Stationery;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StationeriesExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Unit;
use App\Models\Activity;
use Illuminate\Support\Facades\Log;

class StationeryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Stationery::with('unit');
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        if ($request->minStock !== null && $request->minStock !== '') {
            $query->where('stock', '>=', $request->minStock);
        }
        if ($request->maxStock !== null && $request->maxStock !== '') {
            $query->where('stock', '<=', $request->maxStock);
        }
        if ($request->minPrice !== null && $request->minPrice !== '') {
            $query->where('price', '>=', $request->minPrice);
        }
        if ($request->maxPrice !== null && $request->maxPrice !== '') {
            $query->where('price', '<=', $request->maxPrice);
        }
        $sort = $request->input('sort');
        $direction = $request->input('direction', 'asc');
        if ($sort === 'name') {
            $query->orderBy('name', $direction);
        } elseif ($sort === 'stock') {
            $query->orderBy('stock', $direction);
        } elseif ($sort === 'price') {
            $query->orderBy('price', $direction);
        }
        $perPage = $request->input('perPage', 10);
        $stationeries = $query->paginate($perPage)->appends($request->all());
        return inertia('Stationeries/Index', [
            'stationeries' => $stationeries,
            'filters' => [
                'search' => $request->search,
                'minStock' => $request->minStock,
                'maxStock' => $request->maxStock,
                'minPrice' => $request->minPrice,
                'maxPrice' => $request->maxPrice,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $units = Unit::all();
        return inertia('Stationeries/Create', [
            'units' => $units
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'unit_id' => 'required|exists:units,id',
            'price' => 'required|numeric|min:0',
        ]);
        $stationery = Stationery::create($validated);
        Activity::log([
            'action' => 'created',
            'description' => 'Created stationery ' . $stationery->name,
            'subject' => $stationery,
            'request' => $request,
        ]);
        return redirect()->route('stationeries.index')->with('success', 'Stationery created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Stationery $stationery)
    {
        $stationery->load('unit');
        return inertia('Stationeries/Show', [
            'stationery' => $stationery
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stationery $stationery)
    {
        $units = Unit::all();
        return inertia('Stationeries/Edit', [
            'stationery' => $stationery,
            'units' => $units
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stationery $stationery)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'unit_id' => 'required|exists:units,id',
            'price' => 'required|numeric|min:0',
        ]);
        try {
            $stationery->update($validated);

            // Send SMS to managers/approvers if stock is below low_stock_alert
            if (isset($stationery->low_stock_alert) && $stationery->stock < $stationery->low_stock_alert) {
                try {
                    $managers = \App\Models\User::role(['manager', 'approver'])->whereNotNull('phone')->pluck('phone')->unique()->toArray();
                    if (!empty($managers)) {
                        $msg = "Low stock alert: Stationery '{$stationery->name}' is below threshold ({$stationery->stock} left).";
                        app(\App\Services\SmsGatewayService::class)->send($managers, $msg);
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to send low stock SMS', ['error' => $e->getMessage()]);
                }
            }

            Activity::log([
                'action' => 'updated',
                'description' => 'Updated stationery ' . $stationery->name,
                'subject' => $stationery,
                'request' => $request,
            ]);
            return redirect()->route('stationeries.index')->with('success', 'Stationery updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update item.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stationery $stationery)
    {
        $stationeryName = $stationery->name;
        try {
            $stationery->delete();
            Activity::log([
                'action' => 'deleted',
                'description' => 'Deleted stationery ' . $stationeryName,
                'subject' => $stationery,
                'request' => request(),
            ]);
            return redirect()->route('stationeries.index')->with('success', 'Stationery deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete item.');
        }
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            Stationery::whereIn('id', $ids)->delete();
        }
        return redirect()->route('stationeries.index')->with('success', 'Selected items deleted successfully.');
    }

    public function exportExcel(Request $request)
    {
        $query = Stationery::query();
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        $stationeries = $query->get();
        return Excel::download(new StationeriesExport($stationeries), 'stationeries.xlsx');
    }

    public function exportPDF(Request $request)
    {
        $query = Stationery::query();
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        $stationeries = $query->get();
        $pdf = Pdf::loadView('exports.stationeries', ['stationeries' => $stationeries]);
        return $pdf->download('stationeries.pdf');
    }

    public function bulkUpdatePrice(Request $request)
    {
        $ids = $request->input('ids', []);
        $price = $request->input('price');
        if (empty($ids) || $price === null || $price === '') {
            return redirect()->route('stationeries.index')->with('error', 'Please select at least one item and enter a price.');
        }
        Stationery::whereIn('id', $ids)->update(['price' => $price]);
        return redirect()->route('stationeries.index')->with('success', 'Price updated for selected items.');
    }

    public function bulkUpdateStock(Request $request)
    {
        $ids = $request->input('ids', []);
        $stock = $request->input('stock');
        if (empty($ids) || $stock === null || $stock === '') {
            return redirect()->route('stationeries.index')->with('error', 'Please select at least one item and enter a stock value.');
        }
        Stationery::whereIn('id', $ids)->update(['stock' => $stock]);
        return redirect()->route('stationeries.index')->with('success', 'Stock updated for selected items.');
    }
}
