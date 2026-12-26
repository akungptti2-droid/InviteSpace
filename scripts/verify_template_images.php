<?php

declare(strict_types=1);

function differenceHash(GdImage $image): string
{
    $small = imagecreatetruecolor(9, 8);
    imagecopyresampled($small, $image, 0, 0, 0, 0, 9, 8, imagesx($image), imagesy($image));
    imagefilter($small, IMG_FILTER_GRAYSCALE);
    $bits = '';
    for ($y = 0; $y < 8; $y++) {
        for ($x = 0; $x < 8; $x++) {
            $bits .= imagecolorat($small, $x, $y) > imagecolorat($small, $x + 1, $y) ? '1' : '0';
        }
    }

    return $bits;
}

function addPhoto(GdImage $sheet, GdImage $image, int $index, string $code): void
{
    $left = ($index % 4) * 320;
    $top = intdiv($index, 4) * 432;
    $scale = min(320 / imagesx($image), 400 / imagesy($image));
    $width = max(1, (int) round(imagesx($image) * $scale));
    $height = max(1, (int) round(imagesy($image) * $scale));
    imagecopyresampled($sheet, $image, $left + intdiv(320 - $width, 2), $top + intdiv(400 - $height, 2),
        0, 0, $width, $height, imagesx($image), imagesy($image));
    imagestring($sheet, 5, $left + 12, $top + 408, $code, 0xFFFFFF);
}

$root = dirname(__DIR__);
$media = json_decode(file_get_contents($root.'/resources/data/template-media.json'), true, flags: JSON_THROW_ON_ERROR);
if (count($media) !== 16 || count(array_unique(array_column($media, 'code'))) !== 16) {
    throw new RuntimeException('Manifest harus berisi 16 kode berbeda.');
}

$sheet = null;
$hashes = [];
$seen = [];
$warnings = $pairs = $missing = 0;
foreach ($media as $index => $entry) {
    $code = $entry['code'];
    $base = '/images/templates/'.strtolower($code).'/cover.';
    if ($entry['cover_path'] !== $base.'webp') {
        throw new RuntimeException("Path manifest salah: $code");
    }
    $files = [];
    foreach (['webp', 'png', 'jpg'] as $extension) {
        $path = $root.'/public'.$base.$extension;
        if (is_file($path)) {
            $files[] = $path;
        }
    }
    if (! $files) {
        echo "$code MISSING\n";
        $missing++;

        continue;
    }
    if (! extension_loaded('gd')) {
        throw new RuntimeException('Aktifkan ekstensi PHP GD untuk memeriksa gambar.');
    }
    $file = $files[0];
    if (count($files) > 1) {
        echo "$code WARNING multiple covers\n";
        $warnings++;
    }
    $image = is_readable($file) ? @imagecreatefromstring((string) file_get_contents($file)) : false;
    if (! $image) {
        echo "$code WARNING unreadable: $file\n";
        $warnings++;

        continue;
    }
    $sha = hash_file('sha256', $file);
    $bits = differenceHash($image);
    printf("%s %s %dx%d %d bytes SHA-256=%s dHash=%s\n",
        $code, basename($file), imagesx($image), imagesy($image), filesize($file), $sha, $bits);
    if (max(imagesx($image), imagesy($image)) < 1200) {
        echo "$code WARNING longest side < 1200px\n";
        $warnings++;
    }
    if (isset($seen[$sha])) {
        echo "$code WARNING duplicate SHA-256: {$seen[$sha]}\n";
        $warnings++;
    }
    $seen[$sha] = $code;
    foreach ($hashes as $other => $previous) {
        $distance = substr_count($bits ^ $previous, "\x01");
        $pairs++;
        printf("%s %s Hamming %d/64%s\n", $other, $code, $distance, $distance < 10 ? ' WARNING' : '');
        if ($distance < 10) {
            $warnings++;
        }
    }
    $hashes[$code] = $bits;
    $sheet ??= imagecreatetruecolor(1280, 1728);
    addPhoto($sheet, $image, $index, $code);
    unset($image);
}

printf("Readable: %d/16 | MISSING: %d | Pairs: %d/120 | Warnings: %d\n", count($hashes), $missing, $pairs, $warnings);
if ($sheet) {
    $output = 'storage/app/contact-sheet-4x4.jpg';
    if (! imagejpeg($sheet, $root.'/'.$output, 92)) {
        throw new RuntimeException("Tidak dapat menyimpan $output");
    }
    echo "Contact sheet: $output\n";
} else {
    echo "Contact sheet: SKIPPED (no readable covers)\n";
}
exit($missing || $warnings ? 1 : 0);
