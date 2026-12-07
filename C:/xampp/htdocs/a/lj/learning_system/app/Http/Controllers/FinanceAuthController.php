<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinanceAuthController extends Controller
{
    /** Show dedicated Finance Login page */
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isFinance() && session('active_department') === 'finance') {
            return redirect()->route('finance.dashboard');
        }
        if (Auth::check() && Auth::user()->isAdmin() && session('active_department') === 'finance') {
            return redirect()->route('finance.dashboard');
        }
        return view('finance.auth.login');
    }

    /** Process Finance Login */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Logout any current session first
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

            // Must be finance or admin
            if (!$user->isFinance() && !$user->isAdmin()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Access denied. This portal is for Finance Department members only.',
                ])->onlyInput('email');
            }

            if ($user->is_blocked) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account has been blocked. Contact the administrator.',
                ])->onlyInput('email');
            }

            // Grant finance department session
            session(['active_department' => 'finance']);

            return redirect()->route('finance.dashboard')
                ->with('welcome', 'Welcome back, ' . $user->name . '!');
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password.'])
            ->onlyInput('email');
    }

    /** Finance Logout */
    public function logout(Request $request)
    {
        session()->forget('active_department');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('finance.login')
            ->with('success', 'You have been logged out of the Finance Portal.');
    }
}
