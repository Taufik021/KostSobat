@extends('layouts.app')
@section('title', 'Home')

@section('page-content')
<div class="ks-content">

    {{-- ══ HEADER ══ --}}
    <div class="ks-header" style="padding-top:3rem;">
        <div class="ks-header-deco"></div>
        <div class="ks-header-deco2"></div>

        {{-- Floating illustration --}}
        <div class="ks-float" style="position:absolute;right:1.5rem;top:1.5rem;" aria-hidden="true">
            @if($user->role === 'pemilik')
            <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                <circle cx="40" cy="40" r="36" fill="rgba(255,255,255,0.1)"/>
                <rect x="14" y="22" width="52" height="38" rx="8" fill="rgba(255,255,255,0.9)"/>
                <rect x="22" y="32" width="34" height="5" rx="2.5" fill="#93c5fd"/>
                <rect x="22" y="41" width="24" height="4" rx="2" fill="#bfdbfe"/>
                <rect x="22" y="49" width="16" height="4" rx="2" fill="#dbeafe"/>
                <circle cx="58" cy="22" r="12" fill="#2563eb"/>
                <path d="M53 22l3.5 3.5L63 18" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
            </svg>
            @else
            <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                <circle cx="40" cy="40" r="36" fill="rgba(255,255,255,0.1)"/>
                <path d="M12 42l9-9 9 9V62H12V42z" fill="rgba(255,255,255,0.9)"/>
                <path d="M30 42l9-9 9 9V62H30V42z" fill="rgba(255,255,255,0.75)"/>
                <path d="M48 42l9-9 9 9V62H48V42z" fill="rgba(255,255,255,0.6)"/>
                <circle cx="40" cy="22" r="10" fill="rgba(255,255,255,0.9)"/>
                <circle cx="40" cy="22" r="6" fill="#2563eb"/>
            </svg>
            @endif
        </div>

        {{-- Greeting --}}
        <div style="position:relative;z-index:2;">
            <p style="color:#93c5fd;font-size:0.78rem;font-weight:600;letter-spacing:0.08em;margin:0 0 4px;">SELAMAT DATANG 👋</p>
            <h1 style="color:#fff;font-size:1.5rem;font-weight:800;margin:0 0 4px;line-height:1.2;">Halo, {{ explode(' ', $user->name)[0] }}!</h1>
            <div style="display:flex;align-items:center;gap:0.4rem;">
                @if($user->role === 'pemilik')
                <span style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);border-radius:999px;padding:3px 10px;color:#e0f2fe;font-size:0.72rem;font-weight:600;">
                    🏠 Pemilik Kos
                </span>
                @else
                <span style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);border-radius:999px;padding:3px 10px;color:#e0f2fe;font-size:0.72rem;font-weight:600;">
                    👤 Penghuni
                </span>
                @endif
            </div>
        </div>
    </div>

    {{-- ══ PAGE BODY ══ --}}
    <div class="ks-page-body">

        @if($user->role === 'pemilik')
        {{-- ─────────────── PEMILIK CONTENT ─────────────── --}}

        {{-- Ringkasan Properti --}}
        <p class="ks-section-title">Ringkasan Properti</p>
        <div class="ks-card" style="margin-bottom:0.75rem;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
                <div>
                    <p style="margin:0 0 2px;font-size:0.75rem;color:#64748b;font-weight:600;">Nama Kos</p>
                    <p style="margin:0;font-size:1rem;font-weight:800;color:#1e293b;">{{ $user->kos_name ?? 'Belum diisi' }}</p>
                </div>
                <span class="ks-chip green">
                    <span style="width:6px;height:6px;border-radius:50%;background:#22c55e;"></span> Aktif
                </span>
            </div>
            <p style="margin:0 0 4px;font-size:0.72rem;color:#64748b;">📍 {{ $user->kos_address ?? '-' }}</p>
        </div>

        {{-- Statistik Kamar --}}
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.6rem;margin-bottom:1rem;">
            <div class="ks-card" style="text-align:center;padding:0.9rem 0.5rem;">
                <p style="margin:0;font-size:1.5rem;font-weight:800;color:#2563eb;">{{ $user->kos_rooms ?? 0 }}</p>
                <p style="margin:0;font-size:0.68rem;color:#64748b;">Total Kamar</p>
            </div>
            <div class="ks-card" style="text-align:center;padding:0.9rem 0.5rem;">
                <p style="margin:0;font-size:1.5rem;font-weight:800;color:#22c55e;">{{ max(0, ($user->kos_rooms ?? 0) - 2) }}</p>
                <p style="margin:0;font-size:0.68rem;color:#64748b;">Tersewa</p>
            </div>
            <div class="ks-card" style="text-align:center;padding:0.9rem 0.5rem;">
                <p style="margin:0;font-size:1.5rem;font-weight:800;color:#f59e0b;">2</p>
                <p style="margin:0;font-size:0.68rem;color:#64748b;">Tersedia</p>
            </div>
        </div>

        {{-- Tingkat Ocupansi --}}
        <div class="ks-card" style="margin-bottom:1rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;">
                <p style="margin:0;font-size:0.82rem;font-weight:700;color:#1e293b;">Tingkat Okupansi</p>
                @php $pct = $user->kos_rooms > 0 ? round((($user->kos_rooms - 2) / $user->kos_rooms) * 100) : 0; @endphp
                <p style="margin:0;font-size:1rem;font-weight:800;color:#2563eb;">{{ $pct }}%</p>
            </div>
            <div class="ks-progress-wrap">
                <div class="ks-progress-bar" style="width:{{ $pct }}%;"></div>
            </div>
        </div>

        {{-- Menu Cepat --}}
        <p class="ks-section-title">Menu Cepat</p>
        <div class="ks-quick-grid">
            <div class="ks-quick-card">
                <div class="ks-quick-icon" style="background:#eff6ff;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                </div>
                <div>
                    <p class="ks-quick-label">Kelola Penyewa</p>
                    <p class="ks-quick-sub">Lihat semua penghuni</p>
                </div>
            </div>
            <div class="ks-quick-card">
                <div class="ks-quick-icon" style="background:#f0fdf4;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                </div>
                <div>
                    <p class="ks-quick-label">Pembayaran</p>
                    <p class="ks-quick-sub">Riwayat sewa</p>
                </div>
            </div>
            <div class="ks-quick-card">
                <div class="ks-quick-icon" style="background:#fffbeb;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
                </div>
                <div>
                    <p class="ks-quick-label">Laporan</p>
                    <p class="ks-quick-sub">Bulanan & tahunan</p>
                </div>
            </div>
            <div class="ks-quick-card">
                <div class="ks-quick-icon" style="background:#fdf4ff;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <div>
                    <p class="ks-quick-label">Edit Properti</p>
                    <p class="ks-quick-sub">Ubah info kos</p>
                </div>
            </div>
        </div>

        @else
        {{-- ─────────────── PENGHUNI CONTENT ─────────────── --}}

        {{-- Status Sewa --}}
        <p class="ks-section-title">Status Sewa Kamu</p>
        <div class="ks-card" style="margin-bottom:1rem;">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:0.75rem;">
                <div>
                    <p style="margin:0 0 2px;font-size:0.72rem;color:#64748b;font-weight:600;">KAMAR AKTIF</p>
                    <p style="margin:0;font-size:1.1rem;font-weight:800;color:#1e293b;">Kos Bahagia – No. 12</p>
                </div>
                <span class="ks-chip green">✓ Aktif</span>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <div style="flex:1;min-width:80px;background:#f8faff;border-radius:10px;padding:0.6rem;">
                    <p style="margin:0;font-size:0.68rem;color:#64748b;">Jatuh Tempo</p>
                    <p style="margin:0;font-size:0.82rem;font-weight:700;color:#1e293b;">30 Des 2026</p>
                </div>
                <div style="flex:1;min-width:80px;background:#f8faff;border-radius:10px;padding:0.6rem;">
                    <p style="margin:0;font-size:0.68rem;color:#64748b;">Harga/Bulan</p>
                    <p style="margin:0;font-size:0.82rem;font-weight:700;color:#1e293b;">Rp 800K</p>
                </div>
                <div style="flex:1;min-width:80px;background:#f8faff;border-radius:10px;padding:0.6rem;">
                    <p style="margin:0;font-size:0.68rem;color:#64748b;">Sisa Waktu</p>
                    <p style="margin:0;font-size:0.82rem;font-weight:700;color:#22c55e;">34 hari</p>
                </div>
            </div>
        </div>

        {{-- Rekomendasi Kos --}}
        <p class="ks-section-title">Rekomendasi Kos Untukmu</p>
        @php
        $kos = [
            ['nama'=>'Kos Sejahtera','lokasi'=>'Dekat Kampus UGM','harga'=>'Rp 700K/bln','rating'=>4.8,'tag'=>'Favorit'],
            ['nama'=>'Kos Maju Jaya','lokasi'=>'Jl. Mawar No.5','harga'=>'Rp 550K/bln','rating'=>4.5,'tag'=>'Murah'],
            ['nama'=>'Kos Damai','lokasi'=>'500m dari kampus','harga'=>'Rp 900K/bln','rating'=>4.9,'tag'=>'Premium'],
        ];
        @endphp
        @foreach($kos as $k)
        <div class="ks-card" style="margin-bottom:0.65rem;display:flex;align-items:center;gap:0.9rem;">
            <div style="width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,#1d4ed8,#3b82f6);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/></svg>
            </div>
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:0.4rem;margin-bottom:2px;">
                    <p style="margin:0;font-size:0.875rem;font-weight:700;color:#1e293b;">{{ $k['nama'] }}</p>
                    <span class="ks-chip blue" style="font-size:0.6rem;padding:2px 7px;">{{ $k['tag'] }}</span>
                </div>
                <p style="margin:0 0 2px;font-size:0.75rem;color:#64748b;">📍 {{ $k['lokasi'] }}</p>
                <p style="margin:0;font-size:0.82rem;font-weight:700;color:#2563eb;">{{ $k['harga'] }}</p>
            </div>
            <div style="text-align:center;flex-shrink:0;">
                <p style="margin:0;font-size:0.82rem;font-weight:800;color:#f59e0b;">⭐{{ $k['rating'] }}</p>
            </div>
        </div>
        @endforeach

        {{-- Menu Cepat --}}
        <p class="ks-section-title" style="margin-top:0.75rem;">Menu Cepat</p>
        <div class="ks-quick-grid">
            <div class="ks-quick-card">
                <div class="ks-quick-icon" style="background:#eff6ff;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <div>
                    <p class="ks-quick-label">Cari Kos</p>
                    <p class="ks-quick-sub">Temukan kos baru</p>
                </div>
            </div>
            <div class="ks-quick-card">
                <div class="ks-quick-icon" style="background:#f0fdf4;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                </div>
                <div>
                    <p class="ks-quick-label">Bayar Sewa</p>
                    <p class="ks-quick-sub">Riwayat bayar</p>
                </div>
            </div>
            <div class="ks-quick-card">
                <div class="ks-quick-icon" style="background:#fffbeb;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
                </div>
                <div>
                    <p class="ks-quick-label">Kontrak</p>
                    <p class="ks-quick-sub">Lihat detail sewa</p>
                </div>
            </div>
            <div class="ks-quick-card">
                <div class="ks-quick-icon" style="background:#fdf4ff;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2" stroke-linecap="round"><path d="M18 8h1a4 4 0 010 8h-1"/><path d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                </div>
                <div>
                    <p class="ks-quick-label">Fasilitas</p>
                    <p class="ks-quick-sub">Info kos saya</p>
                </div>
            </div>
        </div>
        @endif

    </div>{{-- /ks-page-body --}}
</div>{{-- /ks-content --}}
@endsection
