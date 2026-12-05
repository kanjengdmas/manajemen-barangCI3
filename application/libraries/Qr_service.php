<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pure CodeIgniter ISO/IEC 18004 QR Code Service
 * Generates standards-compliant, scannable QR Code PNG files using PHP GD
 * with zero external / Composer dependencies.
 *
 * Supports Byte mode, Error Correction Level M (15% recovery), Versions 1-10
 * (up to 213 bytes), full Reed-Solomon ECC, 8-mask penalty evaluation,
 * format/version BCH encoding, and standard 4-module quiet zone.
 */
class Qr_service {

    protected $uploadPath;

    /**
     * Error Correction Level M specifications for Versions 1-10
     * Format: version => [totalDataCodewords, ecCodewordsPerBlock, [block1DataCount, block2DataCount, ...]]
     */
    protected static $ecTableM = [
        1  => [16,  10, [16]],
        2  => [28,  16, [28]],
        3  => [44,  26, [44]],
        4  => [64,  18, [32, 32]],
        5  => [86,  24, [43, 43]],
        6  => [108, 16, [27, 27, 27, 27]],
        7  => [124, 18, [31, 31, 31, 31]],
        8  => [154, 22, [38, 38, 39, 39]],
        9  => [182, 22, [36, 36, 36, 37, 37]],
        10 => [216, 26, [43, 43, 43, 43, 44]],
    ];

    /**
     * Alignment pattern center coordinates per version (ISO/IEC 18004 Annex E)
     */
    protected static $alignmentCoords = [
        1  => [],
        2  => [6, 18],
        3  => [6, 22],
        4  => [6, 26],
        5  => [6, 30],
        6  => [6, 34],
        7  => [6, 22, 38],
        8  => [6, 24, 42],
        9  => [6, 26, 46],
        10 => [6, 28, 50],
    ];

    protected $gfExp = [];
    protected $gfLog = [];

    public function __construct() {
        $this->uploadPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'qr' . DIRECTORY_SEPARATOR;
        if (!is_dir($this->uploadPath)) {
            @mkdir($this->uploadPath, 0775, true);
        }
        $this->init_gf_tables();
    }

    /**
     * Generate QR code and save to uploads/qr/{filename}
     *
     * @param string $data
     * @param string|null $filename
     * @param int $pixelSize
     * @return string Relative path
     */
    public function generate($data, $filename = null, $pixelSize = 8) {
        if (empty($filename)) {
            $filename = 'qr_' . md5($data . '_' . time()) . '.png';
        }

        if (substr($filename, -4) !== '.png') {
            $filename .= '.png';
        }

        $fullPath = $this->uploadPath . $filename;
        $this->render_png((string)$data, $fullPath, $pixelSize);

        return 'uploads/qr/' . $filename;
    }

    /**
     * Stream QR code directly to browser
     *
     * @param string $data
     * @param int $pixelSize
     */
    public function stream($data, $pixelSize = 8) {
        $im = $this->create_gd_image((string)$data, $pixelSize);
        if (!$im) {
            return;
        }

        header('Content-Type: image/png');
        imagepng($im);
        imagedestroy($im);
        exit;
    }

    /**
     * Render QR code matrix to a PNG file
     */
    protected function render_png($text, $outfile, $pixelSize = 8) {
        $im = $this->create_gd_image($text, $pixelSize);
        if (!$im) {
            return false;
        }

        imagepng($im, $outfile);
        imagedestroy($im);
        return true;
    }

    /**
     * Create GD image resource with standard 4-module quiet zone and high-contrast B&W
     */
    protected function create_gd_image($text, $pixelSize = 8) {
        if (!function_exists('imagecreatetruecolor')) {
            return false;
        }

        $matrix = $this->text_to_matrix($text);
        $count = count($matrix);
        $margin = 4; // ISO/IEC 18004 standard quiet zone
        $imgSize = ($count + ($margin * 2)) * $pixelSize;

        $im = imagecreatetruecolor($imgSize, $imgSize);
        $bg = imagecolorallocate($im, 255, 255, 255);
        $fg = imagecolorallocate($im, 0, 0, 0);

        imagefilledrectangle($im, 0, 0, $imgSize - 1, $imgSize - 1, $bg);

        for ($r = 0; $r < $count; $r++) {
            for ($c = 0; $c < $count; $c++) {
                if ($matrix[$r][$c] === 1) {
                    $x1 = ($c + $margin) * $pixelSize;
                    $y1 = ($r + $margin) * $pixelSize;
                    $x2 = $x1 + $pixelSize - 1;
                    $y2 = $y1 + $pixelSize - 1;
                    imagefilledrectangle($im, $x1, $y1, $x2, $y2, $fg);
                }
            }
        }

        return $im;
    }

