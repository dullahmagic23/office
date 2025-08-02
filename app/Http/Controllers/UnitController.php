<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;
use Inertia\Inertia;
use App\Models\Activity;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::paginate(20);
        return Inertia::render('Units/Index', [
            'units' => $units
        ]);
    }

    public function create()
    {
        return Inertia::render('Units/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:units,name',
        ]);
        $unit = Unit::create($validated);
        Activity::log([
            'action' => 'created',
            'description' => 'Created unit ' . $unit->name,
            'subject' => $unit,
            'request' => $request,
        ]);
        return redirect()->route('units.index')->with('success', 'Unit created successfully.');
    }

    public function show(Unit $unit)
    {
        return Inertia::render('Units/Show', [
            'unit' => $unit
        ]);
    }

    public function edit(Unit $unit)
    {
        return Inertia::render('Units/Edit', [
            'unit' => $unit
        ]);
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:units,name,' . $unit->id,
        ]);
        $unit->update($validated);
        Activity::log([
            'action' => 'updated',
            'description' => 'Updated unit ' . $unit->name,
            'subject' => $unit,
            'request' => $request,
        ]);
        return redirect()->route('units.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy(Unit $unit)
    {
        $unitName = $unit->name;
        $unit->delete();
        Activity::log([
            'action' => 'deleted',
            'description' => 'Deleted unit ' . $unitName,
            'subject' => $unit,
            'request' => request(),
        ]);
        return redirect()->route('units.index')->with('success', 'Unit deleted successfully.');
    }
}
