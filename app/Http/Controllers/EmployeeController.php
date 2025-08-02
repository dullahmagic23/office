<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EmployeesExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Activity;
use App\Models\User;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Employee::query();
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        if ($request->role) {
            $query->where('role', $request->role);
        }
        $perPage = $request->input('perPage', 10);
        $employees = $query->paginate($perPage)->appends($request->all());
        return inertia('Employees/Index', [
            'employees' => $employees,
            'filters' => [
                'search' => $request->search,
                'role' => $request->role,
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Employees/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255|unique:employees,email',
        ]);
        $employee = Employee::create($validated);
        Activity::log([
            'action' => 'created',
            'description' => 'Created employee ' . $employee->name,
            'subject' => $employee,
            'request' => $request,
        ]);
        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        return inertia('Employees/Show', [
            'employee' => $employee
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        return inertia('Employees/Edit', [
            'employee' => $employee,
            'users' => User::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255|unique:employees,email,' . $employee->id,
            'user_id' => 'nullable|exists:users,id',
        ]);
        try {
            $employee->update([
                'name' => $validated['name'],
                'role' => $validated['role'],
                'department' => $validated['department'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
            ]);
            // Assign user account if user_id is provided
            if (array_key_exists('user_id', $validated)) {
                if ($validated['user_id']) {
                    $user = \App\Models\User::find($validated['user_id']);
                    if ($user) {
                        $user->userable()->associate($employee);
                        $user->save();
                    }
                } else {
                    // Remove user association if set to null
                    if ($employee->user) {
                        $employee->user->userable()->dissociate();
                        $employee->user->save();
                    }
                }
            }
            Activity::log([
                'action' => 'updated',
                'description' => 'Updated employee ' . $employee->name,
                'subject' => $employee,
                'request' => $request,
            ]);
            return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update employee.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employeeName = $employee->name;
        try {
            $employee->delete();
            Activity::log([
                'action' => 'deleted',
                'description' => 'Deleted employee ' . $employeeName,
                'subject' => $employee,
                'request' => request(),
            ]);
            return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete employee.');
        }
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            Employee::whereIn('id', $ids)->delete();
        }
        return redirect()->route('employees.index')->with('success', 'Selected employees deleted successfully.');
    }

    public function exportExcel(Request $request)
    {
        $query = Employee::query();
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        if ($request->role) {
            $query->where('role', $request->role);
        }
        $employees = $query->get();
        return Excel::download(new EmployeesExport($employees), 'employees.xlsx');
    }

    public function exportPDF(Request $request)
    {
        $query = Employee::query();
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        if ($request->role) {
            $query->where('role', $request->role);
        }
        $employees = $query->get();
        $pdf = Pdf::loadView('exports.employees', ['employees' => $employees]);
        return $pdf->download('employees.pdf');
    }
}
