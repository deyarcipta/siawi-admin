<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImageCompressionService
{
    /**
     * Kompres dan simpan file gambar unggahan ke disk public.
     * Mengembalikan relative path (misal: foto_kelas/namafile.jpg).
     */
    public function compressAndStore(
        UploadedFile $file,
        string $directory = 'foto_kelas',
        int $maxWidth = 1280,
        int $quality = 75
    ): string {
        if (!function_exists('imagecreatetruecolor')) {
            return $file->store($directory, 'public');
        }

        $targetDir = storage_path('app/public/' . trim($directory, '/'));
        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $filename = Str::random(40) . '.jpg';
        $destination = $targetDir . DIRECTORY_SEPARATOR . $filename;

        $ok = $this->processImageToJpeg($file->getRealPath(), $destination, $maxWidth, $quality);
        if (!$ok) {
            return $file->store($directory, 'public');
        }

        return trim($directory, '/') . '/' . $filename;
    }

    /**
     * Kompres file gambar yang sudah ada di server secara in-place (nama file tidak berubah).
     * Mengembalikan status: compressed | skipped | failed beserta ukuran sebelum & sesudah.
     */
    public function compressInPlace(
        string $filePath,
        int $maxWidth = 1280,
        int $quality = 75,
        int $minBytesToCompress = 204800
    ): array {
        if (!is_file($filePath) || !is_readable($filePath) || !is_writable($filePath)) {
            return ['status' => 'failed', 'before' => 0, 'after' => 0, 'reason' => 'File tidak dapat dibaca/ditulis'];
        }

        $beforeSize = filesize($filePath);
        $info = @getimagesize($filePath);
        if (!$info || empty($info[0]) || empty($info[1])) {
            return ['status' => 'skipped', 'before' => $beforeSize, 'after' => $beforeSize, 'reason' => 'Bukan file gambar valid'];
        }

        $width = $info[0];
        $mime = $info['mime'] ?? '';

        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return ['status' => 'skipped', 'before' => $beforeSize, 'after' => $beforeSize, 'reason' => 'Format tidak didukung'];
        }

        // Lewati file yang sudah cukup kecil dan dimensinya tidak melebihi batas
        if ($beforeSize <= $minBytesToCompress && $width <= $maxWidth) {
            return ['status' => 'skipped', 'before' => $beforeSize, 'after' => $beforeSize, 'reason' => 'Sudah optimal'];
        }

        $tempPath = $filePath . '.tmp_' . Str::random(6);
        $ok = $this->processImageToSameFormat($filePath, $tempPath, $mime, $maxWidth, $quality);

        if (!$ok || !is_file($tempPath)) {
            if (is_file($tempPath)) {
                @unlink($tempPath);
            }
            return ['status' => 'failed', 'before' => $beforeSize, 'after' => $beforeSize, 'reason' => 'Gagal memproses GD'];
        }

        $afterSize = filesize($tempPath);
        if ($afterSize > 0 && $afterSize < $beforeSize) {
            if (@rename($tempPath, $filePath)) {
                return ['status' => 'compressed', 'before' => $beforeSize, 'after' => $afterSize];
            }
        }

        @unlink($tempPath);
        return ['status' => 'skipped', 'before' => $beforeSize, 'after' => $beforeSize, 'reason' => 'Hasil tidak lebih kecil'];
    }

    protected function processImageToJpeg(string $sourcePath, string $destPath, int $maxWidth, int $quality): bool
    {
        $info = @getimagesize($sourcePath);
        if (!$info) {
            return false;
        }

        $mime = $info['mime'] ?? '';
        $src = $this->createImageResource($sourcePath, $mime);
        if (!$src) {
            return false;
        }

        $src = $this->fixExifOrientation($src, $sourcePath, $mime);
        $resized = $this->resizeResource($src, $maxWidth, false);
        if ($resized !== $src) {
            imagedestroy($src);
        }

        $saved = @imagejpeg($resized, $destPath, $quality);
        imagedestroy($resized);

        return (bool) $saved;
    }

    protected function processImageToSameFormat(
        string $sourcePath,
        string $destPath,
        string $mime,
        int $maxWidth,
        int $quality
    ): bool {
        $src = $this->createImageResource($sourcePath, $mime);
        if (!$src) {
            return false;
        }

        $src = $this->fixExifOrientation($src, $sourcePath, $mime);
        $keepAlpha = ($mime === 'image/png' || $mime === 'image/webp');
        $resized = $this->resizeResource($src, $maxWidth, $keepAlpha);
        if ($resized !== $src) {
            imagedestroy($src);
        }

        $saved = match ($mime) {
            'image/png' => @imagepng($resized, $destPath, 7),
            'image/webp' => function_exists('imagewebp') ? @imagewebp($resized, $destPath, $quality) : @imagejpeg($resized, $destPath, $quality),
            default => @imagejpeg($resized, $destPath, $quality),
        };

        imagedestroy($resized);
        return (bool) $saved;
    }

    protected function createImageResource(string $path, string $mime)
    {
        return match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default => false,
        };
    }

    protected function fixExifOrientation($image, string $path, string $mime)
    {
        if ($mime !== 'image/jpeg' || !function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = $exif['Orientation'] ?? 1;

        $rotated = match ((int) $orientation) {
            3 => @imagerotate($image, 180, 0),
            6 => @imagerotate($image, -90, 0),
            8 => @imagerotate($image, 90, 0),
            default => false,
        };

        if ($rotated) {
            imagedestroy($image);
            return $rotated;
        }

        return $image;
    }

    protected function resizeResource($src, int $maxWidth, bool $keepAlpha)
    {
        $origW = imagesx($src);
        $origH = imagesy($src);

        if ($origW <= $maxWidth) {
            return $src;
        }

        $newW = $maxWidth;
        $newH = max(1, (int) round(($origH / $origW) * $newW));

        $dst = imagecreatetruecolor($newW, $newH);
        if ($keepAlpha) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
        } else {
            $white = imagecolorallocate($dst, 255, 255, 255);
            imagefill($dst, 0, 0, $white);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
        return $dst;
    }
}
