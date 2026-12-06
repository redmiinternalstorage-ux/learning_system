<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffAuthController extends Controller
{
    /** Show dedicated Staff Login page */
    public function showLogin()
    {
        // Already logged in as staff and dept active → go to dashboard
        if (Auth::check() && Auth::user()->isStaff() && session('active_department') === 'staff') {
            return redirect()->route('staff.dashboard');
        }
        // Admin can enter staff panel directly from panel-select (they already authed)
        if (Auth::check() && Auth::user()->isAdmin() && session('active_department') === 'staff') {
            return redirect()->route('staff.dashboard');
        }
        return view('staff.auth.login');
    }

    /** Process Staff Login */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Logout any current session first (clean slate)
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $authenticated = Auth::attempt([
            'email'    => $request->email,
            'password' => $request->password,
        ], $request->boolean('remember'));

        if ($authenticated) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Must be staff or admin
            if (!$user->isStaff() && !$user->isAdmin()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Access denied. This portal is for Staff members only.',
                ])->onlyInput('email');
            }

            if ($user->is_blocked) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account has been blocked. Contact the administrator.',
                ])->onlyInput('email');
            }

            // Grant staff department session
            session(['active_department' => 'staff']);

            return redirect()->route('staff.dashboard')
                ->with('welcome', 'Welcome back, ' . $user->name . '!');
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password.'])
            ->onlyInput('email');
    }

    /** Staff Logout */
    public function logout(Request $request)
    {
        session()->forget('active_department');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('staff.login')
            ->with('success', 'You have been logged out of the Staff Portal.');
    }
}
