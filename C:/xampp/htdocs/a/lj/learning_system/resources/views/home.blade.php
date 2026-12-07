<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Learning Curve — Learn Without Limits</title>
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script>
    document.documentElement.classList.remove('dark');
    tailwind.config = {
        theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"','sans-serif'], outfit: ['"Outfit"','sans-serif'] } } }
    }
</script>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fff; overflow-x: hidden; }
.font-outfit { font-family: 'Outfit', sans-serif; }

/* ── Navbar ── */
.navbar {
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(5,150,105,0.08);
    position: sticky; top: 0; z-index: 100;
}

/* ── Buttons ── */
.btn-green {
    background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
    color: #fff; font-weight: 700; border-radius: 0.875rem;
    transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
    box-shadow: 0 4px 15px rgba(5,150,105,0.3);
}
.btn-green:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(5,150,105,0.4); background: linear-gradient(135deg, #047857 0%, #0f766e 100%); }

.btn-white {
    background: #fff; color: #047857; font-weight: 700; border-radius: 0.875rem;
    border: 2px solid #d1fae5;
    transition: all 0.2s;
}
.btn-white:hover { background: #f0fdf4; border-color: #6ee7b7; transform: translateY(-1px); }

/* ── Gradient text ── */
.grad-text { background: linear-gradient(135deg, #059669, #0d9488, #10b981); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
.grad-text-2 { background: linear-gradient(135deg, #f59e0b, #ef4444); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
.grad-text-purple { background: linear-gradient(135deg, #7c3aed, #4f46e5); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }

/* ── Hero floating cards ── */
.float-card {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(20px);
    border-radius: 1.25rem;
    box-shadow: 0 20px 60px -10px rgba(0,0,0,0.12);
    border: 1px solid rgba(255,255,255,0.8);
}

/* ── Stats bar ── */
.stat-bar { background: linear-gradient(135deg, #064e3b 0%, #065f46 50%, #047857 100%); }

/* ── Course cards ── */
.course-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 1.25rem;
    overflow: hidden;
    transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
    position: relative;
}
.course-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 24px 50px -12px rgba(5,150,105,0.18);
    border-color: #6ee7b7;
}

/* ── Feature cards ── */
.feat-card {
    border-radius: 1.5rem;
    padding: 1.75rem;
    position: relative;
    overflow: hidden;
    transition: all 0.3s;
}
.feat-card:hover { transform: translateY(-4px); }

/* ── Marquee ── */
@keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
.marquee-track { display: flex; animation: marquee 25s linear infinite; width: max-content; }
.marquee-track:hover { animation-play-state: paused; }

/* ── Blob animations ── */
@keyframes blob1 { 0%,100%{border-radius:60% 40% 30% 70%/60% 30% 70% 40%;} 50%{border-radius:30% 60% 70% 40%/50% 60% 30% 60%;} }
@keyframes blob2 { 0%,100%{border-radius:40% 60% 60% 40%/40% 40% 60% 60%;} 50%{border-radius:60% 40% 40% 60%/60% 60% 40% 40%;} }
.blob1 { animation: blob1 8s ease-in-out infinite; }
.blob2 { animation: blob2 10s ease-in-out infinite; }

/* ── Glow pulse ── */
@keyframes glow { 0%,100%{opacity:0.6;} 50%{opacity:1;} }
.glow-pulse { animation: glow 3s ease-in-out infinite; }

/* ── Number counter cards ── */
.counter-card {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 1rem;
    backdrop-filter: blur(10px);
}

/* Scrollbar */
::-webkit-scrollbar { width:5px; }
::-webkit-scrollbar-track { background:transparent; }
::-webkit-scrollbar-thumb { background:#a7f3d0; border-radius:9999px; }

/* ── Navbar Logo Animation ── */
@keyframes lc-logo-pulse {
  0%,100% { box-shadow: 0 0 0 0 rgba(5,150,105,0.5); }
  50%      { box-shadow: 0 0 0 7px rgba(5,150,105,0); }
}
.lc-logo-anim { animation: lc-logo-pulse 2.8s ease-in-out infinite; }
.lc-logo-ring {
  position: absolute; inset: -2px; border-radius: inherit;
  background: conic-gradient(from 0deg, #34d399 0%, transparent 60%);
  animation: lc-spin 3s linear infinite;
  opacity: 0.35;
}
@keyframes lc-spin { to { transform: rotate(360deg); } }

@keyframes lc-name-shine {
  0%,100% { background-position: -200% center; }
  50%     { background-position: 200% center; }
}
.lc-brand-name {
  background: linear-gradient(90deg, #0f172a 30%, #059669 50%, #0f172a 70%);
  background-size: 300% auto;
  -webkit-background-clip: text; -webkit-text-fill-color: transparent;
  background-clip: text;
  animation: lc-name-shine 4s ease-in-out infinite;
}
.lc-tagline-wrap { position: relative; }
.lc-tagline-slide { display: inline-block; color: #059669; }

/* ── How it Works steps ── */
.step-line::after {
    content: '';
    position: absolute;
    top: 24px;
    left: calc(50% + 24px);
    right: calc(-50% + 24px);
    height: 2px;
    background: linear-gradient(90deg, #d1fae5, #6ee7b7);
}
@media (max-width: 768px) { .step-line::after { display: none; } }

/* ── Testimonial card ── */
.testi-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 1.25rem;
    padding: 1.5rem;
    transition: all 0.3s;
}
.testi-card:hover { box-shadow: 0 20px 40px -12px rgba(5,150,105,0.12); transform: translateY(-3px); border-color: #a7f3d0; }

/* ── Portal cards ── */
.portal-card {
    border-radius: 1.5rem;
    overflow: hidden;
    transition: all 0.3s;
    position: relative;
}
.portal-card:hover { transform: translateY(-5px); box-shadow: 0 24px 50px -10px rgba(0,0,0,0.15); }

/* ── Animated mesh gradient ── */
@keyframes mesh-move {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33%       { transform: translate(30px, -30px) scale(1.05); }
    66%       { transform: translate(-20px, 20px) scale(0.98); }
}
.mesh-blob { animation: mesh-move 12s ease-in-out infinite; }
.mesh-blob-2 { animation: mesh-move 15s ease-in-out infinite reverse; }

/* ── Floating animation ── */
@keyframes float-up {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-10px); }
}
.float-anim { animation: float-up 4s ease-in-out infinite; }
.float-anim-2 { animation: float-up 5s ease-in-out infinite; animation-delay: 1s; }

/* ── Emoji feedback glow ── */
@keyframes emoji-bounce {
    0%, 100% { transform: scale(1); }
    50%       { transform: scale(1.15); }
}
.emoji-bounce { animation: emoji-bounce 1.5s ease-in-out infinite; }
</style>
</head>
<body>

{{-- ══════════════════════════════════════════════════════════
     NAVBAR
══════════════════════════════════════════════════════════ --}}
<header class="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 flex-shrink-0">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-md shadow-emerald-500/30 relative overflow-hidden lc-logo-anim">
                <i class="fa-solid fa-graduation-cap text-white text-sm"></i>
                <div class="lc-logo-ring"></div>
            </div>
            <div class="hidden sm:block overflow-hidden">
                <p class="font-black text-slate-900 text-sm leading-tight font-outfit lc-brand-name">Learning Curve</p>
                <div class="lc-tagline-wrap text-[9px] font-bold uppercase tracking-widest overflow-hidden h-[13px]">
                    <span class="lc-tagline-slide">LMS Portal</span>
                </div>
            </div>
        </a>

        {{-- Desktop Nav --}}
        <nav class="hidden md:flex items-center gap-1">
            <a href="{{ route('courses.public') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition">Courses</a>
            <a href="#categories" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition">Categories</a>
            <a href="#features" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition">Features</a>
            <a href="#portals" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition">Portals</a>
            <a href="{{ route('developers') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50 transition flex items-center gap-1.5">
                <i class="fa-solid fa-code text-xs"></i> Developers
            </a>
        </nav>

        {{-- Auth --}}
        <div class="flex items-center gap-2.5 flex-shrink-0">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="btn-green px-5 py-2.5 text-sm flex items-center gap-2 shadow-lg shadow-emerald-500/25">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span class="hidden sm:inline font-bold">Dashboard</span>
                </a>
            @else
                <div class="relative hidden sm:block" id="login-as-dropdown-wrap">
                    <button onclick="toggleLoginDropdown()" id="login-as-btn"
                            class="flex items-center gap-2 px-4 py-2.5 rounded-2xl border-2 border-slate-200 bg-white hover:bg-slate-50 hover:border-emerald-300 text-slate-700 font-bold text-sm transition-all duration-200">
                        <i class="fa-solid fa-right-to-bracket text-emerald-600 text-xs"></i>
                        <span>Login</span>
                        <i class="fa-solid fa-chevron-down text-[9px] text-slate-400 transition-transform" id="login-chevron"></i>
                    </button>
                    <div id="login-dropdown" class="hidden absolute right-0 top-full mt-2 w-64 bg-white border border-slate-200 rounded-2xl shadow-xl shadow-slate-200/60 z-50 overflow-hidden">
                        <div class="p-3 border-b border-slate-100">
                            <p class="text-[9px] font-black uppercase tracking-widest text-slate-400">Choose Login Type</p>
                        </div>
                        <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-3.5 hover:bg-emerald-50 transition group">
                            <div class="w-9 h-9 rounded-xl bg-emerald-100 group-hover:bg-emerald-200 flex items-center justify-center flex-shrink-0 transition">
                                <i class="fa-solid fa-user-graduate text-emerald-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm group-hover:text-emerald-700">Student / Learner</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">Access courses, tasks & certificates</p>
                            </div>
                            <i class="fa-solid fa-arrow-right text-[10px] text-slate-300 group-hover:text-emerald-500 ml-auto transition"></i>
                        </a>
                        <a href="{{ route('campus.login') }}" class="flex items-center gap-3 px-4 py-3.5 hover:bg-teal-50 transition group border-t border-slate-100">
                            <div class="w-9 h-9 rounded-xl bg-teal-100 group-hover:bg-teal-200 flex items-center justify-center flex-shrink-0 transition">
                                <i class="fa-solid fa-graduation-cap text-teal-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm group-hover:text-teal-700">Campus Student</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">College academic portal for students</p>
                            </div>
                            <i class="fa-solid fa-arrow-right text-[10px] text-slate-300 group-hover:text-teal-500 ml-auto transition"></i>
                        </a>
                        <a href="{{ route('college.login') }}" class="flex items-center gap-3 px-4 py-3.5 hover:bg-indigo-50 transition group border-t border-slate-100">
                            <div class="w-9 h-9 rounded-xl bg-indigo-100 group-hover:bg-indigo-200 flex items-center justify-center flex-shrink-0 transition">
                                <i class="fa-solid fa-building-columns text-indigo-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm group-hover:text-indigo-700">Institute Portal</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">Manage your institution & students</p>
                            </div>
                            <i class="fa-solid fa-arrow-right text-[10px] text-slate-300 group-hover:text-indigo-500 ml-auto transition"></i>
                        </a>
                        <div class="p-3 bg-slate-50 border-t border-slate-100">
                            <a href="{{ route('register') }}"
                               class="flex items-center justify-center gap-2 w-full py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                                <i class="fa-solid fa-user-plus text-[10px]"></i> New here? Register Free
                            </a>
                        </div>
                    </div>
                </div>
                <a href="{{ route('register') }}"
                   class="flex items-center gap-2.5 px-5 py-2.5 rounded-2xl btn-green text-sm font-bold shadow-lg shadow-emerald-500/30 group">
                    <span class="w-7 h-7 rounded-xl bg-white/20 group-hover:bg-white/30 flex items-center justify-center transition flex-shrink-0">
                        <i class="fa-solid fa-user-plus text-white text-xs"></i>
                    </span>
                    <span class="hidden sm:inline">Register Free</span>
                    <span class="sm:hidden">Register</span>
                </a>
            @endauth
            <button id="mob-btn" class="md:hidden w-10 h-10 rounded-xl bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 flex items-center justify-center text-slate-600 transition border border-slate-200">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
        </div>
    </div>

    {{-- Mobile Nav --}}
    <div id="mob-nav" class="hidden md:hidden px-4 pb-4 pt-1 space-y-1 bg-white border-t border-slate-100">
        <a href="{{ route('courses.public') }}" class="block py-2.5 px-3 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">Courses</a>
        <a href="#categories" class="block py-2.5 px-3 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">Categories</a>
        <a href="#features" class="block py-2.5 px-3 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">Features</a>
        <a href="#portals" class="block py-2.5 px-3 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">Portals</a>
        @guest
        <div class="pt-2 pb-1 border-t border-slate-100">
            <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 px-3 mb-2">Login As</p>
            <a href="{{ route('login') }}" class="flex items-center gap-2.5 py-2.5 px-3 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 transition">
                <i class="fa-solid fa-user-graduate text-emerald-600 text-xs w-4 text-center"></i> Student Login
            </a>
            <a href="{{ route('campus.login') }}" class="flex items-center gap-2.5 py-2.5 px-3 rounded-xl text-sm font-semibold text-slate-700 hover:bg-teal-50 transition">
                <i class="fa-solid fa-graduation-cap text-teal-600 text-xs w-4 text-center"></i> Campus Student
            </a>
            <a href="{{ route('college.login') }}" class="flex items-center gap-2.5 py-2.5 px-3 rounded-xl text-sm font-semibold text-slate-700 hover:bg-indigo-50 transition">
                <i class="fa-solid fa-building-columns text-indigo-600 text-xs w-4 text-center"></i> Institute Portal
            </a>
            <a href="{{ route('register') }}" class="mt-2 block py-2.5 px-3 rounded-xl text-sm font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 transition">
                <i class="fa-solid fa-user-plus text-xs mr-1"></i> Register Free
            </a>
        </div>
        @endguest
        @auth
        <a href="{{ route('dashboard') }}" class="block py-2.5 px-3 rounded-xl text-sm font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 transition">My Dashboard</a>
        @endauth
    </div>
</header>


{{-- ══════════════════════════════════════════════════════════
     MARQUEE — Skills ticker
══════════════════════════════════════════════════════════ --}}
<div class="py-2.5 overflow-hidden border-b border-slate-100 bg-white">
    <div class="marquee-track gap-3 px-2">
        @php
        $skills = [
            ['label'=>'HTML & CSS','c'=>'bg-orange-100 text-orange-700 border-orange-200'],
            ['label'=>'JavaScript','c'=>'bg-yellow-100 text-yellow-700 border-yellow-200'],
            ['label'=>'React','c'=>'bg-sky-100 text-sky-700 border-sky-200'],
            ['label'=>'Node.js','c'=>'bg-green-100 text-green-700 border-green-200'],
            ['label'=>'Python','c'=>'bg-blue-100 text-blue-700 border-blue-200'],
            ['label'=>'Machine Learning','c'=>'bg-violet-100 text-violet-700 border-violet-200'],
            ['label'=>'UI/UX Design','c'=>'bg-pink-100 text-pink-700 border-pink-200'],
            ['label'=>'Data Science','c'=>'bg-teal-100 text-teal-700 border-teal-200'],
            ['label'=>'Mobile Apps','c'=>'bg-indigo-100 text-indigo-700 border-indigo-200'],
            ['label'=>'Marketing','c'=>'bg-amber-100 text-amber-700 border-amber-200'],
            ['label'=>'Vue.js','c'=>'bg-emerald-100 text-emerald-700 border-emerald-200'],
            ['label'=>'TypeScript','c'=>'bg-blue-100 text-blue-700 border-blue-200'],
            ['label'=>'SQL','c'=>'bg-rose-100 text-rose-700 border-rose-200'],
            ['label'=>'Docker','c'=>'bg-cyan-100 text-cyan-700 border-cyan-200'],
            ['label'=>'REST APIs','c'=>'bg-lime-100 text-lime-700 border-lime-200'],
            ['label'=>'Flutter','c'=>'bg-sky-100 text-sky-700 border-sky-200'],
            ['label'=>'TailwindCSS','c'=>'bg-teal-100 text-teal-700 border-teal-200'],
            ['label'=>'Laravel','c'=>'bg-red-100 text-red-700 border-red-200'],
        ];
        @endphp
        @foreach(array_merge($skills, $skills) as $s)
        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border text-[11px] font-bold whitespace-nowrap {{ $s['c'] }}">
            <i class="fa-solid fa-circle text-[5px]"></i>{{ $s['label'] }}
        </span>
        @endforeach
    </div>
</div>


{{-- ══════════════════════════════════════════════════════════
     HERO SECTION — Redesigned with mesh gradient + split layout
══════════════════════════════════════════════════════════ --}}
<section class="relative min-h-[94vh] flex items-center overflow-hidden"
         style="background: linear-gradient(145deg, #f0fdf4 0%, #ecfdf5 25%, #f0fdfa 55%, #eff6ff 100%);">

    {{-- Animated mesh blobs --}}
    <div class="mesh-blob absolute -top-40 -left-40 w-[600px] h-[600px] pointer-events-none opacity-50"
         style="background: radial-gradient(circle at center, rgba(52,211,153,0.35) 0%, rgba(16,185,129,0.1) 50%, transparent 75%); filter: blur(60px);"></div>
    <div class="mesh-blob-2 absolute -bottom-40 -right-20 w-[700px] h-[700px] pointer-events-none opacity-40"
         style="background: radial-gradient(circle at center, rgba(79,70,229,0.2) 0%, rgba(14,165,233,0.1) 50%, transparent 75%); filter: blur(70px);"></div>
    <div class="absolute top-1/4 right-1/3 w-56 h-56 pointer-events-none opacity-25"
         style="background: radial-gradient(circle, rgba(245,158,11,0.5) 0%, transparent 70%); filter: blur(35px);"></div>

    {{-- Dot grid pattern --}}
    <div class="absolute inset-0 pointer-events-none opacity-[0.035]"
         style="background-image: radial-gradient(#059669 1px, transparent 1px); background-size: 32px 32px;"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 w-full">
        <div class="grid lg:grid-cols-5 gap-10 lg:gap-16 items-center">

            {{-- LEFT: Hero Content (3/5) --}}
            <div class="lg:col-span-3 text-center lg:text-left">

                {{-- Badge --}}
                <div class="inline-flex items-center gap-2.5 bg-white border border-emerald-100 rounded-full px-4 py-2 mb-7 shadow-sm shadow-emerald-100">
                    <span class="flex items-center justify-center w-5 h-5 rounded-full bg-gradient-to-br from-emerald-500 to-teal-500">
                        <i class="fa-solid fa-star text-white text-[9px]"></i>
                    </span>
                    <span class="text-xs font-bold text-emerald-800 tracking-wide">{{ $totalCourses }}+ Expert-Crafted Courses</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 glow-pulse"></span>
                </div>

                {{-- Headline --}}
                <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-black font-outfit leading-[1.08] mb-5 tracking-tight">
                    <span class="text-slate-900">Master Skills.</span><br>
                    <span class="grad-text">Shape Your</span><br>
                    <span class="text-slate-900 text-3xl sm:text-4xl lg:text-5xl">Career Future.</span>
                </h1>

                <p class="text-slate-500 text-base sm:text-lg leading-relaxed mb-8 max-w-xl mx-auto lg:mx-0">
                    India's smartest LMS platform — from web dev to AI, free certificates to campus exams. Start learning today, land the job tomorrow.
                </p>

                {{-- CTA Buttons --}}
                <div class="flex flex-wrap gap-3 justify-center lg:justify-start mb-8">
                    <a href="{{ route('courses.public') }}"
                       class="btn-green px-7 py-3.5 text-sm flex items-center gap-2.5 group">
                        <i class="fa-solid fa-compass text-sm"></i>
                        <span>Explore All Courses</span>
                        <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    @guest
                    <a href="{{ route('register') }}"
                       class="btn-white px-7 py-3.5 text-sm flex items-center gap-2.5">
                        <i class="fa-solid fa-user-plus text-sm"></i>
                        <span>Join for Free</span>
                    </a>
                    @endguest
                    @auth
                    <a href="{{ route('dashboard') }}"
                       class="btn-white px-7 py-3.5 text-sm flex items-center gap-2.5">
                        <i class="fa-solid fa-gauge-high text-sm"></i>
                        <span>My Dashboard</span>
                    </a>
                    @endauth
                </div>

                {{-- Trust signals --}}
                <div class="flex flex-wrap items-center gap-4 justify-center lg:justify-start text-xs text-slate-500 font-semibold mb-8">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-emerald-500"></i> Free Certificates</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-emerald-500"></i> No Credit Card</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-emerald-500"></i> Self-Paced</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-emerald-500"></i> LJ University</span>
                </div>

                {{-- Emoji feedback teaser (new) --}}
                <div class="inline-flex items-center gap-3 bg-white border border-slate-100 rounded-2xl px-5 py-3 shadow-sm">
                    <div class="flex -space-x-1">
                        @foreach(['😞','😕','😐','😊','🤩'] as $em)
                        <span class="text-xl leading-none">{{ $em }}</span>
                        @endforeach
                    </div>
                    <div class="border-l border-slate-100 pl-3">
                        <p class="text-xs font-bold text-slate-700">Students Love It</p>
                        <p class="text-[10px] text-slate-400">Rate every course you complete</p>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Visual Cards (2/5) --}}
            <div class="hidden lg:flex lg:col-span-2 flex-col gap-4">

                {{-- Main learning card --}}
                <div class="float-card p-5 float-anim">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">My Learning Path</p>
                            <p class="font-black text-slate-800 text-sm mt-0.5">Full Stack Development</p>
                        </div>
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-md">
                            <i class="fa-solid fa-code text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="flex justify-between text-xs font-semibold mb-2">
                            <span class="text-slate-500">Overall Progress</span>
                            <span class="text-emerald-600 font-bold">68%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500" style="width:68%"></div>
                        </div>
                    </div>
                    @php
                    $lessons = [
                        ['icon'=>'fa-html5','color'=>'bg-orange-100 text-orange-600','label'=>'HTML & CSS Fundamentals','done'=>true],
                        ['icon'=>'fa-js','color'=>'bg-yellow-100 text-yellow-600','label'=>'JavaScript Essentials','done'=>true],
                        ['icon'=>'fa-react','color'=>'bg-sky-100 text-sky-600','label'=>'React & Next.js','active'=>true],
                        ['icon'=>'fa-database','color'=>'bg-indigo-100 text-indigo-600','label'=>'Backend & Databases'],
                    ];
                    @endphp
                    <div class="space-y-2 mb-4">
                        @foreach($lessons as $l)
                        <div class="flex items-center gap-3 p-2.5 rounded-xl {{ isset($l['active']) ? 'bg-emerald-50 border border-emerald-100' : 'bg-slate-50' }}">
                            <div class="w-7 h-7 rounded-lg {{ $l['color'] }} flex items-center justify-center text-xs flex-shrink-0">
                                <i class="fa-brands {{ $l['icon'] }}"></i>
                            </div>
                            <p class="text-xs font-semibold text-slate-700 flex-1">{{ $l['label'] }}</p>
                            @if(!empty($l['done']))
                                <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                            @elseif(!empty($l['active']))
                                <span class="text-[8px] bg-emerald-500 text-white px-1.5 py-0.5 rounded-full font-bold">LIVE</span>
                            @else
                                <i class="fa-regular fa-circle text-slate-300 text-sm"></i>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <button class="w-full btn-green py-2.5 text-xs flex items-center justify-center gap-2">
                        <i class="fa-solid fa-play-circle"></i> Continue Learning
                    </button>
                </div>

                {{-- Floating mini cards --}}
                <div class="grid grid-cols-2 gap-3">
                    <div class="float-card p-4 float-anim-2 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-award text-amber-500 text-base"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-semibold">New Certificate</p>
                            <p class="text-xs font-bold text-slate-800">Just Earned! 🎉</p>
                        </div>
                    </div>
                    <div class="float-card p-4 float-anim flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-users text-emerald-600 text-base"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-semibold">Active Learners</p>
                            <p class="text-xs font-bold text-slate-800">1,200+ 🚀</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════════════════════
     STATS BAR
══════════════════════════════════════════════════════════ --}}
<div class="stat-bar py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach([
                ['val'=>$totalCourses.'+', 'label'=>'Courses Available', 'icon'=>'fa-book-open'],
                ['val'=>'Expert',          'label'=>'Instructors',       'icon'=>'fa-chalkboard-user'],
                ['val'=>'Free',            'label'=>'Certificates',      'icon'=>'fa-award'],
                ['val'=>'24/7',            'label'=>'Support Access',    'icon'=>'fa-headset'],
            ] as $s)
            <div class="counter-card p-5 text-center">
                <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid {{ $s['icon'] }} text-emerald-300 text-lg"></i>
                </div>
                <p class="text-3xl font-black text-white font-outfit">{{ $s['val'] }}</p>
                <p class="text-emerald-300/80 text-[10px] font-bold uppercase tracking-wider mt-1">{{ $s['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>


{{-- ══════════════════════════════════════════════════════════
     HOW IT WORKS (New Section)
══════════════════════════════════════════════════════════ --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="inline-flex items-center gap-2 bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-bold px-3.5 py-1.5 rounded-full mb-4">
                <i class="fa-solid fa-map text-indigo-500"></i> Simple Steps
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 font-outfit tracking-tight">
                Get started in <span class="grad-text-purple">3 easy steps</span>
            </h2>
            <p class="text-slate-400 text-sm mt-3 max-w-xl mx-auto">From sign-up to certificate — the whole journey takes minutes to begin.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 relative">
            @php
            $steps = [
                ['n'=>'01','icon'=>'fa-user-plus','color'=>'from-emerald-500 to-teal-600','bg'=>'bg-emerald-50 border-emerald-100','title'=>'Create Free Account','desc'=>'Sign up in 30 seconds. No credit card required. Instant access to all free courses.','cta'=>'Register Now','href'=>route('register')],
                ['n'=>'02','icon'=>'fa-book-open','color'=>'from-violet-500 to-indigo-600','bg'=>'bg-violet-50 border-violet-100','title'=>'Pick Your Course','desc'=>'Browse our library of expert-designed courses. Filter by category, level, or duration.','cta'=>'Browse Courses','href'=>route('courses.public')],
                ['n'=>'03','icon'=>'fa-award','color'=>'from-amber-500 to-orange-500','bg'=>'bg-amber-50 border-amber-100','title'=>'Earn Your Certificate','desc'=>'Complete assignments or finish the video. Download your verified certificate instantly.','cta'=>'See Certificates','href'=>route('certificates.demo')],
            ];
            @endphp
            @foreach($steps as $i => $step)
            <div class="relative text-center group">
                {{-- Step number + icon --}}
                <div class="relative inline-flex mb-6 step-line" style="{{ $i < 2 ? '' : '' }}">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br {{ $step['color'] }} flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform duration-300 mx-auto relative">
                        <i class="fa-solid {{ $step['icon'] }} text-white text-2xl"></i>
                        <span class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-white border-2 border-slate-100 text-[9px] font-black text-slate-700 flex items-center justify-center shadow-sm">{{ $step['n'] }}</span>
                    </div>
                    @if($i < 2)
                    <div class="hidden md:block absolute top-8 left-full w-full h-0.5 bg-gradient-to-r from-emerald-200 to-transparent" style="margin-left:8px;width:calc(100% - 16px);"></div>
                    @endif
                </div>
                <h3 class="font-extrabold text-slate-900 text-base font-outfit mb-2">{{ $step['title'] }}</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-4 max-w-xs mx-auto">{{ $step['desc'] }}</p>
                <a href="{{ $step['href'] }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:text-emerald-700 transition group">
                    {{ $step['cta'] }} <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════════════════════
     CATEGORIES
══════════════════════════════════════════════════════════ --}}
<section id="categories" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-bold px-3.5 py-1.5 rounded-full mb-4">
                <i class="fa-solid fa-layer-group text-emerald-500"></i> Browse by Topic
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 font-outfit tracking-tight">
                What do you want to <span class="grad-text">learn today?</span>
            </h2>
            <p class="text-slate-400 text-sm mt-3 max-w-xl mx-auto">From beginner to expert — find courses in your area of interest.</p>
        </div>

        @php
        $cats = [
            ['name'=>'Web Development',    'icon'=>'fa-code',          'bg'=>'from-blue-500 to-indigo-600',    'count'=>'12+ courses'],
            ['name'=>'Data Science',       'icon'=>'fa-chart-bar',     'bg'=>'from-teal-500 to-cyan-600',      'count'=>'8+ courses'],
            ['name'=>'Design',             'icon'=>'fa-pen-nib',       'bg'=>'from-pink-500 to-rose-600',      'count'=>'6+ courses'],
            ['name'=>'AI & ML',            'icon'=>'fa-robot',         'bg'=>'from-violet-500 to-purple-600',  'count'=>'10+ courses'],
            ['name'=>'Mobile Development', 'icon'=>'fa-mobile-screen', 'bg'=>'from-orange-500 to-amber-500',   'count'=>'5+ courses'],
            ['name'=>'Marketing',          'icon'=>'fa-bullhorn',      'bg'=>'from-amber-500 to-yellow-500',   'count'=>'4+ courses'],
        ];
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($cats as $cat)
            <a href="{{ route('courses.public', ['category' => $cat['name']]) }}"
               class="group flex flex-col items-center gap-3 p-6 bg-white rounded-2xl border border-slate-100 hover:border-transparent hover:shadow-xl transition-all duration-300 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br {{ $cat['bg'] }} opacity-0 group-hover:opacity-5 transition-opacity duration-300"></div>
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $cat['bg'] }} flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <i class="fa-solid {{ $cat['icon'] }} text-white text-xl"></i>
                </div>
                <span class="text-xs font-bold text-slate-700 group-hover:text-slate-900 font-outfit uppercase tracking-wide leading-tight">{{ $cat['name'] }}</span>
                <span class="text-[10px] text-slate-400 font-medium">{{ $cat['count'] }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════════════════════
     FEATURED COURSES
══════════════════════════════════════════════════════════ --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-12 gap-4">
            <div>
                <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-bold px-3.5 py-1.5 rounded-full mb-4">
                    <i class="fa-solid fa-fire text-orange-500"></i> Trending Now
                </span>
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 font-outfit tracking-tight">Featured <span class="grad-text">Courses</span></h2>
            </div>
            <a href="{{ route('courses.public') }}"
               class="btn-green px-5 py-2.5 text-xs flex items-center gap-2 flex-shrink-0">
                See All Courses <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @php
        $gradMap = [
            'Web Development'    => ['from-blue-500','to-indigo-600'],
            'Data Science'       => ['from-teal-500','to-cyan-600'],
            'Design'             => ['from-pink-500','to-rose-600'],
            'AI & ML'            => ['from-violet-500','to-purple-600'],
            'Mobile Development' => ['from-orange-500','to-amber-500'],
            'Marketing'          => ['from-amber-500','to-yellow-500'],
        ];
        @endphp
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($featuredCourses as $course)
            @php $g = $gradMap[$course->category] ?? ['from-emerald-500','to-teal-600']; @endphp
            <a href="{{ route('courses.show', $course) }}" class="course-card group flex flex-col">
                <div class="h-48 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br {{ $g[0] }} {{ $g[1] }}"></div>
                    <div class="absolute inset-0 opacity-10"
                         style="background-image:radial-gradient(circle, rgba(255,255,255,0.8) 1px, transparent 1px);background-size:20px 20px;"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <i class="fa-solid fa-play-circle text-white/25 group-hover:text-white/50 text-6xl transition-all duration-300 group-hover:scale-110"></i>
                    </div>
                    <div class="absolute top-3 left-3">
                        <span class="bg-white/90 backdrop-blur-sm text-slate-800 text-[10px] font-bold uppercase tracking-wide px-2.5 py-1 rounded-lg">{{ $course->category }}</span>
                    </div>
                    @if(!$course->price || $course->price == 0)
                    <div class="absolute top-3 right-3">
                        <span class="bg-emerald-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg">FREE</span>
                    </div>
                    @endif
                    <div class="absolute bottom-3 left-3">
                        <span class="bg-black/40 backdrop-blur-sm text-white text-[10px] font-semibold px-2.5 py-1 rounded-lg flex items-center gap-1">
                            <i class="fa-solid fa-signal text-[9px]"></i> {{ $course->level ?? 'All Levels' }}
                        </span>
                    </div>
                </div>
                <div class="p-5 flex flex-col flex-1 bg-white">
                    <h3 class="font-bold text-slate-800 text-sm leading-snug mb-2 group-hover:text-emerald-700 transition line-clamp-2">{{ $course->title }}</h3>
                    <p class="text-slate-400 text-[11px] leading-relaxed mb-3 line-clamp-2 flex-1">
                        {{ $course->short_description ?? \Illuminate\Support\Str::limit(strip_tags($course->description ?? ''), 90) }}
                    </p>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center flex-shrink-0">
                            <span class="text-white text-[9px] font-bold">{{ strtoupper(substr($course->instructor_name ?? 'I', 0, 1)) }}</span>
                        </div>
                        <p class="text-slate-500 text-[11px] font-semibold truncate">{{ $course->instructor_name ?? 'Instructor' }}</p>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                        <div class="flex items-center gap-3 text-[11px] text-slate-400 font-medium">
                            <span class="flex items-center gap-1"><i class="fa-solid fa-clock text-emerald-500"></i> {{ $course->duration_hours ?? 0 }}h</span>
                        </div>
                        <span class="font-extrabold text-sm {{ (!$course->price || $course->price == 0) ? 'text-emerald-600' : 'text-slate-800' }}">
                            {{ (!$course->price || $course->price == 0) ? 'Free' : '₹'.number_format($course->price) }}
                        </span>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-3 text-center py-20">
                <i class="fa-solid fa-book-open text-slate-200 text-5xl mb-4 block"></i>
                <p class="text-slate-400 font-semibold">No courses published yet. Coming soon!</p>
            </div>
            @endforelse
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════════════════════
     FEATURES
══════════════════════════════════════════════════════════ --}}
<section id="features" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-bold px-3.5 py-1.5 rounded-full mb-4">
                <i class="fa-solid fa-sparkles text-amber-500"></i> Why Choose Us
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 font-outfit tracking-tight">
                Everything you need to <span class="grad-text">grow fast</span>
            </h2>
            <p class="text-slate-400 text-sm mt-3 max-w-xl mx-auto">Built for real learners with real goals. No fluff — just features that work.</p>
        </div>

        @php
        $features = [
            ['bg'=>'from-emerald-500 to-teal-600',  'icon'=>'fa-laptop-code',    'title'=>'Learn Anywhere',     'desc'=>'Access all courses on any device — mobile, tablet, or desktop. Learn at your pace, anytime.'],
            ['bg'=>'from-violet-500 to-purple-600',  'icon'=>'fa-award',          'title'=>'Free Certificates',  'desc'=>'Earn verified completion certificates to showcase your skills on LinkedIn and resumes.'],
            ['bg'=>'from-amber-500 to-orange-500',   'icon'=>'fa-bolt',           'title'=>'Fast-Track Learning','desc'=>'Structured curriculum designed to get you job-ready in weeks, not months.'],
            ['bg'=>'from-rose-500 to-pink-600',      'icon'=>'fa-headset',        'title'=>'24/7 Support',       'desc'=>'Live chat and dedicated support team always available to help you succeed.'],
            ['bg'=>'from-blue-500 to-indigo-600',    'icon'=>'fa-chart-line',     'title'=>'Progress Tracking',  'desc'=>'Real-time analytics dashboard tracks your progress, scores, and achievements.'],
            ['bg'=>'from-teal-500 to-cyan-600',      'icon'=>'fa-users',          'title'=>'Expert Instructors', 'desc'=>'Learn from industry professionals with real-world experience and proven track records.'],
        ];
        @endphp

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($features as $f)
            <div class="feat-card bg-white border border-slate-100 hover:border-transparent hover:shadow-xl group">
                <div class="absolute inset-0 bg-gradient-to-br {{ $f['bg'] }} opacity-0 group-hover:opacity-[0.04] rounded-2xl transition-opacity duration-300 pointer-events-none"></div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br {{ $f['bg'] }} flex items-center justify-center mb-4 shadow-lg">
                    <i class="fa-solid {{ $f['icon'] }} text-white text-lg"></i>
                </div>
                <h3 class="font-extrabold text-slate-900 text-base font-outfit mb-2">{{ $f['title'] }}</h3>
                <p class="text-slate-500 text-sm leading-relaxed">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════════════════════
     PORTALS SECTION (New)
══════════════════════════════════════════════════════════ --}}
<section id="portals" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="inline-flex items-center gap-2 bg-teal-50 text-teal-700 border border-teal-100 text-xs font-bold px-3.5 py-1.5 rounded-full mb-4">
                <i class="fa-solid fa-building-columns text-teal-500"></i> Multi-Portal Platform
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 font-outfit tracking-tight">
                One platform, <span class="grad-text">every learner</span>
            </h2>
            <p class="text-slate-400 text-sm mt-3 max-w-xl mx-auto">Whether you're a student, a college, or an institute — we have a dedicated portal for you.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            {{-- Student Portal --}}
            <div class="portal-card border border-emerald-100 group">
                <div class="h-40 bg-gradient-to-br from-emerald-500 via-teal-500 to-emerald-600 relative overflow-hidden flex items-center justify-center">
                    <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 1px 1px,white 1px,transparent 0);background-size:24px 24px;"></div>
                    <i class="fa-solid fa-user-graduate text-white/30 text-7xl group-hover:scale-110 transition-transform duration-300"></i>
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/20 border border-white/20 text-white text-[9px] font-black px-2.5 py-1 rounded-lg uppercase tracking-widest backdrop-blur-sm">Most Popular</span>
                    </div>
                </div>
                <div class="p-6 bg-white">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <i class="fa-solid fa-user-graduate text-emerald-600 text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-sm font-outfit">Student Portal</h3>
                            <p class="text-xs text-slate-400">For individual learners</p>
                        </div>
                    </div>
                    <ul class="space-y-1.5 mb-4">
                        @foreach(['Browse & enroll in courses','Submit assignments & get graded','Download certificates','Track progress & analytics'] as $item)
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-[10px] flex-shrink-0"></i> {{ $item }}
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('register') }}" class="btn-green block text-center py-2.5 text-xs">
                        <i class="fa-solid fa-user-plus mr-1.5"></i> Join as Student
                    </a>
                </div>
            </div>

            {{-- Campus Portal --}}
            <div class="portal-card border border-teal-100 group">
                <div class="h-40 bg-gradient-to-br from-teal-500 via-cyan-500 to-sky-600 relative overflow-hidden flex items-center justify-center">
                    <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 1px 1px,white 1px,transparent 0);background-size:24px 24px;"></div>
                    <i class="fa-solid fa-graduation-cap text-white/30 text-7xl group-hover:scale-110 transition-transform duration-300"></i>
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/20 border border-white/20 text-white text-[9px] font-black px-2.5 py-1 rounded-lg uppercase tracking-widest backdrop-blur-sm">College Students</span>
                    </div>
                </div>
                <div class="p-6 bg-white">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-100 flex items-center justify-center">
                            <i class="fa-solid fa-graduation-cap text-teal-600 text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-sm font-outfit">Campus Portal</h3>
                            <p class="text-xs text-slate-400">For college students</p>
                        </div>
                    </div>
                    <ul class="space-y-1.5 mb-4">
                        @foreach(['Access college-assigned courses','Take live online exams','View leaderboard & rankings','Get campus certificates'] as $item)
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i class="fa-solid fa-circle-check text-teal-500 text-[10px] flex-shrink-0"></i> {{ $item }}
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('campus.login') }}" class="block text-center py-2.5 text-xs font-bold rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 text-white hover:from-teal-600 hover:to-cyan-700 transition shadow-md shadow-teal-500/20">
                        <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Campus Login
                    </a>
                </div>
            </div>

            {{-- Institute Portal --}}
            <div class="portal-card border border-indigo-100 group">
                <div class="h-40 bg-gradient-to-br from-indigo-500 via-violet-500 to-purple-600 relative overflow-hidden flex items-center justify-center">
                    <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 1px 1px,white 1px,transparent 0);background-size:24px 24px;"></div>
                    <i class="fa-solid fa-building-columns text-white/30 text-7xl group-hover:scale-110 transition-transform duration-300"></i>
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/20 border border-white/20 text-white text-[9px] font-black px-2.5 py-1 rounded-lg uppercase tracking-widest backdrop-blur-sm">For Institutes</span>
                    </div>
                </div>
                <div class="p-6 bg-white">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center">
                            <i class="fa-solid fa-building-columns text-indigo-600 text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-sm font-outfit">Institute Portal</h3>
                            <p class="text-xs text-slate-400">For colleges & institutes</p>
                        </div>
                    </div>
                    <ul class="space-y-1.5 mb-4">
                        @foreach(['Manage all your students','Create & schedule exams','View performance analytics','Publish official results'] as $item)
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i class="fa-solid fa-circle-check text-indigo-500 text-[10px] flex-shrink-0"></i> {{ $item }}
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('college.login') }}" class="block text-center py-2.5 text-xs font-bold rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 text-white hover:from-indigo-600 hover:to-violet-700 transition shadow-md shadow-indigo-500/20">
                        <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Institute Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════════════════════
     FEEDBACK / TESTIMONIALS (New)
