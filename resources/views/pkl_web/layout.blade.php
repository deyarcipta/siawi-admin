<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1e3a8a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SIAWI PKL">
    @php
        $schoolName = $setting->nama_sekolah ?? 'SMK Wisata Indonesia';
        $logoUrl = ($setting && !empty($setting->logo))
            ? asset('storage/gambar/' . $setting->logo)
            : asset('favicon.ico');
    @endphp
    <link rel="icon" href="{{ $logoUrl }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ $logoUrl }}">
    <link rel="manifest" href="{{ route('pkl-ios.manifest') }}">
    <title>@yield('title', 'Presensi PKL') | {{ $schoolName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('lte/plugins/fontawesome-free/css/all.min.css') }}">
    <style>
        :root {
            --bg: #f1f4f9;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --ink: #0f172a;
            --ink-muted: #475569;
            --border: #e2e8f0;
            --border-strong: #94a3b8;
            --brand: #1e3a8a;
            --brand-dark: #172554;
            --brand-soft: #eff6ff;
            --brand-border: #bfdbfe;
            --accent: #b45309;
            --accent-soft: #fef3c7;
            --success: #047857;
            --success-hover: #065f46;
            --success-soft: #ecfdf5;
            --success-border: #a7f3d0;
            --warning: #b45309;
            --warning-soft: #fffbeb;
            --warning-border: #fde68a;
            --danger: #b91c1c;
            --danger-soft: #fef2f2;
            --danger-border: #fecaca;
            --radius-sm: 10px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --shadow-card: 0 8px 24px rgba(15, 23, 42, 0.07);
            --shadow-float: 0 12px 30px rgba(30, 58, 138, 0.14);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "SF Pro Text", "Segoe UI", sans-serif;
            font-size: 16px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a {
            color: var(--brand);
            text-decoration: none;
        }

        button, input, select, textarea, a {
            font-family: inherit;
        }

        :focus-visible {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        .page-canvas {
            min-height: 100dvh;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        .hero-band {
            background: linear-gradient(160deg, var(--brand) 0%, var(--brand-dark) 100%);
            color: #ffffff;
            padding: calc(20px + env(safe-area-inset-top)) 18px 54px;
            position: relative;
        }

        .hero-band__inner {
            max-width: 500px;
            margin: 0 auto;
        }

        .content-wrap {
            width: 100%;
            max-width: 500px;
            margin: -34px auto 0;
            padding: 0 16px calc(28px + env(safe-area-inset-bottom));
            position: relative;
            z-index: 2;
            flex: 1;
        }

        .content-wrap--with-nav {
            padding-bottom: calc(96px + env(safe-area-inset-bottom));
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 18px;
        }

        .card + .card {
            margin-top: 14px;
        }

        .card--elevated {
            box-shadow: var(--shadow-card);
            border-color: rgba(226, 232, 240, 0.9);
        }

        .brand-medallion {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
            flex-shrink: 0;
        }

        .brand-medallion img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 48px;
            padding: 11px 18px;
            border-radius: var(--radius-sm);
            border: 1.5px solid transparent;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.1s ease;
        }

        .btn:active:not(:disabled) {
            transform: scale(0.985);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn--block {
            width: 100%;
        }

        .btn--primary {
            background: var(--brand);
            color: #ffffff;
        }

        .btn--primary:hover:not(:disabled) {
            background: var(--brand-dark);
        }

        .btn--success {
            background: var(--success);
            color: #ffffff;
        }

        .btn--success:hover:not(:disabled) {
            background: var(--success-hover);
        }

        .btn--outline {
            background: var(--surface);
            color: var(--ink);
            border-color: var(--border-strong);
        }

        .btn--outline:hover:not(:disabled) {
            background: var(--surface-soft);
        }

        .btn--soft {
            background: var(--brand-soft);
            color: var(--brand);
            border-color: var(--brand-border);
        }

        .btn--soft:hover:not(:disabled) {
            background: #dbeafe;
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 13px 14px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            font-size: 0.9rem;
            line-height: 1.45;
            margin-bottom: 14px;
        }

        .alert--info {
            background: var(--brand-soft);
            border-color: var(--brand-border);
            color: #1e3a8a;
        }

        .alert--success {
            background: var(--success-soft);
            border-color: var(--success-border);
            color: #065f46;
        }

        .alert--warning {
            background: var(--warning-soft);
            border-color: var(--warning-border);
            color: #92400e;
        }

        .alert--danger {
            background: var(--danger-soft);
            border-color: var(--danger-border);
            color: #991b1b;
        }

        .alert__icon {
            margin-top: 2px;
            flex-shrink: 0;
            font-size: 1rem;
        }

        .field {
            margin-bottom: 16px;
        }

        .field__label {
            display: block;
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 7px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-group__icon {
            position: absolute;
            left: 14px;
            color: var(--ink-muted);
            font-size: 0.95rem;
            pointer-events: none;
        }

        .field__input,
        .field__select,
        .field__textarea {
            width: 100%;
            min-height: 48px;
            padding: 11px 14px;
            border: 1.5px solid var(--border-strong);
            border-radius: var(--radius-sm);
            background: var(--surface);
            color: var(--ink);
            font-size: 0.98rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field__input--icon {
            padding-left: 42px;
        }

        .field__input:focus,
        .field__select:focus,
        .field__textarea:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.14);
            outline: none;
        }

        .field__textarea {
            min-height: 104px;
            resize: vertical;
        }

        .field__error {
            color: var(--danger);
            font-size: 0.84rem;
            font-weight: 600;
            margin-top: 6px;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .status-chip--success {
            background: var(--success-soft);
            color: #065f46;
            border-color: var(--success-border);
        }

        .status-chip--warning {
            background: var(--warning-soft);
            color: #92400e;
            border-color: var(--warning-border);
        }

        .status-chip--danger {
            background: var(--danger-soft);
            color: #991b1b;
            border-color: var(--danger-border);
        }

        .status-chip--neutral {
            background: var(--surface-soft);
            color: var(--ink);
            border-color: var(--border);
        }

        .status-chip--brand {
            background: var(--brand-soft);
            color: var(--brand);
            border-color: var(--brand-border);
        }

        .muted {
            color: var(--ink-muted);
        }

        .tabular {
            font-variant-numeric: tabular-nums;
        }

        .hidden {
            display: none !important;
        }

        .footer-copy {
            text-align: center;
            font-size: 0.8rem;
            color: var(--ink-muted);
            margin-top: 18px;
            padding-bottom: 6px;
        }

        @yield('styles')
    </style>
</head>
<body>
    @yield('content')

    <script>
        (function () {
            const DB_NAME = 'siawi_pkl_device_db';
            const STORE_NAME = 'meta';
            const KEY = 'device_id';

            function openDb() {
                return new Promise((resolve) => {
                    if (!window.indexedDB) {
                        resolve(null);
                        return;
                    }
                    const req = indexedDB.open(DB_NAME, 1);
                    req.onupgradeneeded = function () {
                        const db = req.result;
                        if (!db.objectStoreNames.contains(STORE_NAME)) {
                            db.createObjectStore(STORE_NAME);
                        }
                    };
                    req.onsuccess = () => resolve(req.result);
                    req.onerror = () => resolve(null);
                });
            }

            async function readIdb() {
                const db = await openDb();
                if (!db) return null;
                return new Promise((resolve) => {
                    try {
                        const tx = db.transaction(STORE_NAME, 'readonly');
                        const req = tx.objectStore(STORE_NAME).get(KEY);
                        req.onsuccess = () => resolve(req.result || null);
                        req.onerror = () => resolve(null);
                    } catch (e) {
                        resolve(null);
                    }
                });
            }

            async function writeIdb(val) {
                const db = await openDb();
                if (!db) return;
                return new Promise((resolve) => {
                    try {
                        const tx = db.transaction(STORE_NAME, 'readwrite');
                        tx.objectStore(STORE_NAME).put(val, KEY);
                        tx.oncomplete = () => resolve();
                        tx.onerror = () => resolve();
                    } catch (e) {
                        resolve();
                    }
                });
            }

            window.SiawiDevice = {
                isStandalone: function () {
                    return window.navigator.standalone === true
                        || (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches);
                },
                isInAppBrowser: function () {
                    const ua = navigator.userAgent || '';
                    return /FBAN|FBAV|Instagram|Line\/|WhatsApp|Twitter|TikTok/i.test(ua);
                },
                isAndroidClient: function () {
                    const ua = navigator.userAgent || '';
                    return /Android/i.test(ua);
                },
                isLikelyIos: function () {
                    const ua = navigator.userAgent || '';
                    const isIosUa = /iPhone|iPad|iPod/i.test(ua);
                    const isIpadDesktopMode = navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1;
                    return isIosUa || isIpadDesktopMode;
                },
                syncDeviceId: async function (serverDeviceId) {
                    let stored = null;
                    try {
                        stored = localStorage.getItem(KEY);
                    } catch (e) {
                        stored = null;
                    }
                    if (!stored) {
                        stored = await readIdb();
                    }

                    const finalId = serverDeviceId || stored || '';
                    if (finalId) {
                        try {
                            localStorage.setItem(KEY, finalId);
                        } catch (e) {}
                        await writeIdb(finalId);
                    }
                    return finalId;
                }
            };
        })();
    </script>
    @yield('scripts')
</body>
</html>
