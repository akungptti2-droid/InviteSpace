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
    public function storeAsWebp(UploadedFile $file, string $directory): string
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

        if ($origWidth > self::MAX_WIDTH) {
            $newWidth = self::MAX_WIDTH;
            $newHeight = (int) round(($origHeight * $newWidth) / $origWidth);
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

        $relativePath = trim($directory, '/') . '/' . Str::uuid()->toString() . '.webp';
        $disk = Storage::disk('public');
        $disk->makeDirectory(dirname($relativePath));
        $fullPath = $disk->path($relativePath);

        $saved = imagewebp($image, $fullPath, self::QUALITY);
        imagedestroy($image);

        if (! $saved) {
            throw new RuntimeException('Gagal mengonversi gambar ke format WebP.');
        }

        return $relativePath;
    }
}
