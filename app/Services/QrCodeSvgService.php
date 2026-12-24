<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Minimal, zero-dependency ISO/IEC 18004 QR Code SVG generator.
 * Supports Byte mode, Error Correction Level L, Versions 1–6 (up to 134 UTF-8 bytes).
 * Produces crisp, scannable SVG with quiet zone >= 4 modules.
 */
class QrCodeSvgService
{
    /**
     * Version specs for EC Level L (single block V1-V5, 2 blocks V6):
     * [totalCodewords, dataCodewords, ecPerBlock, blocks, alignmentCenters]
     *
     * @var array<int, array{0:int,1:int,2:int,3:int,4:array<int,int>}>
     */
    private const VERSION_SPECS = [
        1 => [26, 19, 7, 1, []],
        2 => [44, 34, 10, 1, [6, 18]],
        3 => [70, 55, 15, 1, [6, 22]],
        4 => [100, 80, 20, 1, [6, 26]],
        5 => [134, 108, 26, 1, [6, 30]],
        6 => [172, 136, 18, 2, [6, 34]],
    ];

    /** @var array<int, int> */
    private array $gfExp = [];

    /** @var array<int, int> */
    private array $gfLog = [];

    public function __construct()
    {
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            $this->gfExp[$i] = $x;
            $this->gfLog[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            $this->gfExp[$i] = $this->gfExp[$i - 255];
        }
    }

    public function generateSvg(string $data, int $pixelSize = 280, string $fg = '#1C1917', string $bg = '#FFFFFF'): string
    {
        $bytes = array_values(unpack('C*', $data) ?: []);
        $len = count($bytes);
        $version = $this->selectVersion($len);
        $spec = self::VERSION_SPECS[$version];
        [$totalCw, $dataCw, $ecPerBlock, $numBlocks, $alignCenters] = $spec;

        $codewords = $this->encodeDataCodewords($bytes, $dataCw);
        $finalStream = $this->interleaveWithEc($codewords, $ecPerBlock, $numBlocks);

        $size = 17 + $version * 4;
        $matrix = array_fill(0, $size, array_fill(0, $size, null));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        $this->placeFindersAndSeparators($matrix, $reserved, $size);
        $this->placeTimingPatterns($matrix, $reserved, $size);
        $this->placeAlignmentPatterns($matrix, $reserved, $alignCenters);
        $this->reserveFormatAreas($matrix, $reserved, $size);

        // Dark module
        $matrix[4 * $version + 9][8] = true;
        $reserved[4 * $version + 9][8] = true;

        $this->placeDataBits($matrix, $reserved, $finalStream, $size);

        // Choose mask 0..7 with lowest penalty score
        $bestMask = 0;
        $bestPenalty = PHP_INT_MAX;
        $bestMatrix = $matrix;

        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = $this->applyMask($matrix, $reserved, $size, $mask);
            $this->writeFormatInfo($candidate, $size, $mask);
            $penalty = $this->computePenalty($candidate, $size);
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $candidate;
            }
        }

        // Render SVG with 4-module quiet zone
        $quiet = 4;
        $viewSize = $size + $quiet * 2;
        $pathParts = [];
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($bestMatrix[$r][$c]) {
                    $x = $c + $quiet;
                    $y = $r + $quiet;
                    $pathParts[] = "M{$x},{$y}h1v1h-1z";
                }
            }
        }
        $path = implode('', $pathParts);
        $safeFg = htmlspecialchars($fg, ENT_QUOTES, 'UTF-8');
        $safeBg = htmlspecialchars($bg, ENT_QUOTES, 'UTF-8');
        $safeData = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$viewSize} {$viewSize}" width="{$pixelSize}" height="{$pixelSize}" shape-rendering="crispEdges" role="img" aria-label="QR Code {$safeData}">
  <rect width="{$viewSize}" height="{$viewSize}" fill="{$safeBg}"/>
  <path d="{$path}" fill="{$safeFg}"/>
