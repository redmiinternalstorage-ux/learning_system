{{--
    Learning Curve — Global Loading Overlay
    Logo-based animated loader with LC branding
    Include once in every layout just before </body>
    Usage: @include('partials.global-loader')
--}}

{{-- Top slim progress bar --}}
<div id="loader-topbar"></div>

{{-- Full-screen overlay --}}
<div id="global-loader" role="status" aria-live="polite" aria-label="Loading">

    <div class="loader-card">

        {{-- Learning Curve Logo with Orbit Animation --}}
        <div class="lc-logo-wrap">
            {{-- Sparkle dots in orbit --}}
            <span class="lc-sparkle"></span>
            <span class="lc-sparkle"></span>
            <span class="lc-sparkle"></span>

            {{-- Orbit rings --}}
            <div class="lc-orbit-ring"></div>
            <div class="lc-orbit-ring-2"></div>

            {{-- Logo Box (Green with Graduation Cap SVG) --}}
            <div class="lc-logo-box">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" fill="none">
                    {{-- Graduation cap --}}
                    <path d="M60,28 L98,46 L60,64 L22,46 Z" fill="#ffffff"/>
                    <path d="M38,54 L38,69 C38,76 48,81 60,81 C72,81 82,76 82,69 L82,54 L60,65 Z" fill="#ffffff" opacity="0.9"/>
                    {{-- Tassel --}}
                    <path d="M60,46 L88,60 L88,74" stroke="#f0fdf4" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                    <circle cx="88" cy="76" r="3" fill="#ffffff"/>
                    {{-- Learning curve swoosh --}}
                    <path d="M20,96 C45,106 75,106 100,96 C85,91 60,93 40,89 Z" fill="#ffffff" opacity="0.6"/>
                </svg>
            </div>
        </div>

        {{-- Brand Name --}}
        <div class="lc-brand-row">
            <div class="lc-brand-name">
                Learning&nbsp;<span class="lc-name-green">Curve</span>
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
