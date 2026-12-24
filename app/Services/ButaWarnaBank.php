<?php

namespace App\Services;

use App\Models\PsikotestAttempt;
use Illuminate\Support\Collection;

class ButaWarnaBank
{
    public const DURATION_MINUTES = 5;
    public const TOTAL_SERVED = 12;

    /**
     * 13 numbered Ishihara plates sourced from E-Book Tes Buta Warna (only plates requiring a number).
     *
     * @return array<int, array{
     *   number: int,
     *   image: string,
     *   expected_display: string,
     *   options: array<int, string>,
     *   group: string,
     *   hint: string
     * }>
     */
    public static function allPlates(): array
    {
        return [
            1 => [
                'number' => 1,
                'image' => 'images/ishihara/plate-01.png',
                'expected_display' => '12',
                'options' => ['12', '18', '8', 'Tidak ada angka'],
                'group' => 'kontrol',
                'hint' => 'Plat Kontrol — Terbaca jelas oleh penglihatan normal maupun defisiensi warna.',
            ],
            2 => [
                'number' => 2,
                'image' => 'images/ishihara/plate-02.png',
                'expected_display' => '96',
                'options' => ['9', '86', '96', 'Tidak ada angka'],
                'group' => 'merah_hijau',
                'hint' => 'Skrining Merah-Hijau (Protan / Deutan)',
            ],
            3 => [
                'number' => 3,
                'image' => 'images/ishihara/plate-03.png',
                'expected_display' => '45',
                'options' => ['32', '15', '45', 'Tidak ada angka'],
                'group' => 'merah_hijau',
                'hint' => 'Skrining Merah-Hijau (Protan / Deutan)',
            ],
            4 => [
                'number' => 4,
                'image' => 'images/ishihara/plate-04.png',
                'expected_display' => '8',
                'options' => ['8', '3', '0', 'Tidak ada angka'],
                'group' => 'merah_hijau',
                'hint' => 'Skrining Merah-Hijau (Protan / Deutan)',
            ],
            5 => [
                'number' => 5,
                'image' => 'images/ishihara/plate-05.png',
                'expected_display' => '27',
                'options' => ['27', '92', '17', 'Tidak ada angka'],
                'group' => 'merah_hijau',
                'hint' => 'Skrining Merah-Hijau (Protan / Deutan)',
            ],
            6 => [
                'number' => 6,
                'image' => 'images/ishihara/plate-06.png',
                'expected_display' => '74',
                'options' => ['74', '54', '18', 'Tidak ada angka'],
                'group' => 'merah_hijau',
                'hint' => 'Skrining Merah-Hijau (Protan / Deutan)',
            ],
            7 => [
                'number' => 7,
                'image' => 'images/ishihara/plate-07.png',
                'expected_display' => '42',
                'options' => ['24', '42', '9', 'Tidak ada angka'],
                'group' => 'merah_hijau',
                'hint' => 'Skrining Merah-Hijau (Protan / Deutan)',
            ],
            8 => [
                'number' => 8,
                'image' => 'images/ishihara/plate-08.png',
                'expected_display' => '26',
                'options' => ['63', '26', '48', 'Tidak ada angka'],
                'group' => 'merah_hijau',
                'hint' => 'Diferensiasi Protan / Deutan',
            ],
            9 => [
                'number' => 9,
                'image' => 'images/ishihara/plate-09.png',
                'expected_display' => '16',
                'options' => ['10', '18', '16', 'Tidak ada angka'],
                'group' => 'merah_hijau',
                'hint' => 'Skrining Merah-Hijau (Protan / Deutan)',
            ],
            10 => [
                'number' => 10,
                'image' => 'images/ishihara/plate-10.png',
                'expected_display' => '45',
                'options' => ['45', '34', '15', 'Tidak ada angka'],
                'group' => 'merah_hijau',
                'hint' => 'Skrining Merah-Hijau (Protan / Deutan)',
            ],
            11 => [
                'number' => 11,
                'image' => 'images/ishihara/plate-11.png',
                'expected_display' => '62',
                'options' => ['62', '18', '26', 'Tidak ada angka'],
                'group' => 'merah_hijau',
                'hint' => 'Skrining Merah-Hijau (Protan / Deutan)',
            ],
            12 => [
                'number' => 12,
                'image' => 'images/ishihara/plate-12.png',
                'expected_display' => '42',
                'options' => ['42', '21', '82', 'Tidak ada angka'],
                'group' => 'biru_kuning',
                'hint' => 'Skrining Biru-Kuning (Tritan)',
            ],
            13 => [
                'number' => 13,
                'image' => 'images/ishihara/plate-13.png',
                'expected_display' => '5',
                'options' => ['8', '6', '5', 'Tidak ada angka'],
                'group' => 'merah_hijau',
                'hint' => 'Skrining Merah-Hijau (Protan / Deutan)',
            ],
        ];
    }

