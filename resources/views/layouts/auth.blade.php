<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>KostSobat – @yield('title', 'Auth')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ══════════════════════════════════════
           BASE RESET & FONTS
        ══════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0; padding: 0;
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            background: #f0f6ff;
        }

        /* ══════════════════════════════════════
           DESKTOP LAYOUT (>= 768px)
           Split: Left panel biru | Right form
        ══════════════════════════════════════ */
        .ks-page { display: flex; min-height: 100vh; }

        /* LEFT PANEL — Desktop only */
        .ks-left {
            display: none;
        }
        @media (min-width: 768px) {
            .ks-left {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                width: 45%;
                flex-shrink: 0;
                background: linear-gradient(160deg, #1e3a8a 0%, #1d4ed8 55%, #3b82f6 100%);
                position: relative;
                overflow: hidden;
                padding: 3rem 2.5rem;
            }
        }
        @media (min-width: 1024px) {
            .ks-left { width: 42%; }
        }

        /* Decorative circles on left panel */
        .ks-left-deco-1 {
            position: absolute; top: -80px; left: -80px;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.06); border-radius: 50%;
        }
        .ks-left-deco-2 {
            position: absolute; bottom: -60px; right: -60px;
            width: 240px; height: 240px;
            background: rgba(255,255,255,0.05); border-radius: 50%;
        }
        .ks-left-deco-3 {
            position: absolute; top: 50%; left: 20px;
            width: 100px; height: 100px;
            background: rgba(255,255,255,0.04); border-radius: 50%;
        }

        /* Floating illustration */
        @keyframes ks-float {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50%       { transform: translateY(-16px) rotate(2deg); }
        }
        .ks-illus-desktop { animation: ks-float 5s ease-in-out infinite; }

        .ks-left-title {
            color: #fff; font-size: 2rem; font-weight: 800;
            text-align: center; margin: 1.5rem 0 0.75rem;
            line-height: 1.25; position: relative;
        }
        .ks-left-sub {
            color: #bfdbfe; font-size: 0.95rem; text-align: center;
            line-height: 1.6; position: relative; max-width: 320px;
        }

        /* Feature pills on left panel */
        .ks-features {
            margin-top: 2rem; display: flex; flex-direction: column; gap: 0.75rem;
            position: relative; width: 100%;
        }
        .ks-feature-item {
            display: flex; align-items: center; gap: 0.75rem;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 12px; padding: 0.65rem 1rem;
        }
        .ks-feature-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .ks-feature-text { color: #e0f2fe; font-size: 0.82rem; font-weight: 500; }

        /* RIGHT PANEL — Form area */
        .ks-right {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        /* ══════════════════════════════════════
           MOBILE LAYOUT (< 768px)
           Full screen with header arc + card
        ══════════════════════════════════════ */
        .ks-mobile-header {
            background: linear-gradient(145deg, #1e3a8a 0%, #1d4ed8 50%, #3b82f6 100%);
            padding: 2.5rem 1.5rem 3.5rem;
            position: relative;
            overflow: visible;
            flex-shrink: 0;
        }
        .ks-mobile-header::after {
            content: '';
            position: absolute;
            bottom: -28px; left: -5%; right: -5%;
            height: 56px;
            background: linear-gradient(145deg, #1d4ed8 0%, #3b82f6 100%);
            border-radius: 0 0 60% 60%;
            z-index: 1;
        }
        @media (min-width: 768px) {
            .ks-mobile-header { display: none !important; }
        }

        .ks-mobile-deco-1 {
            position: absolute; top: -40px; right: -40px;
            width: 160px; height: 160px;
            background: rgba(255,255,255,0.07); border-radius: 50%;
        }
        @keyframes ks-float-m {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50%       { transform: translateY(-10px) rotate(2deg); }
        }
        .ks-illus-mobile {
            position: absolute; right: 1.5rem; top: 1rem;
            animation: ks-float-m 4s ease-in-out infinite;
        }

        /* ══════════════════════════════════════
           FORM CARD
        ══════════════════════════════════════ */
        /* Mobile: bottom-sheet card */
        .ks-form-card {
            background: #fff;
            border-radius: 32px 32px 0 0;
            flex: 1;
            padding: 2rem 1.5rem 2.5rem;
            margin-top: -2px;
            overflow-y: auto;
            scrollbar-width: none;
            position: relative;
            z-index: 2;
        }
        .ks-form-card::-webkit-scrollbar { display: none; }

        /* Desktop: centered card */
        @media (min-width: 768px) {
            .ks-right {
                align-items: center;
                justify-content: center;
                padding: 2rem;
                background: linear-gradient(135deg, #f0f6ff 0%, #e8f0fe 100%);
            }
            .ks-form-card {
                width: 100%;
                max-width: 500px;
                border-radius: 24px;
                padding: 2.5rem 2.5rem;
                box-shadow:
                    0 4px 6px -1px rgba(0,0,0,0.07),
                    0 20px 60px rgba(37,99,235,0.12),
                    0 0 0 1px rgba(37,99,235,0.06);
                margin: 0;
                flex: none;
            }
            /* Desktop top branding inside form card */
            .ks-desktop-brand {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                margin-bottom: 1.5rem;
                padding-bottom: 1.25rem;
                border-bottom: 1px solid #f1f5f9;
            }
            .ks-desktop-brand-logo {
                width: 40px; height: 40px;
                background: linear-gradient(135deg, #1d4ed8, #3b82f6);
                border-radius: 10px;
                display: flex; align-items: center; justify-content: center;
            }
            .ks-desktop-brand-text h2 {
                font-size: 1.1rem; font-weight: 800; color: #1e3a8a; margin: 0;
            }
            .ks-desktop-brand-text p {
                font-size: 0.75rem; color: #64748b; margin: 0;
            }
        }

        /* Hide desktop brand on mobile */
        .ks-desktop-brand { display: none; }
        @media (min-width: 768px) {
            .ks-desktop-brand { display: flex; }
        }

        /* ══════════════════════════════════════
           BRAND (mobile header)
        ══════════════════════════════════════ */
        .ks-brand {
            display: flex; align-items: center; gap: 0.5rem;
            margin-bottom: 0.4rem; position: relative; z-index: 2;
        }
        .ks-brand-name {
            color: #93c5fd; font-size: 0.72rem;
            font-weight: 700; letter-spacing: 0.1em;
        }
        .ks-title {
            color: #fff; font-size: 1.6rem; font-weight: 800;
            line-height: 1.2; margin: 0 0 0.3rem;
            position: relative; z-index: 2;
        }
        .ks-subtitle {
            color: #bfdbfe; font-size: 0.85rem; margin: 0;
            position: relative; z-index: 2;
        }

        /* Section title inside desktop form */
        .ks-form-title {
            font-size: 1.5rem; font-weight: 800;
            color: #1e3a8a; margin: 0 0 0.3rem;
        }
        .ks-form-subtitle {
            font-size: 0.85rem; color: #64748b; margin: 0 0 1.5rem;
        }

        /* ══════════════════════════════════════
           SEGMENTED CONTROL
        ══════════════════════════════════════ */
        .ks-seg {
            display: flex; background: #eff6ff;
            border: 1.5px solid #bfdbfe;
            border-radius: 14px; padding: 4px;
            position: relative; margin-bottom: 1.25rem;
        }
        .ks-seg-pill {
            position: absolute; top: 4px; left: 4px;
            height: calc(100% - 8px); width: calc(50% - 4px);
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            border-radius: 11px;
            transition: transform 0.35s cubic-bezier(0.4,0,0.2,1);
            box-shadow: 0 4px 14px rgba(37,99,235,0.35);
            pointer-events: none;
        }
        .ks-seg-pill.to-right { transform: translateX(calc(100% + 4px)); }
        .ks-seg-btn {
            flex: 1; height: 42px; border: none; background: none;
            cursor: pointer; font-size: 0.9rem; font-weight: 600;
            color: #64748b; position: relative; z-index: 1;
            transition: color 0.3s; border-radius: 11px;
            font-family: inherit;
        }
        .ks-seg-btn.ks-active { color: #fff; }

        /* ══════════════════════════════════════
           FORM PANELS (slide animation)
        ══════════════════════════════════════ */
        .ks-forms-wrap { position: relative; overflow: hidden; }
        .ks-form-panel {
            width: 100%;
            transition: transform 0.4s cubic-bezier(0.4,0,0.2,1), opacity 0.35s ease;
        }
        .ks-form-panel.ks-visible  { transform: translateX(0);     opacity: 1; position: relative; pointer-events: all; }
        .ks-form-panel.ks-left     { transform: translateX(-100%);  opacity: 0; position: absolute; top: 0; left: 0; pointer-events: none; }
        .ks-form-panel.ks-right    { transform: translateX(100%);   opacity: 0; position: absolute; top: 0; left: 0; pointer-events: none; }

        /* ══════════════════════════════════════
           INPUT FIELDS
        ══════════════════════════════════════ */
        .ks-field { margin-bottom: 0.9rem; }
        .ks-label {
            display: block; font-size: 0.72rem; font-weight: 700;
            color: #1e3a8a; margin-bottom: 0.4rem; letter-spacing: 0.04em;
        }
        .ks-input-wrap { position: relative; }
        .ks-input {
            width: 100%; height: 52px;
            border: 2px solid #e2e8f0; border-radius: 14px;
            padding: 0 3rem 0 2.9rem;
            font-size: 0.875rem; color: #1e293b; outline: none;
            transition: border-color 0.25s, box-shadow 0.25s, transform 0.15s;
            background: #f8faff; -webkit-appearance: none; font-family: inherit;
        }
        .ks-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37,99,235,0.15);
            background: #fff; transform: translateY(-1px);
        }
        .ks-input::placeholder { color: #94a3b8; font-size: 0.82rem; }
        .ks-input.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239,68,68,0.12);
        }
        textarea.ks-input {
            height: auto; padding-top: 0.9rem;
            padding-bottom: 0.9rem; resize: none; line-height: 1.5;
        }
        .ks-icon {
            position: absolute; left: 0.9rem; top: 50%;
            transform: translateY(-50%); color: #93c5fd;
            pointer-events: none; transition: color 0.25s; display: flex;
        }
        .ks-input-wrap:focus-within .ks-icon { color: #2563eb; }
        .ks-eye {
            position: absolute; right: 0.9rem; top: 50%;
            transform: translateY(-50%); color: #94a3b8;
            cursor: pointer; background: none; border: none;
            padding: 4px; display: flex; transition: color 0.2s;
        }
        .ks-eye:hover { color: #2563eb; }
        .ks-error-msg {
            font-size: 0.72rem; color: #ef4444; margin-top: 4px;
            display: flex; align-items: center; gap: 4px;
        }

        /* ══════════════════════════════════════
           PASSWORD STRENGTH
        ══════════════════════════════════════ */
        .ks-strength { display: flex; gap: 4px; margin-top: 6px; }
        .ks-strength-seg {
            flex: 1; height: 3px; background: #e2e8f0;
            border-radius: 999px; transition: background 0.3s;
        }

        /* ══════════════════════════════════════
           PRIMARY BUTTON
        ══════════════════════════════════════ */
        .ks-btn {
            width: 100%; height: 56px;
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 50%, #3b82f6 100%);
            border: none; border-radius: 16px; color: #fff;
            font-size: 1rem; font-weight: 700; cursor: pointer;
            position: relative; overflow: hidden;
            transition: transform 0.15s cubic-bezier(0.34,1.56,0.64,1), box-shadow 0.2s;
            box-shadow: 0 8px 24px rgba(37,99,235,0.4);
            letter-spacing: 0.02em; font-family: inherit; margin-top: 0.5rem;
        }
        .ks-btn::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, transparent 30%, rgba(255,255,255,0.15) 50%, transparent 70%);
            transform: translateX(-100%) skewX(-20deg); transition: transform 0.5s;
        }
        .ks-btn:hover::before { transform: translateX(200%) skewX(-20deg); }
        .ks-btn:active { transform: scale(0.96); box-shadow: 0 4px 12px rgba(37,99,235,0.3); }
        .ks-btn:disabled { opacity: 0.75; cursor: not-allowed; transform: none; }

        /* Ripple */
        @keyframes ks-ripple { to { transform: scale(4); opacity: 0; } }
        .ks-ripple {
            position: absolute; border-radius: 50%;
            background: rgba(255,255,255,0.4); pointer-events: none;
            animation: ks-ripple 0.6s ease-out forwards;
        }

        /* Spinner */
        @keyframes ks-spin { to { transform: rotate(360deg); } }
        .ks-spinner {
            width: 20px; height: 20px;
            border: 2.5px solid rgba(255,255,255,0.35);
            border-top-color: #fff; border-radius: 50%;
            animation: ks-spin 0.75s linear infinite;
            display: inline-block; vertical-align: middle;
        }

        /* ══════════════════════════════════════
           GOOGLE BUTTON
        ══════════════════════════════════════ */
        .ks-btn-google {
            width: 100%; height: 52px; background: #fff;
            border: 2px solid #e2e8f0; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            gap: 0.6rem; font-size: 0.875rem; font-weight: 600;
            color: #1e293b; cursor: pointer;
            transition: transform 0.15s, border-color 0.2s, box-shadow 0.2s;
            font-family: inherit;
        }
        .ks-btn-google:hover { border-color: #93c5fd; box-shadow: 0 4px 14px rgba(37,99,235,0.1); }
        .ks-btn-google:active { transform: scale(0.97); }

        /* ══════════════════════════════════════
           DIVIDER
        ══════════════════════════════════════ */
        .ks-divider {
            display: flex; align-items: center; gap: 0.6rem;
            margin: 1rem 0; color: #94a3b8; font-size: 0.75rem;
        }
        .ks-divider::before, .ks-divider::after {
            content: ''; flex: 1; height: 1px; background: #e2e8f0;
        }

        /* ══════════════════════════════════════
           CUSTOM CHECKBOX
        ══════════════════════════════════════ */
        .ks-check-wrap { display: flex; align-items: center; gap: 0.5rem; cursor: pointer; }
        .ks-check-box {
            width: 20px; height: 20px; border: 2px solid #cbd5e1;
            border-radius: 5px; background: #fff; transition: all 0.2s;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }

        /* ══════════════════════════════════════
           ALERTS
        ══════════════════════════════════════ */
        .ks-alert {
            background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c;
            border-radius: 12px; padding: 0.75rem 1rem; font-size: 0.8rem;
            margin-bottom: 1rem; display: flex; align-items: flex-start; gap: 0.5rem;
        }
        .ks-success {
            background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d;
            border-radius: 12px; padding: 0.75rem 1rem; font-size: 0.8rem;
            margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;
        }

        /* ══════════════════════════════════════
           FOOTER LINK
        ══════════════════════════════════════ */
        .ks-footer {
            text-align: center; padding-top: 1.25rem; margin-top: 1rem;
            border-top: 1px solid #f1f5f9; font-size: 0.82rem; color: #64748b;
        }
        .ks-link {
            color: #2563eb; font-weight: 700; text-decoration: none;
            transition: color 0.2s;
        }
        .ks-link:hover { color: #1d4ed8; text-decoration: underline; }

        /* ══════════════════════════════════════
           DESKTOP NAV BAR (top)
        ══════════════════════════════════════ */
        .ks-topnav {
            display: none;
        }
        @media (min-width: 768px) {
            .ks-topnav {
                display: flex; align-items: center;
                justify-content: space-between;
                background: #fff; border-bottom: 1px solid #e2e8f0;
                padding: 0 2rem; height: 64px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.05);
                flex-shrink: 0;
            }
            .ks-topnav-brand {
                display: flex; align-items: center; gap: 0.5rem;
                text-decoration: none;
            }
            .ks-topnav-logo {
                width: 36px; height: 36px;
                background: linear-gradient(135deg, #1d4ed8, #3b82f6);
                border-radius: 9px;
                display: flex; align-items: center; justify-content: center;
            }
            .ks-topnav-name {
                font-size: 1.1rem; font-weight: 800; color: #1e3a8a;
            }
        }

        /* Wrapper desktop = topnav + content */
        .ks-desktop-wrapper {
            display: flex; flex-direction: column; flex: 1;
        }
        .ks-desktop-content {
            display: flex; flex: 1;
        }
    </style>
</head>
<body>

@if(request()->routeIs('login') || request()->routeIs('register'))
<div class="ks-page">

    {{-- ══ TOP NAV (Desktop only) ══ --}}
    <div class="ks-desktop-wrapper">
        <nav class="ks-topnav">
            <a href="{{ route('login') }}" class="ks-topnav-brand">
                <div class="ks-topnav-logo">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke="#fff" stroke-width="2" stroke-linejoin="round"/>
                        <polyline points="9,22 9,12 15,12 15,22" stroke="#fff" stroke-width="2"/>
                    </svg>
                </div>
                <span class="ks-topnav-name">KostSobat</span>
            </a>

        </nav>

        <div class="ks-desktop-content">

            {{-- ══ LEFT PANEL (Desktop only) ══ --}}
            <aside class="ks-left">
                <div class="ks-left-deco-1"></div>
                <div class="ks-left-deco-2"></div>
                <div class="ks-left-deco-3"></div>

                <div class="ks-illus-desktop">
                    <svg width="140" height="140" viewBox="0 0 140 140" fill="none">
                        <circle cx="70" cy="70" r="65" fill="rgba(255,255,255,0.08)"/>
                        <rect x="25" y="40" width="90" height="70" rx="12" fill="rgba(255,255,255,0.90)"/>
                        <rect x="38" y="58" width="64" height="8" rx="4" fill="#93c5fd"/>
                        <rect x="38" y="72" width="45" height="6" rx="3" fill="#bfdbfe"/>
                        <rect x="38" y="84" width="30" height="6" rx="3" fill="#dbeafe"/>
                        <circle cx="70" cy="30" r="18" fill="rgba(255,255,255,0.90)"/>
                        <circle cx="70" cy="30" r="11" fill="#2563eb"/>
                        <path d="M64 30l4 4 7-8" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                <h2 class="ks-left-title">Temukan Kos<br/>Terbaik Untukmu</h2>
                <p class="ks-left-sub">Platform terpercaya untuk mencari dan mengelola kos di seluruh Indonesia</p>

                <div class="ks-features">
                    <div class="ks-feature-item">
                        <div class="ks-feature-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#93c5fd" stroke-width="2" stroke-linecap="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <span class="ks-feature-text">Ribuan pilihan kos tersebar di seluruh kota</span>
                    </div>
                    <div class="ks-feature-item">
                        <div class="ks-feature-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#93c5fd" stroke-width="2" stroke-linecap="round"><polyline points="20,6 9,17 4,12"/></svg>
                        </div>
                        <span class="ks-feature-text">Verifikasi pemilik kos terpercaya & terverifikasi</span>
                    </div>
                    <div class="ks-feature-item">
                        <div class="ks-feature-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#93c5fd" stroke-width="2" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        </div>
                        <span class="ks-feature-text">Transaksi aman dengan sistem pembayaran digital</span>
                    </div>
                </div>
            </aside>

            {{-- ══ RIGHT (Form area) ══ --}}
            <div class="ks-right">
                {{-- Mobile header (hidden on desktop) --}}
                @yield('mobile-header')

                {{-- Form card --}}
                <div class="ks-form-card">
                    {{-- Desktop brand inside card --}}
                    <div class="ks-desktop-brand">
                        <div class="ks-desktop-brand-logo">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke="#fff" stroke-width="2" stroke-linejoin="round"/>
                                <polyline points="9,22 9,12 15,12 15,22" stroke="#fff" stroke-width="2"/>
                            </svg>
                        </div>
                        <div class="ks-desktop-brand-text">
                            <h2>KostSobat</h2>
                            <p>Platform kos terpercaya di Indonesia</p>
                        </div>
                    </div>

                    @yield('form-content')
                </div>
            </div>

        </div>{{-- /ks-desktop-content --}}
    </div>{{-- /ks-desktop-wrapper --}}

</div>{{-- /ks-page --}}
@else
    @yield('content')
@endif

</body>
</html>
