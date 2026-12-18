<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;
use PDO;
use ZipArchive;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;

class DatabaseBackupService
{
    protected string $backupDir;
    protected ?string $progressJobId = null;

    public function __construct()
    {
        $this->backupDir = storage_path('app/backups');
        if (!File::exists($this->backupDir)) {
            File::makeDirectory($this->backupDir, 0755, true);
        }
    }

    public function setProgressJobId(?string $jobId): self
    {
        $clean = $jobId ? preg_replace('/[^a-zA-Z0-9_\-]/', '', $jobId) : '';
        $this->progressJobId = $clean !== '' ? $clean : null;
        return $this;
    }

    public function writeProgress(int $percent, string $message, string $status = 'running'): void
    {
        if (!$this->progressJobId) {
            return;
        }

        $file = $this->backupDir . DIRECTORY_SEPARATOR . 'progress_' . $this->progressJobId . '.json';
        $payload = json_encode([
            'percent' => max(0, min(100, $percent)),
            'message' => $message,
            'status' => $status,
            'updated_at' => time(),
        ]);
        @file_put_contents($file, $payload, LOCK_EX);
    }

    public function getProgress(string $jobId): array
    {
        $clean = preg_replace('/[^a-zA-Z0-9_\-]/', '', $jobId);
        if ($clean === '') {
            return ['percent' => 0, 'message' => 'Menunggu proses...', 'status' => 'pending'];
        }

        $file = $this->backupDir . DIRECTORY_SEPARATOR . 'progress_' . $clean . '.json';
        if (!is_file($file)) {
            return ['percent' => 5, 'message' => 'Menyiapkan proses di server...', 'status' => 'running'];
        }

        $data = json_decode((string) @file_get_contents($file), true);
        if (!is_array($data)) {
            return ['percent' => 5, 'message' => 'Memproses data...', 'status' => 'running'];
        }

        return $data;
    }

    public function clearProgress(): void
    {
        if (!$this->progressJobId) {
            return;
        }
        $file = $this->backupDir . DIRECTORY_SEPARATOR . 'progress_' . $this->progressJobId . '.json';
        if (is_file($file)) {
            @unlink($file);
        }
    }

    /**
     * Buat file backup database (.sql) atau backup lengkap database + storage (.zip).
     *
     * @param string $type 'database' | 'full'
     * @return array
     */
    public function createBackup(string $type = 'database'): array
    {
        $timestamp = Carbon::now('Asia/Jakarta')->format('Y_m_d_His');

        if ($type === 'full') {
            return $this->createFullZipBackup($timestamp);
        }

        return $this->createDatabaseSqlBackup($timestamp);
    }

