<?php

namespace App\Console\Commands;

use App\Services\ImageCompressionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CompressFotoKelasCommand extends Command
{
    protected $signature = 'storage:compress-foto-kelas
                            {--max-width=1280 : Lebar maksimal gambar dalam piksel}
                            {--quality=75 : Kualitas kompresi JPEG/WEBP (1-100)}
                            {--dry-run : Simulasi tanpa menimpa file}';

    protected $description = 'Kompres massal file foto_kelas yang sudah ada di storage/app/public/foto_kelas secara in-place';

    public function handle(ImageCompressionService $compressor): int
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');

        $dir = storage_path('app/public/foto_kelas');
        if (!File::exists($dir)) {
            $this->warn("Folder tidak ditemukan: {$dir}");
            return self::SUCCESS;
        }

        $maxWidth = max(320, (int) $this->option('max-width'));
        $quality = max(40, min(95, (int) $this->option('quality')));
        $dryRun = (bool) $this->option('dry-run');

        $files = File::allFiles($dir);
        $total = count($files);

        if ($total === 0) {
            $this->info('Tidak ada file di folder foto_kelas.');
            return self::SUCCESS;
        }

        $this->info("Memindai {$total} file di {$dir} (max-width={$maxWidth}px, quality={$quality}%" . ($dryRun ? ', DRY-RUN' : '') . ')...');

        $compressed = 0;
        $skipped = 0;
        $failed = 0;
        $totalBefore = 0;
        $totalAfter = 0;

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        foreach ($files as $file) {
            $path = $file->getRealPath();
            $size = filesize($path);

            if ($dryRun) {
                $totalBefore += $size;
                if ($size > 204800) {
                    $compressed++;
                    $totalAfter += (int) round($size * 0.15);
                } else {
                    $skipped++;
                    $totalAfter += $size;
                }
                $bar->advance();
                continue;
            }

            $res = $compressor->compressInPlace($path, $maxWidth, $quality);
            $totalBefore += $res['before'];
            $totalAfter += $res['after'];

            if ($res['status'] === 'compressed') {
                $compressed++;
            } elseif ($res['status'] === 'skipped') {
                $skipped++;
            } else {
                $failed++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $savedBytes = max(0, $totalBefore - $totalAfter);
        $this->info('=== Ringkasan Kompresi foto_kelas ===');
        $this->line("Total file dipindai : {$total}");
        $this->line("Berhasil dikompres  : {$compressed}");
        $this->line("Dilewati (optimal)  : {$skipped}");
        $this->line("Gagal               : {$failed}");
        $this->line('Ukuran sebelum      : ' . $this->formatBytes($totalBefore));
        $this->line('Ukuran sesudah      : ' . $this->formatBytes($totalAfter));
        $this->info('Total ruang dihemat : ' . $this->formatBytes($savedBytes));

        return self::SUCCESS;
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return round($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' Bytes';
    }
}
