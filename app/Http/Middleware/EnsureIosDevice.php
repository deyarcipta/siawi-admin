<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting;

class EnsureIosDevice
{
    public const PLAY_STORE_URL = 'https://play.google.com/store/apps/details?id=id.sch.smkwisataindonesia.siawi&hl=id';

    public function handle(Request $request, Closure $next): Response
    {
        // Izinkan bypass saat pengujian lokal jika PKL_WEB_IOS_ONLY=false di .env
        $enforceIosOnly = filter_var(env('PKL_WEB_IOS_ONLY', true), FILTER_VALIDATE_BOOLEAN);
        if (!$enforceIosOnly) {
            return $next($request);
        }

        $ua = (string) $request->header('User-Agent', '');
        $platform = strtolower((string) $request->header('Sec-CH-UA-Platform', ''));

        $isAndroid = str_contains($platform, 'android') || (bool) preg_match('/Android/i', $ua);
        if ($isAndroid) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'status' => 'android_redirect',
                    'message' => 'Perangkat Android terdeteksi. Silakan gunakan aplikasi SIAWI-App di Google Play Store.',
                    'play_store_url' => self::PLAY_STORE_URL,
                ], 403);
            }

            $setting = Setting::find(1) ?? Setting::first();
            return response()->view('pkl_web.android_redirect', [
                'setting' => $setting,
                'playStoreUrl' => self::PLAY_STORE_URL,
            ], 200);
        }

        $isIos = str_contains($platform, 'ios')
            || (bool) preg_match('/iPhone|iPad|iPod/i', $ua)
            || ((bool) preg_match('/Macintosh/i', $ua) && (bool) preg_match('/Mobile/i', $ua));

        if (!$isIos) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'status' => 'ios_only',
                    'message' => 'Portal Web Presensi PKL hanya dapat diakses melalui perangkat iPhone atau iPad.',
                    'play_store_url' => self::PLAY_STORE_URL,
                ], 403);
            }

            $setting = Setting::find(1) ?? Setting::first();
            return response()->view('pkl_web.desktop_blocked', [
                'setting' => $setting,
                'playStoreUrl' => self::PLAY_STORE_URL,
            ], 403);
        }

        return $next($request);
    }
}
