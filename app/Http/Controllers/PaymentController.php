<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\Activity;
use App\Services\SmsGatewayService;
use App\Models\User;
use App\Models\Employee;
use App\Notifications\PaymentReceived;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order', 'paymentMethod'])->paginate(15);
        return inertia('Payments/Index', [
            'payments' => $payments
        ]);
    }

    public function create()
    {
        $orders = Order::where('payment_status', '!=', 'paid')->with('client')->get();
        $paymentMethods = PaymentMethod::all();
        return inertia('Payments/Create', [
            'orders' => $orders,
            'paymentMethods' => $paymentMethods
        ]);
    }

    public function store(Request $request, SmsGatewayService $sms)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'notes' => 'nullable|string',
        ]);

        // Get the order and check if it can accept payments
        $order = Order::with('client')->findOrFail($validated['order_id']);

        if (!$order->canAcceptPayment()) {
            return back()->withInput()->with('error', 'This order is already fully paid and cannot accept additional payments.');
        }

        // Check if the payment amount would exceed the remaining amount
        $remainingAmount = $order->remaining_amount;
        if ($validated['amount'] > $remainingAmount) {
            return back()->withInput()->with('error', "Payment amount cannot exceed the remaining amount of " . number_format($remainingAmount, 2) . " TZS.");
        }

        $payment = Payment::create($validated);


        // Update the order's payment status
        $order->updatePaymentStatus();

        // Send in-app notifications
        try {
            // Notify client by SMS
            $message = null;
            $clientPhone = $order->client && $order->client->phone ? $order->client->phone : null;
            $orderMsg = "Malipo yamepokolewa, kiasi cha TSh. " . number_format($payment->amount, 2) . " Oda Na. #{$order->id} kikamilifu. \n Asante kwa kuchagua kua mteja wetu. \n ROYAL TECHNOLOGY & PRINTING SERVICES";
            if ($clientPhone) {
                $message = $sms->send([$clientPhone], $orderMsg);
                $order->client->messages()->create([
                    'message_id' => $message['id'] ?? null,
                    'message' => $orderMsg,
                    'status' => 'sent',
                ]);
            }

            // Notify all managers by SMS
            $managers = Employee::where('role', 'Manager')->get();
            $managerPhones = $managers->pluck('phone')->unique()->toArray();
            if (!empty($managerPhones)) {
                $managerMsg = "[**MANAGER ALERT**]\nPayment received: Payment of " . number_format($payment->amount, 2) . " TZS for Order #{$order->id} has been accepted.";
                $message = $sms->send($managerPhones, $managerMsg);
                foreach ($managers as $manager) {
                    $manager->messages()->create([
                        'message_id' => $message['id'] ?? null,
                        'message' => $managerMsg,
                        'status' => 'sent',
                    ]);
                }
            }
            // Notify client (in-app notification)
            if ($order->client) {
                $order->client->notify(new PaymentReceived($payment));
            }
            // Notify all managers (in-app notification)
            $managerEmployees = Employee::where('role', 'Manager')->get();
            foreach ($managerEmployees as $manager) {
                $manager->notify(new PaymentReceived($payment));
            }
        } catch (\Exception $e) {
            // Optionally log error
        }


        Activity::log([
            'action' => 'created',
            'description' => 'Created payment #' . $payment->id,
            'subject' => $payment,
            'request' => $request,
        ]);
        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['order', 'paymentMethod']);
        return inertia('Payments/Show', [
            'payment' => $payment
        ]);
    }

    public function edit(Payment $payment)
    {
        $orders = Order::all();
        return inertia('Payments/Edit', [
            'payment' => $payment,
            'orders' => $orders
        ]);
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'notes' => 'nullable|string',
        ]);

        // Get the order and check if it can accept the updated payment amount
        $order = Order::findOrFail($validated['order_id']);

        // Calculate the total payments excluding the current one being updated
        $otherPaymentsTotal = $order->payments()->where('id', '!=', $payment->id)->sum('amount');
        $remainingAmount = $order->total_amount - $otherPaymentsTotal;

        if ($validated['amount'] > $remainingAmount) {
            return back()->withInput()->with('error', "Payment amount cannot exceed the remaining amount of " . number_format($remainingAmount, 2) . " TZS.");
        }

        $payment->update($validated);

        // Update the order's payment status
        $order->updatePaymentStatus();

        Activity::log([
            'action' => 'updated',
            'description' => 'Updated payment #' . $payment->id,
            'subject' => $payment,
            'request' => $request,
        ]);
        return redirect()->route('payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $paymentId = $payment->id;
        $order = $payment->order;

        $payment->delete();

        // Update the order's payment status after payment deletion
        $order->updatePaymentStatus();

        Activity::log([
            'action' => 'deleted',
            'description' => 'Deleted payment #' . $paymentId,
            'subject' => $payment,
            'request' => request(),
        ]);
        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully.');
    }

    private function storeMessage($messageable, $message, $status = 'sent', $messageId)
    {
        return $messageable->messages()->create([
            'message_id' => $messageId,
            'message' => $message,
            'status' => $status,
        ]);
    }
}