</svg>
SVG;
    }

    private function selectVersion(int $byteLength): int
    {
        foreach (self::VERSION_SPECS as $ver => $spec) {
            // Byte mode indicator (4 bits) + length (8 bits for V1-V9) = 12 bits -> max bytes = dataCw - 2
            if ($byteLength <= ($spec[1] - 2)) {
                return $ver;
            }
        }

        throw new InvalidArgumentException('Tautan terlalu panjang untuk QR Code versi 1–6 (maks. 134 byte).');
    }

    /**
     * @param  array<int, int>  $bytes
     * @return array<int, int>
     */
    private function encodeDataCodewords(array $bytes, int $dataCw): array
    {
        $bits = '';
        $bits .= '0100'; // Byte mode
        $bits .= str_pad(decbin(count($bytes)), 8, '0', STR_PAD_LEFT);
        foreach ($bytes as $b) {
            $bits .= str_pad(decbin($b), 8, '0', STR_PAD_LEFT);
        }

        $maxBits = $dataCw * 8;
        $terminatorLen = min(4, $maxBits - strlen($bits));
        $bits .= str_repeat('0', $terminatorLen);

        while (strlen($bits) % 8 !== 0) {
            $bits .= '0';
        }

        $codewords = [];
        for ($i = 0; $i < strlen($bits); $i += 8) {
            $codewords[] = bindec(substr($bits, $i, 8));
        }

        $padBytes = [0xEC, 0x11];
        $padIdx = 0;
        while (count($codewords) < $dataCw) {
            $codewords[] = $padBytes[$padIdx % 2];
            $padIdx++;
        }

        return $codewords;
    }

    /**
     * @param  array<int, int>  $dataCw
     * @return array<int, int>
     */
    private function interleaveWithEc(array $dataCw, int $ecLen, int $numBlocks): array
    {
        $blockSize = intdiv(count($dataCw), $numBlocks);
        $dataBlocks = [];
        $ecBlocks = [];

        for ($b = 0; $b < $numBlocks; $b++) {
            $slice = array_slice($dataCw, $b * $blockSize, $blockSize);
            $dataBlocks[] = $slice;
            $ecBlocks[] = $this->rsCompute($slice, $ecLen);
        }

        $result = [];
        for ($i = 0; $i < $blockSize; $i++) {
            for ($b = 0; $b < $numBlocks; $b++) {
                $result[] = $dataBlocks[$b][$i];
            }
        }
        for ($i = 0; $i < $ecLen; $i++) {
            for ($b = 0; $b < $numBlocks; $b++) {
                $result[] = $ecBlocks[$b][$i];
            }
        }

        return $result;
    }

    /**
     * @param  array<int, int>  $data
     * @return array<int, int>
     */
    private function rsCompute(array $data, int $ecLen): array
    {
        $gen = [1];
        for ($i = 0; $i < $ecLen; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            $factor = $this->gfExp[$i];
            foreach ($gen as $j => $coef) {
                $next[$j] ^= $coef;
                $next[$j + 1] ^= $this->gfMul($coef, $factor);
            }
            $gen = $next;
        }

        $msg = array_merge($data, array_fill(0, $ecLen, 0));
        for ($i = 0; $i < count($data); $i++) {
            $coef = $msg[$i];
            if ($coef !== 0) {
                for ($j = 1; $j < count($gen); $j++) {
                    $msg[$i + $j] ^= $this->gfMul($gen[$j], $coef);
                }
            }
        }

        return array_slice($msg, count($data));
    }

    private function gfMul(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }

        return $this->gfExp[$this->gfLog[$a] + $this->gfLog[$b]];
    }

    private function placeFindersAndSeparators(array &$m, array &$res, int $size): void
    {
        $positions = [[0, 0], [0, $size - 7], [$size - 7, 0]];
        foreach ($positions as [$top, $left]) {
            for ($r = -1; $r <= 7; $r++) {
                for ($c = -1; $c <= 7; $c++) {
                    $rr = $top + $r;
                    $cc = $left + $c;
                    if ($rr < 0 || $rr >= $size || $cc < 0 || $cc >= $size) {
                        continue;
                    }
                    $inOuter = $r >= 0 && $r <= 6 && $c >= 0 && $c <= 6;
                    $dark = $inOuter && (
                        $r === 0 || $r === 6 || $c === 0 || $c === 6
                        || ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4)
                    );
                    $m[$rr][$cc] = $dark;
                    $res[$rr][$cc] = true;
                }
            }
        }
    }

    private function placeTimingPatterns(array &$m, array &$res, int $size): void
    {
        for ($i = 8; $i < $size - 8; $i++) {
            $dark = ($i % 2 === 0);
            if (! $res[6][$i]) {
                $m[6][$i] = $dark;
                $res[6][$i] = true;
            }
            if (! $res[$i][6]) {
                $m[$i][6] = $dark;
                $res[$i][6] = true;
            }
        }
    }

    /**
     * @param  array<int, int>  $centers
     */
    private function placeAlignmentPatterns(array &$m, array &$res, array $centers): void
    {
        if (empty($centers)) {
            return;
        }
        foreach ($centers as $rCenter) {
            foreach ($centers as $cCenter) {
                if ($res[$rCenter][$cCenter]) {
                    continue;
                }
                for ($r = -2; $r <= 2; $r++) {
                    for ($c = -2; $c <= 2; $c++) {
                        $dark = (max(abs($r), abs($c)) !== 1);
                        $m[$rCenter + $r][$cCenter + $c] = $dark;
                        $res[$rCenter + $r][$cCenter + $c] = true;
                    }
                }
            }
        }
    }

    private function reserveFormatAreas(array &$m, array &$res, int $size): void
    {
        for ($i = 0; $i < 9; $i++) {
            if (! $res[8][$i]) {
                $m[8][$i] = false;
                $res[8][$i] = true;
            }
            if (! $res[$i][8]) {
                $m[$i][8] = false;
                $res[$i][8] = true;
            }
        }
        for ($i = 0; $i < 8; $i++) {
            $m[8][$size - 1 - $i] = false;
            $res[8][$size - 1 - $i] = true;
            $m[$size - 1 - $i][8] = false;
            $res[$size - 1 - $i][8] = true;
        }
    }

    /**
     * @param  array<int, int>  $stream
     */
    private function placeDataBits(array &$m, array &$res, array $stream, int $size): void
    {
        $bits = '';
        foreach ($stream as $byte) {
            $bits .= str_pad(decbin($byte), 8, '0', STR_PAD_LEFT);
        }
        $bitLen = strlen($bits);
        $bitIdx = 0;

        $col = $size - 1;
        $upward = true;
        while ($col > 0) {
            if ($col === 6) {
                $col--;
            }
            for ($i = 0; $i < $size; $i++) {
                $r = $upward ? ($size - 1 - $i) : $i;
                for ($j = 0; $j < 2; $j++) {
                    $c = $col - $j;
                    if (! $res[$r][$c]) {
                        $m[$r][$c] = $bitIdx < $bitLen && $bits[$bitIdx] === '1';
                        $bitIdx++;
                    }
                }
            }
            $upward = ! $upward;
            $col -= 2;
        }
    }

    private function applyMask(array $m, array $res, int $size, int $mask): array
    {
        $out = $m;
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($res[$r][$c]) {
                    continue;
                }
                $flip = match ($mask) {
                    0 => ($r + $c) % 2 === 0,
                    1 => $r % 2 === 0,
                    2 => $c % 3 === 0,
                    3 => ($r + $c) % 3 === 0,
                    4 => (intdiv($r, 2) + intdiv($c, 3)) % 2 === 0,
                    5 => (($r * $c) % 2 + ($r * $c) % 3) === 0,
                    6 => ((($r * $c) % 2 + ($r * $c) % 3) % 2) === 0,
                    7 => ((($r + $c) % 2 + ($r * $c) % 3) % 2) === 0,
                };
                if ($flip) {
                    $out[$r][$c] = ! $out[$r][$c];
                }
            }
        }

        return $out;
    }

    private function writeFormatInfo(array &$m, int $size, int $mask): void
    {
        // EC Level L = 01
        $formatData = (0b01 << 3) | $mask;
        $rem = $formatData << 10;
        for ($i = 14; $i >= 10; $i--) {
            if (($rem >> $i) & 1) {
                $rem ^= (0b10100110111 << ($i - 10));
            }
        }
        $bits = (($formatData << 10) | $rem) ^ 0b101010000010010;

        // First copy around top-left finder
        $topLeftCoords = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
        ];
        foreach ($topLeftCoords as $idx => [$r, $c]) {
            $m[$r][$c] = (($bits >> (14 - $idx)) & 1) === 1;
        }

        // Second copy split between bottom-left and top-right
        for ($i = 0; $i < 7; $i++) {
            $m[$size - 1 - $i][8] = (($bits >> $i) & 1) === 1;
        }
        for ($i = 0; $i < 8; $i++) {
            $m[8][$size - 8 + $i] = (($bits >> (7 + $i)) & 1) === 1;
        }
    }

    private function computePenalty(array $m, int $size): int
    {
        $penalty = 0;

        // Rule 1: Runs of 5+ same color
        for ($r = 0; $r < $size; $r++) {
            $rowRun = 1;
            $colRun = 1;
            for ($c = 1; $c < $size; $c++) {
                if ($m[$r][$c] === $m[$r][$c - 1]) {
                    $rowRun++;
                    if ($rowRun === 5) {
                        $penalty += 3;
                    } elseif ($rowRun > 5) {
                        $penalty++;
                    }
                } else {
                    $rowRun = 1;
                }
                if ($m[$c][$r] === $m[$c - 1][$r]) {
                    $colRun++;
                    if ($colRun === 5) {
                        $penalty += 3;
                    } elseif ($colRun > 5) {
                        $penalty++;
                    }
                } else {
                    $colRun = 1;
                }
            }
        }

        // Rule 2: 2x2 blocks
        for ($r = 0; $r < $size - 1; $r++) {
            for ($c = 0; $c < $size - 1; $c++) {
                $val = $m[$r][$c];
                if ($val === $m[$r][$c + 1] && $val === $m[$r + 1][$c] && $val === $m[$r + 1][$c + 1]) {
                    $penalty += 3;
                }
            }
        }

        // Rule 4: Dark module balance
        $dark = 0;
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($m[$r][$c]) {
                    $dark++;
                }
            }
        }
        $percent = ($dark * 100) / ($size * $size);
        $penalty += (int) (abs($percent - 50) / 5) * 10;

        return $penalty;
    }
}

