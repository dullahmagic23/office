<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Company;
use App\Models\Activity;
use App\Models\Employee;
use App\Models\Message;
use App\Services\SmsGatewayService;
use App\Notifications\InvoiceCreated;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('order')->paginate(15);
        return inertia('Invoices/Index', [
            'invoices' => $invoices
        ]);
    }

    public function create()
    {
        $orders = Order::latest()->with(['client' => function($query) {
            $query->select('id', 'name', 'phone');
        }])->get();
        return inertia('Invoices/Create', [
            'orders' => $orders
        ]);
    }

    public function store(Request $request, SmsGatewayService $smsGateway)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'invoice_number' => 'required|string|unique:invoices,invoice_number',
            'amount' => 'required|numeric|min:0.01',
            'status' => 'required|in:draft,sent,paid,overdue',
            'issued_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issued_date',
            'notes' => 'nullable|string',
        ]);
        $invoice = Invoice::create($validated);
        Activity::log([
            'action' => 'created',
            'description' => 'Created invoice #' . $invoice->id,
            'subject' => $invoice,
            'request' => $request,
        ]);
        // Optionally send SMS notification
        if ($invoice->status === 'sent') {
            $client = $invoice->order->client;
            $managers =  Employee::where('role', 'Manager')->get();
            $managers_phone_numbers = $managers->pluck('phone')->toArray();
            $manager_message = "A new invoice #{$invoice->invoice_number} has been created for client {$client->name}. Amount: {$invoice->amount}, Due date: {$invoice->due_date}.\n";
            $invoice_message = "Your invoice #{$invoice->invoice_number} of amount {$invoice->amount} has been created. Due date: {$invoice->due_date}.\n";
            $invoice_message .= "You can view it in your client portal.\n";
            $invoice_message .= "Thank you for your business!\n";
            $invoice_message .= "ROYAL TECH SERVICES";
            try{
                //Notify the client
                $message = $smsGateway->send([$client->phone], $invoice_message);
                //Notify the managers
                $smsGateway->send($managers_phone_numbers, $manager_message);
                //Issue in app notification to the managers
                foreach ($managers as $manager) {
                    $manager->notify(new InvoiceCreated($invoice));
                }
            } catch(\Exception $e){

            }

            // Log the SMS
            $invoice->order->client->messages()->create([
                'message_id' => $message['id'],
                'message' => $invoice_message,
                'status' => 'sent',
            ]);
        }
        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('order');
        return inertia('Invoices/Show', [
            'invoice' => $invoice
        ]);
    }

    public function edit(Invoice $invoice)
    {
        $orders = Order::all();
        return inertia('Invoices/Edit', [
            'invoice' => $invoice,
            'orders' => $orders
        ]);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'invoice_number' => 'required|string|unique:invoices,invoice_number,' . $invoice->id,
            'amount' => 'required|numeric|min:0.01',
            'status' => 'required|in:draft,sent,paid,overdue',
            'issued_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issued_date',
            'notes' => 'nullable|string',
        ]);
        $invoice->update($validated);
        Activity::log([
            'action' => 'updated',
            'description' => 'Updated invoice #' . $invoice->id,
            'subject' => $invoice,
            'request' => $request,
        ]);
        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoiceId = $invoice->id;
        $invoice->delete();
        Activity::log([
            'action' => 'deleted',
            'description' => 'Deleted invoice #' . $invoiceId,
            'subject' => $invoice,
            'request' => request(),
        ]);
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }

    public function print(Invoice $invoice, Request $request)
    {
        $invoice->load(['order.client', 'order.services' => function($q) {
            $q->withPivot(['employee_id', 'status', 'price']);
        }, 'order.payments']);
        $client = $invoice->order->client;
        $services = $invoice->order->services;
        $payments = $invoice->order->payments;
        $amountPaid = $payments->sum('amount');
        $amountDue = $invoice->amount - $amountPaid;
        $company = Company::first();
        $data = compact('invoice', 'client', 'services', 'payments', 'amountPaid', 'amountDue', 'company');
        if ($request->query('pdf')) {
            $pdf = Pdf::loadView('invoices.print', $data);
            return $pdf->download('invoice_'.$invoice->invoice_number.'.pdf');
        }
        return view('invoices.print', $data);
    }
}
