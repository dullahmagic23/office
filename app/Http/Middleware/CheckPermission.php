<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, $permission): Response
    {
        $user = $request->user();
        // Skip permission check if user is admin
        if ($user && method_exists($user, 'hasRole') && $user->hasRole('Admin')) {
            return $next($request);
        }
        if (!$user || !$user->can($permission)) {
            abort(403, 'Unauthorized.');
        }
        return $next($request);
    }
}
