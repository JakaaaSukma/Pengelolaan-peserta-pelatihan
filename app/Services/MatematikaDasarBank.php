<?php

namespace App\Services;

class MatematikaDasarBank
{
    public const DURATION_MINUTES = 10;
    public const TOTAL_SERVED = 20;

    /**
     * All 40 questions from TES MATEMATIKA AWAL (split evenly: 1-20 & 21-40).
     */
    public static function all(): array
    {
        return [
            1 => ['number' => 1, 'group' => '1-20', 'prompt' => '25 x 3 =', 'unit' => null, 'expected' => 75.0, 'expected_display' => '75', 'tolerance' => 0.005],
            2 => ['number' => 2, 'group' => '1-20', 'prompt' => '124 : 12 =', 'unit' => null, 'expected' => 124 / 12, 'expected_display' => '10,33 (31/3)', 'tolerance' => 0.04],
            3 => ['number' => 3, 'group' => '1-20', 'prompt' => '240 : 40 =', 'unit' => null, 'expected' => 6.0, 'expected_display' => '6', 'tolerance' => 0.005],
            4 => ['number' => 4, 'group' => '1-20', 'prompt' => '11 x 12 =', 'unit' => null, 'expected' => 132.0, 'expected_display' => '132', 'tolerance' => 0.005],
            5 => ['number' => 5, 'group' => '1-20', 'prompt' => '40 x 2 =', 'unit' => null, 'expected' => 80.0, 'expected_display' => '80', 'tolerance' => 0.005],
            6 => ['number' => 6, 'group' => '1-20', 'prompt' => '45 x 2 =', 'unit' => null, 'expected' => 90.0, 'expected_display' => '90', 'tolerance' => 0.005],
            7 => ['number' => 7, 'group' => '1-20', 'prompt' => '300 : 6 =', 'unit' => null, 'expected' => 50.0, 'expected_display' => '50', 'tolerance' => 0.005],
            8 => ['number' => 8, 'group' => '1-20', 'prompt' => '4,12 - 2,10 =', 'unit' => null, 'expected' => 2.02, 'expected_display' => '2,02', 'tolerance' => 0.005],
            9 => ['number' => 9, 'group' => '1-20', 'prompt' => '35 - 50 =', 'unit' => null, 'expected' => -15.0, 'expected_display' => '-15', 'tolerance' => 0.005],
            10 => ['number' => 10, 'group' => '1-20', 'prompt' => '1 Menit = ... detik', 'unit' => 'detik', 'expected' => 60.0, 'expected_display' => '60 detik', 'tolerance' => 0.005],
            11 => ['number' => 11, 'group' => '1-20', 'prompt' => '1 Jam = ... menit', 'unit' => 'menit', 'expected' => 60.0, 'expected_display' => '60 menit', 'tolerance' => 0.005],
            12 => ['number' => 12, 'group' => '1-20', 'prompt' => '35 : 5 =', 'unit' => null, 'expected' => 7.0, 'expected_display' => '7', 'tolerance' => 0.005],
            13 => ['number' => 13, 'group' => '1-20', 'prompt' => '0 x 56 =', 'unit' => null, 'expected' => 0.0, 'expected_display' => '0', 'tolerance' => 0.005],
            14 => ['number' => 14, 'group' => '1-20', 'prompt' => '1,25 + 2,05 =', 'unit' => null, 'expected' => 3.30, 'expected_display' => '3,30', 'tolerance' => 0.005],
            15 => ['number' => 15, 'group' => '1-20', 'prompt' => '0,75 + 1,10 =', 'unit' => null, 'expected' => 1.85, 'expected_display' => '1,85', 'tolerance' => 0.005],
            16 => ['number' => 16, 'group' => '1-20', 'prompt' => '0,56 + 0,69 =', 'unit' => null, 'expected' => 1.25, 'expected_display' => '1,25', 'tolerance' => 0.005],
            17 => ['number' => 17, 'group' => '1-20', 'prompt' => '119 - 33 =', 'unit' => null, 'expected' => 86.0, 'expected_display' => '86', 'tolerance' => 0.005],
            18 => ['number' => 18, 'group' => '1-20', 'prompt' => '49 + 62 =', 'unit' => null, 'expected' => 111.0, 'expected_display' => '111', 'tolerance' => 0.005],
            19 => ['number' => 19, 'group' => '1-20', 'prompt' => '175 : 25 =', 'unit' => null, 'expected' => 7.0, 'expected_display' => '7', 'tolerance' => 0.005],
            20 => ['number' => 20, 'group' => '1-20', 'prompt' => 'Setiap menit menghasilkan 2 pcs produk. Berapa jumlah produk yang dihasilkan selama 1 Shift (7 jam)?', 'unit' => 'pcs', 'expected' => 840.0, 'expected_display' => '840 pcs', 'tolerance' => 0.005],

            21 => ['number' => 21, 'group' => '21-40', 'prompt' => '236 x 3 =', 'unit' => null, 'expected' => 708.0, 'expected_display' => '708', 'tolerance' => 0.005],
            22 => ['number' => 22, 'group' => '21-40', 'prompt' => '124 x 12 =', 'unit' => null, 'expected' => 1488.0, 'expected_display' => '1488', 'tolerance' => 0.005, 'thousands' => true],
            23 => ['number' => 23, 'group' => '21-40', 'prompt' => '490 : 7 =', 'unit' => null, 'expected' => 70.0, 'expected_display' => '70', 'tolerance' => 0.005],
            24 => ['number' => 24, 'group' => '21-40', 'prompt' => '17 x 12 =', 'unit' => null, 'expected' => 204.0, 'expected_display' => '204', 'tolerance' => 0.005],
            25 => ['number' => 25, 'group' => '21-40', 'prompt' => '60 x 4 =', 'unit' => null, 'expected' => 240.0, 'expected_display' => '240', 'tolerance' => 0.005],
            26 => ['number' => 26, 'group' => '21-40', 'prompt' => '75 x 2 =', 'unit' => null, 'expected' => 150.0, 'expected_display' => '150', 'tolerance' => 0.005],
            27 => ['number' => 27, 'group' => '21-40', 'prompt' => '600 : 12 =', 'unit' => null, 'expected' => 50.0, 'expected_display' => '50', 'tolerance' => 0.005],
            28 => ['number' => 28, 'group' => '21-40', 'prompt' => '75 x 2 =', 'unit' => null, 'expected' => 150.0, 'expected_display' => '150', 'tolerance' => 0.005],
            29 => ['number' => 29, 'group' => '21-40', 'prompt' => '48 - 134 =', 'unit' => null, 'expected' => -86.0, 'expected_display' => '-86', 'tolerance' => 0.005],
            30 => ['number' => 30, 'group' => '21-40', 'prompt' => '1 Jam = ... detik', 'unit' => 'detik', 'expected' => 3600.0, 'expected_display' => '3600 detik', 'tolerance' => 0.005, 'thousands' => true],
            31 => ['number' => 31, 'group' => '21-40', 'prompt' => '1 Hari = ... jam', 'unit' => 'jam', 'expected' => 24.0, 'expected_display' => '24 jam', 'tolerance' => 0.005],
            32 => ['number' => 32, 'group' => '21-40', 'prompt' => '75 : 5 =', 'unit' => null, 'expected' => 15.0, 'expected_display' => '15', 'tolerance' => 0.005],
            33 => ['number' => 33, 'group' => '21-40', 'prompt' => '0 x 39 =', 'unit' => null, 'expected' => 0.0, 'expected_display' => '0', 'tolerance' => 0.005],
            34 => ['number' => 34, 'group' => '21-40', 'prompt' => '6,46 + 7,79 =', 'unit' => null, 'expected' => 14.25, 'expected_display' => '14,25', 'tolerance' => 0.005],
            35 => ['number' => 35, 'group' => '21-40', 'prompt' => '0,25 - 7,58 =', 'unit' => null, 'expected' => -7.33, 'expected_display' => '-7,33', 'tolerance' => 0.005],
            36 => ['number' => 36, 'group' => '21-40', 'prompt' => '0,34 + 0,79 =', 'unit' => null, 'expected' => 1.13, 'expected_display' => '1,13', 'tolerance' => 0.005],
            37 => ['number' => 37, 'group' => '21-40', 'prompt' => '765 - 47 =', 'unit' => null, 'expected' => 718.0, 'expected_display' => '718', 'tolerance' => 0.005],
            38 => ['number' => 38, 'group' => '21-40', 'prompt' => '9,23 + 7,49 =', 'unit' => null, 'expected' => 16.72, 'expected_display' => '16,72', 'tolerance' => 0.005],
            39 => ['number' => 39, 'group' => '21-40', 'prompt' => '48 : 16 =', 'unit' => null, 'expected' => 3.0, 'expected_display' => '3', 'tolerance' => 0.005],
            40 => ['number' => 40, 'group' => '21-40', 'prompt' => '3 pcs produk dihasilkan dalam waktu 1 menit. Berapa jumlah produk yang dihasilkan dalam waktu 3 jam?', 'unit' => 'pcs', 'expected' => 540.0, 'expected_display' => '540 pcs', 'tolerance' => 0.005],
        ];
    }

