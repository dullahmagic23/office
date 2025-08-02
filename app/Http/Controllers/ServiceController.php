<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ServicesExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Activity;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Service::with(['category', 'materials', 'employees']);
        // Search by name
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        // Multi-category filter
        if ($request->categories && is_array($request->categories)) {
            $query->whereIn('category_id', $request->categories);
        } elseif ($request->category) { // legacy single category
            $query->where('category_id', $request->category);
        }
        // Date range filter
        if ($request->startDate) {
            $query->whereDate('created_at', '>=', $request->startDate);
        }
        if ($request->endDate) {
            $query->whereDate('created_at', '<=', $request->endDate);
        }
        // Price range filter
        if ($request->minPrice !== null && $request->minPrice !== '') {
            $query->where('base_price', '>=', $request->minPrice);
        }
        if ($request->maxPrice !== null && $request->maxPrice !== '') {
            $query->where('base_price', '<=', $request->maxPrice);
        }
        // Sorting
        $sort = $request->input('sort');
        $direction = $request->input('direction', 'asc');
        if ($sort === 'name') {
            $query->orderBy('name', $direction);
        } elseif ($sort === 'base_price') {
            $query->orderBy('base_price', $direction);
        } elseif ($sort === 'category') {
            $query->join('categories', 'services.category_id', '=', 'categories.id')
                  ->orderBy('categories.name', $direction)
                  ->select('services.*');
        }
        // Material filter
        if ($request->materials && is_array($request->materials)) {
            $query->whereHas('materials', function($q) use ($request) {
                $q->whereIn('materials.id', $request->materials);
            });
        }
        // Employee filter
        if ($request->employees && is_array($request->employees)) {
            $query->whereHas('employees', function($q) use ($request) {
                $q->whereIn('employees.id', $request->employees);
            });
        }

        $perPage = $request->input('perPage', 10);
        $services = $query->paginate($perPage)->appends($request->all());
        $categories = \App\Models\Category::all();
        $materials = \App\Models\Material::all();
        $employees = \App\Models\Employee::all();
        return inertia('Services/Index', [
            'services' => $services,
            'categories' => $categories,
            'materials' => $materials,
            'employees' => $employees,
            'filters' => [
                'search' => $request->search,
                'categories' => $request->categories,
                'category' => $request->category,
                'startDate' => $request->startDate,
                'endDate' => $request->endDate,
                'minPrice' => $request->minPrice,
                'maxPrice' => $request->maxPrice,
                'materials' => $request->materials,
                'employees' => $request->employees,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = \App\Models\Category::all();
        return inertia('Services/Create', [
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);
        $service = Service::create($validated);
        Activity::log([
            'action' => 'created',
            'description' => 'Created service ' . $service->name,
            'subject' => $service,
            'request' => $request,
        ]);
        return redirect()->route('services.index')->with('success', 'Service created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        $service->load('category');
        return inertia('Services/Show', [
            'service' => $service
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        $categories = \App\Models\Category::all();
        return inertia('Services/Edit', [
            'service' => $service,
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);
        $service->update($validated);
        Activity::log([
            'action' => 'updated',
            'description' => 'Updated service ' . $service->name,
            'subject' => $service,
            'request' => $request,
        ]);
        return redirect()->route('services.index')->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $serviceName = $service->name;
        $service->delete();
        Activity::log([
            'action' => 'deleted',
            'description' => 'Deleted service ' . $serviceName,
            'subject' => $service,
            'request' => request(),
        ]);
        return redirect()->route('services.index')->with('success', 'Service deleted successfully.');
    }

    public function bulkDelete(Request $request)
    {
        // dd($request->all());
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            $services = Service::whereIn('id', $ids)->get();
            Service::whereIn('id', $ids)->delete();

            Activity::log([
                'action' => 'bulk_deleted',
                'description' => 'Bulk deleted ' . count($services) . ' services',
                'subject' => $services,
                'request' => $request,
            ]);
        }
        return redirect()->route('services.index')->with('success', 'Selected services deleted successfully.');
    }

    public function exportExcel(Request $request)
    {
        $query = Service::query()->with(['category', 'materials', 'employees']);

        // Search by name
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        // Multi-category filter
        if ($request->categories && is_array($request->categories)) {
            $query->whereIn('category_id', $request->categories);
        } elseif ($request->category) { // legacy single category
            $query->where('category_id', $request->category);
        }

        // Date range filter
        if ($request->startDate) {
            $query->whereDate('created_at', '>=', $request->startDate);
        }
        if ($request->endDate) {
            $query->whereDate('created_at', '<=', $request->endDate);
        }

        // Price range filter
        if ($request->minPrice !== null && $request->minPrice !== '') {
            $query->where('base_price', '>=', $request->minPrice);
        }
        if ($request->maxPrice !== null && $request->maxPrice !== '') {
            $query->where('base_price', '<=', $request->maxPrice);
        }

        // Material filter
        if ($request->materials && is_array($request->materials)) {
            $query->whereHas('materials', function($q) use ($request) {
                $q->whereIn('materials.id', $request->materials);
            });
        }

        // Employee filter
        if ($request->employees && is_array($request->employees)) {
            $query->whereHas('employees', function($q) use ($request) {
                $q->whereIn('employees.id', $request->employees);
            });
        }

        $services = $query->get();
        return Excel::download(new ServicesExport($services), 'services.xlsx');
    }

    public function exportPDF(Request $request)
    {
        $query = Service::query()->with(['category', 'materials', 'employees']);

        // Search by name
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        // Multi-category filter
        if ($request->categories && is_array($request->categories)) {
            $query->whereIn('category_id', $request->categories);
        } elseif ($request->category) { // legacy single category
            $query->where('category_id', $request->category);
        }

        // Date range filter
        if ($request->startDate) {
            $query->whereDate('created_at', '>=', $request->startDate);
        }
        if ($request->endDate) {
            $query->whereDate('created_at', '<=', $request->endDate);
        }

        // Price range filter
        if ($request->minPrice !== null && $request->minPrice !== '') {
            $query->where('base_price', '>=', $request->minPrice);
        }
        if ($request->maxPrice !== null && $request->maxPrice !== '') {
            $query->where('base_price', '<=', $request->maxPrice);
        }

        // Material filter
        if ($request->materials && is_array($request->materials)) {
            $query->whereHas('materials', function($q) use ($request) {
                $q->whereIn('materials.id', $request->materials);
            });
        }

        // Employee filter
        if ($request->employees && is_array($request->employees)) {
            $query->whereHas('employees', function($q) use ($request) {
                $q->whereIn('employees.id', $request->employees);
            });
        }

        $services = $query->get();
        $pdf = Pdf::loadView('exports.services', ['services' => $services]);
        return $pdf->download('services.pdf');
    }

    public function bulkAssignMaterials(Request $request)
    {
        $serviceIds = $request->input('ids', []);
        $materialIds = $request->input('materials', []);
        if (empty($serviceIds) || empty($materialIds)) {
            return redirect()->route('services.index')->with('error', 'Please select at least one service and one material.');
        }

        $services = Service::whereIn('id', $serviceIds)->get();
        $materials = \App\Models\Material::whereIn('id', $materialIds)->get();

        Service::whereIn('id', $serviceIds)->each(function($service) use ($materialIds) {
            $service->materials()->syncWithoutDetaching($materialIds);
        });

        Activity::log([
            'action' => 'bulk_assigned_materials',
            'description' => 'Bulk assigned ' . count($materials) . ' materials to ' . count($services) . ' services',
            'subject' => $services,
            'request' => $request,
        ]);

        return redirect()->route('services.index')->with('success', 'Materials assigned to selected services.');
    }

    public function bulkAssignEmployees(Request $request)
    {
        $serviceIds = $request->input('ids', []);
        $employeeIds = $request->input('employees', []);
        if (empty($serviceIds) || empty($employeeIds)) {
            return redirect()->route('services.index')->with('error', 'Please select at least one service and one employee.');
        }

        $services = Service::whereIn('id', $serviceIds)->get();
        $employees = \App\Models\Employee::whereIn('id', $employeeIds)->get();

        Service::whereIn('id', $serviceIds)->each(function($service) use ($employeeIds) {
            $service->employees()->syncWithoutDetaching($employeeIds);
        });

        Activity::log([
            'action' => 'bulk_assigned_employees',
            'description' => 'Bulk assigned ' . count($employees) . ' employees to ' . count($services) . ' services',
            'subject' => $services,
            'request' => $request,
        ]);

        return redirect()->route('services.index')->with('success', 'Employees assigned to selected services.');
    }
}
