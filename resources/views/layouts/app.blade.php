<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>KostSobat – @yield('title','Dashboard')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        /* ═══════════════════════════════════════════
           RESET & BASE
        ═══════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0; padding: 0;
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
            background: #eef2fb;
            min-height: 100dvh;
            overflow-x: hidden;
        }

        /* ═══════════════════════════════════════════
           DESKTOP: Split Layout (like auth page)
        ═══════════════════════════════════════════ */
        .ks-app-page { display: flex; min-height: 100dvh; }

        /* LEFT SIDEBAR — Desktop only */
        .ks-sidebar { display: none; }
        @media (min-width: 768px) {
            body { background: linear-gradient(135deg, #e8f0fe 0%, #d6e4ff 100%); }
            .ks-sidebar {
                display: flex;
                flex-direction: column;
                width: 260px;
                flex-shrink: 0;
                background: linear-gradient(160deg, #1e3a8a 0%, #1d4ed8 55%, #3b82f6 100%);
                position: fixed; top: 0; left: 0; bottom: 0;
                overflow: hidden;
                z-index: 50;
            }
        }
        @media (min-width: 1024px) {
            .ks-sidebar { width: 280px; }
        }

        /* Sidebar deco */
        .ks-side-deco1 {
            position: absolute; top: -60px; right: -60px;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.06); border-radius: 50%;
        }
        .ks-side-deco2 {
            position: absolute; bottom: -40px; left: -40px;
            width: 150px; height: 150px;
            background: rgba(255,255,255,0.04); border-radius: 50%;
        }

        /* Sidebar brand */
        .ks-side-brand {
            padding: 2rem 1.5rem 1.5rem;
            position: relative; z-index: 1;
        }
        .ks-side-logo {
            display: flex; align-items: center; gap: 0.6rem;
            margin-bottom: 0.4rem;
        }
        .ks-side-logo-icon {
            width: 40px; height: 40px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .ks-side-logo-text {
            font-size: 1.2rem; font-weight: 800; color: #fff;
        }
        .ks-side-tagline {
            color: #93c5fd; font-size: 0.72rem; font-weight: 500;
            margin: 0;
        }

        /* Sidebar nav items */
        .ks-side-nav {
            padding: 1rem 1rem;
            flex: 1;
            display: flex; flex-direction: column; gap: 4px;
            position: relative; z-index: 1;
        }
        .ks-side-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 14px;
            text-decoration: none;
            font-size: 0.9rem; font-weight: 600;
            color: rgba(255,255,255,0.65);
            transition: all 0.2s;
        }
        .ks-side-link:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .ks-side-link.active {
            background: rgba(255,255,255,0.18);
            color: #fff;
            box-shadow: 0 4px 14px rgba(0,0,0,0.12);
        }
        .ks-side-link svg { flex-shrink: 0; }
        .ks-side-badge {
            margin-left: auto;
            background: #fff; color: #1d4ed8;
            font-size: 0.65rem; font-weight: 800;
            min-width: 20px; height: 20px;
            border-radius: 999px; padding: 0 6px;
            display: flex; align-items: center; justify-content: center;
        }

        /* Sidebar user info at bottom */
        .ks-side-user {
            padding: 1.25rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 0.75rem;
            position: relative; z-index: 1;
        }
        .ks-side-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            font-size: 0.9rem; font-weight: 700; color: #fff;
            display: flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            flex-shrink: 0;
        }
        .ks-side-username { color: #fff; font-size: 0.82rem; font-weight: 700; }
        .ks-side-role { color: #93c5fd; font-size: 0.68rem; font-weight: 500; }

        /* ═══════════════════════════════════════════
           RIGHT CONTENT AREA
        ═══════════════════════════════════════════ */
        .ks-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100dvh;
            min-width: 0;
        }
        @media (min-width: 768px) {
            .ks-main { margin-left: 260px; }
        }
        @media (min-width: 1024px) {
            .ks-main { margin-left: 280px; }
        }

        /* ═══════════════════════════════════════════
           PAGE HEADER & CONTENT
        ═══════════════════════════════════════════ */
        .ks-content {
            width: 100%;
            max-width: 1280px;
            min-width: 0;
            margin: 0 auto;
        }
        .ks-header {
            background: linear-gradient(145deg, #1e3a8a 0%, #1d4ed8 55%, #3b82f6 100%);
            position: relative;
            isolation: isolate;
            overflow: hidden;
            flex-shrink: 0;
            min-height: 150px;
            border-radius: 0 0 28px 28px;
            box-shadow: 0 12px 30px rgba(29,78,216,0.12);
        }
        .ks-header-deco,
        .ks-header-deco2 {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
            pointer-events: none;
            z-index: -1;
        }
        .ks-header-deco {
            width: 190px;
            height: 190px;
            top: -80px;
            right: -45px;
        }
        .ks-header-deco2 {
            width: 130px;
            height: 130px;
            bottom: -76px;
            left: 22%;
        }
        .ks-page-body {
            min-width: 0;
            padding: 1rem 1rem calc(68px + 1.5rem + env(safe-area-inset-bottom, 0px));
        }
        @media (min-width: 768px) {
            .ks-content {
                padding: 1.5rem 2rem 2rem;
            }
            .ks-header {
                min-height: 170px;
                border-radius: 24px;
                box-shadow: 0 16px 36px rgba(29,78,216,0.14);
            }
            .ks-page-body {
                padding: 1.5rem 0 2rem;
            }
        }
        @media (min-width: 1200px) {
            .ks-content { padding-right: 2.5rem; padding-left: 2.5rem; }
            .ks-page-body { padding-top: 1.75rem; }
        }

        /* ═══════════════════════════════════════════
           CONTENT BODY (scrollable)
        ═══════════════════════════════════════════ */
        .ks-body {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 2.5rem 1rem 6rem;
            scrollbar-width: none;
        }
        .ks-body::-webkit-scrollbar { display: none; }
        @media (min-width: 768px) {
            .ks-body { padding: 0.5rem 2rem 2rem; }
        }

        /* ═══════════════════════════════════════════
           BOTTOM NAV — Mobile only
        ═══════════════════════════════════════════ */
        .ks-bottomnav {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            height: calc(68px + env(safe-area-inset-bottom, 0px));
            padding-bottom: env(safe-area-inset-bottom, 0px);
            box-sizing: border-box;
            background: #fff;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 100;
            box-shadow: 0 -4px 24px rgba(29,78,216,0.08);
        }
        @media (min-width: 768px) {
            .ks-bottomnav { display: none !important; }
        }
        .ks-nav-item {
            flex: 1;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 3px;
            text-decoration: none; padding: 0.5rem 0;
            transition: transform 0.15s cubic-bezier(0.34,1.56,0.64,1);
            position: relative; cursor: pointer; border: none;
            background: none; font-family: inherit;
        }
        .ks-nav-item:active { transform: scale(0.9); }
        .ks-nav-icon {
            width: 24px; height: 24px; color: #94a3b8;
            transition: color 0.25s, transform 0.3s cubic-bezier(0.34,1.56,0.64,1);
        }
        .ks-nav-label { font-size: 0.65rem; font-weight: 600; color: #94a3b8; transition: color 0.25s; }
        .ks-nav-item.active .ks-nav-icon { color: #2563eb; transform: translateY(-2px) scale(1.15); }
        .ks-nav-item.active .ks-nav-label { color: #2563eb; }
        .ks-nav-item.active::after {
            content: ''; position: absolute; bottom: 2px;
            width: 4px; height: 4px; background: #2563eb; border-radius: 50%;
        }
        .ks-m-badge {
            position: absolute; top: 6px; right: calc(50% - 18px);
            background: #2563eb; color: #fff;
            font-size: 0.6rem; font-weight: 700;
            min-width: 16px; height: 16px; border-radius: 999px;
            display: flex; align-items: center; justify-content: center;
            padding: 0 4px; border: 2px solid #fff;
        }

        /* ═══════════════════════════════════════════
           SHARED COMPONENTS
        ═══════════════════════════════════════════ */
        /* Cards */
        .ks-card {
            background: #fff; border-radius: 20px; padding: 1.25rem;
            box-shadow: 0 2px 8px rgba(29,78,216,0.07), 0 0 0 1px rgba(29,78,216,0.04);
            transition: transform 0.15s cubic-bezier(0.34,1.56,0.64,1), box-shadow 0.2s;
            cursor: pointer;
        }
        .ks-card:active { transform: scale(0.97); box-shadow: 0 1px 4px rgba(29,78,216,0.1); }

        .ks-quick-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
        @media (min-width: 768px) { .ks-quick-grid { grid-template-columns: 1fr 1fr 1fr 1fr; } }
        .ks-quick-card {
            background: #fff; border-radius: 18px; padding: 1.1rem;
            display: flex; flex-direction: column; align-items: flex-start; gap: 0.6rem;
            box-shadow: 0 2px 8px rgba(29,78,216,0.07);
            transition: transform 0.15s cubic-bezier(0.34,1.56,0.64,1), box-shadow 0.2s; cursor: pointer;
        }
        .ks-quick-card:active { transform: scale(0.95); }
        .ks-quick-icon {
            width: 42px; height: 42px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
        }
        .ks-quick-label { font-size: 0.8rem; font-weight: 700; color: #1e293b; }
        .ks-quick-sub   { font-size: 0.7rem; color: #64748b; }

        /* Section titles */
        .ks-section-title { font-size: 0.9rem; font-weight: 800; color: #1e293b; margin: 0 0 0.75rem; }

        /* Status chips */
        .ks-chip {
            display: inline-flex; align-items: center; gap: 4px;
            border-radius: 999px; padding: 3px 10px;
            font-size: 0.7rem; font-weight: 600;
        }
        .ks-chip.green  { background: #dcfce7; color: #15803d; }
        .ks-chip.blue   { background: #dbeafe; color: #1d4ed8; }
        .ks-chip.orange { background: #ffedd5; color: #c2410c; }

        /* Progress bar */
        .ks-progress-wrap { height: 8px; background: #e2e8f0; border-radius: 999px; overflow: hidden; }
        .ks-progress-bar {
            height: 100%; border-radius: 999px;
            background: linear-gradient(90deg, #1d4ed8, #3b82f6);
            transition: width 1s ease;
        }

        /* Chat list */
        .ks-chat-item {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.9rem 1rem; background: #fff; border-radius: 16px;
            margin-bottom: 0.6rem; cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 1px 4px rgba(29,78,216,0.06);
            border: 1.5px solid transparent;
        }
        .ks-chat-item:hover { border-color: #bfdbfe; }
        .ks-chat-item:active { transform: scale(0.98); }
        .ks-avatar {
            width: 46px; height: 46px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; font-weight: 700; color: #fff;
            flex-shrink: 0; position: relative;
        }
        .ks-online-dot {
            position: absolute; bottom: 1px; right: 1px;
            width: 11px; height: 11px; background: #22c55e;
            border-radius: 50%; border: 2px solid #fff;
        }
        .ks-chat-meta { flex: 1; min-width: 0; }
        .ks-chat-name { font-size: 0.875rem; font-weight: 700; color: #1e293b; margin-bottom: 2px; }
        .ks-chat-preview { font-size: 0.775rem; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .ks-chat-time { font-size: 0.7rem; color: #94a3b8; }
        .ks-unread-badge {
            background: #2563eb; color: #fff;
            font-size: 0.65rem; font-weight: 700;
            min-width: 18px; height: 18px; border-radius: 999px; padding: 0 5px;
            display: flex; align-items: center; justify-content: center;
        }

        /* Chat room */
        .ks-chatroom {
            position: fixed; inset: 0;
            background: #eef2fb; z-index: 200;
            display: flex; flex-direction: column;
            transform: translateY(100%);
            transition: transform 0.4s cubic-bezier(0.4,0,0.2,1);
        }
        @media (min-width: 768px) {
            .ks-chatroom { left: 260px; }
        }
        @media (min-width: 1024px) {
            .ks-chatroom { left: 280px; }
        }
        .ks-chatroom.open { transform: translateY(0); }
        .ks-chatroom-header {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            padding: 1rem 1.25rem;
            display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0;
        }
        .ks-chatroom-back {
            background: rgba(255,255,255,0.15); border: none;
            border-radius: 10px; color: #fff;
            width: 36px; height: 36px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; flex-shrink: 0; transition: background 0.2s;
        }
        .ks-chatroom-back:hover { background: rgba(255,255,255,0.25); }
        .ks-msgs {
            flex: 1; overflow-y: auto; padding: 1rem;
            display: flex; flex-direction: column; gap: 0.5rem;
            scrollbar-width: none;
        }
        .ks-msgs::-webkit-scrollbar { display: none; }
        .ks-msg {
            max-width: 75%; padding: 0.65rem 0.9rem;
            border-radius: 18px; font-size: 0.85rem; line-height: 1.4;
        }
        .ks-msg.me {
            align-self: flex-end;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: #fff; border-bottom-right-radius: 4px;
        }
        .ks-msg.them {
            align-self: flex-start; background: #fff; color: #1e293b;
            border-bottom-left-radius: 4px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }
        .ks-msg-time { font-size: 0.65rem; opacity: 0.65; margin-top: 3px; display: block; }
        .ks-msg-input-bar {
            background: #fff; border-top: 1px solid #e2e8f0;
            padding: 0.75rem 1rem;
            display: flex; gap: 0.5rem; align-items: center; flex-shrink: 0;
        }
        .ks-msg-input {
            flex: 1; height: 44px; border: 2px solid #e2e8f0;
            border-radius: 999px; padding: 0 1rem;
            font-size: 0.875rem; outline: none;
            transition: border-color 0.2s; font-family: inherit;
        }
        .ks-msg-input:focus { border-color: #2563eb; }
        .ks-send-btn {
            width: 44px; height: 44px; border-radius: 50%;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            border: none; cursor: pointer; color: #fff;
            display: flex; align-items: center; justify-content: center;
            transition: transform 0.15s; flex-shrink: 0;
        }
        .ks-send-btn:active { transform: scale(0.9); }

        /* Profile */
        .ks-avatar-lg {
            width: 80px; height: 80px; border-radius: 50%;
            font-size: 2rem; font-weight: 800; color: #fff;
            display: flex; align-items: center; justify-content: center;
            border: 3px solid rgba(255,255,255,0.4);
        }
        .ks-info-row {
            display: flex; align-items: flex-start; justify-content: space-between;
            gap: 0.75rem; padding: 0.9rem 0; border-bottom: 1px solid #f1f5f9;
        }
        .ks-info-row:last-child { border-bottom: none; }
        .ks-info-label { font-size: 0.75rem; color: #64748b; font-weight: 600; }
        .ks-info-value { font-size: 0.875rem; color: #1e293b; font-weight: 600; text-align: right; max-width: 60%; overflow-wrap: anywhere; }
        .ks-setting-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 0.9rem 0; border-bottom: 1px solid #f1f5f9; cursor: pointer;
        }
        .ks-setting-row:last-child { border-bottom: none; }
        .ks-toggle {
            width: 44px; height: 24px; border-radius: 999px;
            background: #2563eb; position: relative; cursor: pointer; transition: background 0.3s;
        }
        .ks-toggle::after {
            content: ''; position: absolute;
            top: 3px; left: 23px;
            width: 18px; height: 18px; border-radius: 50%;
            background: #fff; transition: left 0.3s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
        .ks-toggle.off { background: #e2e8f0; }
        .ks-toggle.off::after { left: 3px; }
        .ks-logout-btn {
            width: 100%; height: 54px;
            background: #fff; border: 2px solid #ef4444;
            border-radius: 16px; color: #ef4444;
            font-size: 0.95rem; font-weight: 700; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            transition: transform 0.15s, background 0.2s; font-family: inherit;
        }
        .ks-logout-btn:hover { background: #fef2f2; }
        .ks-logout-btn:active { transform: scale(0.97); }

        /* Float animation */
        @keyframes ks-float { 0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)} }
        .ks-float { animation: ks-float 4s ease-in-out infinite; }

        /* Spinner */
        @keyframes ks-spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
<div class="ks-app-page">

    {{-- ══════════════════════════════════════
         DESKTOP SIDEBAR (hidden on mobile)
    ══════════════════════════════════════ --}}
    <aside class="ks-sidebar">
        <div class="ks-side-deco1"></div>
        <div class="ks-side-deco2"></div>

        {{-- Brand --}}
        <div class="ks-side-brand">
            <div class="ks-side-logo">
                <div class="ks-side-logo-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke="#fff" stroke-width="2" stroke-linejoin="round"/>
                        <polyline points="9,22 9,12 15,12 15,22" stroke="#fff" stroke-width="2"/>
                    </svg>
                </div>
                <span class="ks-side-logo-text">KostSobat</span>
            </div>
            <p class="ks-side-tagline">Platform kos terpercaya</p>
        </div>

        {{-- Navigation --}}
        <nav class="ks-side-nav">
            <a href="{{ route('dashboard') }}" class="ks-side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    <polyline points="9,22 9,12 15,12 15,22"/>
                </svg>
                Home
            </a>
            <a href="{{ route('dashboard.chat') }}" class="ks-side-link {{ request()->routeIs('dashboard.chat') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                </svg>
                Chat
                <span class="ks-side-badge">3</span>
            </a>
            <a href="{{ route('dashboard.profil') }}" class="ks-side-link {{ request()->routeIs('dashboard.profil') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                </svg>
                Profil
            </a>
        </nav>

        {{-- User info at bottom --}}
        @auth
        <div class="ks-side-user">
            @php $initial = strtoupper(substr(auth()->user()->name, 0, 1)); @endphp
            <div class="ks-side-avatar">{{ $initial }}</div>
            <div style="min-width:0;">
                <p class="ks-side-username" style="margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</p>
                <p class="ks-side-role" style="margin:0;">{{ ucfirst(auth()->user()->role ?? 'Penghuni') }}</p>
            </div>
        </div>
        @endauth
    </aside>

    {{-- ══════════════════════════════════════
         MAIN CONTENT AREA
    ══════════════════════════════════════ --}}
    <div class="ks-main">
        @yield('page-content')
    </div>

    {{-- ══════════════════════════════════════
         BOTTOM NAV — Mobile only
    ══════════════════════════════════════ --}}
    <nav class="ks-bottomnav">
        <a href="{{ route('dashboard') }}" class="ks-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg class="ks-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                <polyline points="9,22 9,12 15,12 15,22"/>
            </svg>
            <span class="ks-nav-label">Home</span>
        </a>
        <a href="{{ route('dashboard.chat') }}" class="ks-nav-item {{ request()->routeIs('dashboard.chat') ? 'active' : '' }}" style="position:relative;">
            <span class="ks-m-badge">3</span>
            <svg class="ks-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
            </svg>
            <span class="ks-nav-label">Chat</span>
        </a>
        <a href="{{ route('dashboard.profil') }}" class="ks-nav-item {{ request()->routeIs('dashboard.profil') ? 'active' : '' }}">
            <svg class="ks-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
            </svg>
            <span class="ks-nav-label">Profil</span>
        </a>
    </nav>

</div>{{-- /ks-app-page --}}
</body>
</html>