══════════════════════════════════════════════════════════ --}}
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-flex items-center gap-2 bg-violet-50 text-violet-700 border border-violet-100 text-xs font-bold px-3.5 py-1.5 rounded-full mb-4">
                <i class="fa-solid fa-star text-violet-500"></i> Learner Voices
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 font-outfit tracking-tight">
                What our students <span class="grad-text-purple">say about us</span>
            </h2>
            <p class="text-slate-400 text-sm mt-3 max-w-xl mx-auto">Real feedback from real learners who completed courses on our platform.</p>

            {{-- Emoji rating bar --}}
            <div class="flex items-center justify-center gap-4 mt-6">
                @foreach(['😞'=>'Poor','😕'=>'Fair','😐'=>'Okay','😊'=>'Good','🤩'=>'Excellent'] as $emoji => $label)
                <div class="flex flex-col items-center gap-1">
                    <span class="text-2xl {{ $emoji === '🤩' ? 'emoji-bounce' : '' }}">{{ $emoji }}</span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wide">{{ $label }}</span>
                </div>
                @endforeach
                <div class="border-l border-slate-200 pl-4 ml-2 text-left">
                    <p class="text-xs font-black text-slate-700">Rate every course</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">After completion — 5 emoji ratings</p>
                </div>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @php
            $testimonials = [
                ['name'=>'Priya Shah',      'role'=>'Web Developer',    'avatar'=>'P', 'color'=>'from-emerald-500 to-teal-600',    'emoji'=>'🤩', 'rating'=>5, 'text'=>'Learning Curve completely changed my career path. The courses are structured perfectly and the free certificates are a great bonus for my portfolio!'],
                ['name'=>'Arjun Mehta',     'role'=>'Data Science Intern','avatar'=>'A','color'=>'from-violet-500 to-purple-600',  'emoji'=>'🤩', 'rating'=>5, 'text'=>'The campus exam system is incredible. Live timers, automatic scoring, and instant result cards — this is what modern education should look like.'],
                ['name'=>'Sneha Patel',     'role'=>'UI/UX Designer',   'avatar'=>'S', 'color'=>'from-pink-500 to-rose-600',      'emoji'=>'😊', 'rating'=>4, 'text'=>'I enrolled on the Design course and completed it in 2 weeks. The video quality and assignment feedback were both excellent!'],
                ['name'=>'Rahul Joshi',     'role'=>'Campus Student',   'avatar'=>'R', 'color'=>'from-blue-500 to-indigo-600',    'emoji'=>'🤩', 'rating'=>5, 'text'=>'As a campus student, I love the exam portal. The live leaderboard after results makes it exciting and competitive in a healthy way.'],
                ['name'=>'Kavya Reddy',     'role'=>'Marketing Student','avatar'=>'K', 'color'=>'from-amber-500 to-orange-500',   'emoji'=>'😊', 'rating'=>4, 'text'=>'The marketing courses are very practical. I applied what I learned directly to my internship projects. Highly recommended!'],
                ['name'=>'Devansh Kumar',   'role'=>'Full Stack Dev',   'avatar'=>'D', 'color'=>'from-teal-500 to-cyan-600',     'emoji'=>'🤩', 'rating'=>5, 'text'=>'From React to Laravel — everything is covered so well. The progress tracker keeps me motivated and the certificate PDF looks very professional.'],
            ];
            @endphp
            @foreach($testimonials as $t)
            <div class="testi-card">
                {{-- Stars --}}
                <div class="flex items-center gap-1 mb-3">
                    @for($i = 0; $i < $t['rating']; $i++)
                    <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                    @endfor
                    <span class="text-lg ml-1">{{ $t['emoji'] }}</span>
                </div>
                <p class="text-slate-600 text-sm leading-relaxed mb-4">"{{ $t['text'] }}"</p>
                <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br {{ $t['color'] }} flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                        {{ $t['avatar'] }}
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-800">{{ $t['name'] }}</p>
                        <p class="text-[10px] text-slate-400">{{ $t['role'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════════════════════
     CTA BANNER (Guests only)
══════════════════════════════════════════════════════════ --}}
@guest
<section class="py-20 relative overflow-hidden" style="background: linear-gradient(135deg, #064e3b 0%, #065f46 40%, #047857 70%, #059669 100%);">
    <div class="absolute inset-0 pointer-events-none">
        <div class="blob1 absolute -top-20 -right-20 w-80 h-80 opacity-20" style="background:radial-gradient(circle,rgba(52,211,153,0.8) 0%,transparent 70%);filter:blur(30px);"></div>
        <div class="blob2 absolute -bottom-20 -left-20 w-80 h-80 opacity-15" style="background:radial-gradient(circle,rgba(20,184,166,0.8) 0%,transparent 70%);filter:blur(40px);"></div>
        <div class="absolute inset-0 opacity-[0.04]"
             style="background-image:radial-gradient(circle, rgba(255,255,255,0.8) 1px, transparent 1px);background-size:32px 32px;"></div>
    </div>
    <div class="relative max-w-3xl mx-auto px-4 text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-white/10 border border-white/20 mb-6 mx-auto">
            <i class="fa-solid fa-rocket text-white text-3xl"></i>
        </div>
        <h2 class="text-3xl sm:text-5xl font-black text-white mb-4 font-outfit tracking-tight leading-tight">
            Start Your Journey<br><span style="color:#86efac;">Today. For Free.</span>
        </h2>
        <p class="text-emerald-200/80 text-base mb-10 max-w-lg mx-auto">
            Join thousands of learners worldwide. No credit card required — just create an account and start learning immediately.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('register') }}"
               class="px-9 py-4 rounded-2xl bg-white text-emerald-800 font-extrabold text-sm shadow-2xl hover:bg-emerald-50 transition flex items-center gap-2.5 group">
                <i class="fa-solid fa-user-plus"></i>
                Create Free Account
                <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
            </a>
            <a href="{{ route('courses.public') }}"
               class="px-9 py-4 rounded-2xl bg-white/10 border border-white/20 text-white font-bold text-sm hover:bg-white/20 transition flex items-center gap-2.5">
                <i class="fa-solid fa-compass"></i> Browse Courses
            </a>
        </div>
        <p class="text-emerald-400/70 text-xs mt-6">✓ Free forever &nbsp;·&nbsp; ✓ No hidden fees &nbsp;·&nbsp; ✓ Cancel anytime</p>
    </div>