    public static function find(int $plateNumber): ?array
    {
        return self::allPlates()[$plateNumber] ?? null;
    }

    /**
     * Draw 12 numbered plates: Control plate #1 first, plus 11 random diagnostic plates from #2..#13.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function drawTwelvePlates(): array
    {
        $all = self::allPlates();
        $control = $all[1];
        $pool = array_values(array_slice($all, 1, null, true));
        shuffle($pool);

        return array_merge([$control], array_slice($pool, 0, self::TOTAL_SERVED - 1));
    }

    public static function evaluateAnswer(int $plateNumber, ?string $rawAnswer): ?bool
    {
        if ($rawAnswer === null) {
            return null;
        }

        $trimmed = trim($rawAnswer);
        if ($trimmed === '') {
            return null;
        }

        $plate = self::find($plateNumber);
        if (! $plate) {
            return false;
        }

        $normalized = preg_replace('/\s+/', '', mb_strtoupper($trimmed)) ?? '';

        return $normalized === $plate['expected_display'];
    }

    public static function groupLabel(string $group): string
    {
        return match ($group) {
            'kontrol' => 'Plat Kontrol',
            'biru_kuning' => 'Biru-Kuning (Tritan)',
            default => 'Merah-Hijau (Protan/Deutan)',
        };
    }

    /**
     * Classify overall color vision screening outcome based on scored attempt and plate breakdown.
     *
     * @param  Collection<int, \App\Models\PsikotestAnswer>|null  $answers
     * @return array{
     *   key: string,
     *   label: string,
     *   badge: string,
     *   summary: string,
     *   control_passed: bool,
     *   breakdown: array<string, array{label: string, correct: int, total: int}>
     * }
     */
    public static function classify(PsikotestAttempt $attempt, ?Collection $answers = null): array
    {
        $rows = $answers ?? ($attempt->relationLoaded('answers') ? $attempt->answers : $attempt->answers()->get());

        $breakdown = [
            'kontrol' => ['label' => 'Plat Kontrol', 'correct' => 0, 'total' => 0],
            'merah_hijau' => ['label' => 'Merah-Hijau (Protan/Deutan)', 'correct' => 0, 'total' => 0],
            'biru_kuning' => ['label' => 'Biru-Kuning (Tritan)', 'correct' => 0, 'total' => 0],
        ];

        $controlPassed = true;
        foreach ($rows as $row) {
            $group = array_key_exists($row->question_group, $breakdown) ? $row->question_group : 'merah_hijau';
            $breakdown[$group]['total']++;
            if ($row->is_correct === true) {
                $breakdown[$group]['correct']++;
            } elseif ($group === 'kontrol') {
                $controlPassed = false;
            }
        }

        if ($breakdown['kontrol']['total'] === 0) {
            $controlPassed = $attempt->correct_count > 0;
        }

        $pct = (float) $attempt->score_percentage;

        if ($pct >= 83.33 && $controlPassed) {
            return [
                'key' => 'normal',
                'label' => 'Normal (Tidak Buta Warna)',
                'badge' => 'success',
                'summary' => 'Penglihatan warna berada dalam kategori normal. Peserta mampu mengenali angka pada plat Ishihara dengan akurat.',
                'control_passed' => true,
                'breakdown' => $breakdown,
            ];
        }

        if ($pct >= 41.67) {
            return [
                'key' => 'parsial',
                'label' => 'Indikasi Buta Warna Parsial',
                'badge' => 'warning',
                'summary' => 'Terindikasi adanya kesulitan membedakan sebagian spektrum warna (parsial). Disarankan pengecekan lanjutan bersama Trainer/klinis.',
                'control_passed' => $controlPassed,
                'breakdown' => $breakdown,
            ];
        }

        return [
            'key' => 'berat',
            'label' => 'Indikasi Defisiensi Warna Berat',
            'badge' => 'danger',
            'summary' => 'Mayoritas plat Ishihara tidak terbaca dengan akurat. Diperlukan pemeriksaan medis lebih lanjut sesuai standar perusahaan mitra.',
            'control_passed' => $controlPassed,
            'breakdown' => $breakdown,
        ];
    }
}