    /**
     * Buat backup SQL database murni.
     */
    protected function createDatabaseSqlBackup(string $timestamp): array
    {
        $filename = "backup_siawi_db_{$timestamp}.sql";
        $filePath = $this->backupDir . DIRECTORY_SEPARATOR . $filename;

        $this->writeProgress(5, 'Memulai pencadangan database MySQL...');
        $this->dumpDatabaseToSqlFile($filePath, 10, 95);
        $this->writeProgress(100, 'Backup database (.sql) selesai.', 'done');

        $sizeBytes = filesize($filePath);

        return [
            'filename' => $filename,
            'path' => $filePath,
            'type' => 'database',
            'is_full' => false,
            'size' => $this->formatSize($sizeBytes),
            'size_bytes' => $sizeBytes,
            'created_at' => Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Buat backup lengkap: Database SQL + File Storage (Foto, Dokumen, Modul) dalam ZIP.
     */
    protected function createFullZipBackup(string $timestamp): array
    {
        if (!class_exists('ZipArchive')) {
            throw new \Exception('Ekstensi PHP ZipArchive tidak aktif pada server.');
        }

        @set_time_limit(0);
        @ini_set('memory_limit', '512M');

        $tempSqlFile = $this->backupDir . DIRECTORY_SEPARATOR . "temp_db_{$timestamp}.sql";
        $zipFilename = "backup_siawi_full_{$timestamp}.zip";
        $zipPath = $this->backupDir . DIRECTORY_SEPARATOR . $zipFilename;

        $noCompressExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'mov', 'avi', 'pdf', 'zip', 'gz'];

        try {
            // 1. Buat dump database sementara
            $this->writeProgress(5, 'Mencadangkan database MySQL...');
            $this->dumpDatabaseToSqlFile($tempSqlFile, 10, 45);

            // 2. Buat file ZIP
            $this->writeProgress(47, 'Menyiapkan arsip ZIP...');
            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \Exception("Gagal menginisialisasi file ZIP pada: {$zipPath}");
            }

            // 3. Masukkan database.sql ke dalam ZIP
            $zip->addFile($tempSqlFile, 'database.sql');

            // 4. Masukkan file di storage/app/public dengan flush per 200 file agar tidak menabrak limit file descriptor Linux
            $publicStoragePath = storage_path('app/public');
            if (File::exists($publicStoragePath)) {
                $filePaths = [];
                $iterator = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($publicStoragePath, RecursiveDirectoryIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::LEAVES_ONLY
                );
                foreach ($iterator as $file) {
                    if (!$file->isDir()) {
                        $realPath = $file->getRealPath();
                        if ($realPath && is_readable($realPath)) {
                            $filePaths[] = $realPath;
                        }
                    }
                }

                $totalFiles = count($filePaths);
                $processed = 0;
                $batchCounter = 0;
                $this->writeProgress(50, "Mengemas {$totalFiles} berkas storage...");

                foreach ($filePaths as $realPath) {
                    $relativePath = 'storage/' . substr($realPath, strlen($publicStoragePath) + 1);
                    $relativePath = str_replace('\\', '/', $relativePath);

                    $zip->addFile($realPath, $relativePath);

                    $ext = strtolower(pathinfo($realPath, PATHINFO_EXTENSION));
                    if (in_array($ext, $noCompressExts, true) && method_exists($zip, 'setCompressionName')) {
                        $zip->setCompressionName($relativePath, ZipArchive::CM_STORE);
                    }

                    $processed++;
                    $batchCounter++;
                    if ($processed % 50 === 0 || $processed === $totalFiles) {
                        $pct = $totalFiles > 0 ? (int) (50 + round(($processed / $totalFiles) * 45)) : 95;
                        $this->writeProgress($pct, "Mengemas berkas storage ({$processed} / {$totalFiles} file)...");
                    }

                    if ($batchCounter >= 200) {
                        $zip->close();
                        if ($zip->open($zipPath) !== true) {
                            throw new \Exception("Gagal membuka ulang file ZIP pada batch kompresi.");
                        }
                        $batchCounter = 0;
                    }
                }
            }

            $this->writeProgress(97, 'Menyelesaikan arsip ZIP...');
            $zip->close();
            $this->writeProgress(100, 'Backup lengkap (.zip) selesai.', 'done');
        } catch (\Throwable $e) {
            if (File::exists($zipPath)) {
                File::delete($zipPath);
            }
            throw $e;
        } finally {
            // 5. Selalu hapus file dump SQL sementara
            if (File::exists($tempSqlFile)) {
                File::delete($tempSqlFile);
            }
        }

        $sizeBytes = filesize($zipPath);

        return [
            'filename' => $zipFilename,
            'path' => $zipPath,
            'type' => 'full',
            'is_full' => true,
            'size' => $this->formatSize($sizeBytes),
            'size_bytes' => $sizeBytes,
            'created_at' => Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Helper untuk dump seluruh database ke file SQL.
     */
    protected function dumpDatabaseToSqlFile(string $filePath, int $startPct = 10, int $endPct = 95): void
    {
        $databaseName = config('database.connections.mysql.database');
        $pdo = DB::connection()->getPdo();

        $handle = fopen($filePath, 'w+');
        if (!$handle) {
            throw new \Exception("Gagal membuat file SQL pada: {$filePath}");
        }

        $header = "-- ========================================================\n";
        $header .= "-- SISTEM INFORMASI AKADEMIK SIAWI - DATABASE DUMP\n";
        $header .= "-- Database: `{$databaseName}`\n";
        $header .= "-- Tanggal Backup: " . Carbon::now('Asia/Jakarta')->format('d F Y H:i:s') . " WIB\n";
        $header .= "-- ========================================================\n\n";
        $header .= "SET FOREIGN_KEY_CHECKS=0;\n";
        $header .= "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n";
        $header .= "SET NAMES utf8mb4;\n\n";
        fwrite($handle, $header);

        $tables = [];
        $stmt = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'");
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }

        $totalTables = count($tables);
        $tableIndex = 0;

        foreach ($tables as $table) {
            $tableIndex++;
            if ($totalTables > 0) {
                $pct = (int) ($startPct + round(($tableIndex / $totalTables) * ($endPct - $startPct)));
                $this->writeProgress($pct, "Mencadangkan tabel {$table} ({$tableIndex}/{$totalTables})...");
            }
            fwrite($handle, "\n-- --------------------------------------------------------\n");
            fwrite($handle, "-- Struktur Tabel `{$table}`\n");
            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");

            $createStmt = $pdo->query("SHOW CREATE TABLE `{$table}`");
            $createRow = $createStmt->fetch(PDO::FETCH_NUM);
            if (!empty($createRow[1])) {
                fwrite($handle, $createRow[1] . ";\n\n");
            }

            fwrite($handle, "-- Data untuk Tabel `{$table}`\n");
            $dataStmt = $pdo->query("SELECT * FROM `{$table}`");

            $batchRows = [];
            $batchCount = 0;

            while ($row = $dataStmt->fetch(PDO::FETCH_ASSOC)) {
                $values = [];
                foreach ($row as $val) {
                    if (is_null($val)) {
                        $values[] = 'NULL';
                    } elseif (is_numeric($val) && !str_starts_with((string)$val, '0')) {
                        $values[] = $val;
                    } else {
                        $values[] = $pdo->quote($val);
                    }
                }
                $batchRows[] = '(' . implode(', ', $values) . ')';
                $batchCount++;

                if ($batchCount >= 200) {
                    fwrite($handle, "INSERT INTO `{$table}` VALUES \n" . implode(",\n", $batchRows) . ";\n");
                    $batchRows = [];
                    $batchCount = 0;
                }
            }

            if (!empty($batchRows)) {
                fwrite($handle, "INSERT INTO `{$table}` VALUES \n" . implode(",\n", $batchRows) . ";\n");
            }

            fwrite($handle, "\n");
        }

        $footer = "SET FOREIGN_KEY_CHECKS=1;\n";
        $footer .= "-- Dump selesai pada " . Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s') . "\n";
        fwrite($handle, $footer);
        fclose($handle);
    }

    /**
     * Restore database dari file SQL atau ZIP lengkap.
     *
     * @param string $filePath
     * @return void
     */
    public function restoreBackup(string $filePath): void
    {
        if (!File::exists($filePath)) {
            throw new \Exception("File backup tidak ditemukan: {$filePath}");
        }

        @set_time_limit(0);
        @ini_set('memory_limit', '512M');

        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $isZip = ($ext === 'zip');

        // Deteksi magic bytes jika file tidak berekstensi .zip (misal file upload .tmp)
        if (!$isZip) {
            $handle = fopen($filePath, 'rb');
            if ($handle) {
                $magic = fread($handle, 4);
                fclose($handle);
                if ($magic === "PK\x03\x04" || $magic === "PK\x05\x06" || $magic === "PK\x07\x08") {
                    $isZip = true;
                }
            }
        }

        if ($isZip) {
            $this->restoreFromZip($filePath);
        } else {
            $this->writeProgress(10, 'Membaca file backup SQL...');
            $this->restoreFromSql($filePath, 15, 92);
        }

        // Bersihkan cache aplikasi agar sinkron dengan database baru
        $this->writeProgress(96, 'Membersihkan cache sistem...');
        Artisan::call('optimize:clear');
        $this->writeProgress(100, 'Pemulihan sistem selesai.', 'done');
    }

    /**
     * Restore database murni dari file SQL secara streaming per statement (hemat RAM & jauh lebih cepat).
     */
    protected function restoreFromSql(string $sqlFilePath, int $startPct = 15, int $endPct = 90): void
    {
        if (!is_file($sqlFilePath) || filesize($sqlFilePath) === 0) {
            throw new \Exception("File backup SQL kosong atau tidak valid.");
        }

        $totalBytes = max(1, filesize($sqlFilePath));
        $handle = fopen($sqlFilePath, 'rb');
        if (!$handle) {
            throw new \Exception("Gagal membaca file backup SQL: {$sqlFilePath}");
        }

        $pdo = DB::connection()->getPdo();
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0;');
        $pdo->exec('SET UNIQUE_CHECKS=0;');
        $pdo->exec('SET AUTOCOMMIT=0;');
        try {
            // Kompatibilitas MySQL 8.4+ saat restore dump dari MySQL 8.0 (Error 6125 non-unique FK)
            $pdo->exec('SET SESSION restrict_fk_on_non_standard_key = OFF;');
        } catch (\Throwable $ignore) {}

        $buffer = '';
        $inSingleQuote = false;
        $statementCount = 0;

        try {
            while (($line = fgets($handle)) !== false) {
                $trimmed = ltrim($line);

                // Lewati baris komentar atau baris kosong saat di luar string
                if (!$inSingleQuote && ($trimmed === '' || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '#'))) {
                    continue;
                }

                $buffer .= $line;

                // Deteksi apakah kita masih di dalam kutip tunggal ('...')
                $len = strlen($line);
                for ($i = 0; $i < $len; $i++) {
                    $ch = $line[$i];
                    if ($ch === '\\' && $inSingleQuote) {
                        $i++; // lewati karakter ter-escape
                        continue;
                    }
                    if ($ch === "'") {
                        $inSingleQuote = !$inSingleQuote;
                    }
                }

                if (!$inSingleQuote && str_ends_with(rtrim($buffer), ';')) {
                    $sql = trim($buffer);
                    $buffer = '';
                    if ($sql !== '' && $sql !== ';') {
                        $pdo->exec($sql);
                        $statementCount++;
                        if ($statementCount % 25 === 0) {
                            $pos = ftell($handle);
                            $ratio = min(1, $pos / $totalBytes);
                            $pct = (int) ($startPct + round($ratio * ($endPct - $startPct)));
                            $sqlPct = (int) round($ratio * 100);
                            $this->writeProgress($pct, "Memulihkan database ({$sqlPct}% SQL, {$statementCount} perintah)...");
                        }
                        if ($statementCount % 50 === 0) {
                            $pdo->exec('COMMIT;');
                        }
                    }
                }
            }

            $remaining = trim($buffer);
            if ($remaining !== '' && $remaining !== ';') {
                $pdo->exec($remaining);
            }

            $pdo->exec('COMMIT;');
        } catch (\Throwable $e) {
            try {
                $pdo->exec('ROLLBACK;');
            } catch (\Throwable $ignore) {}
            throw $e;
        } finally {
            fclose($handle);
            try {
                $pdo->exec('SET AUTOCOMMIT=1;');
                $pdo->exec('SET UNIQUE_CHECKS=1;');
                $pdo->exec('SET FOREIGN_KEY_CHECKS=1;');
            } catch (\Throwable $ignore) {}
        }
    }

