@extends('pkl_web.layout')

@section('title', 'Khusus Perangkat iPhone')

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
        background: var(--warning-soft);
        border: 1px solid var(--warning-border);
        color: var(--warning);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        margin-bottom: 14px;
    }
    .guard-heading {
        font-size: clamp(1.25rem, 4.5vw, 1.45rem);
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
    .device-guide {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
        margin-bottom: 18px;
    }
    .device-guide__item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px;
        background: var(--surface-soft);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
    }
    .device-guide__icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: var(--brand-soft);
        color: var(--brand);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .device-guide__icon--android {
        background: var(--success-soft);
        color: var(--success);
    }
    .device-guide__title {
        font-weight: 700;
        font-size: 0.92rem;
        color: var(--ink);
        margin-bottom: 2px;
    }
    .device-guide__text {
        font-size: 0.85rem;
        color: var(--ink-muted);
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
                    <div class="guard-hero__title">Portal Presensi PKL iOS</div>
                </div>
            </div>
        </div>
    </header>

    <main class="content-wrap">
        <section class="card card--elevated" aria-labelledby="desktop-heading">
            <div class="guard-visual" aria-hidden="true">
                <i class="fas fa-shield-alt"></i>
            </div>

            <div class="status-chip status-chip--warning" style="margin-bottom: 10px;">
                <i class="fas fa-desktop" aria-hidden="true"></i>
                <span>Akses Komputer Dibatasi</span>
            </div>

            <h1 id="desktop-heading" class="guard-heading">Buka Halaman Ini dari Ponsel Anda</h1>
            <p class="guard-desc">
                Presensi PKL wajib dilakukan dari perangkat ponsel siswa karena memerlukan verifikasi GPS lokasi mitra, kamera depan langsung, dan Lock Device.
            </p>

            <div class="device-guide">
                <div class="device-guide__item">
                    <div class="device-guide__icon" aria-hidden="true">
                        <i class="fab fa-apple"></i>
                    </div>
                    <div>
                        <div class="device-guide__title">Siswa Pengguna iPhone / iPad</div>
                        <div class="device-guide__text">Buka tautan ini langsung dari browser <strong>Safari</strong> di iPhone Anda, lalu login dengan NIS.</div>
                    </div>
                </div>

                <div class="device-guide__item">
                    <div class="device-guide__icon device-guide__icon--android" aria-hidden="true">
                        <i class="fab fa-android"></i>
                    </div>
                    <div>
                        <div class="device-guide__title">Siswa Pengguna Android</div>
                        <div class="device-guide__text">Gunakan aplikasi resmi <strong>SIAWI-App</strong> yang tersedia di Google Play Store.</div>
                    </div>
                </div>
            </div>

            <a href="{{ $playStoreUrl }}" class="btn btn--outline btn--block" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-google-play" aria-hidden="true"></i>
                <span>Lihat SIAWI-App di Play Store</span>
            </a>
        </section>

        <div class="footer-copy">{{ $schoolName }} &middot; Sistem Informasi Akademik</div>
    </main>
</div>
@endsection
