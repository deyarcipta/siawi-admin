<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use App\Services\DatabaseBackupService;

class BackupController extends Controller
{
    /**
     * Tampilkan halaman utama Backup & Restore Data.
     */
    public function index(DatabaseBackupService $backupService)
    {
        $layout = 'layout.app';
        $setting = Setting::find(1);
        $user = Auth::user();
        $backups = $backupService->getBackupList();

        return view('backup.index', compact('layout', 'setting', 'user', 'backups'));
    }

    /**
     * Ambil status progres proses backup / restore secara real-time.
     */
    public function progress(string $jobId, DatabaseBackupService $backupService)
    {
        return response()->json($backupService->getProgress($jobId));
    }

    /**
     * Buat backup database (.sql) atau backup lengkap (.zip).
     */
    public function create(Request $request, DatabaseBackupService $backupService)
    {
        $type = $request->input('type', 'database');
        $jobId = $request->input('job_id');
        $backupService->setProgressJobId($jobId);

        // Lepas session lock agar polling progress dari browser bisa langsung direspons
        if ($request->hasSession()) {
            $request->session()->save();
        }

        try {
            $result = $backupService->createBackup($type);
            $typeText = $result['is_full'] ? 'Lengkap (Database + File Storage)' : 'Database';
            $message = "Backup {$typeText} berhasil dibuat: {$result['filename']} ({$result['size']}).";

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => $message, 'data' => $result]);
            }
            return redirect()->back()->with('success', $message);
        } catch (\Throwable $e) {
            $backupService->writeProgress(100, 'Gagal: ' . $e->getMessage(), 'error');
            $message = 'Gagal membuat backup: ' . $e->getMessage();

            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 500);
            }
            return redirect()->back()->with('failed', $message);
        }
    }

    /**
     * Unduh file backup (.sql / .zip) tertentu.
     */
    public function download(string $filename)
    {
        $cleanFilename = basename($filename);
        $filePath = storage_path('app/backups/' . $cleanFilename);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('failed', 'File backup tidak ditemukan di server.');
        }

        $ext = strtolower(pathinfo($cleanFilename, PATHINFO_EXTENSION));
        $contentType = $ext === 'zip' ? 'application/zip' : 'application/sql';

        return response()->download($filePath, $cleanFilename, [
            'Content-Type' => $contentType
        ]);
    }

    /**
     * Pulihkan database & storage dari file (.sql / .zip) yang diunggah.
     */
    public function restore(Request $request, DatabaseBackupService $backupService)
    {
        $request->validate([
            'backup_file' => 'required|file|max:2097152', // Maksimal 2 GB
        ], [
            'backup_file.required' => 'Silakan pilih file backup (.sql atau .zip) terlebih dahulu.',
            'backup_file.max' => 'Ukuran file backup tidak boleh melebihi 2 GB.',
        ]);

        $file = $request->file('backup_file');
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension !== 'sql' && $extension !== 'zip' && $extension !== 'txt') {
            $msg = 'Format file tidak didukung. Harap unggah file berekstensi .sql atau .zip.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->back()->with('failed', $msg);
        }

        $jobId = $request->input('job_id');
        $backupService->setProgressJobId($jobId);
        $backupService->writeProgress(8, 'Berkas diterima server, memulai proses pemulihan...');

        if ($request->hasSession()) {
            $request->session()->save();
        }

        $tempFilename = 'upload_restore_' . uniqid() . '.' . $extension;
        $tempPath = storage_path('app/backups/' . $tempFilename);
        $file->move(storage_path('app/backups'), $tempFilename);

        try {
            $backupService->restoreBackup($tempPath);
            $msg = 'Sistem berhasil dipulihkan dari berkas cadangan yang diunggah. Database dan berkas storage telah disinkronkan.';
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => $msg]);
            }
            return redirect()->back()->with('success', $msg);
        } catch (\Throwable $e) {
            $backupService->writeProgress(100, 'Gagal: ' . $e->getMessage(), 'error');
            $msg = 'Gagal memulihkan data: ' . $e->getMessage();
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 500);
            }
            return redirect()->back()->with('failed', $msg);
        } finally {
            if (file_exists($tempPath)) {
                @unlink($tempPath);
            }
        }
    }

    /**
     * Pulihkan database dari arsip backup lokal yang tersimpan di server (.sql atau .zip).
     */
    public function restoreExisting(Request $request, string $filename, DatabaseBackupService $backupService)
    {
        $cleanFilename = basename($filename);
        $filePath = storage_path('app/backups/' . $cleanFilename);
        $jobId = $request->input('job_id');
        $backupService->setProgressJobId($jobId);
        $backupService->writeProgress(5, "Menyiapkan pemulihan dari {$cleanFilename}...");

        if ($request->hasSession()) {
            $request->session()->save();
        }

        try {
            $backupService->restoreBackup($filePath);
            $msg = "Sistem berhasil dipulihkan ke titik snapshot {$cleanFilename}. Seluruh data telah diperbarui.";
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => $msg]);
            }
            return redirect()->back()->with('success', $msg);
        } catch (\Throwable $e) {
            $backupService->writeProgress(100, 'Gagal: ' . $e->getMessage(), 'error');
            $msg = 'Gagal memulihkan data: ' . $e->getMessage();
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 500);
            }
            return redirect()->back()->with('failed', $msg);
        }
    }

    /**
     * Hapus file backup dari server.
     */
    public function destroy(string $filename, DatabaseBackupService $backupService)
    {
        try {
            $deleted = $backupService->deleteBackup($filename);
            if ($deleted) {
                return redirect()->back()->with('success', "File backup {$filename} berhasil dihapus.");
            }
            return redirect()->back()->with('failed', 'File backup tidak ditemukan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('failed', 'Gagal menghapus file backup: ' . $e->getMessage());
        }
    }
}
