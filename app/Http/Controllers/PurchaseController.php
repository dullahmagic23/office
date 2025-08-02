<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Validation\Rule;
use App\Models\Vendor;
use App\Models\Supplier;
use Illuminate\Support\Facades\Log;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchases = Purchase::with(['items', 'purchasable'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Purchases/Index', [
            'purchases' => $purchases
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vendors = Vendor::orderBy('name')->get(['id', 'name']);
        $suppliers = Supplier::orderBy('name')->get(['id', 'name']);
        return Inertia::render('Purchases/Create', [
            'vendors' => $vendors,
            'suppliers' => $suppliers,
            'types' => ['vendor' => 'Vendor', 'supplier' => 'Supplier'],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'purchasable_type' => ['required', Rule::in(['vendor', 'supplier'])],
            'purchasable_id' => ['required', function($attribute, $value, $fail) use ($request) {
                if ($request->purchasable_type === 'vendor' && !Vendor::where('id', $value)->exists()) {
                    $fail('Selected vendor does not exist.');
                }
                if ($request->purchasable_type === 'supplier' && !Supplier::where('id', $value)->exists()) {
                    $fail('Selected supplier does not exist.');
                }
            }],
            'purchase_date' => 'required|date',
            'status' => ['required', Rule::in(['pending', 'completed', 'cancelled'])],
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $purchase = Purchase::create([
            'purchasable_type' => $request->purchasable_type === 'vendor' ? Vendor::class : Supplier::class,
            'purchasable_id' => $request->purchasable_id,
            'purchase_date' => $request->purchase_date,
            'status' => $request->status,
            'notes' => $request->notes,
            'total_amount' => 0, // Will be calculated from items
            'purchase_number' => Purchase::generatePurchaseNumber(),
        ]);

        // Create purchase items
        foreach ($request->items as $item) {
            $purchase->items()->create([
                'item_name' => $item['item_name'],
                'description' => $item['description'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        // Update total amount
        $purchase->updateTotalAmount();

        // Send SMS to managers/approvers if status is pending
        if ($purchase->status === 'pending') {
            try {
                $managers = \App\Models\User::role(['manager', 'approver'])->whereNotNull('phone')->pluck('phone')->unique()->toArray();
                if (!empty($managers)) {
                    $msg = "Approval required: New purchase #{$purchase->purchase_number} (" . number_format($purchase->total_amount,2) . " TZS) is pending approval.";
                    app(\App\Services\SmsGatewayService::class)->send($managers, $msg);
                }
            } catch (\Exception $e) {
                Log::error('Failed to send purchase approval SMS', ['error' => $e->getMessage()]);
            }
        }

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        $purchase->load('items', 'expense');

        return Inertia::render('Purchases/Show', [
            'purchase' => $purchase
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        $purchase->load('items');
        $vendors = Vendor::orderBy('name')->get(['id', 'name']);
        $suppliers = Supplier::orderBy('name')->get(['id', 'name']);
        $type = null;
        if ($purchase->purchasable_type === Vendor::class) {
            $type = 'vendor';
        } elseif ($purchase->purchasable_type === Supplier::class) {
            $type = 'supplier';
        }
        return Inertia::render('Purchases/Edit', [
            'purchase' => $purchase,
            'vendors' => $vendors,
            'suppliers' => $suppliers,
            'types' => ['vendor' => 'Vendor', 'supplier' => 'Supplier'],
            'selectedType' => $type,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        $request->validate([
            'purchasable_type' => ['required', Rule::in(['vendor', 'supplier'])],
            'purchasable_id' => ['required', function($attribute, $value, $fail) use ($request) {
                if ($request->purchasable_type === 'vendor' && !Vendor::where('id', $value)->exists()) {
                    $fail('Selected vendor does not exist.');
                }
                if ($request->purchasable_type === 'supplier' && !Supplier::where('id', $value)->exists()) {
                    $fail('Selected supplier does not exist.');
                }
            }],
            'purchase_date' => 'required|date',
            'status' => ['required', Rule::in(['pending', 'completed', 'cancelled'])],
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $purchase->update([
            'purchasable_type' => $request->purchasable_type === 'vendor' ? Vendor::class : Supplier::class,
            'purchasable_id' => $request->purchasable_id,
            'purchase_date' => $request->purchase_date,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        // Delete existing items and create new ones
        $purchase->items()->delete();

        foreach ($request->items as $item) {
            $purchase->items()->create([
                'item_name' => $item['item_name'],
                'description' => $item['description'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        // Update total amount
        $purchase->updateTotalAmount();

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        $purchase->delete();

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase deleted successfully.');
    }
}