</section>
@endguest


{{-- ══════════════════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════════════════ --}}
<footer class="bg-white border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            {{-- Brand --}}
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-md shadow-emerald-500/20">
                        <i class="fa-solid fa-graduation-cap text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="font-black text-slate-900 text-sm font-outfit">Learning Curve</p>
                        <p class="text-emerald-600 text-[10px] font-bold uppercase tracking-wider">Learn Without Limits</p>
                    </div>
                </div>
                <p class="text-slate-400 text-xs leading-relaxed max-w-xs">
                    India's smartest LMS platform powering student learning, campus exams, and institutional management — built at LJ University.
                </p>
            </div>

            {{-- Quick Links --}}
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Platform</p>
                <div class="space-y-2">
                    <a href="{{ route('courses.public') }}" class="block text-xs text-slate-500 hover:text-emerald-600 font-semibold transition">All Courses</a>
                    <a href="#categories" class="block text-xs text-slate-500 hover:text-emerald-600 font-semibold transition">Categories</a>
                    <a href="{{ route('certificates.demo') }}" class="block text-xs text-slate-500 hover:text-emerald-600 font-semibold transition">Demo Certificates</a>
                    <a href="{{ route('developers') }}" class="block text-xs text-slate-500 hover:text-emerald-600 font-semibold transition">Our Developers</a>
                </div>
            </div>

            {{-- Portals --}}
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Portals</p>
                <div class="space-y-2">
                    <a href="{{ route('login') }}" class="block text-xs text-slate-500 hover:text-emerald-600 font-semibold transition">Student Login</a>
                    <a href="{{ route('campus.login') }}" class="block text-xs text-slate-500 hover:text-teal-600 font-semibold transition">Campus Portal</a>
                    <a href="{{ route('college.login') }}" class="block text-xs text-slate-500 hover:text-indigo-600 font-semibold transition">Institute Portal</a>
                    <a href="{{ route('register') }}" class="block text-xs text-emerald-600 hover:text-emerald-700 font-bold transition">Register Free →</a>
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-xs text-slate-400 font-medium">© {{ date('Y') }} Learning Curve, LJ University. All rights reserved.</p>
            <div class="flex items-center gap-4 text-xs font-bold text-slate-400 uppercase tracking-wider">
                <span class="text-emerald-500 flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400 glow-pulse inline-block"></span> Platform Online</span>
            </div>
        </div>
    </div>
