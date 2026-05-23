<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permissionKey, string $action = null): Response
    {
        // 1. Must be logged in
        if (!auth()->check()) {
            return $request->expectsJson() 
                ? response()->json(['error' => 'Unauthenticated'], 401) 
                : redirect()->route('login');
        }

        $user = auth()->user();

        // 2. ADMIN BYPASS (Immediate)
        // If this is an admin, let them pass right now. 
        // Do not look at the permissions table.
        if ($user->isAdmin()) {
            return $next($request);
        }

        // 3. STAFF CHECK
        if (!$user->relationLoaded('permissions')) {
            $user->load('permissions');
        }

        if (!$user->canAccess($permissionKey)) {
            return $this->deny($request);
        }

        if ($action && !$user->hasPermission($permissionKey, $action)) {
            return $this->deny($request);
        }

        return $next($request);
    }

    private function deny(Request $request): Response
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['error' => 'Access Denied'], 403);
        }

        return redirect()->route('dashboard')->with('error', 'No permission to access that section.');
    }
}