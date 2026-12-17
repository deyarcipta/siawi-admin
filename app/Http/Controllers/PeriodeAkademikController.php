<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\AbsensiGuru;
use App\Models\JadwalPraktik;
use App\Models\PeriodeAkademik;
use App\Models\PointSiswa;
use App\Models\Setting;
use App\Models\SuratPeringatan;
use App\Services\DatabaseBackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeriodeAkademikController extends Controller
{
    public function index()
    {
        $layout = 'layout.app';
        $setting = Setting::find(1) ?? Setting::first();
        $user = Auth::user();

        $activePeriode = PeriodeAkademik::active();
        if (!$activePeriode) {
            $activePeriode = PeriodeAkademik::create([
                'tahun_ajaran' => $setting->tahun_ajaran ?? '2026/2027',
                'semester' => in_array($setting->semester_aktif ?? 'Ganjil', ['Ganjil', 'Genap'])
                    ? $setting->semester_aktif
                    : 'Ganjil',
                'tanggal_mulai' => now()->startOfMonth()->toDateString(),
                'is_active' => true,
                'catatan' => 'Inisialisasi otomatis periode aktif.',
                'created_by' => $user->nama_guru ?? 'Admin',
            ]);
        }

        // Hitung data aktif saat ini pada setiap modul (PKL dikecualikan karena memiliki siklus sendiri)
        $activeCounts = [
            'absensi' => Absensi::count(),
            'absensi_guru' => AbsensiGuru::count(),
            'point_siswa' => PointSiswa::count(),
            'surat_peringatan' => SuratPeringatan::count(),
            'jadwal_praktik' => JadwalPraktik::count(),
        ];

        // Saran periode berikutnya otomatis
        $suggestedSemester = $activePeriode->semester === 'Ganjil' ? 'Genap' : 'Ganjil';
        $suggestedTahunAjaran = $activePeriode->tahun_ajaran;
        if ($activePeriode->semester === 'Genap') {
            $suggestedTahunAjaran = $this->incrementTahunAjaran($activePeriode->tahun_ajaran);
        }

        // Daftar riwayat periode beserta jumlah data arsipnya
        $periodeList = PeriodeAkademik::orderByDesc('is_active')
            ->orderByDesc('id_periode')
            ->get()
            ->map(function (PeriodeAkademik $p) {
                $p->archive_counts = [
                    'absensi' => Absensi::onlyArchived($p->id_periode)->count(),
                    'absensi_guru' => AbsensiGuru::onlyArchived($p->id_periode)->count(),
                    'point_siswa' => PointSiswa::onlyArchived($p->id_periode)->count(),
                    'surat_peringatan' => SuratPeringatan::onlyArchived($p->id_periode)->count(),
                    'jadwal_praktik' => JadwalPraktik::onlyArchived($p->id_periode)->count(),
                ];
                $p->total_archived = array_sum($p->archive_counts);
                return $p;
            });

        return view('periode.index', compact(
            'layout',
            'setting',
            'user',
            'activePeriode',
            'activeCounts',
            'suggestedTahunAjaran',
            'suggestedSemester',
            'periodeList'
        ));
    }

    public function gantiSemester(Request $request, DatabaseBackupService $backupService)
    {
        $request->validate([
            'tahun_ajaran' => 'required|string|max:50',
            'semester' => 'required|in:Ganjil,Genap',
            'tanggal_mulai' => 'required|date',
            'catatan' => 'nullable|string|max:500',
            'archive_modules' => 'nullable|array',
            'archive_modules.*' => 'in:absensi,absensi_guru,point_sp,jadwal_praktik',
            'auto_backup' => 'nullable',
        ], [
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
            'semester.required' => 'Semester tujuan wajib dipilih.',
            'tanggal_mulai.required' => 'Tanggal mulai semester wajib diisi.',
        ]);

        $user = Auth::user();
        $selectedModules = $request->input('archive_modules', []);
        $doBackup = $request->boolean('auto_backup');
        $backupInfo = null;

        // 1. Opsional: Buat snapshot backup database sebelum transisi
        if ($doBackup) {
            try {
                $backup = $backupService->createBackup('database');
                $backupInfo = $backup['filename'] ?? null;
            } catch (\Throwable $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('failed', 'Ganti semester dibatalkan karena backup database otomatis gagal: ' . $e->getMessage());
            }
        }

        $archivedSummary = [];

        DB::transaction(function () use ($request, $user, $selectedModules, &$archivedSummary) {
            $activePeriode = PeriodeAkademik::active();
            if (!$activePeriode) {
                $setting = Setting::find(1) ?? Setting::first();
                $activePeriode = PeriodeAkademik::create([
                    'tahun_ajaran' => $setting->tahun_ajaran ?? '2026/2027',
                    'semester' => in_array($setting->semester_aktif ?? 'Ganjil', ['Ganjil', 'Genap'])
                        ? $setting->semester_aktif
                        : 'Ganjil',
                    'tanggal_mulai' => now()->startOfMonth()->toDateString(),
                    'is_active' => true,
                    'created_by' => $user->nama_guru ?? 'Admin',
                ]);
            }

            $oldPeriodeId = $activePeriode->id_periode;

            // 2. Arsipkan hanya modul yang dipilih admin (non-destruktif, tanpa DELETE)
            if (in_array('absensi', $selectedModules, true)) {
                $count = DB::table('absensi')
                    ->whereNull('archived_periode_id')
                    ->update(['archived_periode_id' => $oldPeriodeId]);
                $archivedSummary['absensi'] = $count;
            }

            if (in_array('absensi_guru', $selectedModules, true)) {
                $count = DB::table('absensi_guru')
                    ->whereNull('archived_periode_id')
                    ->update(['archived_periode_id' => $oldPeriodeId]);
                $archivedSummary['absensi_guru'] = $count;
            }

            if (in_array('point_sp', $selectedModules, true)) {
                $countPoint = DB::table('point_siswa')
                    ->whereNull('archived_periode_id')
                    ->update(['archived_periode_id' => $oldPeriodeId]);
                $countSp = DB::table('surat_peringatan')
                    ->whereNull('archived_periode_id')
                    ->update(['archived_periode_id' => $oldPeriodeId]);
                $archivedSummary['point_siswa'] = $countPoint;
                $archivedSummary['surat_peringatan'] = $countSp;
            }

            if (in_array('jadwal_praktik', $selectedModules, true)) {
                $count = DB::table('jadwal_praktik')
                    ->whereNull('archived_periode_id')
                    ->update(['archived_periode_id' => $oldPeriodeId]);
                $archivedSummary['jadwal_praktik'] = $count;
            }

            // 3. Tutup periode lama
            $activePeriode->update([
                'is_active' => false,
                'tanggal_selesai' => now()->toDateString(),
                'archived_at' => now(),
                'archived_modules' => $archivedSummary,
            ]);

            // 4. Aktifkan periode baru
            PeriodeAkademik::create([
                'tahun_ajaran' => trim($request->input('tahun_ajaran')),
                'semester' => $request->input('semester'),
                'tanggal_mulai' => $request->input('tanggal_mulai'),
                'is_active' => true,
                'catatan' => $request->input('catatan'),
                'created_by' => $user->nama_guru ?? 'Admin',
            ]);

            // 5. Sinkronkan Setting Aplikasi agar seluruh web & siawi-app menampilkan periode baru
            $setting = Setting::find(1) ?? Setting::first();
            if ($setting) {
                $setting->update([
                    'tahun_ajaran' => trim($request->input('tahun_ajaran')),
                    'semester_aktif' => $request->input('semester'),
                ]);
            }
        });

        $totalArchived = array_sum($archivedSummary);
        $msg = "Berhasil berpindah ke {$request->tahun_ajaran} Semester {$request->semester}. Total {$totalArchived} data periode sebelumnya telah diarsipkan dengan aman.";
        if ($backupInfo) {
            $msg .= " Snapshot backup dibuat: {$backupInfo}.";
        }

        return redirect()->route('admin.periode-akademik.index')->with('success', $msg);
    }

    public function arsip(Request $request, int $id_periode)
    {
        $layout = 'layout.app';
        $setting = Setting::find(1) ?? Setting::first();
        $user = Auth::user();
        $periode = PeriodeAkademik::findOrFail($id_periode);

        $tab = $request->query('tab', 'absensi');
        $allowedTabs = ['absensi', 'absensi_guru', 'point_siswa', 'surat_peringatan', 'jadwal_praktik'];
        if (!in_array($tab, $allowedTabs, true)) {
            $tab = 'absensi';
        }

        $counts = [
            'absensi' => Absensi::onlyArchived($id_periode)->count(),
            'absensi_guru' => AbsensiGuru::onlyArchived($id_periode)->count(),
            'point_siswa' => PointSiswa::onlyArchived($id_periode)->count(),
            'surat_peringatan' => SuratPeringatan::onlyArchived($id_periode)->count(),
            'jadwal_praktik' => JadwalPraktik::onlyArchived($id_periode)->count(),
        ];

        $records = match ($tab) {
            'absensi_guru' => AbsensiGuru::onlyArchived($id_periode)
                ->with('guru')
                ->orderByDesc('tanggal')
                ->paginate(25)
                ->withQueryString(),
            'point_siswa' => PointSiswa::onlyArchived($id_periode)
                ->with(['siswa', 'kelas', 'point', 'guru'])
                ->latest('created_at')
                ->paginate(25)
                ->withQueryString(),
            'surat_peringatan' => SuratPeringatan::onlyArchived($id_periode)
                ->with(['siswa', 'kelas'])
                ->orderByDesc('tanggal_terbit')
                ->paginate(25)
                ->withQueryString(),
            'jadwal_praktik' => JadwalPraktik::onlyArchived($id_periode)
                ->with(['kelas', 'lab', 'guru', 'mapel'])
                ->orderBy('hari')
                ->paginate(25)
                ->withQueryString(),
            default => Absensi::onlyArchived($id_periode)
                ->with(['siswa', 'kelas'])
                ->orderByDesc('tanggal')
                ->paginate(25)
                ->withQueryString(),
        };

        $rearchivableCount = 0;
        if (!$periode->is_active) {
            $restoreModule = in_array($tab, ['point_siswa', 'surat_peringatan'], true) ? 'point_sp' : $tab;
            $rearchivableCount = $this->countRearchivableForPeriode($periode, $restoreModule);
        }

        return view('periode.arsip', compact(
            'layout',
            'setting',
            'user',
            'periode',
            'tab',
            'counts',
            'records',
            'rearchivableCount'
        ));
    }

    public function pulihkan(Request $request, int $id_periode)
    {
        $request->validate([
            'module' => 'required|in:absensi,absensi_guru,point_sp,jadwal_praktik,semua',
        ]);

        $periode = PeriodeAkademik::findOrFail($id_periode);
        $module = $request->input('module');
        $restored = 0;

        DB::transaction(function () use ($id_periode, $module, &$restored) {
            if ($module === 'absensi' || $module === 'semua') {
                $restored += DB::table('absensi')
                    ->where('archived_periode_id', $id_periode)
                    ->update(['archived_periode_id' => null]);
            }
            if ($module === 'absensi_guru' || $module === 'semua') {
                $restored += DB::table('absensi_guru')
                    ->where('archived_periode_id', $id_periode)
                    ->update(['archived_periode_id' => null]);
            }
            if ($module === 'point_sp' || $module === 'semua') {
                $restored += DB::table('point_siswa')
                    ->where('archived_periode_id', $id_periode)
                    ->update(['archived_periode_id' => null]);
                $restored += DB::table('surat_peringatan')
                    ->where('archived_periode_id', $id_periode)
                    ->update(['archived_periode_id' => null]);
            }
            if ($module === 'jadwal_praktik' || $module === 'semua') {
                $restored += DB::table('jadwal_praktik')
                    ->where('archived_periode_id', $id_periode)
                    ->update(['archived_periode_id' => null]);
            }
        });

        return redirect()->back()->with('success', "Berhasil memulihkan {$restored} data arsip dari {$periode->label} ke tampilan aktif.");
    }

    public function arsipkanKembali(Request $request, int $id_periode)
    {
        $request->validate([
            'module' => 'required|in:absensi,absensi_guru,point_sp,jadwal_praktik,semua',
        ]);

        $periode = PeriodeAkademik::findOrFail($id_periode);
        if ($periode->is_active) {
            return redirect()->back()->with('failed', 'Tidak dapat mengarsipkan data ke periode yang masih aktif.');
        }

        $module = $request->input('module');
        $cutoffDate = $periode->tanggal_selesai ?: ($periode->archived_at ? $periode->archived_at->toDateString() : now()->toDateString());
        $cutoffTime = $periode->archived_at ?: now();
        $archived = 0;

        DB::transaction(function () use ($id_periode, $periode, $module, $cutoffDate, $cutoffTime, &$archived) {
            if ($module === 'absensi' || $module === 'semua') {
                $archived += DB::table('absensi')
                    ->whereNull('archived_periode_id')
                    ->where('tanggal', '<=', $cutoffDate)
                    ->update(['archived_periode_id' => $id_periode]);
            }
            if ($module === 'absensi_guru' || $module === 'semua') {
                $archived += DB::table('absensi_guru')
                    ->whereNull('archived_periode_id')
                    ->where('tanggal', '<=', $cutoffDate)
                    ->update(['archived_periode_id' => $id_periode]);
            }
            if ($module === 'point_sp' || $module === 'semua') {
                $archived += DB::table('point_siswa')
                    ->whereNull('archived_periode_id')
                    ->where(function ($q) use ($cutoffTime) {
                        $q->whereNull('created_at')->orWhere('created_at', '<=', $cutoffTime);
                    })
                    ->update(['archived_periode_id' => $id_periode]);

                $archived += DB::table('surat_peringatan')
                    ->whereNull('archived_periode_id')
                    ->where(function ($q) use ($cutoffDate, $cutoffTime) {
                        $q->where('tanggal_terbit', '<=', $cutoffDate)
                          ->orWhere('created_at', '<=', $cutoffTime);
                    })
                    ->update(['archived_periode_id' => $id_periode]);
            }
            if ($module === 'jadwal_praktik' || $module === 'semua') {
                $archived += DB::table('jadwal_praktik')
                    ->whereNull('archived_periode_id')
                    ->where(function ($q) use ($periode, $cutoffTime) {
                        $q->where(function ($sub) use ($periode) {
                            $sub->where('tahun_ajaran', $periode->tahun_ajaran)
                                ->where('semester', $periode->semester);
                        })->orWhere('created_at', '<=', $cutoffTime);
                    })
                    ->update(['archived_periode_id' => $id_periode]);
            }
        });

        return redirect()->back()->with('success', "Berhasil mengarsipkan kembali {$archived} data lama ke {$periode->label}. Data baru di semester aktif tetap aman.");
    }

    private function countRearchivableForPeriode(PeriodeAkademik $periode, string $module): int
    {
        $cutoffDate = $periode->tanggal_selesai ?: ($periode->archived_at ? $periode->archived_at->toDateString() : now()->toDateString());
        $cutoffTime = $periode->archived_at ?: now();

        return match ($module) {
            'absensi' => DB::table('absensi')
                ->whereNull('archived_periode_id')
                ->where('tanggal', '<=', $cutoffDate)
                ->count(),
            'absensi_guru' => DB::table('absensi_guru')
                ->whereNull('archived_periode_id')
                ->where('tanggal', '<=', $cutoffDate)
                ->count(),
            'point_sp' => DB::table('point_siswa')
                ->whereNull('archived_periode_id')
                ->where(function ($q) use ($cutoffTime) {
                    $q->whereNull('created_at')->orWhere('created_at', '<=', $cutoffTime);
                })
                ->count()
                + DB::table('surat_peringatan')
                ->whereNull('archived_periode_id')
                ->where(function ($q) use ($cutoffDate, $cutoffTime) {
                    $q->where('tanggal_terbit', '<=', $cutoffDate)
                      ->orWhere('created_at', '<=', $cutoffTime);
                })
                ->count(),
            'jadwal_praktik' => DB::table('jadwal_praktik')
                ->whereNull('archived_periode_id')
                ->where(function ($q) use ($periode, $cutoffTime) {
                    $q->where(function ($sub) use ($periode) {
                        $sub->where('tahun_ajaran', $periode->tahun_ajaran)
                            ->where('semester', $periode->semester);
                    })->orWhere('created_at', '<=', $cutoffTime);
                })
                ->count(),
            default => 0,
        };
    }

    private function incrementTahunAjaran(string $tahunAjaran): string
    {
        if (preg_match('/^(\d{4})\/(\d{4})$/', trim($tahunAjaran), $m)) {
            return ((int) $m[1] + 1) . '/' . ((int) $m[2] + 1);
        }

        $y = (int) date('Y');
        return $y . '/' . ($y + 1);
    }
}
