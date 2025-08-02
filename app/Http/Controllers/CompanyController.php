<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Gate;
use App\Models\Activity;

class CompanyController extends Controller
{
    public function index()
    {
        Gate::authorize('is-admin');
        $company = Company::first();
        return Inertia::render('Company/Show', [
            'company' => $company,
        ]);
    }

    public function edit()
    {
        Gate::authorize('is-admin');
        $company = Company::first();
        return Inertia::render('Company/Edit', [
            'company' => $company,
        ]);
    }

    public function update(Company $company, Request $request)
    {
        Gate::authorize('is-admin');
        // dd($request->all());
        unset($request['logo_url']);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'website' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:255',
        ]);

        // dd($data);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('company_logos', 'public');
        }
        $company->update($data);
        Activity::log([
            'action' => 'updated',
            'description' => 'Updated company ' . $company->name,
            'subject' => $company,
            'request' => $request,
        ]);
        return redirect()->route('company.index')->with('success', 'Company details updated.');
    }

    public function create()
    {
        Gate::authorize('is-admin');
        if (Company::first()) {
            return redirect()->route('company.index');
        }
        return Inertia::render('Company/Create');
    }

    public function store(Request $request)
    {
        Gate::authorize('is-admin');
        if (Company::first()) {
            return redirect()->route('company.index');
        }
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'website' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:255',
        ]);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('company_logos', 'public');
        }
        $company = Company::create($data);
        Activity::log([
            'action' => 'created',
            'description' => 'Created company ' . $company->name,
            'subject' => $company,
            'request' => $request,
        ]);
        return redirect()->route('company.index');
    }
}
