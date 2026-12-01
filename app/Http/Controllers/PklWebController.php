<?php

namespace App\Http\Controllers;

use App\Http\Controllers\SiswaController\PresensiPklController;
use App\Http\Middleware\EnsureIosDevice;
use App\Models\Setting;
use App\Models\Siswa;
use App\Models\SiswaPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PklWebController extends Controller
{
    private const SESSION_KEY = 'pkl_web_siswa_id';
    private const DEVICE_COOKIE = 'siawi_pkl_device_id';
    private const DEVICE_COOKIE_MINUTES = 525600; // 1 tahun

    public function entry(Request $request)
    {
        if ($request->session()->has(self::SESSION_KEY)) {
            return redirect()->route('pkl-ios.presensi');
        }

        return redirect()->route('pkl-ios.login');
    }

    public function manifest()
    {
        $setting = Setting::find(1) ?? Setting::first();
        $schoolName = $setting->nama_sekolah ?? 'SMK Wisata Indonesia';
        $logoUrl = ($setting && !empty($setting->logo))
            ? asset('storage/gambar/' . $setting->logo)
            : asset('favicon.ico');

        return response()->json([
            'name' => 'Presensi PKL - ' . $schoolName,
            'short_name' => 'SIAWI PKL',
            'description' => 'Portal Presensi PKL khusus pengguna iPhone ' . $schoolName,
            'start_url' => route('pkl-ios.entry', [], false),
            'scope' => '/pkl-ios',
            'display' => 'standalone',
            'orientation' => 'portrait',
            'background_color' => '#f8fafc',
            'theme_color' => '#1e3a8a',
            'icons' => [
                [
                    'src' => $logoUrl,
                    'sizes' => '192x192',
                    'type' => 'image/png',
                    'purpose' => 'any',
                ],
                [
                    'src' => $logoUrl,
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'any',
                ],
            ],
        ])->header('Content-Type', 'application/manifest+json');
    }

    public function showLogin(Request $request)
    {
        if ($request->session()->has(self::SESSION_KEY)) {
            return redirect()->route('pkl-ios.presensi');
        }

        $setting = Setting::find(1) ?? Setting::first();
        $deviceId = $this->resolveDeviceId($request);
        $deviceName = $this->parseIosDeviceName($request);

        return response()
            ->view('pkl_web.login', [
                'setting' => $setting,
                'deviceId' => $deviceId,
                'deviceName' => $deviceName,
                'playStoreUrl' => EnsureIosDevice::PLAY_STORE_URL,
                'enforceIosOnly' => filter_var(env('PKL_WEB_IOS_ONLY', true), FILTER_VALIDATE_BOOLEAN),
            ])
            ->withCookie($this->makeDeviceCookie($deviceId, $request));
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|max:50',
            'password' => 'required|string|max:100',
            'device_id' => 'nullable|string|max:120',
            'is_pwa' => 'nullable',
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $nis = trim($request->input('nis'));
        $password = (string) $request->input('password');
        $deviceId = $this->resolveDeviceId($request);
        $deviceName = $this->parseIosDeviceName($request);

        $siswa = Siswa::with(['kelas', 'jurusan'])->where('nis', $nis)->first();
        if (!$siswa) {
            return back()
                ->withInput(['nis' => $nis])
                ->withErrors(['nis' => 'NIS tidak ditemukan. Periksa kembali NIS Anda.'])
                ->withCookie($this->makeDeviceCookie($deviceId, $request));
        }

        if (!$this->verifyPassword($password, $siswa->password)) {
            return back()
                ->withInput(['nis' => $nis])
                ->withErrors(['password' => 'Kata sandi salah. Silakan coba lagi.'])
                ->withCookie($this->makeDeviceCookie($deviceId, $request));
        }

        $lockError = $this->validatePklDeviceLock($siswa, $deviceId, $deviceName);
        if ($lockError) {
            return back()
                ->withInput(['nis' => $nis])
                ->withErrors(['device_lock' => $lockError])
                ->withCookie($this->makeDeviceCookie($deviceId, $request));
        }

        $request->session()->regenerate();
        $request->session()->put(self::SESSION_KEY, $siswa->id_siswa);

        return redirect()
            ->route('pkl-ios.presensi')
            ->withCookie($this->makeDeviceCookie($deviceId, $request));
    }

    public function logout(Request $request)
    {
        $request->session()->forget(self::SESSION_KEY);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('pkl-ios.login')
            ->with('status', 'Anda berhasil keluar dari sesi.');
    }

    public function presensi(Request $request)
    {
        $siswa = $this->getAuthenticatedSiswa($request);
        if (!$siswa) {
            return redirect()->route('pkl-ios.login');
        }

        $setting = Setting::find(1) ?? Setting::first();
        $deviceId = $this->resolveDeviceId($request);
        $deviceName = $this->parseIosDeviceName($request);

        return response()
            ->view('pkl_web.presensi', [
                'setting' => $setting,
                'siswa' => $siswa,
                'deviceId' => $deviceId,
                'deviceName' => $deviceName,
                'playStoreUrl' => EnsureIosDevice::PLAY_STORE_URL,
                'enforceIosOnly' => filter_var(env('PKL_WEB_IOS_ONLY', true), FILTER_VALIDATE_BOOLEAN),
            ])
            ->withCookie($this->makeDeviceCookie($deviceId, $request));
    }

    public function status(Request $request)
    {
        $siswa = $this->getAuthenticatedSiswa($request);
        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login berakhir. Silakan login kembali.',
            ], 401);
        }

        $apiController = app(PresensiPklController::class);
        return $apiController->getStatusPresensi($request, $siswa->id_siswa);
    }

    public function storePresensi(Request $request)
    {
        $siswa = $this->getAuthenticatedSiswa($request);
        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login berakhir. Silakan login kembali.',
            ], 401);
        }

        $deviceId = $this->resolveDeviceId($request);
        $deviceName = $this->parseIosDeviceName($request);

        $request->merge([
            'id_siswa' => $siswa->id_siswa,
            'device_id' => $deviceId,
            'device_name' => $deviceName,
        ]);

        $apiController = app(PresensiPklController::class);
        $response = $apiController->store($request);

        return $response->withCookie($this->makeDeviceCookie($deviceId, $request));
    }

    public function storeIzin(Request $request)
    {
        $siswa = $this->getAuthenticatedSiswa($request);
        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login berakhir. Silakan login kembali.',
            ], 401);
        }

        $request->merge([
            'id_siswa' => $siswa->id_siswa,
        ]);

        $apiController = app(PresensiPklController::class);
        return $apiController->izin($request);
    }

    public function riwayat(Request $request)
    {
        $siswa = $this->getAuthenticatedSiswa($request);
        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login berakhir. Silakan login kembali.',
            ], 401);
        }

        $apiController = app(PresensiPklController::class);
        return $apiController->getRiwayatPresensi($request, $siswa->id_siswa);
    }

    private function getAuthenticatedSiswa(Request $request): ?Siswa
    {
        $siswaId = $request->session()->get(self::SESSION_KEY);
        if (!$siswaId) {
            return null;
        }

        return Siswa::with(['kelas', 'jurusan'])->find($siswaId);
    }

    private function resolveDeviceId(Request $request): string
    {
        $cookieId = trim((string) $request->cookie(self::DEVICE_COOKIE, ''));
        if ($cookieId !== '' && strlen($cookieId) <= 120) {
            return $cookieId;
        }

        $inputId = trim((string) ($request->input('device_id') ?? $request->header('X-Device-Id') ?? ''));
        if ($inputId !== '' && preg_match('/^[A-Za-z0-9\-_]{8,120}$/', $inputId)) {
            return $inputId;
        }

        return 'ios-web-' . Str::uuid()->toString();
    }

    private function makeDeviceCookie(string $deviceId, Request $request)
    {
        return Cookie::make(
            self::DEVICE_COOKIE,
            $deviceId,
            self::DEVICE_COOKIE_MINUTES,
            '/',
            null,
            $request->isSecure(),
            true, // HttpOnly agar tidak mudah diubah lewat JS
            false,
            'Lax'
        );
    }

    private function parseIosDeviceName(Request $request): string
    {
        $ua = (string) $request->header('User-Agent', '');
        $deviceType = 'iPhone';
        if (preg_match('/iPad/i', $ua)) {
            $deviceType = 'iPad';
        } elseif (preg_match('/iPod/i', $ua)) {
            $deviceType = 'iPod';
        } elseif (!preg_match('/iPhone/i', $ua)) {
            $deviceType = 'iOS Device';
        }

        $iosVersion = '';
        if (preg_match('/OS (\d+)[_.](\d+)/i', $ua, $matches)) {
            $iosVersion = 'iOS ' . $matches[1] . '.' . $matches[2];
        }

        $isPwa = filter_var($request->input('is_pwa', false), FILTER_VALIDATE_BOOLEAN);
        if ($isPwa) {
            $client = 'PWA';
        } elseif (preg_match('/CriOS/i', $ua)) {
            $client = 'Chrome iOS';
        } elseif (preg_match('/FxiOS/i', $ua)) {
            $client = 'Firefox iOS';
        } else {
            $client = 'Safari';
        }

        $meta = trim(($iosVersion !== '' ? $iosVersion . ', ' : '') . $client);
        return $deviceType . ' (' . $meta . ')';
    }

    private function verifyPassword(string $plainPassword, ?string $storedPassword): bool
    {
        if (empty($storedPassword)) {
            return false;
        }

        if ($plainPassword === $storedPassword) {
            return true;
        }

        $info = password_get_info($storedPassword);
        if (!empty($info['algo'])) {
            return Hash::check($plainPassword, $storedPassword);
        }

        return false;
    }

    private function validatePklDeviceLock(Siswa $siswa, string $deviceId, string $deviceName): ?string
    {
        $setting = Setting::find(1) ?? Setting::first();
        if (!$setting) {
            return null;
        }

        $attendanceMode = $setting->pkl_attendance_mode ?? 'radius_foto_lock';
        $lockScope = $setting->pkl_lock_scope ?? 'periode_pkl';

        if ($attendanceMode === 'radius_foto' || $lockScope === 'nonaktif') {
            return null;
        }

        $today = now()->toDateString();
        $autoRelease = (bool) ($setting->pkl_auto_release ?? true);
        $siswaPkl = SiswaPkl::where('id_siswa', $siswa->id_siswa)->latest('id_siswa_pkl')->first();

        // Auto-release jika masa PKL sudah berakhir
        if ($autoRelease && $siswaPkl && !empty($siswa->device_id)) {
            $tglSelesai = $siswaPkl->tanggal_selesai ? date('Y-m-d', strtotime($siswaPkl->tanggal_selesai)) : null;
            if ($tglSelesai && $today > $tglSelesai) {
                $siswa->update([
                    'device_id' => null,
                    'device_name' => null,
                    'device_locked_at' => null,
                ]);
            }
        }

        $shouldLock = false;
        if ($lockScope === 'periode_pkl') {
            if ($siswaPkl && strtolower($siswaPkl->status) !== 'selesai') {
                $tglMulai = $siswaPkl->tanggal_mulai ? date('Y-m-d', strtotime($siswaPkl->tanggal_mulai)) : null;
                $tglSelesai = $siswaPkl->tanggal_selesai ? date('Y-m-d', strtotime($siswaPkl->tanggal_selesai)) : null;
                if ($tglMulai && $today >= $tglMulai && (!$tglSelesai || $today <= $tglSelesai)) {
                    $shouldLock = true;
                }
            }
        } elseif ($lockScope === 'level_pkl') {
            $activeLevels = json_decode($setting->level_pkl ?? '[]', true) ?: ['XI', 'XII'];
            $kelasNama = $siswa->kelas->nama_kelas ?? '';
            foreach ($activeLevels as $lvl) {
                if (stripos($kelasNama, $lvl) !== false) {
                    $shouldLock = true;
                    break;
                }
            }
        } elseif ($lockScope === 'semua_siswa') {
            $shouldLock = $siswaPkl !== null;
        }

        if (!$shouldLock) {
            return null;
        }

        if (empty($siswa->device_id)) {
            $siswa->update([
                'device_id' => $deviceId,
                'device_name' => $deviceName,
                'device_locked_at' => now(),
            ]);
            return null;
        }

        if ($siswa->device_id !== $deviceId) {
            $namaPerangkat = $siswa->device_name ?: 'Perangkat Lain';
            return "Akun Anda sedang terkunci pada perangkat ({$namaPerangkat}). Untuk berpindah HP, silakan hubungi Guru Pembimbing PKL atau Admin untuk melakukan Reset Perangkat.";
        }

        if (!empty($deviceName) && $siswa->device_name !== $deviceName) {
            $siswa->update(['device_name' => $deviceName]);
        }

        return null;
    }
}
