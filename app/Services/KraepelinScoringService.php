<?php

namespace App\Services;

use App\Models\MemberProfile;
use App\Models\PsikotestAttempt;

class KraepelinScoringService
{
    /**
     * Exact psychometric norm boundaries matching kraepelin-scoring.ts.
     */
    private const NORMA = [
        'panker' => [
            [7.56, 9.52, 12.91, 16.1],
            [7.4, 9.71, 14.73, 16.63],
            [8.257, 10.367, 12.483, 14.598],
            [6.708, 9.975, 12.723, 15.808],
            [8.115, 10.962, 13.361, 16.043],
            [8.945, 11.404, 14.296, 16.495],
            [9.592, 11.976, 14.361, 16.746],
            [10.499, 12.735, 14.972, 17.209],
        ],
        'janker' => [
            [0.47, 0.907, 1.781, 2.218],
            [0.565, 0.902, 1.576, 1.913],
            [0.294, 0.966, 1.638, 2.31],
            [0.794, 1.039, 1.347, 1.783],
            [0.695, 1.055, 1.417, 1.778],
        ],
        'hanker' => [
            [-3.316, -1.476, 1.406, 2.664],
            [-3.526, -1.176, 0.654, 1.656],
            [-2.094, -0.698, 3.491, 6.283],
            [-2.955, -1.064, 0.681, 2.689],
            [-3.439, -1.948, 0.223, 2.029],
            [-3.412, -1.473, 0.279, 2.129],
            [-1.951, -0.469, 1.014, 2.496],
        ],
        'tianker' => [
            [34, 15, 5, 2],
            [28, 11, 3, 1],
            [25, 15, 10, 5],
            [23, 13, 8, 3],
            [22, 13, 7, 3],
            [28, 16, 10, 4],
            [22, 15, 3, 1],
            [23, 14, 3, 1],
        ],
    ];

    private const NAIK = ['Kurang sekali', 'Kurang', 'Sedang', 'Baik', 'Baik sekali'];

