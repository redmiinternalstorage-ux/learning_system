<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinanceMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('finance.login')
                ->with('error', 'Please sign in to access the Finance Department portal.');
        }

        $user = Auth::user();

        if (!in_array($user->role, ['finance', 'admin'])) {
            return redirect()->route('finance.login')
                ->with('error', 'Access denied. Finance Department portal is restricted.');
        }

        if ($user->is_blocked) {
            Auth::logout();
            return redirect()->route('finance.login')
                ->with('error', 'Your account has been blocked. Please contact the administrator.');
        }

        // Department isolation check: User must have authenticated via finance login page
        if (session('active_department') !== 'finance') {
            return redirect()->route('finance.login')
                ->with('info', 'Please sign in to the Finance Portal first.');
        }

        return $next($request);
    }
}

