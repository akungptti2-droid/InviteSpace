<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class WebpImageService
{
    public const MAX_WIDTH = 1200;

    public const QUALITY = 80;

    /**
     * Validate, resize (max width 1200px), and save uploaded image as WebP on public disk.
     */
    public function storeAsWebp(UploadedFile $file, string $directory, ?int $maxHeight = null): string
    {
        if (! function_exists('imagewebp')) {
            throw new RuntimeException('Ekstensi PHP GD dengan dukungan WebP tidak tersedia.');
        }

        $sourcePath = $file->getRealPath() ?: $file->getPathname();
        $imgInfo = @getimagesize($sourcePath);
        $mime = is_array($imgInfo) && ! empty($imgInfo['mime'])
            ? $imgInfo['mime']
            : @mime_content_type($sourcePath);

        $image = match ($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($sourcePath),
            'image/png' => @imagecreatefrompng($sourcePath),
            'image/webp' => @imagecreatefromwebp($sourcePath),
            default => null,
        };

        if (! $image) {
            throw new RuntimeException('Format gambar tidak valid. Gunakan JPG, PNG, atau WebP.');
        }

        $origWidth = imagesx($image);
        $origHeight = imagesy($image);

        $scale = min(1, self::MAX_WIDTH / $origWidth, ($maxHeight ?? $origHeight) / $origHeight);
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