    public static function find(int $questionNumber): ?array
    {
        return self::all()[$questionNumber] ?? null;
    }

    /**
     * Draw 20 unique randomized questions: 10 random (50%) from 1-20 and 10 random (50%) from 21-40.
     */
    public static function drawTwentyQuestions(): array
    {
        $all = collect(self::all());
        $partOne = $all->where('group', '1-20')->shuffle()->take(10);
        $partTwo = $all->where('group', '21-40')->shuffle()->take(10);

        return $partOne->merge($partTwo)->shuffle()->values()->all();
    }

    /**
     * Evaluate a member's raw answer string against the question's key.
     * Returns null when empty, true when correct, false when wrong.
     */
    public static function evaluateAnswer(int $questionNumber, ?string $rawAnswer): ?bool
    {
        if ($rawAnswer === null || trim($rawAnswer) === '') {
            return null;
        }

        $question = self::find($questionNumber);
        if (! $question) {
            return false;
        }

        $parsed = self::parseNumeric($rawAnswer, (bool) ($question['thousands'] ?? false));
        if ($parsed === null) {
            return false;
        }

        return abs($parsed - (float) $question['expected']) <= (float) $question['tolerance'];
    }

    private static function parseNumeric(string $raw, bool $allowThousands): ?float
    {
        $clean = trim($raw);
        // Strip common trailing Indonesian units (e.g. "60 detik", "840 pcs")
        $clean = preg_replace('/\s*(detik|menit|jam|pcs|buah|produk)\s*$/iu', '', $clean);
        $clean = trim((string) $clean);
        // Normalize unicode minus signs
        $clean = str_replace(['−', '–', '—'], '-', $clean);
        // Collapse spaces around minus sign like "- 15"
        $clean = preg_replace('/^\s*-\s+/', '-', $clean);

        if ($clean === '') {
            return null;
        }

        // Mixed fraction e.g. "10 1/3"
        if (preg_match('/^(-?\d+)\s+(\d+)\/(\d+)$/', $clean, $m)) {
            $den = (int) $m[3];
            if ($den === 0) {
                return null;
            }
            $whole = (int) $m[1];
            $frac = ((int) $m[2]) / $den;

            return $whole < 0 ? $whole - $frac : $whole + $frac;
        }

        // Simple fraction e.g. "31/3"
        if (preg_match('/^(-?\d+)\/(\d+)$/', $clean, $m)) {
            $den = (int) $m[2];
            if ($den === 0) {
                return null;
            }

            return ((int) $m[1]) / $den;
        }

        // Thousands separator e.g. "1.488" or "3.600" on >=1000 integer questions
        if ($allowThousands && preg_match('/^-?\d{1,3}([.,]\d{3})+$/', $clean)) {
            $clean = str_replace(['.', ','], '', $clean);
        } else {
            // Convert Indonesian decimal comma to dot
            $clean = str_replace(',', '.', $clean);
        }

        if (! preg_match('/^-?\d+(\.\d+)?$/', $clean)) {
            return null;
        }

        return (float) $clean;
    }
}
