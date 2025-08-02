<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ClientsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Activity;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('phone', 'like', '%'.$request->search.'%');
        }
        $sort = $request->input('sort', 'name');
        $direction = $request->input('direction', 'asc');
        $validSorts = ['name', 'phone'];
        if (!in_array($sort, $validSorts)) {
            $sort = 'name';
        }
        $query->orderBy($sort, $direction);
        $perPage = $request->input('perPage', 10);
        $clients = $query->paginate($perPage)->appends($request->all());
        return inertia('Clients/Index', [
            'clients' => $clients,
            'filters' => [
                'search' => $request->search,
                'sort' => $sort,
                'direction' => $direction,
            ],
        ]);
    }

    public function create()
    {
        return inertia('Clients/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
        ]);
        $client = Client::create($validated);
        Activity::log([
            'action' => 'created',
            'description' => 'Created client ' . $client->name,
            'subject' => $client,
            'request' => $request,
        ]);
        return redirect()->route('clients.index')->with('success', 'Client created successfully.');
    }

    public function show(Client $client)
    {
        return inertia('Clients/Show', [
            'client' => $client
        ]);
    }

    public function edit(Client $client)
    {
        return inertia('Clients/Edit', [
            'client' => $client
        ]);
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
        ]);
        try {
            $client->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
            ]);
            // Assign user account if user_id is provided
            if (array_key_exists('user_id', $validated)) {
                if ($validated['user_id']) {
                    $user = \App\Models\User::find($validated['user_id']);
                    if ($user) {
                        $user->userable()->associate($client);
                        $user->save();
                    }
                } else {
                    // Remove user association if set to null
                    if ($client->user) {
                        $client->user->userable()->dissociate();
                        $client->user->save();
                    }
                }
            }
            Activity::log([
                'action' => 'updated',
                'description' => 'Updated client ' . $client->name,
                'subject' => $client,
                'request' => $request,
            ]);
            return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update client.');
        }
    }

    public function destroy(Client $client)
    {
        $clientName = $client->name;
        try {
            $client->delete();
            Activity::log([
                'action' => 'deleted',
                'description' => 'Deleted client ' . $clientName,
                'subject' => $client,
                'request' => request(),
            ]);
            return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete client.');
        }
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            Client::whereIn('id', $ids)->delete();
        }
        return redirect()->route('clients.index')->with('success', 'Selected clients deleted successfully.');
    }

    public function exportExcel(Request $request)
    {
        $query = Client::query();
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        $clients = $query->get();
        return Excel::download(new ClientsExport($clients), 'clients.xlsx');
    }

    public function exportPDF(Request $request)
    {
        $query = Client::query();
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        $clients = $query->get();
        $pdf = Pdf::loadView('exports.clients', ['clients' => $clients]);
        return $pdf->download('clients.pdf');
    }
}
