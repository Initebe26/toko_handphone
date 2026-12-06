<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class FileUploadService
{
    /**
     * Mengunggah gambar dengan validasi keamanan MIME dan nama file UUID.
     */
    public function uploadImage(UploadedFile $file, string $directory): string
    {
        if (!$file->isValid()) {
            throw new RuntimeException('File unggahan tidak valid atau rusak.');
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $realMime = $file->getMimeType();

        if (!in_array($realMime, $allowedMimes, true)) {
            throw new RuntimeException('Format gambar tidak diizinkan. Gunakan JPG, PNG, atau WEBP.');
        }

        $extension = match ($realMime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $cleanDirectory = trim($directory, '/');
        $filename = Str::uuid()->toString() . '.' . $extension;
        $storedPath = $file->storeAs($cleanDirectory, $filename, 'public');

        if (!$storedPath) {
            throw new RuntimeException('Gagal menyimpan file gambar ke penyimpanan.');
        }

        return $storedPath;
    }

    /**
     * Menghapus file dari disk public jika ada.
     */
    public function deleteFile(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }

    /**
     * Mendapatkan URL publik yang aman untuk ditampilkan di view.
     */
    public static function getImageUrl(?string $path, string $fallback = 'https://placehold.co/600x600/e2e8f0/475569?text=No+Image'): string
    {
        if (empty($path)) {
            return $fallback;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        return $fallback;
    }
}