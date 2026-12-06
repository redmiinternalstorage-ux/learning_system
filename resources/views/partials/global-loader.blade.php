{{--
    Learning Curve — Global Loading Overlay
    Real web logo (favicon.svg) based animated loader
    Include once in every layout just before </body>
--}}

{{-- Top slim progress bar --}}
<div id="loader-topbar"></div>

{{-- Full-screen overlay --}}
<div id="global-loader" role="status" aria-live="polite" aria-label="Loading">

    <div class="loader-card">

        {{-- Learning Curve Real Logo with Orbit Animation --}}
        <div class="lc-logo-wrap">
            {{-- Sparkle dots in orbit --}}
            <span class="lc-sparkle"></span>
            <span class="lc-sparkle"></span>
            <span class="lc-sparkle"></span>

            {{-- Orbit rings --}}
            <div class="lc-orbit-ring"></div>
            <div class="lc-orbit-ring-2"></div>

            {{-- REAL Logo Box — exact favicon.svg replica --}}
            <div class="lc-logo-box">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" width="44" height="44">
                    <defs>
                        <linearGradient id="lc-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#4f46e5"/>
                            <stop offset="100%" stop-color="#7c3aed"/>
                        </linearGradient>
                    </defs>
                    <!-- Background rounded square -->
                    <rect x="0" y="0" width="120" height="120" rx="32" fill="url(#lc-grad)"/>
                    <!-- Mortarboard diamond -->
                    <path d="M60,35 L95,50 L60,65 L25,50 Z" fill="#ffffff"/>
                    <!-- Cap base/neck -->
                    <path d="M42,57.8 L42,70 C42,76 48,80 60,80 C72,80 78,76 78,70 L78,57.8 L60,65.5 Z" fill="#ffffff" opacity="0.9"/>
                    <!-- Learning curve swoosh -->
                    <path d="M20,95 C45,105 75,105 100,95 C85,90 60,92 40,88 Z" fill="#ffffff" opacity="0.7"/>
                    <!-- Tassel string + ball -->
                    <path d="M60,50 L85,62 L85,75" stroke="#f1f5f9" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    <circle cx="85" cy="77" r="3.5" fill="#ffffff"/>
                </svg>
            </div>
        </div>

        {{-- Brand Name with real LC colors --}}
        <div class="lc-brand-row">
            <div class="lc-brand-name">
                Learning&nbsp;<span class="lc-name-purple">Curve</span>
                {{-- Blue tick --}}
                <svg class="lc-tick" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="8" cy="8" r="8" fill="#1D9BF0"/>
                    <path d="M4.5 8.5L6.8 10.8L11.5 5.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span class="lc-brand-sub">LMS Portal &bull; LJ University</span>
        </div>

        {{-- Signal bars --}}
        <div class="signal-bars">
            <div class="signal-bar"></div>
            <div class="signal-bar"></div>
            <div class="signal-bar"></div>
            <div class="signal-bar"></div>
            <div class="signal-bar"></div>
        </div>

        {{-- Text --}}
        <div class="loader-text-wrap">
            <div class="loader-title">
                <span id="loader-msg-title">Loading</span>
                <span class="loader-dots">
                    <span></span><span></span><span></span>
                </span>
            </div>
            <div class="loader-subtitle" id="loader-msg-sub">Please wait...</div>
        </div>

        {{-- Progress bar --}}
        <div class="loader-progress-track">
            <div class="loader-progress-bar" id="loader-progress-bar"></div>
        </div>

    </div>

</div>

{{-- Load loader assets --}}
<link rel="stylesheet" href="/css/loader.css">
<script src="/js/loader.js"></script>
