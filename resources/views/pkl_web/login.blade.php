@extends('pkl_web.layout')

@section('title', 'Login Siswa PKL')

@section('styles')
    .login-hero {
        text-align: center;
        padding-bottom: 12px;
    }
    .login-hero__medallion {
        margin: 0 auto 14px;
        width: 66px;
        height: 66px;
        border-radius: 18px;
        padding: 8px;
    }
    .login-hero__title {
        margin: 0;
        font-size: clamp(1.35rem, 5vw, 1.55rem);
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.01em;
    }
    .login-hero__sub {
        margin: 4px 0 0;
        font-size: 0.9rem;
        color: #dbeafe;
    }
    .login-card-title {
        font-size: 1.08rem;
        font-weight: 800;
        color: var(--ink);
        margin: 0 0 4px;
    }
    .login-card-desc {
        font-size: 0.88rem;
        color: var(--ink-muted);
        margin: 0 0 18px;
    }
    .password-box {
        position: relative;
        display: flex;
        align-items: center;
    }
    .password-box .field__input {
        padding-right: 48px;
    }
    .password-toggle {
        position: absolute;
        right: 3px;
        width: 44px;
        height: 44px;
        border: 0;
        background: transparent;
        color: var(--ink-muted);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }
    .password-toggle:hover {
        color: var(--ink);
        background: var(--surface-soft);
    }
    .device-strip {
        margin-top: 16px;
        padding: 12px 13px;
        border-radius: var(--radius-sm);
        background: var(--surface-soft);
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.84rem;
    }
    .device-strip__icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: var(--brand-soft);
        color: var(--brand);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .device-strip__label {
        color: var(--ink-muted);
        font-size: 0.78rem;
    }
    .device-strip__name {
        font-weight: 700;
        color: var(--ink);
    }
    .pwa-card {
        margin-top: 14px;
        padding: 14px 16px;
        border-radius: var(--radius-md);
        background: var(--surface);
        border: 1px solid var(--border);
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 0.86rem;
        color: var(--ink-muted);
    }
    .pwa-card__icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--accent-soft);
        color: #78350f;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.95rem;
    }
    .pwa-card strong {
        color: var(--ink);
    }
@endsection

@section('content')
@php
    $schoolName = $setting->nama_sekolah ?? 'SMK Wisata Indonesia';
    $logoUrl = ($setting && !empty($setting->logo))
        ? asset('storage/gambar/' . $setting->logo)
        : asset('favicon.ico');