    /**
     * Restore dari file ZIP lengkap (Database SQL + File Storage) secara langsung tanpa salin ganda.
     */
    protected function restoreFromZip(string $zipFilePath): void
    {
        if (!class_exists('ZipArchive')) {
            throw new \Exception('Ekstensi PHP ZipArchive tidak aktif pada server.');
        }

        $zip = new ZipArchive();
        if ($zip->open($zipFilePath) !== true) {
            throw new \Exception("Gagal membuka file arsip ZIP: {$zipFilePath}");
        }

        $tempSqlFile = $this->backupDir . DIRECTORY_SEPARATOR . 'temp_restore_db_' . uniqid() . '.sql';

        try {
            // 1. Ekstrak & eksekusi database.sql secara streaming
            $this->writeProgress(10, 'Membuka arsip ZIP & membaca database.sql...');
            $sqlStream = $zip->getStream('database.sql');
            if (!$sqlStream) {
                throw new \Exception("File database.sql tidak ditemukan di dalam arsip ZIP.");
            }

            $outSql = fopen($tempSqlFile, 'wb');
            if (!$outSql) {
                fclose($sqlStream);
                throw new \Exception("Gagal menyiapkan file SQL sementara untuk restore.");
            }
            stream_copy_to_stream($sqlStream, $outSql);
            fclose($sqlStream);
            fclose($outSql);

            $this->writeProgress(15, 'Memulihkan database dari arsip ZIP...');
            $this->restoreFromSql($tempSqlFile, 15, 55);

            // 2. Ekstrak file storage/ langsung ke storage/app/public (tanpa salin 2 kali)
            $targetPublicStorage = storage_path('app/public');
            if (!File::exists($targetPublicStorage)) {
                File::makeDirectory($targetPublicStorage, 0755, true);
            }

            $createdDirs = [];
            $numFiles = $zip->numFiles;
            $storageEntries = [];
            for ($i = 0; $i < $numFiles; $i++) {
                $entryName = $zip->getNameIndex($i);
                if ($entryName && str_starts_with($entryName, 'storage/') && !str_ends_with($entryName, '/')) {
                    $storageEntries[] = $entryName;
                }
            }

            $totalStorage = count($storageEntries);
            $restoredFiles = 0;
            $this->writeProgress(58, "Memulihkan {$totalStorage} berkas storage...");

            foreach ($storageEntries as $entryName) {
                $relPath = substr($entryName, strlen('storage/'));
                if ($relPath === '' || str_contains($relPath, '..')) {
                    continue;
                }

                $destPath = $targetPublicStorage . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relPath);
                $destDir = dirname($destPath);
                if (!isset($createdDirs[$destDir])) {
                    if (!is_dir($destDir)) {
                        @mkdir($destDir, 0755, true);
                    }
                    $createdDirs[$destDir] = true;
                }

                $entryStream = $zip->getStream($entryName);
                if ($entryStream) {
                    $destHandle = @fopen($destPath, 'wb');
                    if ($destHandle) {
                        stream_copy_to_stream($entryStream, $destHandle);
                        fclose($destHandle);
                    }
                    fclose($entryStream);
                }

                $restoredFiles++;
                if ($restoredFiles % 50 === 0 || $restoredFiles === $totalStorage) {
                    $pct = $totalStorage > 0 ? (int) (58 + round(($restoredFiles / $totalStorage) * 36)) : 94;
                    $this->writeProgress($pct, "Memulihkan berkas storage ({$restoredFiles} / {$totalStorage} file)...");
                }
            }
        } finally {
            $zip->close();
            if (File::exists($tempSqlFile)) {
                File::delete($tempSqlFile);
            }
        }
    }

    /**
     * Ambil daftar file backup yang tersimpan di server (.sql dan .zip).
     *
     * @return array
     */
    public function getBackupList(): array
    {
        $sqlFiles = File::glob($this->backupDir . '/*.sql');
        $zipFiles = File::glob($this->backupDir . '/*.zip');
        $files = array_merge($sqlFiles, $zipFiles);
        $backups = [];

        foreach ($files as $file) {
            $filename = basename($file);
            if (str_starts_with($filename, 'temp_db_') || str_starts_with($filename, 'temp_restore_')) {
                continue;
            }
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            $size = filesize($file);
            $mtime = filemtime($file);
            $isFull = ($ext === 'zip');

            $backups[] = [
                'filename' => $filename,
                'path' => $file,
                'ext' => $ext,
                'type' => $isFull ? 'full' : 'database',
                'is_full' => $isFull,
                'type_label' => $isFull ? 'Lengkap (DB + Storage)' : 'Database Saja',
                'size' => $this->formatSize($size),
                'size_bytes' => $size,
                'created_at' => Carbon::createFromTimestamp($mtime, 'Asia/Jakarta')->format('d M Y H:i'),
                'relative_time' => Carbon::createFromTimestamp($mtime, 'Asia/Jakarta')->diffForHumans(),
            ];
        }

        // Urutkan dari yang paling baru
        usort($backups, function ($a, $b) {
            return filemtime($b['path']) <=> filemtime($a['path']);
        });

        return $backups;
    }

    /**
     * Hapus file backup tertentu.
     *
     * @param string $filename
     * @return bool
     */
    public function deleteBackup(string $filename): bool
    {
        $cleanFilename = basename($filename);
        $filePath = $this->backupDir . DIRECTORY_SEPARATOR . $cleanFilename;

        if (File::exists($filePath)) {
            return File::delete($filePath);
        }

        return false;
    }

    /**
     * Format ukuran file ke bentuk yang mudah dibaca (KB / MB / GB).
     */
    protected function formatSize(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return round($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' Bytes';
    }
}
