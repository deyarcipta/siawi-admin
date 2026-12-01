@extends('pkl_web.layout')

@section('title', 'Presensi PKL')

@section('styles')
    .app-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }
    .student-id {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }
    .student-id__medallion {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        padding: 5px;
    }
    .student-id__name {
        font-size: 0.98rem;
        font-weight: 800;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .student-id__meta {
        font-size: 0.8rem;
        color: #dbeafe;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .btn-logout-hero {
        min-height: 44px;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.32);
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        font-size: 0.83rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        flex-shrink: 0;
    }
    .btn-logout-hero:hover {
        background: rgba(255, 255, 255, 0.2);
    }
    .clock-bar {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 10px;
        padding-top: 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.16);
    }
    .clock-bar__time {
        font-size: clamp(1.35rem, 6vw, 1.65rem);
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.02em;
    }
    .clock-bar__date {
        font-size: 0.83rem;
        color: #dbeafe;
        text-align: right;
    }
    .card-header-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }
    .company-kicker {
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--ink-muted);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 2px;
    }
    .company-name {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--ink);
        margin: 0;
        line-height: 1.3;
    }
    .today-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .today-tile {
        padding: 12px 13px;
        border-radius: var(--radius-md);
        background: var(--surface-soft);
        border: 1px solid var(--border);
    }
    .today-tile--done {
        background: var(--success-soft);
        border-color: var(--success-border);
    }
    .today-tile__label {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--ink-muted);
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
    }
    .today-tile__time {
        font-size: 1.18rem;
        font-weight: 800;
        color: var(--ink);
    }
    .today-tile__sub {
        font-size: 0.78rem;
        color: var(--ink-muted);
        margin-top: 2px;
    }
    .section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin: 0 0 12px;
    }
    .section-head__title {
        font-size: 0.98rem;
        font-weight: 800;
        color: var(--ink);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .step-badge {
        width: 24px;
        height: 24px;
        border-radius: 7px;
        background: var(--brand);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .gps-panel {
        padding: 14px;
        border-radius: var(--radius-md);
        background: var(--surface-soft);
        border: 1px solid var(--border);
        margin-bottom: 16px;
    }
    .gps-panel__top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 8px;
    }
    .gps-meter {
        display: flex;
        align-items: baseline;
        gap: 6px;
        margin-bottom: 4px;
    }
    .gps-meter__val {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--ink);
    }
    .gps-meter__max {
        font-size: 0.85rem;
        color: var(--ink-muted);
    }
    .gps-detail {
        font-size: 0.85rem;
        color: var(--ink-muted);
        margin-bottom: 12px;
    }
    .camera-frame {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 3;
        background: #0f172a;
        border-radius: var(--radius-md);
        overflow: hidden;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid var(--border);
    }
    .camera-frame video,
    .camera-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .camera-frame video {
        transform: scaleX(-1);
    }
    .camera-placeholder {
        color: #e2e8f0;
        text-align: center;
        padding: 20px;
        font-size: 0.88rem;
        max-width: 260px;
    }
    .camera-placeholder__icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        margin-bottom: 10px;
    }
    .camera-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .camera-actions .btn {
        flex: 1 1 140px;
    }
    .submit-hint {
        font-size: 0.83rem;
        color: var(--ink-muted);
        margin-top: 9px;
        text-align: center;
    }
    .info-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .info-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--surface-soft);
        font-size: 0.88rem;
    }
    .info-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }
    .info-item__key {
        color: var(--ink-muted);
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .info-item__key i {
        width: 16px;
        text-align: center;
        color: var(--brand);
    }
    .info-item__val {
        font-weight: 700;
        color: var(--ink);
        text-align: right;
        word-break: break-word;
    }
    .segmented {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .segmented__option {
        position: relative;
    }
    .segmented__option input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
    }
    .segmented__label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 48px;
        border: 1.5px solid var(--border-strong);
        border-radius: var(--radius-sm);
        font-weight: 700;
        cursor: pointer;
        background: var(--surface);
        color: var(--ink);
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .segmented__option input:checked + .segmented__label {
        background: var(--brand);
        border-color: var(--brand);
        color: #ffffff;
    }
    .segmented__option input:focus-visible + .segmented__label {
        outline: 2px solid var(--brand);
        outline-offset: 2px;
    }
    .file-drop {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border: 1.5px dashed var(--border-strong);
        border-radius: var(--radius-sm);
        background: var(--surface-soft);
        cursor: pointer;
        min-height: 54px;
    }
    .file-drop__icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: var(--brand-soft);
        color: var(--brand);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .file-drop__text {
        font-size: 0.86rem;
        color: var(--ink);
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .file-drop__sub {
        font-size: 0.78rem;
        color: var(--ink-muted);
    }
    .filter-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 14px;
    }
    .summary-strip {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-bottom: 14px;
    }
    .summary-item {
        text-align: center;
        padding: 12px 6px;
        border-radius: var(--radius-md);
        border: 1px solid var(--border);
        background: var(--surface-soft);
    }
    .summary-item--hadir {
        background: var(--success-soft);
        border-color: var(--success-border);
    }
    .summary-item--izin {
        background: var(--brand-soft);
        border-color: var(--brand-border);
    }
    .summary-item--sakit {
        background: var(--warning-soft);
        border-color: var(--warning-border);
    }
    .summary-item__num {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--ink);
    }
    .summary-item__lbl {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--ink-muted);
        margin-top: 2px;
    }
    .riwayat-item {
        padding: 13px 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        background: var(--surface);
    }
    .riwayat-item + .riwayat-item {
        margin-top: 10px;
    }
    .riwayat-item__top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 6px;
    }
    .riwayat-item__date {
        font-weight: 700;
        font-size: 0.92rem;
        color: var(--ink);
    }
    .riwayat-item__meta {
        font-size: 0.84rem;
        color: var(--ink-muted);
    }
    .bottom-nav {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        background: var(--surface);
        border-top: 1px solid var(--border);
        box-shadow: 0 -4px 16px rgba(15, 23, 42, 0.06);
        padding: 4px 10px calc(6px + env(safe-area-inset-bottom));
        z-index: 40;
    }
    .bottom-nav__inner {
        max-width: 500px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
    }
    .nav-tab {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        min-height: 54px;
        padding: 6px 4px;
        border: 0;
        border-radius: var(--radius-sm);
        background: transparent;
        color: var(--ink-muted);
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
    }
    .nav-tab[aria-selected="true"] {
        color: var(--brand);
        background: var(--brand-soft);
    }
    .nav-tab[aria-selected="true"]::before {
        content: "";
        position: absolute;
        top: -4px;
        left: 24%;
        right: 24%;
        height: 3px;
        border-radius: 0 0 3px 3px;
        background: var(--brand);
    }
    .nav-tab i {
        font-size: 1.08rem;
    }
    .state-box {
        text-align: center;
        padding: 24px 14px;
        color: var(--ink-muted);
        font-size: 0.92rem;
    }
    .state-box__title {
        font-weight: 800;
        color: var(--ink);
        margin-bottom: 6px;
        font-size: 1rem;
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
            <div class="app-header-row">
                <div class="student-id">
                    <div class="brand-medallion student-id__medallion">
                        <img src="{{ $logoUrl }}" alt="Logo {{ $schoolName }}">
                    </div>
                    <div style="min-width: 0;">
                        <div class="student-id__name">{{ $siswa->nama_siswa }}</div>
                        <div class="student-id__meta">NIS {{ $siswa->nis }} &middot; {{ $siswa->kelas->nama_kelas ?? '-' }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('pkl-ios.logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout-hero" aria-label="Keluar dari akun">
                        <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>

            <div class="clock-bar">
                <div class="clock-bar__time tabular" id="live-clock">--:--:-- WIB</div>
                <div class="clock-bar__date" id="live-date">{{ now()->translatedFormat('l, d F Y') }}</div>
            </div>
        </div>
    </header>

    <div class="content-wrap content-wrap--with-nav">
        <div id="inapp-warning" class="alert alert--warning hidden" role="alert">
            <i class="fas fa-external-link-alt alert__icon" aria-hidden="true"></i>
            <div>Buka halaman ini di <strong>Safari</strong> agar izin GPS dan kamera tidak terblokir.</div>
        </div>

        <div id="global-feedback" class="hidden" role="status" aria-live="polite"></div>

        {{-- TAB 1: PRESENSI --}}
        <main id="panel-presensi" role="tabpanel" aria-labelledby="tab-presensi">
            <section id="status-loading" class="card card--elevated">
                <div class="state-box">
                    <div class="state-box__title"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Memuat Data PKL</div>
                    <div>Mengambil lokasi mitra, aturan presensi, dan catatan kehadiran hari ini...</div>
                </div>
            </section>

            <section id="status-error" class="card card--elevated hidden">
                <div class="state-box">
                    <div class="state-box__title">Data PKL Tidak Dapat Dimuat</div>
                    <p id="status-error-msg" style="margin: 6px 0 16px;"></p>
                    <button type="button" class="btn btn--primary" id="btn-retry-status">
                        <i class="fas fa-redo" aria-hidden="true"></i>
                        <span>Coba Muat Ulang</span>
                    </button>
                </div>
            </section>

            <div id="status-ready" class="hidden">
                {{-- RINGKASAN HARI INI & MITRA --}}
                <section class="card card--elevated" aria-label="Ringkasan presensi hari ini">
                    <div class="card-header-row">
                        <div style="min-width: 0;">
                            <div class="company-kicker">Lokasi Mitra PKL</div>
                            <h1 class="company-name" id="hero-perusahaan">-</h1>
                        </div>
                        <span id="today-status-chip" class="status-chip status-chip--neutral">Belum Presensi</span>
                    </div>

                    <div class="today-grid">
                        <div class="today-tile" id="tile-masuk">
                            <div class="today-tile__label">
                                <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                                <span>Jam Masuk</span>
                            </div>
                            <div class="today-tile__time tabular" id="res-jam-masuk">--:--</div>
                            <div class="today-tile__sub" id="res-jarak-masuk">Belum tercatat</div>
                        </div>
                        <div class="today-tile" id="tile-pulang">
                            <div class="today-tile__label">
                                <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                                <span>Jam Pulang</span>
                            </div>
                            <div class="today-tile__time tabular" id="res-jam-pulang">--:--</div>
                            <div class="today-tile__sub" id="res-jarak-pulang">Belum tercatat</div>
                        </div>
                    </div>
                </section>

                {{-- AKSI PRESENSI: GPS + KAMERA + SUBMIT --}}
                <section class="card card--elevated" aria-labelledby="action-heading">
                    <div class="section-head">
                        <h2 id="action-heading" class="section-head__title">
                            <span class="step-badge">1</span>
                            <span>Verifikasi Lokasi GPS</span>
                        </h2>
                        <span id="gps-chip" class="status-chip status-chip--neutral">Menunggu GPS</span>
                    </div>

                    <div class="gps-panel">
                        <div class="gps-meter">
                            <span class="gps-meter__val tabular" id="gps-distance-val">-- m</span>
                            <span class="gps-meter__max" id="gps-radius-max">dari batas -- m</span>
                        </div>
                        <div id="gps-detail" class="gps-detail">Menentukan posisi Anda terhadap kantor mitra PKL...</div>
                        <button type="button" class="btn btn--soft" id="btn-refresh-gps" style="min-height: 44px; padding: 8px 14px; font-size: 0.86rem;">
                            <i class="fas fa-crosshairs" aria-hidden="true"></i>
                            <span>Perbarui Lokasi GPS</span>
                        </button>
                    </div>

                    <div id="camera-section">
                        <div class="section-head">
                            <h2 class="section-head__title">
                                <span class="step-badge">2</span>
                                <span>Foto Selfie Langsung</span>
                            </h2>
                            <span id="foto-req-label" class="status-chip status-chip--neutral">Wajib</span>
                        </div>

                        <div class="camera-frame" id="camera-frame">
                            <div class="camera-placeholder" id="camera-placeholder">
                                <div class="camera-placeholder__icon" aria-hidden="true">
                                    <i class="fas fa-camera"></i>
                                </div>
                                <div>Tekan <strong>Aktifkan Kamera</strong> untuk mengambil foto selfie langsung.</div>
                            </div>
                            <video id="camera-video" class="hidden" playsinline autoplay muted></video>
                            <img id="camera-preview" class="hidden" alt="Pratinjau foto selfie presensi">
                            <canvas id="camera-canvas" class="hidden"></canvas>
                        </div>

                        <div id="camera-error" class="alert alert--danger hidden" role="alert">
                            <i class="fas fa-exclamation-triangle alert__icon" aria-hidden="true"></i>
                            <div id="camera-error-msg"></div>
                        </div>

                        <div class="camera-actions">
                            <button type="button" class="btn btn--outline" id="btn-start-camera">
                                <i class="fas fa-video" aria-hidden="true"></i>
                                <span>Aktifkan Kamera</span>
                            </button>
                            <button type="button" class="btn btn--primary hidden" id="btn-capture-photo">
                                <i class="fas fa-camera" aria-hidden="true"></i>
                                <span>Ambil Foto</span>
                            </button>
                            <button type="button" class="btn btn--outline hidden" id="btn-retake-photo">
                                <i class="fas fa-redo" aria-hidden="true"></i>
                                <span>Ulangi Foto</span>
                            </button>
                        </div>
                    </div>

                    <button type="button" class="btn btn--success btn--block" id="btn-submit-presensi" disabled>
                        <i class="fas fa-check-circle" aria-hidden="true"></i>
                        <span id="btn-submit-label">Kirim Presensi Masuk</span>
                    </button>
                    <div id="submit-hint" class="submit-hint"></div>
                </section>

                {{-- DETAIL MITRA & LOCK DEVICE --}}
                <section class="card" aria-label="Informasi penempatan PKL dan perangkat">
                    <div class="section-head">
                        <h2 class="section-head__title">Informasi Penempatan &amp; Keamanan</h2>
                    </div>
                    <div class="info-list">
                        <div class="info-item">
                            <span class="info-item__key"><i class="fas fa-building" aria-hidden="true"></i> Mitra</span>
                            <span class="info-item__val" id="info-perusahaan">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-item__key"><i class="fas fa-bullseye" aria-hidden="true"></i> Radius</span>
                            <span class="info-item__val" id="info-radius">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-item__key"><i class="fas fa-user-tie" aria-hidden="true"></i> Pembimbing</span>
                            <span class="info-item__val" id="info-pembimbing">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-item__key"><i class="fas fa-sliders-h" aria-hidden="true"></i> Aturan</span>
                            <span class="info-item__val" id="info-mode">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-item__key"><i class="fas fa-lock" aria-hidden="true"></i> Perangkat</span>
                            <span class="info-item__val" id="info-device">{{ $deviceName }}</span>
                        </div>
                    </div>
                </section>
            </div>
        </main>

        {{-- TAB 2: IZIN / SAKIT --}}
        <section id="panel-izin" class="hidden" role="tabpanel" aria-labelledby="tab-izin">
            <div class="card card--elevated">
                <div class="section-head">
                    <h2 class="section-head__title">Pengajuan Izin / Sakit</h2>
                </div>
                <p class="muted" style="margin: 0 0 16px; font-size: 0.9rem;">
                    Kirim keterangan jika berhalangan hadir PKL hari ini. Pengajuan tidak dapat dilakukan apabila Anda sudah mencatat presensi masuk.
                </p>

                <div id="izin-feedback" class="hidden" role="status" aria-live="polite"></div>

                <form id="izin-form">
                    <div class="field">
                        <span class="field__label">Jenis Pengajuan</span>
                        <div class="segmented">
                            <div class="segmented__option">
                                <input type="radio" name="status" id="izin-type-izin" value="izin" checked>
                                <label for="izin-type-izin" class="segmented__label">
                                    <i class="fas fa-file-alt" aria-hidden="true"></i>
                                    <span>Izin</span>
                                </label>
                            </div>
                            <div class="segmented__option">
                                <input type="radio" name="status" id="izin-type-sakit" value="sakit">
                                <label for="izin-type-sakit" class="segmented__label">
                                    <i class="fas fa-notes-medical" aria-hidden="true"></i>
                                    <span>Sakit</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label for="izin-keterangan" class="field__label">Alasan / Keterangan</label>
                        <textarea id="izin-keterangan" name="keterangan" class="field__textarea" placeholder="Tuliskan alasan izin atau kondisi sakit Anda" required></textarea>
                    </div>

                    <div class="field">
                        <label for="izin-bukti" class="field__label">Foto Surat / Bukti (Opsional)</label>
                        <label for="izin-bukti" class="file-drop">
                            <div class="file-drop__icon" aria-hidden="true">
                                <i class="fas fa-image"></i>
                            </div>
                            <div style="min-width: 0;">
                                <div class="file-drop__text" id="izin-file-name">Pilih foto surat dokter atau bukti</div>
                                <div class="file-drop__sub">Format JPG, PNG, atau WEBP</div>
                            </div>
                        </label>
                        <input type="file" id="izin-bukti" name="bukti" class="hidden" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn--primary btn--block" id="btn-submit-izin">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        <span>Kirim Pengajuan</span>
                    </button>
                </form>
            </div>
        </section>

        {{-- TAB 3: RIWAYAT --}}
        <section id="panel-riwayat" class="hidden" role="tabpanel" aria-labelledby="tab-riwayat">
            <div class="card card--elevated">
                <div class="section-head">
                    <h2 class="section-head__title">Riwayat Presensi PKL</h2>
                </div>

                <div class="filter-row">
                    <div>
                        <label for="filter-bulan" class="field__label" style="font-size: 0.82rem;">Bulan</label>
                        <select id="filter-bulan" class="field__select">
                            @php
                                $bulanNames = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
                            @endphp
                            @foreach($bulanNames as $num => $label)
                                <option value="{{ $num }}" {{ $num === (int) now()->month ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="filter-tahun" class="field__label" style="font-size: 0.82rem;">Tahun</label>
                        <select id="filter-tahun" class="field__select">
                            @for($y = now()->year; $y >= now()->year - 2; $y--)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="summary-strip" id="riwayat-summary">
                    <div class="summary-item summary-item--hadir">
                        <div class="summary-item__num tabular" id="sum-hadir">0</div>
                        <div class="summary-item__lbl">Hadir</div>
                    </div>
                    <div class="summary-item summary-item--izin">
                        <div class="summary-item__num tabular" id="sum-izin">0</div>
                        <div class="summary-item__lbl">Izin</div>
                    </div>
                    <div class="summary-item summary-item--sakit">
                        <div class="summary-item__num tabular" id="sum-sakit">0</div>
                        <div class="summary-item__lbl">Sakit</div>
                    </div>
                </div>

                <div id="riwayat-list">
                    <div class="state-box">Memuat riwayat presensi...</div>
                </div>
            </div>
        </section>
    </div>
</div>

<nav class="bottom-nav" aria-label="Navigasi utama presensi PKL">
    <div class="bottom-nav__inner" role="tablist">
        <button type="button" class="nav-tab" id="tab-presensi" role="tab" aria-selected="true" aria-controls="panel-presensi">
            <i class="fas fa-fingerprint" aria-hidden="true"></i>
            <span>Presensi</span>
        </button>
        <button type="button" class="nav-tab" id="tab-izin" role="tab" aria-selected="false" aria-controls="panel-izin">
            <i class="fas fa-envelope-open-text" aria-hidden="true"></i>
            <span>Izin / Sakit</span>
        </button>
        <button type="button" class="nav-tab" id="tab-riwayat" role="tab" aria-selected="false" aria-controls="panel-riwayat">
            <i class="fas fa-history" aria-hidden="true"></i>
            <span>Riwayat</span>
        </button>
    </div>
</nav>
@endsection

@section('scripts')
<script>
    (async function () {
        const enforceIosOnly = @json($enforceIosOnly);
        const playStoreUrl = @json($playStoreUrl);
        const serverDeviceId = @json($deviceId);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        if (enforceIosOnly && window.SiawiDevice.isAndroidClient()) {
            window.location.replace(playStoreUrl);
            return;
        }

        if (window.SiawiDevice.isInAppBrowser()) {
            document.getElementById('inapp-warning').classList.remove('hidden');
        }

        // --- LIVE WIB CLOCK ---
        function updateClock() {
            const now = new Date();
            const hh = String(now.getHours()).padStart(2, '0');
            const mm = String(now.getMinutes()).padStart(2, '0');
            const ss = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('live-clock').textContent = hh + ':' + mm + ':' + ss + ' WIB';
        }
        updateClock();
        setInterval(updateClock, 1000);

        const deviceId = await window.SiawiDevice.syncDeviceId(serverDeviceId);
        const isPwa = window.SiawiDevice.isStandalone() ? '1' : '0';

        const state = {
            target: null,
            lat: null,
            lng: null,
            distance: null,
            gpsOk: false,
            photoBase64: null,
            stream: null,
            activeTab: 'presensi',
        };

        // --- TAB NAVIGATION ---
        const tabs = ['presensi', 'izin', 'riwayat'];
        function switchTab(name) {
            state.activeTab = name;
            tabs.forEach((t) => {
                document.getElementById('tab-' + t).setAttribute('aria-selected', t === name ? 'true' : 'false');
                document.getElementById('panel-' + t).classList.toggle('hidden', t !== name);
            });
            if (name === 'riwayat') {
                loadRiwayat();
            }
            if (name !== 'presensi') {
                stopCamera();
            }
        }
        tabs.forEach((t) => {
            document.getElementById('tab-' + t).addEventListener('click', () => switchTab(t));
        });

        // --- FILE PICKER LABEL ---
        const izinFileInput = document.getElementById('izin-bukti');
        const izinFileName = document.getElementById('izin-file-name');
        izinFileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                izinFileName.textContent = this.files[0].name;
            } else {
                izinFileName.textContent = 'Pilih foto surat dokter atau bukti';
            }
        });

        // --- FEEDBACK HELPER ---
        function showFeedback(elId, type, message) {
            const box = document.getElementById(elId);
            const icon = type === 'success' ? 'fa-check-circle' : (type === 'danger' ? 'fa-exclamation-circle' : 'fa-info-circle');
            box.className = 'alert alert--' + type;
            box.innerHTML = '<i class="fas ' + icon + ' alert__icon" aria-hidden="true"></i><div></div>';
            box.querySelector('div').textContent = message;
            box.classList.remove('hidden');
            box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // --- HAVERSINE (METER) ---
        function haversineMeters(lat1, lon1, lat2, lon2) {
            const R = 6371000;
            const toRad = (d) => d * Math.PI / 180;
            const dLat = toRad(lat2 - lat1);
            const dLon = toRad(lon2 - lon1);
            const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
            return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
        }

        // --- LOAD STATUS TARGET ---
        async function loadStatus() {
            document.getElementById('status-loading').classList.remove('hidden');
            document.getElementById('status-error').classList.add('hidden');
            document.getElementById('status-ready').classList.add('hidden');

            try {
                const res = await fetch(@json(route('pkl-ios.status')), {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.status === 401) {
                    window.location.href = @json(route('pkl-ios.login'));
                    return;
                }
                const json = await res.json();
                if (!res.ok || !json.success) {
                    throw new Error(json.message || 'Gagal memuat status presensi PKL.');
                }

                state.target = json.data;
                renderStatus();
                document.getElementById('status-loading').classList.add('hidden');
                document.getElementById('status-ready').classList.remove('hidden');
                requestGps();
            } catch (err) {
                document.getElementById('status-loading').classList.add('hidden');
                document.getElementById('status-error-msg').textContent = err.message || 'Terjadi gangguan koneksi.';
                document.getElementById('status-error').classList.remove('hidden');
            }
        }

        function getNextActionType() {
            if (!state.target) return null;
            if (state.target.aksi.can_presensi_masuk) return 'masuk';
            if (state.target.aksi.can_presensi_pulang) return 'pulang';
            return null;
        }

        function isPhotoRequired() {
            const type = getNextActionType();
            if (!state.target || !type) return false;
            return type === 'masuk'
                ? !!state.target.aturan_presensi.wajib_foto_masuk
                : !!state.target.aturan_presensi.wajib_foto_pulang;
        }

        function renderStatus() {
            const d = state.target;
            const p = d.perusahaan;
            const aturan = d.aturan_presensi;
            const today = d.presensi_hari_ini;
            const maxR = p.radius_meter || 50;

            document.getElementById('hero-perusahaan').textContent = p.nama_perusahaan || '-';
            document.getElementById('info-perusahaan').textContent = p.nama_perusahaan || '-';
            document.getElementById('info-radius').textContent = maxR + ' meter';
            document.getElementById('gps-radius-max').textContent = 'dari batas ' + maxR + ' m';
            document.getElementById('info-pembimbing').textContent = p.pembimbing_sekolah || '-';
            document.getElementById('info-mode').textContent = aturan.mode_label || '-';
            if (aturan.device_terdaftar) {
                document.getElementById('info-device').textContent = aturan.device_terdaftar;
            }

            const statusChip = document.getElementById('today-status-chip');
            if (today && (today.status === 'izin' || today.status === 'sakit')) {
                statusChip.className = 'status-chip status-chip--warning';
                statusChip.textContent = today.status === 'sakit' ? 'Tercatat Sakit' : 'Tercatat Izin';
            } else if (today && today.sudah_pulang) {
                statusChip.className = 'status-chip status-chip--success';
                statusChip.textContent = 'Selesai Hari Ini';
            } else if (today && today.sudah_masuk) {
                statusChip.className = 'status-chip status-chip--success';
                statusChip.textContent = 'Sudah Masuk';
            } else {
                statusChip.className = 'status-chip status-chip--neutral';
                statusChip.textContent = 'Belum Presensi';
            }

            const hasMasuk = !!(today && today.jam_masuk);
            const hasPulang = !!(today && today.jam_pulang);
            document.getElementById('tile-masuk').classList.toggle('today-tile--done', hasMasuk);
            document.getElementById('tile-pulang').classList.toggle('today-tile--done', hasPulang);

            document.getElementById('res-jam-masuk').textContent = hasMasuk ? today.jam_masuk.substring(0, 5) + ' WIB' : '--:--';
            document.getElementById('res-jarak-masuk').textContent = today && today.jarak_masuk_meter !== null && today.jarak_masuk_meter !== undefined
                ? 'Jarak ' + today.jarak_masuk_meter + ' meter'
                : 'Belum tercatat';
            document.getElementById('res-jam-pulang').textContent = hasPulang ? today.jam_pulang.substring(0, 5) + ' WIB' : '--:--';
            document.getElementById('res-jarak-pulang').textContent = today && today.jarak_pulang_meter !== null && today.jarak_pulang_meter !== undefined
                ? 'Jarak ' + today.jarak_pulang_meter + ' meter'
                : 'Belum tercatat';

            const nextType = getNextActionType();
            const showCamera = nextType !== null && (aturan.wajib_foto_masuk || aturan.wajib_foto_pulang);
            document.getElementById('camera-section').classList.toggle('hidden', !showCamera);

            const fotoChip = document.getElementById('foto-req-label');
            if (isPhotoRequired()) {
                fotoChip.className = 'status-chip status-chip--brand';
                fotoChip.textContent = 'Wajib';
            } else {
                fotoChip.className = 'status-chip status-chip--neutral';
                fotoChip.textContent = 'Opsional';
            }

            const submitLabel = document.getElementById('btn-submit-label');
            if (nextType === 'masuk') {
                submitLabel.textContent = 'Kirim Presensi Masuk';
            } else if (nextType === 'pulang') {
                submitLabel.textContent = 'Kirim Presensi Pulang';
            } else {
                submitLabel.textContent = 'Presensi Hari Ini Selesai';
            }

            updateSubmitReadiness();
        }

        function updateSubmitReadiness() {
            const btn = document.getElementById('btn-submit-presensi');
            const hint = document.getElementById('submit-hint');
            const nextType = getNextActionType();

            if (!state.target) {
                btn.disabled = true;
                return;
            }

            if (!state.target.perusahaan.is_geofence_configured) {
                btn.disabled = true;
                hint.textContent = 'Koordinat lokasi perusahaan belum diatur oleh sekolah.';
                return;
            }

            if (!nextType) {
                btn.disabled = true;
                hint.textContent = 'Anda sudah menyelesaikan presensi atau pengajuan izin hari ini.';
                return;
            }

            if (!state.gpsOk) {
                btn.disabled = true;
                hint.textContent = 'Pastikan posisi GPS Anda berada di dalam radius kantor mitra.';
                return;
            }

            if (isPhotoRequired() && !state.photoBase64) {
                btn.disabled = true;
                hint.textContent = 'Ambil foto selfie terlebih dahulu untuk mengaktifkan tombol presensi.';
                return;
            }

            btn.disabled = false;
            hint.textContent = 'Semua syarat terpenuhi. Siap mengirim presensi ' + nextType + '.';
        }

        // --- GPS ---
        function requestGps() {
            const chip = document.getElementById('gps-chip');
            const detail = document.getElementById('gps-detail');
            const distVal = document.getElementById('gps-distance-val');
            state.gpsOk = false;

            if (!navigator.geolocation) {
                chip.className = 'status-chip status-chip--danger';
                chip.textContent = 'GPS Tidak Didukung';
                distVal.textContent = '-- m';
                detail.textContent = 'Browser ini tidak mendukung layanan lokasi.';
                updateSubmitReadiness();
                return;
            }

            chip.className = 'status-chip status-chip--neutral';
            chip.textContent = 'Mencari Lokasi...';
            distVal.textContent = '...';
            detail.textContent = 'Mengambil koordinat GPS akurat dari iPhone Anda...';

            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    state.lat = pos.coords.latitude;
                    state.lng = pos.coords.longitude;
                    const p = state.target.perusahaan;
                    const maxR = p.radius_meter || 50;

                    if (!p.is_geofence_configured) {
                        chip.className = 'status-chip status-chip--warning';
                        chip.textContent = 'Lokasi Mitra Kosong';
                        distVal.textContent = '-- m';
                        detail.textContent = 'Hubungi Guru Pembimbing atau Admin untuk mengatur titik lokasi mitra.';
                        state.gpsOk = false;
                        updateSubmitReadiness();
                        return;
                    }

                    const dist = haversineMeters(state.lat, state.lng, p.latitude, p.longitude);
                    state.distance = dist;
                    distVal.textContent = dist + ' m';

                    if (dist <= maxR) {
                        state.gpsOk = true;
                        chip.className = 'status-chip status-chip--success';
                        chip.innerHTML = '<i class="fas fa-check" aria-hidden="true"></i> Di Dalam Radius';
                        detail.textContent = 'Posisi Anda berada di area kantor mitra PKL.';
                    } else {
                        state.gpsOk = false;
                        chip.className = 'status-chip status-chip--danger';
                        chip.innerHTML = '<i class="fas fa-times" aria-hidden="true"></i> Di Luar Radius';
                        detail.textContent = 'Anda berada ' + (dist - maxR) + ' meter di luar batas. Silakan mendekat ke area kantor mitra.';
                    }
                    updateSubmitReadiness();
                },
                (err) => {
                    state.gpsOk = false;
                    chip.className = 'status-chip status-chip--danger';
                    chip.textContent = 'Gagal Ambil GPS';
                    distVal.textContent = '-- m';
                    if (err.code === 1) {
                        detail.textContent = 'Izin lokasi ditolak. Aktifkan di Pengaturan iPhone > Privasi > Layanan Lokasi > Safari.';
                    } else {
                        detail.textContent = 'Sinyal GPS belum ditemukan. Pastikan GPS aktif lalu tekan Perbarui Lokasi.';
                    }
                    updateSubmitReadiness();
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        }

        document.getElementById('btn-refresh-gps').addEventListener('click', requestGps);
        document.getElementById('btn-retry-status').addEventListener('click', loadStatus);

        // --- LIVE CAMERA (iOS SAFARI COMPATIBLE) ---
        const videoEl = document.getElementById('camera-video');
        const previewEl = document.getElementById('camera-preview');
        const canvasEl = document.getElementById('camera-canvas');
        const placeholderEl = document.getElementById('camera-placeholder');
        const btnStartCam = document.getElementById('btn-start-camera');
        const btnCapture = document.getElementById('btn-capture-photo');
        const btnRetake = document.getElementById('btn-retake-photo');
        const camErrBox = document.getElementById('camera-error');
        const camErrMsg = document.getElementById('camera-error-msg');

        function stopCamera() {
            if (state.stream) {
                state.stream.getTracks().forEach((t) => t.stop());
                state.stream = null;
            }
            videoEl.srcObject = null;
        }

        async function startCamera() {
            camErrBox.classList.add('hidden');
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                camErrMsg.textContent = 'Akses kamera memerlukan koneksi HTTPS dan browser Safari.';
                camErrBox.classList.remove('hidden');
                return;
            }

            try {
                stopCamera();
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 720 }, height: { ideal: 540 } },
                    audio: false
                });
                state.stream = stream;
                videoEl.srcObject = stream;
                await videoEl.play();

                placeholderEl.classList.add('hidden');
                previewEl.classList.add('hidden');
                videoEl.classList.remove('hidden');
                btnStartCam.classList.add('hidden');
                btnRetake.classList.add('hidden');
                btnCapture.classList.remove('hidden');
            } catch (err) {
                camErrMsg.textContent = 'Kamera tidak dapat diakses. Izinkan akses kamera untuk Safari di Pengaturan iPhone.';
                camErrBox.classList.remove('hidden');
            }
        }

        btnStartCam.addEventListener('click', startCamera);

        btnCapture.addEventListener('click', function () {
            const w = videoEl.videoWidth || 640;
            const h = videoEl.videoHeight || 480;
            canvasEl.width = w;
            canvasEl.height = h;
            const ctx = canvasEl.getContext('2d');
            ctx.translate(w, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(videoEl, 0, 0, w, h);

            state.photoBase64 = canvasEl.toDataURL('image/jpeg', 0.8);
            previewEl.src = state.photoBase64;
            stopCamera();

            videoEl.classList.add('hidden');
            previewEl.classList.remove('hidden');
            btnCapture.classList.add('hidden');
            btnRetake.classList.remove('hidden');
            updateSubmitReadiness();
        });

        btnRetake.addEventListener('click', function () {
            state.photoBase64 = null;
            updateSubmitReadiness();
            startCamera();
        });

        // --- SUBMIT PRESENSI ---
        document.getElementById('btn-submit-presensi').addEventListener('click', async function () {
            const nextType = getNextActionType();
            if (!nextType) return;

            const btn = this;
            btn.disabled = true;
            const origHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Mengirim presensi...</span>';

            try {
                const res = await fetch(@json(route('pkl-ios.presensi.store')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Device-Id': deviceId
                    },
                    body: JSON.stringify({
                        latitude: state.lat,
                        longitude: state.lng,
                        tipe: nextType,
                        foto: state.photoBase64,
                        device_id: deviceId,
                        is_pwa: isPwa
                    })
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    throw new Error(json.message || 'Gagal mencatat presensi.');
                }

                state.photoBase64 = null;
                previewEl.classList.add('hidden');
                placeholderEl.classList.remove('hidden');
                btnStartCam.classList.remove('hidden');
                btnRetake.classList.add('hidden');
                btnCapture.classList.add('hidden');

                showFeedback('global-feedback', 'success', json.message || 'Presensi berhasil dicatat.');
                await loadStatus();
            } catch (err) {
                showFeedback('global-feedback', 'danger', err.message || 'Gagal mengirim presensi.');
                btn.innerHTML = origHtml;
                updateSubmitReadiness();
            }
        });

        // --- SUBMIT IZIN / SAKIT ---
        document.getElementById('izin-form').addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = document.getElementById('btn-submit-izin');
            const origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Mengirim pengajuan...</span>';

            try {
                const formData = new FormData(this);
                const res = await fetch(@json(route('pkl-ios.izin.store')), {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    throw new Error(json.message || 'Gagal menyimpan pengajuan.');
                }
                this.reset();
                izinFileName.textContent = 'Pilih foto surat dokter atau bukti';
                showFeedback('izin-feedback', 'success', json.message || 'Pengajuan berhasil disimpan.');
                await loadStatus();
            } catch (err) {
                showFeedback('izin-feedback', 'danger', err.message || 'Terjadi kesalahan saat mengirim.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = origHtml;
            }
        });

        // --- RIWAYAT ---
        async function loadRiwayat() {
            const bulan = document.getElementById('filter-bulan').value;
            const tahun = document.getElementById('filter-tahun').value;
            const listEl = document.getElementById('riwayat-list');
            listEl.innerHTML = '<div class="state-box"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Memuat riwayat presensi...</div>';

            try {
                const url = @json(route('pkl-ios.riwayat')) + '?bulan=' + encodeURIComponent(bulan) + '&tahun=' + encodeURIComponent(tahun);
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    throw new Error(json.message || 'Gagal memuat riwayat.');
                }

                const ring = json.data.ringkasan || {};
                document.getElementById('sum-hadir').textContent = ring.hadir || 0;
                document.getElementById('sum-izin').textContent = ring.izin || 0;
                document.getElementById('sum-sakit').textContent = ring.sakit || 0;

                const rows = json.data.riwayat || [];
                if (rows.length === 0) {
                    listEl.innerHTML = '<div class="state-box"><div class="state-box__title">Belum Ada Riwayat</div><div>Tidak ada catatan presensi PKL pada periode yang dipilih.</div></div>';
                    return;
                }

                listEl.innerHTML = '';
                rows.forEach((item) => {
                    const div = document.createElement('article');
                    div.className = 'riwayat-item';

                    const badgeClass = item.status === 'hadir'
                        ? 'status-chip--success'
                        : (item.status === 'izin' ? 'status-chip--brand' : (item.status === 'sakit' ? 'status-chip--warning' : 'status-chip--neutral'));

                    const jamMasuk = item.jam_masuk ? item.jam_masuk.substring(0, 5) : '--:--';
                    const jamPulang = item.jam_pulang ? item.jam_pulang.substring(0, 5) : '--:--';
                    const ket = item.keterangan ? ('<div class="riwayat-item__meta" style="margin-top:4px;">Catatan: ' + escapeHtml(item.keterangan) + '</div>') : '';

                    div.innerHTML =
                        '<div class="riwayat-item__top">' +
                            '<span class="riwayat-item__date">' + escapeHtml(item.tanggal || '-') + '</span>' +
                            '<span class="status-chip ' + badgeClass + '">' + escapeHtml((item.status || '-').toUpperCase()) + '</span>' +
                        '</div>' +
                        '<div class="riwayat-item__meta tabular">Masuk: <strong>' + escapeHtml(jamMasuk) + '</strong> &middot; Pulang: <strong>' + escapeHtml(jamPulang) + '</strong></div>' +
                        ket;
                    listEl.appendChild(div);
                });
            } catch (err) {
                listEl.innerHTML = '<div class="state-box"><div class="state-box__title">Gagal Memuat Riwayat</div><div>' + escapeHtml(err.message || 'Periksa koneksi internet Anda.') + '</div></div>';
            }
        }

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        document.getElementById('filter-bulan').addEventListener('change', loadRiwayat);
        document.getElementById('filter-tahun').addEventListener('change', loadRiwayat);

        await loadStatus();
    })();
</script>
@endsection
