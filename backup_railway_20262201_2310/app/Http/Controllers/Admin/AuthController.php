<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show admin login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            // Redirect based on user role
            return $this->redirectBasedOnRole(Auth::user());
        }
        
        return view('admin.login');
    }

    /**
     * Handle admin login.
     */
    public function login(Request $request)
    {
        // Log the login attempt for debugging
        \Log::info('Login attempt', [
            'email' => $request->input('email'),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'csrf_token' => $request->header('X-CSRF-TOKEN') ?: 'Not provided',
        ]);

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Check if user has valid role
            $user = Auth::user();
            if (!in_array($user->role, ['staff', 'admin', 'super_admin'])) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Anda tidak memiliki akses ke sistem.',
                ])->onlyInput('email');
            }

            // Redirect based on user role
            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Handle admin logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Redirect user based on their role
     */
    private function redirectBasedOnRole($user)
    {
        // Log the redirect attempt for debugging
        \Log::info('Redirecting user based on role', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_role' => $user->role,
            'intended_url' => session()->get('url.intended')
        ]);

        switch ($user->role) {
            case 'super_admin':
            case 'admin':
                \Log::info('Redirecting admin user to admin dashboard', [
                    'user_id' => $user->id,
                    'redirect_route' => 'admin.dashboard'
                ]);
                // Clear any intended URL to prevent redirect to staff routes
                session()->forget('url.intended');
                return redirect()->route('admin.dashboard');
                
            case 'staff':
                \Log::info('Redirecting staff user to staff dashboard', [
                    'user_id' => $user->id,
                    'redirect_route' => 'staff.dashboard'
                ]);
                // Clear any intended URL to prevent redirect to admin routes
                session()->forget('url.intended');
                return redirect()->route('staff.dashboard');
                
            default:
                \Log::warning('Invalid user role detected during login', [
                    'user_id' => $user->id,
                    'user_role' => $user->role
                ]);
                Auth::logout();
                return redirect()->route('admin.login')->with('error', 'Role tidak valid.');
        }
    }
}
