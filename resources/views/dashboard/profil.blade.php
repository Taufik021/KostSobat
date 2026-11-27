@extends('layouts.app')
@section('title', 'Profil')

@section('page-content')
<div class="ks-content">

    {{-- ══ HEADER ══ --}}
    <div class="ks-header" style="padding:3rem 1.5rem 2.5rem;text-align:center;">
        <div class="ks-header-deco"></div>
        <div class="ks-header-deco2"></div>

        {{-- Avatar --}}
        @php $initial = strtoupper(substr($user->name, 0, 1)); @endphp
        <div style="display:flex;justify-content:center;margin-bottom:0.75rem;position:relative;z-index:2;">
            <div class="ks-avatar-lg" style="background:linear-gradient(135deg,rgba(255,255,255,0.3),rgba(255,255,255,0.1));">
                {{ $initial }}
            </div>
        </div>

        <h2 style="color:#fff;font-size:1.3rem;font-weight:800;margin:0 0 4px;position:relative;z-index:2;">{{ $user->name }}</h2>
        <p style="color:#bfdbfe;font-size:0.82rem;margin:0 0 0.75rem;position:relative;z-index:2;">{{ $user->email }}</p>

        {{-- Role badge --}}
        <div style="display:flex;justify-content:center;position:relative;z-index:2;">
            @if($user->role === 'pemilik')
            <span style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.35);border-radius:999px;padding:4px 14px;color:#fff;font-size:0.78rem;font-weight:700;">
                🏠 Pemilik Kos
            </span>
            @else
            <span style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.35);border-radius:999px;padding:4px 14px;color:#fff;font-size:0.78rem;font-weight:700;">
                👤 Penghuni
            </span>
            @endif
        </div>
    </div>

    <div class="ks-page-body">

        {{-- ── Info Akun ── --}}
        <p class="ks-section-title">Informasi Akun</p>
        <div class="ks-card" style="margin-bottom:1rem;">
            <div class="ks-info-row">
                <span class="ks-info-label">Nama Lengkap</span>
                <span class="ks-info-value">{{ $user->name }}</span>
            </div>
            <div class="ks-info-row">
                <span class="ks-info-label">Email</span>
                <span class="ks-info-value">{{ $user->email }}</span>
            </div>
            <div class="ks-info-row">
                <span class="ks-info-label">No. Telepon</span>
                <span class="ks-info-value">{{ $user->phone ?? '-' }}</span>
            </div>
            <div class="ks-info-row">
                <span class="ks-info-label">Peran</span>
                <span class="ks-info-value">{{ ucfirst($user->role) }}</span>
            </div>
            @if($user->role === 'penghuni')
            <div class="ks-info-row">
                <span class="ks-info-label">Kampus / Instansi</span>
                <span class="ks-info-value">{{ $user->institution ?? '-' }}</span>
            </div>
            @else
            <div class="ks-info-row">
                <span class="ks-info-label">Nama Kos</span>
                <span class="ks-info-value">{{ $user->kos_name ?? '-' }}</span>
            </div>
            <div class="ks-info-row">
                <span class="ks-info-label">Jumlah Kamar</span>
                <span class="ks-info-value">{{ $user->kos_rooms ?? '-' }} kamar</span>
            </div>
            @endif
            <div class="ks-info-row">
                <span class="ks-info-label">Bergabung</span>
                <span class="ks-info-value">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</span>
            </div>
        </div>

        {{-- ── Pengaturan ── --}}
        <p class="ks-section-title">Pengaturan</p>
        <div class="ks-card" style="margin-bottom:1rem;">
            <div class="ks-setting-row" onclick="toggleSetting(this)">
                <div style="display:flex;align-items:center;gap:0.6rem;">
                    <div style="width:34px;height:34px;background:#eff6ff;border-radius:9px;display:flex;align-items:center;justify-content:center;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
                    </div>
                    <span style="font-size:0.875rem;font-weight:600;color:#1e293b;">Notifikasi</span>
                </div>
                <div class="ks-toggle"></div>
            </div>
            <div class="ks-setting-row" onclick="toggleSetting(this)">
                <div style="display:flex;align-items:center;gap:0.6rem;">
                    <div style="width:34px;height:34px;background:#f0fdf4;border-radius:9px;display:flex;align-items:center;justify-content:center;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    </div>
                    <span style="font-size:0.875rem;font-weight:600;color:#1e293b;">Tema Gelap</span>
                </div>
                <div class="ks-toggle off"></div>
            </div>
            <div class="ks-setting-row">
                <div style="display:flex;align-items:center;gap:0.6rem;">
                    <div style="width:34px;height:34px;background:#fffbeb;border-radius:9px;display:flex;align-items:center;justify-content:center;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="3"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                    </div>
                    <span style="font-size:0.875rem;font-weight:600;color:#1e293b;">Bahasa</span>
                </div>
                <span style="font-size:0.82rem;color:#64748b;font-weight:600;">Indonesia ›</span>
            </div>
            <div class="ks-setting-row">
                <div style="display:flex;align-items:center;gap:0.6rem;">
                    <div style="width:34px;height:34px;background:#fdf4ff;border-radius:9px;display:flex;align-items:center;justify-content:center;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <span style="font-size:0.875rem;font-weight:600;color:#1e293b;">Privasi & Keamanan</span>
                </div>
                <span style="font-size:0.82rem;color:#64748b;font-weight:600;">›</span>
            </div>
        </div>

        {{-- ── Versi App ── --}}
        <div style="text-align:center;padding:0.5rem 0;margin-bottom:0.75rem;">
            <p style="margin:0;font-size:0.72rem;color:#94a3b8;">KostSobat v1.0.0 · Made with ❤️</p>
        </div>

        {{-- ── Logout Button ── --}}
        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
            @csrf
            <button type="button" class="ks-logout-btn" onclick="confirmLogout()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16,17 21,12 16,7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Keluar dari Akun
            </button>
        </form>

        <div style="height:0.5rem;"></div>
    </div>
