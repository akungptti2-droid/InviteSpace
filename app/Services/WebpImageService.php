<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class WebpImageService
{
    public const MAX_DIMENSION = 1200;

    public const QUALITY = 80;

    public function supportsWebp(): bool
    {
        return extension_loaded('gd') && function_exists('imagewebp');
    }

    public function store(UploadedFile $file, string $directory): string
    {
        $sourcePath = $file->getRealPath() ?: $file->getPathname();
        $imgInfo = @getimagesize($sourcePath);
        $decoder = match ($imgInfo[2] ?? null) {
            IMAGETYPE_JPEG => 'imagecreatefromjpeg',
            IMAGETYPE_PNG => 'imagecreatefrompng',
            IMAGETYPE_WEBP => 'imagecreatefromwebp',
            default => throw new RuntimeException('Format gambar tidak valid. Gunakan JPG, PNG, atau WebP.'),
        };

        if (! $this->supportsWebp() || ! function_exists($decoder)) {
            $path = $file->store($directory, 'public');
            if ($path === false) {
                throw new RuntimeException('Gagal menyimpan foto.');
            }

            return $path;
        }

        $image = @$decoder($sourcePath);
        if (! $image) {
            throw new RuntimeException('Format gambar tidak valid. Gunakan JPG, PNG, atau WebP.');
        }

        $origWidth = imagesx($image);
        $origHeight = imagesy($image);

        $scale = min(1, self::MAX_DIMENSION / max($origWidth, $origHeight));
        if ($scale < 1) {
            $newWidth = max(1, (int) round($origWidth * $scale));
            $newHeight = max(1, (int) round($origHeight * $scale));
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
            imagedestroy($image);
            $image = $resized;
        } else {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
        }

        $relativePath = trim($directory, '/').'/'.Str::uuid()->toString().'.webp';
        $disk = Storage::disk('public');
        $disk->makeDirectory(dirname($relativePath));
        $fullPath = $disk->path($relativePath);

        $saved = @imagewebp($image, $fullPath, self::QUALITY);
        imagedestroy($image);

        if (! $saved || ! is_file($fullPath) || ! filesize($fullPath)) {
            $disk->delete($relativePath);
            throw new RuntimeException('Gagal mengonversi gambar ke format WebP.');
        }

        return $relativePath;
    }
}
