<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StaffMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            \Log::info('StaffMiddleware: User not authenticated, redirecting to login');
            return redirect()->route('admin.login');
        }

        $user = Auth::user();
        \Log::info('StaffMiddleware: Checking access for user', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_role' => $user->role,
            'requested_route' => $request->route() ? $request->route()->getName() : 'unknown',
            'requested_url' => $request->url()
        ]);

        // Check if user has staff, admin, or super_admin role
        if (!in_array($user->role, ['staff', 'admin', 'super_admin'])) {
            \Log::warning('StaffMiddleware: Unauthorized access attempt', [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'requested_route' => $request->route() ? $request->route()->getName() : 'unknown'
            ]);
            Auth::logout();
            return redirect()->route('admin.login')->with('error', 'Unauthorized access.');
        }

        \Log::info('StaffMiddleware: Access granted', [
            'user_id' => $user->id,
            'user_role' => $user->role
        ]);

        return $next($request);
    }
}