</div>

{{-- Logout Confirmation Modal --}}
<div id="logoutModal" style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:300;display:none;align-items:center;justify-content:center;padding:1.5rem;">
    <div style="background:#fff;border-radius:24px;padding:1.75rem;width:100%;max-width:320px;text-align:center;animation:popIn 0.3s cubic-bezier(0.34,1.56,0.64,1);">
        @keyframes popIn { from{transform:scale(0.8);opacity:0} to{transform:scale(1);opacity:1} }
        <div style="width:60px;height:60px;background:#fef2f2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16,17 21,12 16,7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </div>
        <h3 style="margin:0 0 0.5rem;font-size:1.1rem;font-weight:800;color:#1e293b;">Keluar dari Akun?</h3>
        <p style="margin:0 0 1.5rem;font-size:0.85rem;color:#64748b;line-height:1.5;">Kamu akan keluar dari KostSobat. Sampai jumpa lagi! 👋</p>
        <div style="display:flex;gap:0.6rem;">
            <button onclick="closeModal()" style="flex:1;height:48px;background:#f1f5f9;border:none;border-radius:14px;font-size:0.9rem;font-weight:600;color:#64748b;cursor:pointer;font-family:inherit;">Batal</button>
            <button onclick="doLogout()" style="flex:1;height:48px;background:linear-gradient(135deg,#ef4444,#dc2626);border:none;border-radius:14px;font-size:0.9rem;font-weight:700;color:#fff;cursor:pointer;font-family:inherit;">Keluar</button>
        </div>
    </div>
</div>

<script>
function toggleSetting(row) {
    var toggle = row.querySelector('.ks-toggle');
    if (!toggle) return;
    toggle.classList.toggle('off');
}
function confirmLogout() {
    document.getElementById('logoutModal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('logoutModal').style.display = 'none';
}
function doLogout() {
    var btn = event.target;
    btn.innerHTML = '<span style="border:2px solid rgba(255,255,255,0.4);border-top-color:#fff;border-radius:50%;width:18px;height:18px;animation:spin 0.7s linear infinite;display:inline-block;"></span>';
    setTimeout(() => document.getElementById('logoutForm').submit(), 800);
}
</script>
@endsection