</footer>


@include('partials.ad-overlay')
@auth
@include('partials.ai-chatbot')
@endauth
@include('partials.global-loader')

<script>
// Mobile nav toggle
document.getElementById('mob-btn')?.addEventListener('click', () => {
    document.getElementById('mob-nav').classList.toggle('hidden');
});

// Smooth scroll anchors
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const t = document.querySelector(a.getAttribute('href'));
        if (t) { e.preventDefault(); t.scrollIntoView({ behavior:'smooth', block:'start' }); }
        document.getElementById('mob-nav')?.classList.add('hidden');
    });
});

// Login dropdown toggle
function toggleLoginDropdown() {
    const dropdown = document.getElementById('login-dropdown');
    const chevron  = document.getElementById('login-chevron');
    if (!dropdown) return;
    const isHidden = dropdown.classList.contains('hidden');
    dropdown.classList.toggle('hidden', !isHidden);
    if (chevron) chevron.style.transform = isHidden ? 'rotate(180deg)' : '';
}
document.addEventListener('click', (e) => {
    const wrap = document.getElementById('login-as-dropdown-wrap');
    const dropdown = document.getElementById('login-dropdown');
    if (wrap && dropdown && !wrap.contains(e.target)) {
        dropdown.classList.add('hidden');
        const chevron = document.getElementById('login-chevron');
        if (chevron) chevron.style.transform = '';
    }
});