    /**
     * Evaluate a submitted Kraepelin attempt into psychometric scores and column breakdown.
     *
     * @return array<string, mixed>|null
     */
    public static function evaluateAttempt(PsikotestAttempt $attempt): ?array
    {
        $meta = $attempt->meta_json ?? [];
        $lajur = $meta['lajur'] ?? [];
        if (! is_array($lajur) || count($lajur) < 2) {
            return null;
        }

        $kode = self::normalizeKode($meta['kode'] ?? null, $attempt->user?->profile);
        $recap = self::rekap($lajur);
        $scoring = self::nilai($recap['y'], $recap['salah'], $recap['terlewat'], $kode);

        return [
            'kode' => $kode,
            'recap' => $recap,
            'scoring' => $scoring,
            'diisi_total' => array_sum($recap['y']),
            'accuracy' => array_sum($recap['y']) > 0
                ? round(($recap['benar'] / array_sum($recap['y'])) * 100, 2)
                : 0.0,
            'tab_switch_count' => (int) ($meta['tab_switch_count'] ?? 0),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $lajur
     * @return array{y: array<int, int>, benar: int, salah: int, terlewat: int}
     */
    public static function rekap(array $lajur): array
    {
        $salah = 0;
        $terlewat = 0;
        $benar = 0;
        $y = [];

        foreach ($lajur as $col) {
            $angka = $col['angka'] ?? [];
            $jawaban = $col['jawaban'] ?? [];
            $diisi = 0;

            foreach ($jawaban as $idx => $ans) {
                if ($ans === null) {
                    $terlewat++;
                    continue;
                }
                if (! isset($angka[$idx], $angka[$idx + 1])) {
                    continue;
                }
                $diisi++;
                if ((int) $ans === (((int) $angka[$idx] + (int) $angka[$idx + 1]) % 10)) {
                    $benar++;
                } else {
                    $salah++;
                }
            }

            $y[] = $diisi;
        }

        return [
            'y' => $y,
            'benar' => $benar,
            'salah' => $salah,
            'terlewat' => $terlewat,
        ];
    }

    /**
     * @param  array<int, int|float>  $y
     * @param  array{panker: int, janker: int, hanker: int, tianker: int}  $kode
     * @return array<string, mixed>
     */
    public static function nilai(array $y, int $salah, int $terlewat, array $kode): array
    {
        $n = count($y);
        if ($n < 2) {
            throw new \InvalidArgumentException('Minimal 2 lajur diperlukan untuk perhitungan Kraepelin.');
        }

        $panker = array_sum($y) / $n;

        $devSum = 0.0;
        foreach ($y as $v) {
            $devSum += abs($v - $panker);
        }
        $janker = $devSum / $n;

        $xRata = ($n + 1) / 2;
        $num = 0.0;
        $den = 0.0;
        foreach ($y as $i => $v) {
            $dx = ($i + 1) - $xRata;
            $num += $dx * ($v - $panker);
            $den += $dx * $dx;
        }
        $b = $den > 0 ? ($num / $den) : 0.0;
        $a = $panker - ($b * $xRata);
        $hanker = round($n * $b * 100) / 100;
        $tianker = $salah + $terlewat;

        return [
            'panker' => [
                'nilai' => $panker,
                'kategori' => self::kategori('panker', $kode['panker'], $panker),
            ],
            'janker' => [
                'nilai' => $janker,
                'kategori' => self::kategori('janker', $kode['janker'], $janker),
            ],
            'hanker' => [
                'nilai' => $hanker,
                'kategori' => self::kategori('hanker', $kode['hanker'], $hanker),
            ],
            'tianker' => [
                'nilai' => $tianker,
                'kategori' => self::kategori('tianker', $kode['tianker'], $tianker),
            ],
            'regresi' => [
                'a' => $a,
                'b' => $b,
            ],
        ];
    }

    private static function kategori(string $aspek, int $kode, float|int $nilai): string
    {
        $batas = self::NORMA[$aspek][$kode - 1] ?? null;
        if (! $batas) {
            return '-';
        }

        $foundIndex = -1;
        foreach ($batas as $idx => $b) {
            $match = $aspek === 'tianker' ? ($nilai >= $b) : ($nilai <= $b);
            if ($match) {
                $foundIndex = $idx;
                break;
            }
        }

        $labels = $aspek === 'janker' ? array_reverse(self::NAIK) : self::NAIK;

        return $labels[$foundIndex === -1 ? 4 : $foundIndex];
    }

    /**
     * @param  array<string, mixed>|null  $kode
     * @return array{panker: int, janker: int, hanker: int, tianker: int}
     */
    private static function normalizeKode(?array $kode, ?MemberProfile $profile): array
    {
        if (is_array($kode) && isset($kode['panker'], $kode['janker'], $kode['hanker'], $kode['tianker'])) {
            return [
                'panker' => max(1, min(8, (int) $kode['panker'])),
                'janker' => max(1, min(5, (int) $kode['janker'])),
                'hanker' => max(1, min(7, (int) $kode['hanker'])),
                'tianker' => max(1, min(8, (int) $kode['tianker'])),
            ];
        }

        $edu = mb_strtoupper((string) ($profile?->pendidikan_terakhir ?? ''));
        if (($profile && filled($profile->universitas)) || preg_match('/\b(S1|S2|S3|D3|D4|DIPLOMA|SARJANA|UNIVERSITAS)\b/', $edu)) {
            return ['panker' => 7, 'janker' => 5, 'hanker' => 6, 'tianker' => 8];
        }

        $jurusan = mb_strtoupper(trim(implode(' ', array_filter([
            $edu,
            $profile?->jurusan,
            $profile?->jurusan_sma,
            $profile?->nama_sekolah,
        ]))));
        if (str_contains($jurusan, 'STM') || str_contains($jurusan, 'SMK') || str_contains($jurusan, 'TEKNIK')) {
            return ['panker' => 2, 'janker' => 2, 'hanker' => 2, 'tianker' => 2];
        }
        if (str_contains($jurusan, 'SMEA') || str_contains($jurusan, 'AKUNTAN')) {
            return ['panker' => 1, 'janker' => 1, 'hanker' => 1, 'tianker' => 1];
        }

        return ['panker' => 3, 'janker' => 3, 'hanker' => 3, 'tianker' => 3];
    }
}
