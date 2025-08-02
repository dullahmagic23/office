<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use Inertia\Inertia;
use App\Models\Activity;
use App\Services\SmsGatewayService;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::all();
        return Inertia::render('PaymentMethods/Index', [
            'paymentMethods' => $methods
        ]);
    }

    public function show(PaymentMethod $paymentMethod)
    {
        return Inertia::render('PaymentMethods/Show', [
            'paymentMethod' => $paymentMethod
        ]);
    }

    public function store(Request $request, SmsGatewayService $sms)
    {
        $validated = $request->validate([
            'name' => 'required|unique:payment_methods,name',
            'description' => 'nullable|string',
        ]);
        $method = PaymentMethod::create($validated);
        Activity::log([
            'action' => 'created',
            'description' => 'Created payment method ' . $method->name,
            'subject' => $method,
            'request' => $request,
        ]);
        return redirect()->route('payment-methods.index')->with('success', 'Payment method created successfully.');
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $validated = $request->validate([
            'name' => 'required|unique:payment_methods,name,' . $paymentMethod->id,
            'description' => 'nullable|string',
        ]);
        $paymentMethod->update($validated);
        Activity::log([
            'action' => 'updated',
            'description' => 'Updated payment method ' . $paymentMethod->name,
            'subject' => $paymentMethod,
            'request' => $request,
        ]);
        return redirect()->route('payment-methods.index')->with('success', 'Payment method updated successfully.');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        $methodName = $paymentMethod->name;
        $paymentMethod->delete();
        Activity::log([
            'action' => 'deleted',
            'description' => 'Deleted payment method ' . $methodName,
            'subject' => $paymentMethod,
            'request' => request(),
        ]);
        return redirect()->route('payment-methods.index')->with('success', 'Payment method deleted successfully.');
    }
}