// Navbar tagline cycling
(function() {
    const tags = ['LMS Portal', 'LJ University', 'Learn. Grow. Succeed.', 'Powered by Passion'];
    let idx = 0;
    const el = document.querySelector('.lc-tagline-slide');
    if (!el) return;
    setInterval(() => {
        el.style.transition = 'opacity 0.3s, transform 0.3s';
        el.style.opacity = '0';
        el.style.transform = 'translateY(-8px)';
        setTimeout(() => {
            idx = (idx + 1) % tags.length;
            el.textContent = tags[idx];
            el.style.transform = 'translateY(8px)';
            setTimeout(() => {
                el.style.transform = 'translateY(0)';
                el.style.opacity = '1';
            }, 50);
        }, 320);
    }, 2800);
})();

// Animate stats counter on scroll
(function() {
    const counters = document.querySelectorAll('.counter-num');
    if (!counters.length) return;
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.dataset.target, 10);
                if (isNaN(target)) return;
                let cur = 0;
                const step = Math.ceil(target / 60);
                const timer = setInterval(() => {
                    cur = Math.min(cur + step, target);
                    el.textContent = cur + (el.dataset.suffix || '');
                    if (cur >= target) clearInterval(timer);
                }, 25);
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.5 });
    counters.forEach(c => observer.observe(c));
})();
</script>
</body>
</html>
