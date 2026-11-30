<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CollegeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        try {
            if (!Auth::guard('college')->check()) {
                return redirect()->route('college.login')
                    ->with('error', 'Please sign in to access the Institute Portal.');
            }

            $college = Auth::guard('college')->user();

            if (!$college || !$college->isActive()) {
                Auth::guard('college')->logout();
                return redirect()->route('college.login')
                    ->with('error', 'Your institute account is not yet activated. Please contact Learning Curve admin.');
            }

            return $next($request);
        } catch (\Throwable $e) {
            // If college_admins table doesn't exist yet
            return redirect()->route('college.login')
                ->with('error', 'Institute portal is being set up. Please try again shortly.');
        }
    }
}
