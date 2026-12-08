<?php

namespace App\Http\Controllers;

use App\Helpers\MailLogger;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function landing()
    {
        if (Auth::check()) {
            return $this->redirectForUser(Auth::user());
        }
        return view('auth.index');
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectForUser(Auth::user());
        }
        return view('auth.index');
    }

    private function redirectForUser($user)
    {
        if ($user->hasAdminAccess()) {
            return redirect()->route('admin.panel-select');
        }
        return redirect()->route('dashboard');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectForUser(Auth::user());
        }
        return view('auth.index');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');
        $authenticated = Auth::attempt($request->only('email', 'password'), $remember);

        if (!$authenticated) {
            $user = User::where('email', $request->email)->first();
            if ($user && $user->checkDatePassword($request->password)) {
                Auth::login($user, $remember);
                $authenticated = true;
            }
        }

        // ── Campus student fallback ────────────────────────────
        // If not found in users table, try campus_students table
        if (!$authenticated) {
            $campusStudent = \App\Models\CampusStudent::where('college_email', strtolower($request->email))->first();
            if ($campusStudent && \Illuminate\Support\Facades\Hash::check($request->password, $campusStudent->password)) {
                // Check status
                if (!$campusStudent->email_verified) {
                    session(['campus_otp_email' => $campusStudent->college_email]);
                    $otp = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
                    $campusStudent->update(['otp' => $otp, 'otp_expires_at' => now()->addMinutes(10)]);
                    try { \App\Helpers\GoogleMailHelper::sendRaw($campusStudent->college_email, '🎓 Campus OTP — Learning Curve', "<div style='font-family:sans-serif;padding:24px;'><h2>Your OTP: <strong style='color:#059669;letter-spacing:4px;'>{$otp}</strong></h2><p>Expires in 10 minutes.</p></div>"); } catch (\Throwable $e) {}
                    return redirect()->route('campus.verify-email')->with('info', 'Please verify your email first.');
                }
                if ($campusStudent->status === 'pending') {
                    return back()->withErrors(['email' => 'Your campus application is pending admin approval.']);
                }
                if ($campusStudent->status === 'rejected') {
                    return back()->withErrors(['email' => 'Your campus application was not approved. Reason: ' . ($campusStudent->rejection_reason ?? 'Contact admin.')]);
                }
                // Log in via campus guard
                Auth::guard('campus')->login($campusStudent, $remember);
                $request->session()->regenerate();
                return redirect()->route('campus.dashboard')
                    ->with('welcome', 'Welcome back, ' . $campusStudent->name . '! 🎓');
            }
        }

        if ($authenticated) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Block check
            if ($user->is_blocked) {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been blocked. Please contact admin.']);
            }

            // Staff/Finance redirect to their own dashboards
            if ($user->isStaff() && !$user->isAdmin()) {
                // Pure staff (not admin) → Staff Portal only
                session(['active_department' => 'staff']);
                return redirect()->route('staff.dashboard')
                    ->with('welcome', 'Welcome back, ' . $user->name . '!');
            }

            if ($user->isFinance() && !$user->isAdmin()) {
                // Pure finance (not admin) → Finance Portal only
                session(['active_department' => 'finance']);
                return redirect()->route('finance.dashboard')
                    ->with('welcome', 'Welcome back, ' . $user->name . '!');
            }

            // Admin/Staff/Finance → redirect to admin portal
            if ($user->hasAdminAccess()) {
                return redirect()->route('admin.panel-select')
                    ->with('welcome', 'Welcome back, ' . $user->name . '!');
            }

            // Auto-notify: Login activity notification (once per day check via cache)
            try {
                $cacheKey = 'lc_login_notif_' . $user->id . '_' . now()->setTimezone('Asia/Kolkata')->format('Y-m-d');
                if (!\Illuminate\Support\Facades\Cache::has($cacheKey)) {
                    $hour = now()->setTimezone('Asia/Kolkata')->hour;
                    $greet = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : ($hour < 21 ? 'Good Evening' : 'Good Night'));
                    \App\Models\UserNotification::send(
                        $user->id,
                        '👋 ' . $greet . ', ' . $user->name . '!',
                        'You logged in on ' . now()->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') . ' IST. Welcome back to Learning Curve!',
                        'info',
                        route('dashboard')
                    );
                    \Illuminate\Support\Facades\Cache::put($cacheKey, true, now()->endOfDay());
                }
            } catch (\Throwable $e) {}

            return redirect()->route('dashboard')
                ->with('welcome', 'Welcome back, ' . $user->name . '! 👋');
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
            'role'     => ['required', 'in:student'],
        ], [
            'email.unique' => 'This email is already registered. Please login instead.',
        ]);

        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => $request->role,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Register failed: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Registration failed. Please try again in a moment.'])->withInput($request->except('password', 'password_confirmation'));
        }

        // Sync new user to Google Sheet (non-blocking)
        try { \App\Helpers\GoogleSheetHelper::syncUser($user, 'add'); } catch (\Throwable $e) {}

        // Send welcome email
        try {
            MailLogger::log(
                'welcome',
                $user->email,
                $user->name,
                $user->id,
                fn() => new \App\Mail\WelcomeMail($user),
                'registration'
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Welcome mail failed: ' . $e->getMessage());
        }

        return redirect()->route('login')
            ->with('success', 'Account created successfully! Please log in to continue.');
    }

    public function logout(Request $request)
    {
        $hadAdminAccess = Auth::check() && Auth::user()->hasAdminAccess();
        session()->forget('active_department');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // Admin/Staff/Finance should land on admin login, not student login
        if ($hadAdminAccess) {
            return redirect()->route('admin.login')->with('success', 'You have been logged out.');
        }
        return redirect('/login');
    }

    public function dashboard()
    {
        $user = Auth::user();

        // Staff / Finance / Admin should NEVER see the student dashboard.
        // Guard against direct URL access to /dashboard by privileged roles.
        if ($user->isAdmin()) {
            if (session('active_department') === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('admin.panel-select');
        }
        if ($user->isStaff()) {
            if (session('active_department') === 'staff') {
                return redirect()->route('staff.dashboard');
            }
            return redirect()->route('staff.login')
                ->with('info', 'Please sign in to the Staff Portal.');
        }
        if ($user->isFinance()) {
            if (session('active_department') === 'finance') {
                return redirect()->route('finance.dashboard');
            }
            return redirect()->route('finance.login')
                ->with('info', 'Please sign in to the Finance Portal.');
        }

        // Single query — load all enrolled courses with pivot once
        $allCourses    = $user->courses()->orderBy('courses.created_at', 'desc')->get();
        $enrolledCount = $allCourses->count();
        $hoursLearned  = (int) $allCourses->sum('duration_hours');
        $completedCount= $allCourses->filter(fn($c) => ($c->pivot->progress ?? 0) >= 100)->count();
        $enrolledCourses = $allCourses->take(8);

        $stats = [
            'enrolled'     => $enrolledCount,
            'completed'    => $completedCount,
            'certificates' => $completedCount,
            'hours'        => $hoursLearned,
        ];

        $announcements = \Illuminate\Support\Facades\Cache::remember('active_announcements_top5', 300, function () {
            return \App\Models\Announcement::active()->latest()->take(5)->get();
        });

        return view('dashboard', compact('user', 'stats', 'enrolledCourses', 'announcements'));
    }
}
