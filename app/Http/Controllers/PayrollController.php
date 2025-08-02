<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use App\Services\SmsGatewayService;
use Illuminate\Http\Request;
use App\Models\Activity;
use Illuminate\Support\Facades\Log;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with(['employee', 'bonuses'])->paginate(15);
        return inertia('Payrolls/Index', [
            'payrolls' => $payrolls
        ]);
    }

    public function create()
    {
        $employees = Employee::all();
        $bonuses = \App\Models\Bonus::with('employee')->get();
        return inertia('Payrolls/Create', [
            'employees' => $employees,
            'bonuses' => $bonuses
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|string|max:20',
            'salary' => 'required|numeric|min:0',
            'bonus_ids' => 'nullable|array',
            'bonus_ids.*' => 'exists:bonuses,id',
            'deductions' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
        ]);

        $payroll = Payroll::create($validated);

        // Attach bonuses if provided
        if (!empty($validated['bonus_ids'])) {
            $payroll->bonuses()->attach($validated['bonus_ids']);
        }

        // Send SMS to employee if phone is available
        $employee = $payroll->employee;
        $contact = $employee && $employee->contact_info ? json_decode($employee->contact_info, true) : null;
        $phone = $contact['phone'] ?? null;
        if ($phone) {
            try {
                $msg = "Payroll processed: Your payroll for {$payroll->month} has been processed. Paid amount: ".number_format($payroll->paid_amount,2)." TZS.";
                app(SmsGatewayService::class)->send([$phone], $msg);
            } catch (\Exception $e) {
                Log::error('Failed to send payroll SMS', ['error' => $e->getMessage()]);
            }
        }

        Activity::log([
            'action' => 'created',
            'description' => 'Created payroll #' . $payroll->id,
            'subject' => $payroll,
            'request' => $request,
        ]);
        return redirect()->route('payrolls.index')->with('success', 'Payroll created successfully.');
    }

    public function show(Payroll $payroll)
    {
        $payroll->load(['employee', 'bonuses']);
        return inertia('Payrolls/Show', [
            'payroll' => $payroll
        ]);
    }

    public function edit(Payroll $payroll)
    {
        $employees = Employee::all();
        $bonuses = \App\Models\Bonus::with('employee')->get();
        $payroll->load(['employee', 'bonuses']);
        return inertia('Payrolls/Edit', [
            'payroll' => $payroll,
            'employees' => $employees,
            'bonuses' => $bonuses
        ]);
    }

    public function update(Request $request, Payroll $payroll)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|string|max:20',
            'salary' => 'required|numeric|min:0',
            'bonus_ids' => 'nullable|array',
            'bonus_ids.*' => 'exists:bonuses,id',
            'deductions' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
        ]);

        $payroll->update($validated);

        // Sync bonuses
        $bonusIds = $validated['bonus_ids'] ?? [];
        $payroll->bonuses()->sync($bonusIds);

        // Send SMS to employee if phone is available
        $employee = $payroll->employee;
        $contact = $employee && $employee->contact_info ? json_decode($employee->contact_info, true) : null;
        $phone = $contact['phone'] ?? null;
        if ($phone) {
            try {
                $msg = "Payroll updated: Your payroll for {$payroll->month} has been updated. Paid amount: ".number_format($payroll->paid_amount,2)." TZS.";
                app(SmsGatewayService::class)->send([$phone], $msg);
            } catch (\Exception $e) {
                Log::error('Failed to send payroll SMS', ['error' => $e->getMessage()]);
            }
        }

        Activity::log([
            'action' => 'updated',
            'description' => 'Updated payroll #' . $payroll->id,
            'subject' => $payroll,
            'request' => $request,
        ]);
        return redirect()->route('payrolls.index')->with('success', 'Payroll updated successfully.');
    }

    public function destroy(Payroll $payroll)
    {
        $payrollId = $payroll->id;
        $payroll->delete();
        Activity::log([
            'action' => 'deleted',
            'description' => 'Deleted payroll #' . $payrollId,
            'subject' => $payroll,
            'request' => request(),
        ]);
        return redirect()->route('payrolls.index')->with('success', 'Payroll deleted successfully.');
    }

    public function print(Payroll $payroll)
    {
        $payroll->load(['employee', 'bonuses']);
        $company = \App\Models\Company::first();

        return inertia('Payrolls/Print', [
            'payroll' => $payroll,
            'company' => $company
        ]);
    }
}
