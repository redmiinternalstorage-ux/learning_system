<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Portal Login — Learning Curve</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
* { box-sizing: border-box; }
body { font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; background: #f0fdfa; overflow-x: hidden; }
.font-outfit { font-family: 'Outfit', sans-serif; }

/* Background pattern */
.bg-pattern {
    position: fixed; inset: 0; z-index: 0;
    background:
        radial-gradient(ellipse 80% 60% at 20% 20%, rgba(13,148,136,0.12) 0%, transparent 60%),
        radial-gradient(ellipse 60% 80% at 80% 80%, rgba(5,150,105,0.10) 0%, transparent 60%),
        #f0fdfa;
}

/* Card */
.login-card {
    background: #ffffff;
    border: 1.5px solid #d1fae5;
    border-radius: 1.75rem;
    box-shadow: 0 20px 60px -12px rgba(13,148,136,0.18), 0 4px 16px -4px rgba(13,148,136,0.1);
}

/* Input */
.inp {
    width: 100%; padding: 0.75rem 1rem 0.75rem 2.75rem;
    background: #f8fafc; border: 1.5px solid #d1fae5;
    border-radius: 0.875rem; color: #0f172a;
    font-size: 0.85rem; font-weight: 500;
    transition: all 0.2s; outline: none;
}
.inp:focus { border-color: #0d9488; background: #f0fdfa; box-shadow: 0 0 0 3px rgba(13,148,136,0.15); }
.inp.error { border-color: #f87171; box-shadow: 0 0 0 3px rgba(248,113,113,0.12); }

/* Button */
.btn-staff {
    width: 100%; padding: 0.9rem 1.5rem;
    background: linear-gradient(135deg, #0d9488 0%, #059669 100%);
    color: white; font-size: 0.875rem; font-weight: 800;
    border-radius: 0.875rem; border: none; cursor: pointer;
    transition: all 0.25s;
    box-shadow: 0 4px 20px rgba(13,148,136,0.35);
}
.btn-staff:hover { transform: translateY(-1px); box-shadow: 0 8px 28px rgba(13,148,136,0.45); background: linear-gradient(135deg, #0f766e 0%, #047857 100%); }
.btn-staff:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

/* Animations */
@keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
.au  { animation: fadeUp 0.4s cubic-bezier(0.16,1,0.3,1) both; }
.au1 { animation: fadeUp 0.4s 0.07s cubic-bezier(0.16,1,0.3,1) both; }
.au2 { animation: fadeUp 0.4s 0.14s cubic-bezier(0.16,1,0.3,1) both; }
</style>
</head>
<body>
<div class="bg-pattern"></div>

<div class="relative z-10 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="flex flex-col items-center mb-8 au">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center shadow-xl mb-4" style="background: linear-gradient(135deg,#0d9488,#059669)">
                <i class="fa-solid fa-users-gear text-white text-2xl"></i>
            </div>
            <h1 class="font-black text-slate-900 text-2xl font-outfit tracking-tight">Staff Portal</h1>
            <p class="text-teal-700 text-xs font-bold uppercase tracking-widest mt-1">Learning Curve — Authorised Staff Only</p>
        </div>

        {{-- Card --}}
        <div class="login-card p-7 au1">

            {{-- Flash messages --}}
            @if(session('success'))
            <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-500 flex-shrink-0"></i> {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-rose-500 flex-shrink-0"></i> {{ session('error') }}
            </div>
            @endif
            @if($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-start gap-2">
                <i class="fa-solid fa-circle-exclamation text-rose-500 flex-shrink-0 mt-0.5"></i>
                <div>@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
            </div>
            @endif

            <h2 class="font-extrabold text-slate-900 text-lg font-outfit mb-1">Sign in to Staff Portal</h2>
            <p class="text-slate-500 text-xs mb-6">Use your staff account credentials assigned by the Main Admin.</p>

            <form method="POST" action="{{ route('staff.login.post') }}" id="staffLoginForm">
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Staff Email</label>
                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                               placeholder="yourname@company.com"
                               class="inp {{ $errors->has('email') ? 'error' : '' }}">
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-5">
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Password</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="password" name="password" id="staffPwd" required autocomplete="current-password"
                               placeholder="Enter your password"
                               class="inp pr-11">
                        <button type="button" onclick="togglePwd()" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-teal-600 transition">
                            <i id="eyeIcon" class="fa-regular fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                {{-- Remember --}}
                <div class="flex items-center gap-2 mb-6">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded text-teal-600 border-slate-300">
                    <label for="remember" class="text-slate-600 text-xs font-semibold cursor-pointer">Keep me signed in</label>
                </div>

                <button type="submit" class="btn-staff" id="submitBtn">
                    <span id="btnText" class="flex items-center justify-center gap-2">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Sign In to Staff Portal
                    </span>
                </button>
            </form>

            {{-- Info box --}}
            <div class="mt-5 p-3.5 rounded-xl bg-teal-50 border border-teal-100 flex items-start gap-2.5">
                <i class="fa-solid fa-circle-info text-teal-500 text-sm flex-shrink-0 mt-0.5"></i>
                <p class="text-teal-800 text-[11px] leading-relaxed">
                    This portal is exclusively for <strong>Staff members</strong>. Your credentials were provided by the Main Admin. Contact admin if you face any login issues.
                </p>
            </div>
        </div>

        {{-- Back links --}}
        <div class="mt-5 flex items-center justify-center gap-4 au2">
            <a href="{{ route('admin.login') }}" class="text-xs text-slate-500 hover:text-teal-700 font-semibold transition flex items-center gap-1">
                <i class="fa-solid fa-arrow-left text-[10px]"></i> Admin Login
            </a>
            <span class="text-slate-300">|</span>
            <a href="{{ route('finance.login') }}" class="text-xs text-slate-500 hover:text-amber-700 font-semibold transition">
                Finance Portal
            </a>
            <span class="text-slate-300">|</span>
            <a href="{{ route('login') }}" class="text-xs text-slate-500 hover:text-emerald-700 font-semibold transition">
                Student Login
            </a>
        </div>

        <p class="text-center text-slate-400 text-[10px] mt-4">&copy; {{ date('Y') }} Learning Curve &bull; LJ University</p>
    </div>
</div>

<script>
function togglePwd() {
    const inp = document.getElementById('staffPwd');
    const icon = document.getElementById('eyeIcon');
    if (inp.type === 'password') { inp.type = 'text'; icon.className = 'fa-regular fa-eye-slash text-sm'; }
    else { inp.type = 'password'; icon.className = 'fa-regular fa-eye text-sm'; }
}
document.getElementById('staffLoginForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    const txt = document.getElementById('btnText');
    btn.disabled = true;
    txt.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Authenticating...';
});
</script>
@include('partials.global-loader')
</body>
</html>
