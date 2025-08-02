<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Activity;
use App\Providers\RouteServiceProvider;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();
        $role = $user->getRoleNames()->first();
        $dashboardRoute = match ($role) {
            'Admin' => 'dashboard.admin',
            'Manager' => 'dashboard.manager',
            'Employee' => 'dashboard.employee',
            'Accountant' => 'dashboard.accountant',
            'Client' => 'dashboard.client',
            default => 'dashboard',
        };

        Activity::log([
            'action' => 'login',
            'description' => 'User logged in',
            'subject' => $request->user(),
            'request' => $request,
        ]);

        return redirect()->route($dashboardRoute);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        Activity::log([
            'action' => 'logout',
            'description' => 'User logged out',
            'subject' => $user,
            'request' => $request,
        ]);

        return redirect('/');
    }
}
