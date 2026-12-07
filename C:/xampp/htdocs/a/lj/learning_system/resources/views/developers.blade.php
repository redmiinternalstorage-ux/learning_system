@extends('layouts.app')
@section('title', 'Meet Our Developers — Learning Curve')

@section('content')
<div class="min-h-screen bg-slate-950 text-white relative overflow-hidden py-12 px-4 sm:px-6 lg:px-8">
  {{-- Background glow effects --}}
  <div class="absolute -top-40 -left-40 w-96 h-96 bg-indigo-600/20 rounded-full blur-[128px] pointer-events-none"></div>
  <div class="absolute top-1/2 -right-40 w-96 h-96 bg-emerald-600/20 rounded-full blur-[128px] pointer-events-none"></div>
  <div class="absolute -bottom-40 left-1/3 w-96 h-96 bg-purple-600/20 rounded-full blur-[128px] pointer-events-none"></div>

  <div class="max-w-7xl mx-auto space-y-12 relative z-10">

    {{-- Hero Section --}}
    <div class="text-center space-y-4 max-w-3xl mx-auto">
      <span class="px-4 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-widest bg-gradient-to-r from-emerald-500/20 to-indigo-500/20 text-emerald-300 border border-emerald-500/30 inline-block shadow-lg">
        <i class="fa-solid fa-code mr-1.5 text-emerald-400"></i> LJ University Engineers
      </span>
      <h1 class="text-4xl sm:text-5xl font-black font-outfit tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-white via-slate-100 to-slate-400">
        Meet Our Developers
      </h1>
      <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
        Crafted with passion, dedication, and technical excellence by <strong>5th Semester Computer Engineering Students</strong> at <strong>L.J. University (LJU)</strong>.
      </p>
    </div>

    {{-- 3 Developers Cards Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">

      {{-- Developer 1: Pratik Savaliya (Left) --}}
      <div class="glass rounded-3xl p-6 border border-white/10 hover:border-emerald-500/40 transition-all duration-300 flex flex-col justify-between group bg-slate-900/60 backdrop-blur-xl hover:-translate-y-2 shadow-2xl">
        <div class="space-y-5">
          {{-- Image Container --}}
          <div class="relative rounded-2xl overflow-hidden aspect-[4/5] bg-slate-800 border border-white/10 group-hover:border-emerald-500/50 transition">
            <img src="/images/developers/pratik.jpg" alt="Pratik Savaliya" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-80"></div>
            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between">
              <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-emerald-500/80 text-white backdrop-blur-md">
                1st Developer
              </span>
              <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-md border border-white/30">
                5th Sem · LJU
              </span>
            </div>
          </div>

          {{-- Title & Info --}}
          <div>
            <h2 class="text-2xl font-black text-white font-outfit group-hover:text-emerald-400 transition">
              Pratik Savaliya
            </h2>
            <p class="text-emerald-400 text-xs font-bold uppercase tracking-wider mt-0.5">
              Lead System Architect &amp; Backend Engineer
            </p>
            <p class="text-slate-400 text-xs mt-1 font-semibold flex items-center gap-1.5">
              <i class="fa-solid fa-graduation-cap text-emerald-400"></i> L.J. University (Semester V)
            </p>
          </div>

          {{-- Contribution Description --}}
          <div class="p-4 rounded-2xl bg-white/5 border border-white/10 text-slate-300 text-xs leading-relaxed">
            Architected the core Laravel system infrastructure, multi-department authentication gates (Main Admin, Staff, Finance), database schemas, security middlewares, and the daily staff attendance matrix.
          </div>
        </div>

        {{-- Signature Footer --}}
        <div class="pt-6 mt-6 border-t border-white/10 text-center">
          <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Digital Signature</p>
          <div class="h-16 flex items-center justify-center">
            <svg viewBox="0 0 280 60" class="w-56 h-14 opacity-90" xmlns="http://www.w3.org/2000/svg">
              <!-- Signature stroke for Pratik -->
              <path d="M18,42 C22,22 32,16 40,32 C46,42 52,20 65,30 C74,36 80,18 94,28 C108,38 118,15 132,26 C142,34 150,20 162,30 C172,38 185,20 198,30 C210,38 222,24 240,34" fill="none" stroke="#34d399" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M18,46 L242,46" stroke="#34d399" stroke-width="1" stroke-dasharray="3,3" opacity="0.4"/>
              <!-- Name in cursive style -->
              <text x="50" y="22" font-family="'Dancing Script','Brush Script MT',cursive" font-size="20" fill="#34d399" opacity="0.95">Pratik Savaliya</text>
            </svg>
          </div>
        </div>
      </div>

      {{-- Developer 2: Hani Boghara (Middle) --}}
      <div class="glass rounded-3xl p-6 border border-white/10 hover:border-indigo-500/40 transition-all duration-300 flex flex-col justify-between group bg-slate-900/60 backdrop-blur-xl hover:-translate-y-2 shadow-2xl md:-translate-y-3">
        <div class="space-y-5">
          {{-- Image Container --}}
          <div class="relative rounded-2xl overflow-hidden aspect-[4/5] bg-slate-800 border border-white/10 group-hover:border-indigo-500/50 transition">
            <img src="/images/developers/hani.jpg" alt="Hani Boghara" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-80"></div>
            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between">
              <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-indigo-600/80 text-white backdrop-blur-md">
                2nd Developer
              </span>
              <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-md border border-white/30">
                5th Sem · LJU
              </span>
            </div>
          </div>

          {{-- Title & Info --}}
          <div>
            <h2 class="text-2xl font-black text-white font-outfit group-hover:text-indigo-400 transition">
              Hani Boghara
            </h2>
            <p class="text-indigo-400 text-xs font-bold uppercase tracking-wider mt-0.5">
              Lead UI/UX Designer &amp; Frontend Architect
            </p>
            <p class="text-slate-400 text-xs mt-1 font-semibold flex items-center gap-1.5">
              <i class="fa-solid fa-graduation-cap text-indigo-400"></i> L.J. University (Semester V)
            </p>
          </div>

          {{-- Contribution Description --}}
          <div class="p-4 rounded-2xl bg-white/5 border border-white/10 text-slate-300 text-xs leading-relaxed">
            Designed the visual aesthetic system, rich glassmorphism UI components, dark/light theme engines, interactive dashboards for Main Admin, Staff, and Finance, and responsive layout structures.
          </div>
        </div>

        {{-- Signature Footer --}}
        <div class="pt-6 mt-6 border-t border-white/10 text-center">
          <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Digital Signature</p>
          <div class="h-16 flex items-center justify-center">
            <svg viewBox="0 0 280 60" class="w-56 h-14 opacity-90" xmlns="http://www.w3.org/2000/svg">
              <path d="M20,40 C28,18 42,12 52,30 C60,44 68,16 84,26 C98,36 112,14 126,24 C140,34 155,16 170,28 C182,38 196,18 215,30 C226,38 236,22 250,32" fill="none" stroke="#818cf8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M20,46 L252,46" stroke="#818cf8" stroke-width="1" stroke-dasharray="3,3" opacity="0.4"/>
              <text x="50" y="22" font-family="'Dancing Script','Brush Script MT',cursive" font-size="20" fill="#a5b4fc" opacity="0.95">Hani Boghara</text>
            </svg>
          </div>
        </div>
      </div>

      {{-- Developer 3: Arpit Kalathiya (Right) --}}
      <div class="glass rounded-3xl p-6 border border-white/10 hover:border-purple-500/40 transition-all duration-300 flex flex-col justify-between group bg-slate-900/60 backdrop-blur-xl hover:-translate-y-2 shadow-2xl">
        <div class="space-y-5">
          {{-- Image Container --}}
          <div class="relative rounded-2xl overflow-hidden aspect-[4/5] bg-slate-800 border border-white/10 group-hover:border-purple-500/50 transition">
            <img src="/images/developers/arpit.jpg" alt="Arpit Kalathiya" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-80"></div>
            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between">
              <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-purple-600/80 text-white backdrop-blur-md">
                3rd Developer
              </span>
              <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-md border border-white/30">
                5th Sem · LJU
              </span>
            </div>
          </div>

          {{-- Title & Info --}}
          <div>
            <h2 class="text-2xl font-black text-white font-outfit group-hover:text-purple-400 transition">
              Arpit Kalathiya
            </h2>
            <p class="text-purple-400 text-xs font-bold uppercase tracking-wider mt-0.5">
              Full Stack Developer &amp; System Integrator
            </p>
            <p class="text-slate-400 text-xs mt-1 font-semibold flex items-center gap-1.5">
              <i class="fa-solid fa-graduation-cap text-purple-400"></i> L.J. University (Semester V)
            </p>
          </div>

          {{-- Contribution Description --}}
          <div class="p-4 rounded-2xl bg-white/5 border border-white/10 text-slate-300 text-xs leading-relaxed">
            Engineered the real-time chat support system, support ticket transfer engine, automated email notifications (welcome, salary receipt, notices), and finance treasury calculations.
          </div>
        </div>

        {{-- Signature Footer --}}
        <div class="pt-6 mt-6 border-t border-white/10 text-center">
          <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Digital Signature</p>
          <div class="h-16 flex items-center justify-center">
            <svg viewBox="0 0 280 60" class="w-56 h-14 opacity-90" xmlns="http://www.w3.org/2000/svg">
              <path d="M18,38 C26,16 40,10 50,28 C58,42 66,14 82,24 C96,34 110,12 124,22 C138,32 152,14 168,26 C180,36 194,16 212,28 C224,36 238,20 254,30" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M18,46 L256,46" stroke="#c084fc" stroke-width="1" stroke-dasharray="3,3" opacity="0.4"/>
              <text x="42" y="22" font-family="'Dancing Script','Brush Script MT',cursive" font-size="20" fill="#d8b4fe" opacity="0.95">Arpit Kalathiya</text>
            </svg>
          </div>
        </div>
      </div>

    </div>

    {{-- Bottom Academic Banner --}}
    <div class="glass rounded-3xl p-6 text-center border border-white/10 max-w-3xl mx-auto space-y-2 bg-slate-900/40">
      <h3 class="font-extrabold text-white text-base font-outfit">
        🎓 L.J. University (LJU) — Computer Engineering Project
      </h3>
      <p class="text-slate-400 text-xs leading-relaxed">
        Developed by 5th Semester students <strong>Pratik Savaliya</strong>, <strong>Hani Boghara</strong>, and <strong>Arpit Kalathiya</strong> as a full-featured web application platform.
      </p>
    </div>

  </div>
</div>
@endsection
