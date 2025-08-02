<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use App\Models\Order;
use App\Models\Payroll;

class CalendarController extends Controller
{
    public function index()
    {
        // Fetch order deadlines
        $orderEvents = Order::whereNotNull('deadline')->get()->map(function($order) {
            return [
                'id' => 'order-' . $order->id,
                'title' => 'Order #' . $order->id . ' Deadline',
                'start' => $order->deadline ? date('Y-m-d', strtotime($order->deadline)) : null,
                'color' => '#2563eb',
                'url' => route('orders.show', $order->id),
            ];
        });

        // Fetch payrolls (using the first day of the month as the event date)
        $payrollEvents = Payroll::all()->map(function($payroll) {
            $date = $payroll->month;
            // Try to parse YYYY-MM or YYYY-MM-DD
            $parsed = preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : ($date . '-01');
            return [
                'id' => 'payroll-' . $payroll->id,
                'title' => 'Payroll: ' . ($payroll->employee->name ?? 'Employee'),
                'start' => $parsed,
                'color' => '#16a34a',
                'url' => route('payrolls.show', $payroll->id),
            ];
        });

        // Placeholder: Static meetings
        $meetingEvents = [
            [
                'id' => 'meeting-1',
                'title' => 'Team Meeting',
                'start' => now()->addDays(5)->toDateString(),
                'color' => '#f59e42',
            ],
        ];

        // Placeholder: Static reminders (e.g., overdue payment)
        $reminderEvents = [
            [
                'id' => 'reminder-1',
                'title' => 'Reminder: Invoice',
                'start' => now()->addDays(7)->toDateString(),
                'color' => '#e11d48',
            ],
        ];

        $events = $orderEvents->merge($payrollEvents)->merge($meetingEvents)->merge($reminderEvents)->values();

        // Render the Inertia Calendar page with events as a prop
        return Inertia::render('Calendar/Index', [
            'events' => $events,
        ]);
    }

    public function events(Request $request)
    {
        // Fetch order deadlines
        $orderEvents = Order::whereNotNull('deadline')->get()->map(function($order) {
            return [
                'id' => 'order-' . $order->id,
                'title' => 'Order #' . $order->id . ' Deadline',
                'start' => $order->deadline ? date('Y-m-d', strtotime($order->deadline)) : null,
                'color' => '#2563eb',
                'url' => route('orders.show', $order->id),
            ];
        });

        // Fetch payrolls (using the first day of the month as the event date)
        $payrollEvents = Payroll::all()->map(function($payroll) {
            $date = $payroll->month;
            // Try to parse YYYY-MM or YYYY-MM-DD
            $parsed = preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : ($date . '-01');
            return [
                'id' => 'payroll-' . $payroll->id,
                'title' => 'Payroll: ' . ($payroll->employee->name ?? 'Employee'),
                'start' => $parsed,
                'color' => '#16a34a',
                'url' => route('payrolls.show', $payroll->id),
            ];
        });

        // Placeholder: Static meetings
        $meetingEvents = [
            [
                'id' => 'meeting-1',
                'title' => 'Team Meeting',
                'start' => now()->addDays(5)->toDateString(),
                'color' => '#f59e42',
            ],
        ];

        // Placeholder: Static reminders (e.g., overdue payment)
        $reminderEvents = [
            [
                'id' => 'reminder-1',
                'title' => 'Reminder: Invoice',
                'start' => now()->addDays(7)->toDateString(),
                'color' => '#e11d48',
            ],
        ];

        $events = $orderEvents->merge($payrollEvents)->merge($meetingEvents)->merge($reminderEvents)->values();
        return response()->json($events);
    }
}