    /**
     * Encode text into an ISO/IEC 18004 compliant QR matrix
     */
    public function text_to_matrix($text) {
        $text = (string)$text;
        $version = $this->select_version(strlen($text));
        $size = 17 + (4 * $version);

        // 1. Encode data + Reed-Solomon ECC + interleaving into final bit stream
        $bits = $this->encode_codewords_to_bits($text, $version);

        // 2. Build base matrix with function patterns and reserve format/version areas
        $baseMatrix = array_fill(0, $size, array_fill(0, $size, 0));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        $this->place_finder_pattern($baseMatrix, $reserved, 0, 0);
        $this->place_finder_pattern($baseMatrix, $reserved, $size - 7, 0);
        $this->place_finder_pattern($baseMatrix, $reserved, 0, $size - 7);

        $this->place_alignment_patterns($baseMatrix, $reserved, $version);
        $this->place_timing_patterns($baseMatrix, $reserved, $size);
        $this->reserve_format_area($baseMatrix, $reserved, $size);

        if ($version >= 7) {
            $this->place_version_info($baseMatrix, $reserved, $version, $size);
        }

        // 3. Place data + EC bits in zigzag order (unmasked)
        $this->place_data_bits($baseMatrix, $reserved, $bits, $size);

        // 4. Evaluate all 8 mask patterns and select the optimal one
        $bestMask = 0;
        $bestPenalty = PHP_INT_MAX;
        $bestMatrix = null;

        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = $this->apply_mask($baseMatrix, $reserved, $mask, $size);
            $this->place_format_info($candidate, $mask, $size);
            $penalty = $this->calculate_penalty($candidate, $size);

            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $candidate;
            }
        }

        return $bestMatrix;
    }

    /**
     * Choose smallest QR version (1-10) that fits byte-mode payload at EC Level M
     */
    protected function select_version($byteLen) {
        foreach (self::$ecTableM as $version => $spec) {
            $countBits = ($version <= 9) ? 8 : 16;
            $headerBits = 4 + $countBits; // Mode (4) + Char count (8 or 16)
            $maxBytes = intdiv(($spec[0] * 8) - $headerBits, 8);
            if ($byteLen <= $maxBytes) {
                return $version;
            }
        }

        // Fallback to version 10 (payload will be truncated to capacity if ever exceeded)
        return 10;
    }

    /**
     * Build byte-mode data codewords, compute RS error correction, and interleave blocks
     */
    protected function encode_codewords_to_bits($text, $version) {
        list($totalDataCodewords, $ecPerBlock, $blockDataCounts) = self::$ecTableM[$version];
        $countBits = ($version <= 9) ? 8 : 16;
        $maxBytes = intdiv(($totalDataCodewords * 8) - (4 + $countBits), 8);
        if (strlen($text) > $maxBytes) {
            $text = substr($text, 0, $maxBytes);
        }

        // Mode indicator: 0100 (Byte mode)
        $bitStr = '0100';
        // Character count indicator
        $bitStr .= str_pad(decbin(strlen($text)), $countBits, '0', STR_PAD_LEFT);
        // Data bytes
        $len = strlen($text);
        for ($i = 0; $i < $len; $i++) {
            $bitStr .= str_pad(decbin(ord($text[$i])), 8, '0', STR_PAD_LEFT);
        }

        // Terminator (up to 4 zero bits)
        $totalDataBits = $totalDataCodewords * 8;
        $remaining = $totalDataBits - strlen($bitStr);
        if ($remaining > 0) {
            $bitStr .= str_repeat('0', min(4, $remaining));
        }

        // Pad to byte boundary
        $mod = strlen($bitStr) % 8;
        if ($mod !== 0) {
            $bitStr .= str_repeat('0', 8 - $mod);
        }

        // Convert to byte array
        $dataBytes = [];
        $bitLen = strlen($bitStr);
        for ($i = 0; $i < $bitLen; $i += 8) {
            $dataBytes[] = bindec(substr($bitStr, $i, 8));
        }

        // Pad codewords alternating 0xEC (236) and 0x11 (17)
        $padBytes = [0xEC, 0x11];
        $padIdx = 0;
        while (count($dataBytes) < $totalDataCodewords) {
            $dataBytes[] = $padBytes[$padIdx % 2];
            $padIdx++;
        }

        // Split into blocks and compute Reed-Solomon EC codewords per block
        $dataBlocks = [];
        $ecBlocks = [];
        $offset = 0;
        $genPoly = $this->rs_generator_poly($ecPerBlock);

        foreach ($blockDataCounts as $blockLen) {
            $block = array_slice($dataBytes, $offset, $blockLen);
            $offset += $blockLen;
            $dataBlocks[] = $block;
            $ecBlocks[] = $this->rs_compute_remainder($block, $genPoly);
        }

        // Interleave data codewords
        $interleaved = [];
        $maxBlockLen = max($blockDataCounts);
        for ($i = 0; $i < $maxBlockLen; $i++) {
            foreach ($dataBlocks as $block) {
                if (isset($block[$i])) {
                    $interleaved[] = $block[$i];
                }
            }
        }

        // Interleave EC codewords
        for ($i = 0; $i < $ecPerBlock; $i++) {
            foreach ($ecBlocks as $ecBlock) {
                if (isset($ecBlock[$i])) {
                    $interleaved[] = $ecBlock[$i];
                }
            }
        }

        // Convert final codeword stream to bit string
        $finalBits = '';
        foreach ($interleaved as $byte) {
            $finalBits .= str_pad(decbin($byte), 8, '0', STR_PAD_LEFT);
        }

        return $finalBits;
    }

    /**
     * Place 7x7 finder pattern plus 1-module white separator
     */
    protected function place_finder_pattern(&$matrix, &$reserved, $r, $c) {
        $size = count($matrix);
        for ($i = -1; $i <= 7; $i++) {
            for ($j = -1; $j <= 7; $j++) {
                $row = $r + $i;
                $col = $c + $j;
                if ($row >= 0 && $row < $size && $col >= 0 && $col < $size) {
                    $reserved[$row][$col] = true;
                    if ($i >= 0 && $i <= 6 && $j >= 0 && $j <= 6) {
                        if ($i === 0 || $i === 6 || $j === 0 || $j === 6 || ($i >= 2 && $i <= 4 && $j >= 2 && $j <= 4)) {
                            $matrix[$row][$col] = 1;
                        } else {
                            $matrix[$row][$col] = 0;
                        }
                    } else {
                        $matrix[$row][$col] = 0;
                    }
                }
            }
        }
    }

    /**
     * Place 5x5 alignment patterns at ISO 18004 coordinates
     */
    protected function place_alignment_patterns(&$matrix, &$reserved, $version) {
        $coords = self::$alignmentCoords[$version];
        if (empty($coords)) {
            return;
        }

        $n = count($coords);
        for ($a = 0; $a < $n; $a++) {
            for ($b = 0; $b < $n; $b++) {
                // Skip corners overlapping the 3 finder patterns
                if (($a === 0 && $b === 0) || ($a === 0 && $b === $n - 1) || ($a === $n - 1 && $b === 0)) {
                    continue;
                }

                $cr = $coords[$a];
                $cc = $coords[$b];
                for ($dr = -2; $dr <= 2; $dr++) {
                    for ($dc = -2; $dc <= 2; $dc++) {
                        $row = $cr + $dr;
                        $col = $cc + $dc;
                        $reserved[$row][$col] = true;
                        $matrix[$row][$col] = (abs($dr) === 2 || abs($dc) === 2 || ($dr === 0 && $dc === 0)) ? 1 : 0;
                    }
                }
            }
        }
    }

    /**
     * Place horizontal and vertical timing patterns
     */
    protected function place_timing_patterns(&$matrix, &$reserved, $size) {
        for ($i = 8; $i < $size - 8; $i++) {
            $val = ($i % 2 === 0) ? 1 : 0;
            if (!$reserved[6][$i]) {
                $matrix[6][$i] = $val;
                $reserved[6][$i] = true;
            }
            if (!$reserved[$i][6]) {
                $matrix[$i][6] = $val;
                $reserved[$i][6] = true;
            }
        }
    }

    /**
     * Reserve format information modules and set the fixed dark module
     */
    protected function reserve_format_area(&$matrix, &$reserved, $size) {
        // Around top-left finder
        for ($i = 0; $i <= 8; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }
        // Bottom-left and top-right format strips
        for ($i = 0; $i < 8; $i++) {
            $reserved[8][$size - 1 - $i] = true;
            $reserved[$size - 1 - $i][8] = true;
        }

        // Fixed dark module at (4 * version + 9, 8) === ($size - 8, 8)
        $matrix[$size - 8][8] = 1;
        $reserved[$size - 8][8] = true;
    }

    /**
     * Place 18-bit BCH(18, 6) version information for Versions >= 7
     */
    protected function place_version_info(&$matrix, &$reserved, $version, $size) {
        $bits = $this->encode_version_bits($version);
        for ($i = 0; $i < 18; $i++) {
            $bit = ($bits >> $i) & 1;
            $a = intdiv($i, 3);
            $b = $size - 11 + ($i % 3);

            // Top-right 6x3 block
            $matrix[$a][$b] = $bit;
            $reserved[$a][$b] = true;

            // Bottom-left 3x6 block
            $matrix[$b][$a] = $bit;
            $reserved[$b][$a] = true;
        }
    }

    /**
     * Compute 18-bit BCH version information
     */
    protected function encode_version_bits($version) {
        $rem = $version << 12;
        for ($i = 5; $i >= 0; $i--) {
            if ($rem & (1 << ($i + 12))) {
                $rem ^= (0x1F25 << $i);
            }
        }
        return ($version << 12) | $rem;
    }

    /**
     * Place data and EC bits in standard 2-column upward/downward zigzag
     */
    protected function place_data_bits(&$matrix, &$reserved, $bits, $size) {
        $bitIdx = 0;
        $bitLen = strlen($bits);
        $dir = -1;
        $row = $size - 1;
        $col = $size - 1;

        while ($col > 0) {
            if ($col === 6) {
                $col--; // Skip vertical timing column
            }

            for ($i = 0; $i < $size; $i++) {
                for ($c = 0; $c < 2; $c++) {
                    $currCol = $col - $c;
                    if (!$reserved[$row][$currCol]) {
                        $matrix[$row][$currCol] = ($bitIdx < $bitLen) ? (int)$bits[$bitIdx++] : 0;
                    }
                }
                $row += $dir;
            }

            $dir = -$dir;
            $row += $dir;
            $col -= 2;
        }
    }

    /**
     * Apply one of the 8 ISO 18004 mask patterns to non-reserved modules
     */
    protected function apply_mask($baseMatrix, $reserved, $mask, $size) {
        $matrix = $baseMatrix;
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if (!$reserved[$r][$c] && $this->mask_condition($mask, $r, $c)) {
                    $matrix[$r][$c] ^= 1;
                }
            }
        }
        return $matrix;
    }

    protected function mask_condition($mask, $r, $c) {
        switch ($mask) {
            case 0: return (($r + $c) % 2) === 0;
            case 1: return ($r % 2) === 0;
            case 2: return ($c % 3) === 0;
            case 3: return (($r + $c) % 3) === 0;
            case 4: return ((intdiv($r, 2) + intdiv($c, 3)) % 2) === 0;
            case 5: return ((($r * $c) % 2) + (($r * $c) % 3)) === 0;
            case 6: return (((($r * $c) % 2) + (($r * $c) % 3)) % 2) === 0;
            case 7: return (((($r + $c) % 2) + (($r * $c) % 3)) % 2) === 0;
            default: return false;
        }
    }

    /**
     * Write 15-bit BCH(15, 5) format information (EC Level M = 00) to both copies
     */
    protected function place_format_info(&$matrix, $mask, $size) {
        // EC Level M = 0b00, 3-bit mask pattern
        $data = (0b00 << 3) | ($mask & 0b111);
        $rem = $data << 10;
        for ($i = 4; $i >= 0; $i--) {
            if ($rem & (1 << ($i + 10))) {
                $rem ^= (0x537 << $i);
            }
        }
        $bits = (($data << 10) | $rem) ^ 0x5412;

        // Copy 1: around top-left finder
        $c1 = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5],
            [8, 7], [8, 8], [7, 8],
            [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
        ];
        // Copy 2: bottom-left (MSB..bit8) and top-right (bit7..LSB)
        $c2 = [
            [$size - 1, 8], [$size - 2, 8], [$size - 3, 8], [$size - 4, 8],
            [$size - 5, 8], [$size - 6, 8], [$size - 7, 8],
            [8, $size - 8], [8, $size - 7], [8, $size - 6], [8, $size - 5],
            [8, $size - 4], [8, $size - 3], [8, $size - 2], [8, $size - 1],
        ];

        for ($i = 0; $i < 15; $i++) {
            $bit = ($bits >> (14 - $i)) & 1;
            $matrix[$c1[$i][0]][$c1[$i][1]] = $bit;
            $matrix[$c2[$i][0]][$c2[$i][1]] = $bit;
        }

        // Ensure fixed dark module stays 1
        $matrix[$size - 8][8] = 1;
    }

    /**
     * Evaluate ISO 18004 mask penalty score (all 4 rules)
     */
    protected function calculate_penalty($matrix, $size) {
        $penalty = 0;

        // Rule 1: 5+ consecutive same-color modules in rows and columns
        for ($r = 0; $r < $size; $r++) {
            $rowRun = 1;
            $colRun = 1;
            for ($c = 1; $c < $size; $c++) {
                if ($matrix[$r][$c] === $matrix[$r][$c - 1]) {
                    $rowRun++;
                } else {
                    if ($rowRun >= 5) $penalty += 3 + ($rowRun - 5);
                    $rowRun = 1;
                }

                if ($matrix[$c][$r] === $matrix[$c - 1][$r]) {
                    $colRun++;
                } else {
                    if ($colRun >= 5) $penalty += 3 + ($colRun - 5);
                    $colRun = 1;
                }
            }
            if ($rowRun >= 5) $penalty += 3 + ($rowRun - 5);
            if ($colRun >= 5) $penalty += 3 + ($colRun - 5);
        }

        // Rule 2: 2x2 blocks of same color
        for ($r = 0; $r < $size - 1; $r++) {
            for ($c = 0; $c < $size - 1; $c++) {
                $v = $matrix[$r][$c];
                if ($v === $matrix[$r][$c + 1] && $v === $matrix[$r + 1][$c] && $v === $matrix[$r + 1][$c + 1]) {
                    $penalty += 3;
                }
            }
        }

        // Rule 3: Finder-like patterns (1:1:3:1:1 with 4 light modules on either side)
        $p1 = [1, 0, 1, 1, 1, 0, 1, 0, 0, 0, 0];
        $p2 = [0, 0, 0, 0, 1, 0, 1, 1, 1, 0, 1];
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c <= $size - 11; $c++) {
                $matchRow1 = $matchRow2 = $matchCol1 = $matchCol2 = true;
                for ($k = 0; $k < 11; $k++) {
                    if ($matrix[$r][$c + $k] !== $p1[$k]) $matchRow1 = false;
                    if ($matrix[$r][$c + $k] !== $p2[$k]) $matchRow2 = false;
                    if ($matrix[$c + $k][$r] !== $p1[$k]) $matchCol1 = false;
                    if ($matrix[$c + $k][$r] !== $p2[$k]) $matchCol2 = false;
                }
                if ($matchRow1 || $matchRow2) $penalty += 40;
                if ($matchCol1 || $matchCol2) $penalty += 40;
            }
        }

        // Rule 4: Dark/light balance ratio
        $dark = 0;
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($matrix[$r][$c] === 1) $dark++;
            }
        }
        $total = $size * $size;
        $k = intdiv(abs(($dark * 20) - ($total * 10)), $total);
        $penalty += $k * 10;

        return $penalty;
    }

    /**
     * Initialize GF(256) exp and log lookup tables (primitive polynomial 0x11D)
     */
    protected function init_gf_tables() {
        $this->gfExp = array_fill(0, 512, 0);
        $this->gfLog = array_fill(0, 256, 0);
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

    protected function gf_mul($a, $b) {
        if ($a === 0 || $b === 0) {
            return 0;
        }
        return $this->gfExp[$this->gfLog[$a] + $this->gfLog[$b]];
    }

    /**
     * Build Reed-Solomon generator polynomial of degree $ecCount
     */
    protected function rs_generator_poly($ecCount) {
        $poly = [1];
        for ($i = 0; $i < $ecCount; $i++) {
            $next = array_fill(0, count($poly) + 1, 0);
            $factor = $this->gfExp[$i];
            for ($j = 0; $j < count($poly); $j++) {
                $next[$j] ^= $poly[$j];
                $next[$j + 1] ^= $this->gf_mul($poly[$j], $factor);
            }
            $poly = $next;
        }
        return $poly;
    }

    /**
     * Compute Reed-Solomon error correction remainder bytes
     */
    protected function rs_compute_remainder($data, $genPoly) {
        $ecCount = count($genPoly) - 1;
        $rem = array_fill(0, $ecCount, 0);

        foreach ($data as $byte) {
            $factor = $byte ^ array_shift($rem);
            $rem[] = 0;
            if ($factor !== 0) {
                for ($i = 0; $i < $ecCount; $i++) {
                    $rem[$i] ^= $this->gf_mul($genPoly[$i + 1], $factor);
                }
            }
        }

        return $rem;
    }
}