@endphp
<div class="page-canvas">
    <header class="hero-band">
        <div class="hero-band__inner login-hero">
            <div class="brand-medallion login-hero__medallion">
                <img src="{{ $logoUrl }}" alt="Logo {{ $schoolName }}">
            </div>
            <h1 class="login-hero__title">Presensi PKL Siswa</h1>
            <p class="login-hero__sub">{{ $schoolName }} &middot; Portal Khusus iPhone</p>
        </div>
    </header>

    <main class="content-wrap">
        <div id="inapp-warning" class="alert alert--warning hidden" role="alert">
            <i class="fas fa-external-link-alt alert__icon" aria-hidden="true"></i>
            <div>
                <strong>Buka di Safari:</strong> Tautan ini dibuka dari browser dalam aplikasi (WhatsApp/Instagram). Ketuk ikon <strong>Safari</strong> di pojok bawah agar GPS, kamera, dan Lock Device berfungsi normal.
            </div>
        </div>

        <section class="card card--elevated" aria-labelledby="form-login-heading">
            <h2 id="form-login-heading" class="login-card-title">Masuk Akun Siswa</h2>
            <p class="login-card-desc">Gunakan NIS dan kata sandi yang sama dengan aplikasi SIAWI.</p>

            @if (session('status'))
                <div class="alert alert--success" role="status">
                    <i class="fas fa-check-circle alert__icon" aria-hidden="true"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if ($errors->has('device_lock'))
                <div class="alert alert--danger" role="alert">
                    <i class="fas fa-lock alert__icon" aria-hidden="true"></i>
                    <div>{{ $errors->first('device_lock') }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('pkl-ios.authenticate') }}" id="login-form" novalidate>
                @csrf
                <input type="hidden" name="device_id" id="input-device-id" value="{{ $deviceId }}">
                <input type="hidden" name="is_pwa" id="input-is-pwa" value="0">

                <div class="field">
                    <label for="nis" class="field__label">Nomor Induk Siswa (NIS)</label>
                    <div class="input-group">
                        <i class="fas fa-id-card input-group__icon" aria-hidden="true"></i>
                        <input
                            type="text"
                            id="nis"
                            name="nis"
                            class="field__input field__input--icon"
                            value="{{ old('nis') }}"
                            inputmode="numeric"
                            autocomplete="username"
                            placeholder="Contoh: 20241001"
                            required
                        >
                    </div>
                    @error('nis')
                        <div class="field__error" role="alert">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password" class="field__label">Kata Sandi</label>
                    <div class="input-group password-box">
                        <i class="fas fa-key input-group__icon" aria-hidden="true"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="field__input field__input--icon"
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            required
                        >
                        <button
                            type="button"
                            class="password-toggle"
                            id="toggle-password"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            aria-pressed="false"
                        >
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="field__error" role="alert">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn--primary btn--block" id="btn-login">
                    <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                    <span>Masuk ke Presensi PKL</span>
                </button>
            </form>

            <div class="device-strip">
                <div class="device-strip__icon" aria-hidden="true">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <div class="device-strip__label">Perangkat iOS Terdeteksi (Lock Device Aktif)</div>
                    <div class="device-strip__name" id="device-label">{{ $deviceName }}</div>
                </div>
            </div>
        </section>

        <aside class="pwa-card hidden" id="pwa-install-tip" aria-label="Panduan simpan ke layar utama">
            <div class="pwa-card__icon" aria-hidden="true">
                <i class="fas fa-plus-square"></i>
            </div>
            <div>
                <strong>Pasang di Layar Utama iPhone:</strong> Ketuk tombol <strong>Bagikan (Share)</strong> di Safari lalu pilih <strong>Tambahkan ke Layar Utama</strong> agar akses presensi lebih cepat dan kunci perangkat tetap tersimpan.
            </div>
        </aside>

        <div class="footer-copy">{{ $schoolName }} &middot; SIAWI Portal iOS</div>
    </main>
</div>
@endsection

@section('scripts')
<script>
    (async function () {
        const enforceIosOnly = @json($enforceIosOnly);
        const playStoreUrl = @json($playStoreUrl);
        const serverDeviceId = @json($deviceId);

        if (enforceIosOnly && window.SiawiDevice.isAndroidClient()) {
            window.location.replace(playStoreUrl);
            return;
        }

        const isPwa = window.SiawiDevice.isStandalone();
        document.getElementById('input-is-pwa').value = isPwa ? '1' : '0';

        if (window.SiawiDevice.isInAppBrowser()) {
            document.getElementById('inapp-warning').classList.remove('hidden');
        }

        if (!isPwa && window.SiawiDevice.isLikelyIos()) {
            document.getElementById('pwa-install-tip').classList.remove('hidden');
        }

        const syncedId = await window.SiawiDevice.syncDeviceId(serverDeviceId);
        if (syncedId) {
            document.getElementById('input-device-id').value = syncedId;
        }

        const toggleBtn = document.getElementById('toggle-password');
        const passInput = document.getElementById('password');
        toggleBtn.addEventListener('click', function () {
            const isHidden = passInput.type === 'password';
            passInput.type = isHidden ? 'text' : 'password';
            toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            toggleBtn.innerHTML = isHidden
                ? '<i class="fas fa-eye-slash" aria-hidden="true"></i>'
                : '<i class="fas fa-eye" aria-hidden="true"></i>';
        });

        const form = document.getElementById('login-form');
        const submitBtn = document.getElementById('btn-login');
        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Memeriksa akun...</span>';
        });
    })();
</script>
@endsection
