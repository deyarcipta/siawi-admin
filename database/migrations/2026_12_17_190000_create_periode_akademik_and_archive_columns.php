<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $archivableTables = [
        'absensi',
        'absensi_guru',
        'point_siswa',
        'surat_peringatan',
        'jadwal_praktik',
    ];

    public function up(): void
    {
        if (!Schema::hasTable('periode_akademik')) {
            Schema::create('periode_akademik', function (Blueprint $table) {
                $table->bigIncrements('id_periode');
                $table->string('tahun_ajaran', 50);
                $table->enum('semester', ['Ganjil', 'Genap'])->default('Ganjil');
                $table->date('tanggal_mulai')->nullable();
                $table->date('tanggal_selesai')->nullable();
                $table->boolean('is_active')->default(false)->index();
                $table->timestamp('archived_at')->nullable();
                $table->json('archived_modules')->nullable();
                $table->text('catatan')->nullable();
                $table->string('created_by')->nullable();
                $table->timestamps();
            });

            // Inisialisasi periode aktif dari pengaturan sekolah saat ini
            $setting = Schema::hasTable('setting') ? DB::table('setting')->first() : null;
            $tahunAjaran = $setting->tahun_ajaran ?? '2026/2027';
            $semester = in_array($setting->semester_aktif ?? 'Ganjil', ['Ganjil', 'Genap'])
                ? $setting->semester_aktif
                : 'Ganjil';

            DB::table('periode_akademik')->insert([
                'tahun_ajaran' => $tahunAjaran,
                'semester' => $semester,
                'tanggal_mulai' => now()->startOfMonth()->toDateString(),
                'is_active' => true,
                'catatan' => 'Periode awal hasil inisialisasi otomatis sistem.',
                'created_by' => 'System',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($this->archivableTables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'archived_periode_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('archived_periode_id')->nullable()->index();
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->archivableTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'archived_periode_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('archived_periode_id');
                });
            }
        }

        Schema::dropIfExists('periode_akademik');
    }
};
