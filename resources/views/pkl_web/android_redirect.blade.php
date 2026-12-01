@extends('pkl_web.layout')

@section('title', 'Gunakan Aplikasi SIAWI-App')

@section('styles')
    .guard-hero {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .guard-hero__eyebrow {
        font-size: 0.78rem;
        font-weight: 600;
        color: #cbd5e1;
        margin-bottom: 2px;
    }
    .guard-hero__title {
        font-size: 1.15rem;
        font-weight: 800;
        margin: 0;
        color: #ffffff;
        line-height: 1.25;
    }
    .guard-visual {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        background: var(--success-soft);
        border: 1px solid var(--success-border);
        color: var(--success);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.65rem;
        margin-bottom: 14px;
    }
    .guard-heading {
        font-size: clamp(1.25rem, 5vw, 1.45rem);
        font-weight: 800;
        margin: 0 0 8px;
        line-height: 1.25;
        color: var(--ink);
    }
    .guard-desc {
        color: var(--ink-muted);
        margin: 0 0 18px;
        font-size: 0.94rem;
    }
    .step-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 20px;
    }
    .step-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 11px 12px;
        background: var(--surface-soft);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: 0.88rem;
        color: var(--ink);
    }
    .step-item__num {
        width: 24px;
        height: 24px;
        border-radius: 7px;
        background: var(--brand);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .guard-footnote {
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid var(--border);
        font-size: 0.84rem;
        color: var(--ink-muted);
        display: flex;
        align-items: flex-start;
        gap: 8px;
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
        <div class="hero-band__inner">
            <div class="guard-hero">
                <div class="brand-medallion">
                    <img src="{{ $logoUrl }}" alt="Logo {{ $schoolName }}">
                </div>
                <div>
                    <div class="guard-hero__eyebrow">{{ $schoolName }}</div>
                    <div class="guard-hero__title">SIAWI Presensi PKL</div>
                </div>
            </div>
        </div>
    </header>

    <main class="content-wrap">
        <section class="card card--elevated" aria-labelledby="android-heading">
            <div class="guard-visual" aria-hidden="true">
                <i class="fab fa-android"></i>
            </div>

            <div class="status-chip status-chip--brand" style="margin-bottom: 10px;">
                <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                <span>Perangkat Android Terdeteksi</span>
            </div>

            <h1 id="android-heading" class="guard-heading">Gunakan Aplikasi SIAWI-App</h1>
            <p class="guard-desc">
                Portal web ini dibuat khusus untuk siswa pengguna iPhone. Untuk perangkat Android, seluruh presensi PKL dilakukan melalui aplikasi resmi <strong>SIAWI-App</strong>.
            </p>

            <div class="step-list">
                <div class="step-item">
                    <span class="step-item__num">1</span>
                    <div>Unduh atau perbarui <strong>SIAWI-App</strong> melalui Google Play Store dengan tombol di bawah.</div>
                </div>
                <div class="step-item">
                    <span class="step-item__num">2</span>
                    <div>Login menggunakan <strong>NIS</strong> dan kata sandi Anda, lalu buka menu <strong>Presensi PKL</strong>.</div>
                </div>
            </div>

            <a href="{{ $playStoreUrl }}" class="btn btn--success btn--block" id="btn-play-store">
                <i class="fab fa-google-play" aria-hidden="true"></i>
                <span>Buka SIAWI-App di Play Store</span>
            </a>

            <div class="guard-footnote">
                <i class="fas fa-info-circle" style="margin-top: 2px; color: var(--brand);" aria-hidden="true"></i>
                <span>Jika SIAWI-App sudah terpasang di HP Anda, silakan buka langsung dari layar utama Android.</span>
            </div>
        </section>

        <div class="footer-copy">{{ $schoolName }} &middot; Sistem Informasi Akademik</div>
    </main>
</div>
@endsection
