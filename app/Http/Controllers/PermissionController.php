<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Permission;
use App\Models\Activity;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        $query = Permission::query();
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        $permissions = $query->paginate(10)->appends($request->all());
        return Inertia::render('Permissions/Index', [
            'permissions' => $permissions,
            'filters' => [
                'search' => $request->search,
            ],
        ]);
    }

    public function create()
    {
        return Inertia::render('Permissions/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'guard_name' => 'nullable|string|max:255',
        ]);
        $permission = Permission::create($validated);
        Activity::log([
            'action' => 'created',
            'description' => 'Created permission ' . $permission->name,
            'subject' => $permission,
            'request' => $request,
        ]);
        return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
    }

    public function show(Permission $permission)
    {
        return Inertia::render('Permissions/Show', [
            'permission' => $permission,
        ]);
    }

    public function edit(Permission $permission)
    {
        return Inertia::render('Permissions/Edit', [
            'permission' => $permission,
        ]);
    }

    public function update(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,'.$permission->id,
            'guard_name' => 'nullable|string|max:255',
        ]);
        $permission->update($validated);
        Activity::log([
            'action' => 'updated',
            'description' => 'Updated permission ' . $permission->name,
            'subject' => $permission,
            'request' => $request,
        ]);
        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
    }

    public function destroy(Permission $permission)
    {
        $permissionName = $permission->name;
        $permission->delete();
        Activity::log([
            'action' => 'deleted',
            'description' => 'Deleted permission ' . $permissionName,
            'subject' => $permission,
            'request' => request(),
        ]);
        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully.');
    }
}
