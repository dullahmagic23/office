<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Order;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport;
use App\Models\Stationery;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Models\Activity;
use App\Services\SmsGatewayService;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Order::latest()->with(['client', 'services' => function ($q) {
            $q->withPivot(['employee_id', 'status', 'price', 'quantity']);
        }]);
        if ($request->search) {
            $query->whereHas('client', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->statuses && is_array($request->statuses)) {
            $query->whereIn('status', $request->statuses);
        }
        if ($request->startDate) {
            $query->whereDate('created_at', '>=', $request->startDate);
        }
        if ($request->endDate) {
            $query->whereDate('created_at', '<=', $request->endDate);
        }
        // Filter by services (pivot)
        if ($request->services && is_array($request->services)) {
            $query->whereHas('services', function ($q) use ($request) {
                $q->whereIn('services.id', $request->services);
            });
        }
        // Filter by employees (pivot)
        if ($request->employees && is_array($request->employees)) {
            $query->whereHas('services', function ($q) use ($request) {
                $q->whereIn('order_service_employee.employee_id', $request->employees);
            });
        }
        if ($request->minPrice !== null && $request->minPrice !== '') {
            $query->whereHas('services', function ($q) use ($request) {
                $q->where('order_service_employee.price', '>=', $request->minPrice);
            });
        }
        if ($request->maxPrice !== null && $request->maxPrice !== '') {
            $query->whereHas('services', function ($q) use ($request) {
                $q->where('order_service_employee.price', '<=', $request->maxPrice);
            });
        }
        $sort = $request->input('sort');
        $direction = $request->input('direction', 'asc');
        if ($sort === 'id') {
            $query->orderBy('id', $direction);
        } elseif ($sort === 'client') {
            $query->join('clients', 'orders.client_id', '=', 'clients.id')
                ->orderBy('clients.name', $direction)
                ->select('orders.*');
        } elseif ($sort === 'service') {
            $query->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
                ->join('services', 'order_service_employee.service_id', '=', 'services.id')
                ->orderBy('services.name', $direction)
                ->select('orders.*');
        } elseif ($sort === 'status') {
            $query->orderBy('status', $direction);
        } elseif ($sort === 'employee') {
            $query->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
                ->leftJoin('employees', 'order_service_employee.employee_id', '=', 'employees.id')
                ->orderBy('employees.name', $direction)
                ->select('orders.*');
        }
        $perPage = $request->input('perPage', 10);
        $orders = $query->distinct()->paginate($perPage)->appends($request->all());
        $services = Service::all();
        $employees = Employee::all();
        return inertia('Orders/Index', [
            'orders' => $orders,
            'services' => $services,
            'employees' => $employees,
            'filters' => [
                'search' => $request->search,
                'statuses' => $request->statuses,
                'startDate' => $request->startDate,
                'endDate' => $request->endDate,
                'services' => $request->services,
                'employees' => $request->employees,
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
        $clients = Client::all();
        $services = Service::all();
        $employees = Employee::all();
        $stationeries = Stationery::all();
        return inertia('Orders/Create', [
            'clients' => $clients,
            'services' => $services,
            'employees' => $employees,
            'stationeries' => $stationeries
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, SmsGatewayService $sms)
    {
        $data = $this->getArr($request);

        // Create order
        $order = Order::create([
            'client_id' => $data['client_id'],
            'deadline' => $data['deadline'],
            'priority' => $data['priority'],
            'notes' => $data['notes'],
            'files' => $data['files'] ?? null,
        ]);

        // Attach services to order
        foreach ($data['services'] as $serviceData) {
            $order->services()->attach($serviceData['service_id'], [
                'employee_id' => $serviceData['employee_id'],
                'status' => $serviceData['status'],
                'price' => $serviceData['price'],
                'quantity' => $serviceData['quantity'],
            ]);
        }

        // Attach stationeries and update stock
        if (!empty($data['materials'])) {
            foreach ($data['materials'] as $material) {
                $order->stationeries()->attach($material['stationery_id'], [
                    'quantity' => $material['quantity'],
                ]);
                $stationery = Stationery::find($material['stationery_id']);
                if ($stationery && $stationery->stock >= $material['quantity']) {
                    $stationery->decrement('stock', $material['quantity']);
                }
            }
        }

        Activity::log([
            'action' => 'created',
            'description' => 'Created order #' . $order->id,
            'subject' => $order,
            'request' => $request,
        ]);

        // Notifications (in-app)
        try {
            if ($order->client) {
                $order->client->notify(new \App\Notifications\OrderCreatedNotification($order));
            }
            $employeeIds = $order->services->pluck('pivot.employee_id')->filter()->unique();
            foreach ($employeeIds as $empId) {
                $employee = Employee::find($empId);
                if ($employee) {
                    $employee->notify(new \App\Notifications\OrderCreatedNotification($order));
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to send order created notification: ' . $e->getMessage());
        }

        // SMS Notifications
        $order->load(['client', 'services' => function ($q) {
            $q->withPivot(['employee_id', 'status']);
        }]);
        $clientPhone = $order->client->phone ?? null;
        $employeePhones = $order->services->pluck('pivot.employee_id')->filter()->unique()->map(function ($id) {
            $emp = Employee::find($id);
            return $emp ? $emp->phone : null;
        })->filter()->unique()->values()->all();

        $orderMsg = "ODA YAKO NA. #{$order->id} Imeandikishwa, Tutakujulisha itakapokua imekamilika.\n Asante kwa kuchagua kua Mteja wetu.\nROYAL PRINTING & TECHNOLOGY SERVICES";
        try {
            if ($clientPhone) {
                $message = $sms->send([$clientPhone], $orderMsg);
                $order->client->messages()->create([
                    'message_id' => $message['id'] ?? null,
                    'message' => $orderMsg,
                    'status' => 'sent',
                ]);
            }
            if (!empty($employeePhones)) {
                $empMsg = "You have been assigned to a new order #{$order->id}.";
                $message = $sms->send($employeePhones, $empMsg);
                foreach ($order->services as $service) {
                    $employee = Employee::find($service->pivot->employee_id);
                    if ($employee) {
                        $employee->messages()->create([
                            'message_id' => $message['id'] ?? null,
                            'message' => $empMsg,
                            'status' => 'sent',
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            // Optionally log SMS errors
        }

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['client', 'services' => function ($q) {
            $q->withPivot(['employee_id', 'status', 'price', 'quantity']);
        }, 'payments', 'stationeries']);
        $employees = Employee::all();
        return inertia('Orders/Show', [
            'order' => $order,
            'payments' => $order->payments->load('paymentMethod'),
            'employees' => $employees,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        $clients = Client::all();
        $services = Service::all();
        $employees = Employee::all();
        $stationeries = Stationery::all();
        $order->files = $order->files ? json_decode($order->files) : [];
        $order->load(['services', 'stationeries']);
        return inertia('Orders/Edit', [
            'order' => $order,
            'clients' => $clients,
            'services' => $services,
            'employees' => $employees,
            'stationeries' => $stationeries
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order, SmsGatewayService $sms)
    {
        $data = $this->getArr($request);
        // --- RESTORE PREVIOUS STOCK ---
        foreach ($order->stationeries as $stationery) {
            $qty = $stationery->pivot->quantity;
            $stationery->stock += $qty;
            $stationery->save();
        }
        $order->update([
            'client_id' => $data['client_id'],
            'deadline' => $data['deadline'],
            'priority' => $data['priority'],
            'notes' => $data['notes'],
            'files' => $data['files'] ?? null,
        ]);
        $order->services()->detach();
        foreach ($data['services'] as $serviceData) {
            $order->services()->attach($serviceData['service_id'], [
                'employee_id' => $serviceData['employee_id'],
                'status' => $serviceData['status'],
                'price' => $serviceData['price'],
                'quantity' => $serviceData['quantity'],
            ]);
        }
        $order->stationeries()->detach();
        if (!empty($data['materials'])) {
            foreach ($data['materials'] as $material) {
                $order->stationeries()->attach($material['stationery_id'], [
                    'quantity' => $material['quantity'],
                ]);
            }
            // Deduct new stationery stock
            foreach ($data['materials'] as $material) {
                $stationery = Stationery::find($material['stationery_id']);
                if ($stationery && $stationery->stock >= $material['quantity']) {
                    $stationery->stock -= $material['quantity'];
                    $stationery->save();
                }
            }
        }
        Activity::log([
            'action' => 'updated',
            'description' => 'Updated order #' . $order->id,
            'subject' => $order,
            'request' => $request,
        ]);
        // SMS Notification: Order Status Change
        $order->load(['client', 'services' => function ($q) {
            $q->withPivot(['employee_id', 'status']);
        }]);
        $clientPhone = $order->client->phone;
        $employeePhones = $order->services->pluck('pivot.employee_id')->filter()->unique()->map(function ($id) {
            $emp = Employee::find($id);
            return $emp ? $emp->contact_info : null;
        })->filter()->unique()->values()->all();
        $statuses = $order->services->pluck('pivot.status')->unique()->implode(', ');
        $orderMsg = "Hali ya Oda yako Na. #{$order->id} kwa sasa ni: {$statuses}.";
        try {
            if ($clientPhone) {
                $sms->send([$clientPhone], $orderMsg);
            }
            if (!empty($employeePhones)) {
                $sms->send($employeePhones, "Order #{$order->id} status has changed. Current status: {$statuses}.");
            }
        } catch (\Exception $e) {
        }
        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        // --- RESTORE STOCK ON DELETE ---
        foreach ($order->stationeries as $stationery) {
            $qty = $stationery->pivot->quantity;
            $stationery->stock += $qty;
            $stationery->save();
        }
        try {
            $orderId = $order->id;
            $order->delete();
            Activity::log([
                'action' => 'deleted',
                'description' => 'Deleted order #' . $orderId,
                'subject' => $order,
                'request' => request(),
            ]);
            return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete order.');
        }
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            Order::whereIn('id', $ids)->delete();
        }
        return redirect()->route('orders.index')->with('success', 'Selected orders deleted successfully.');
    }

    public function bulkUpdateStatus(Request $request, SmsGatewayService $sms)
    {
        $ids = $request->input('ids', []);
        $status = $request->input('status');
        if (empty($ids) || $status === null || $status === '') {
            return redirect()->route('orders.index')->with('error', 'Please select at least one order and select a status.');
        }
        // Update all services for selected orders
        DB::table('order_service_employee')
            ->whereIn('order_id', $ids)
            ->update(['status' => $status]);
        // SMS Notification: Bulk Status Change
        $orders = Order::with(['client', 'services' => function ($q) {
            $q->withPivot(['employee_id', 'status']);
        }])->whereIn('id', $ids)->get();
        foreach ($orders as $order) {
            $clientPhone = $order->client->phone;
            $employeePhones = $order->services->pluck('pivot.employee_id')->filter()->unique()->map(function ($id) {
                $emp = Employee::find($id);
                return $emp ? $emp->contact_info : null;
            })->filter()->unique()->values()->all();
            $orderMsg = "Your order #{$order->id} status has changed. Current status: {$status}.";
            if ($clientPhone) {
                $sms->send([$clientPhone], $orderMsg);
            }
            if (!empty($employeePhones)) {
                $sms->send($employeePhones, "Order #{$order->id} status has changed. Current status: {$status}.");
            }
        }
        return redirect()->route('orders.index')->with('success', 'Status updated for selected orders.');
    }

    public function bulkAssignEmployee(Request $request)
    {
        $ids = $request->input('ids', []);
        $employeeId = $request->input('employee_id');
        if (empty($ids) || $employeeId === null || $employeeId === '') {
            return redirect()->route('orders.index')->with('error', 'Please select at least one order and select an employee.');
        }
        // Assign employee to all services for selected orders
        DB::table('order_service_employee')
            ->whereIn('order_id', $ids)
            ->update(['employee_id' => $employeeId]);
        return redirect()->route('orders.index')->with('success', 'Employee assigned to selected orders.');
    }

    public function exportExcel(Request $request)
    {
        $query = Order::query()->with(['client', 'services' => function ($q) {
            $q->withPivot(['employee_id', 'status', 'price']);
        }]);
        if ($request->search) {
            $query->whereHas('client', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $orders = $query->get();
        return Excel::download(new OrdersExport($orders), 'orders.xlsx');
    }

    public function exportPDF(Request $request)
    {
        $query = Order::query()->with(['client', 'services' => function ($q) {
            $q->withPivot(['employee_id', 'status', 'price']);
        }]);
        if ($request->search) {
            $query->whereHas('client', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $orders = $query->get();
        $pdf = Pdf::loadView('exports.orders', ['orders' => $orders]);
        return $pdf->download('orders.pdf');
    }

    /**
     * @param Request $request
     * @return array
     */
    private function getArr(Request $request): array
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'services' => 'required|array',
            'services.*.service_id' => 'required|exists:services,id',
            'services.*.employee_id' => 'nullable|exists:employees,id',
            'services.*.status' => 'required|in:queued,in_progress,complete',
            'services.*.price' => 'required|numeric',
            'services.*.quantity' => 'required|integer|min:1',
            'materials' => 'nullable|array',
            'materials.*.stationery_id' => 'required|exists:stationeries,id',
            'materials.*.quantity' => 'required|integer|min:1',
            'deadline' => 'nullable|date',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'notes' => 'nullable|string',
            'files' => 'nullable|array',
        ]);
        $data = $validated;
        if (isset($validated['files'])) {
            $data['files'] = json_encode($validated['files']);
        }
        return $data;
    }
}
