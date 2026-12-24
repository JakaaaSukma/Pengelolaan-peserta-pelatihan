<?php

namespace App\Services;

use App\Models\MemberProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class MemberDirectoryFilter
{
    /**
     * Progress options mapped to MemberProfile stage percentage values.
     *
     * @return array<string, array{label: string, stages: array<int, string>, include_no_profile: bool}>
     */
    public static function progressOptions(): array
    {
        return [
            '16' => ['label' => '16% (Pendaftaran)', 'stages' => ['pendaftaran'], 'include_no_profile' => true],
            '33' => ['label' => '33% (Melengkapi Data)', 'stages' => ['melengkapi_data'], 'include_no_profile' => false],
            '50' => ['label' => '50% (Pelatihan)', 'stages' => ['pelatihan'], 'include_no_profile' => false],
            '66' => ['label' => '66% (Evaluasi)', 'stages' => ['evaluasi'], 'include_no_profile' => false],
            '83' => ['label' => '83% (Interview)', 'stages' => ['interview'], 'include_no_profile' => false],
            '100' => ['label' => '100% (Penempatan Kerja)', 'stages' => ['penempatan_kerja'], 'include_no_profile' => false],
            'lt50' => ['label' => 'Di bawah 50% (16% - 33%)', 'stages' => ['pendaftaran', 'melengkapi_data'], 'include_no_profile' => true],
            'gte50' => ['label' => '50% ke atas (50% - 100%)', 'stages' => ['pelatihan', 'evaluasi', 'interview', 'penempatan_kerja'], 'include_no_profile' => false],
            'lt100' => ['label' => 'Belum Selesai (< 100%)', 'stages' => ['pendaftaran', 'melengkapi_data', 'pelatihan', 'evaluasi', 'interview'], 'include_no_profile' => true],
        ];
    }

    /**
     * Placement status filter options matching badge display in table.
     *
     * @return array<string, string>
     */
    public static function placementOptions(): array
    {
        return [
            'proses' => 'Masih Proses',
            'ditempatkan' => 'Resmi Ditempatkan',
            'selesai' => 'Kontrak Selesai',
            'ditolak' => 'Ditolak Member',
            'batal' => 'Batal',
        ];
    }

    /**
     * Build dynamic education & major options from member profiles plus common education levels.
     *
     * @return array<int, string>
     */
    public static function educationOptions(): array
    {
        $levels = ['S1', 'D3', 'SMA', 'SMK', 'Universitas'];

        $majors = MemberProfile::query()
            ->whereNotNull('jurusan')
            ->where('jurusan', '!=', '')
            ->distinct()
            ->orderBy('jurusan')
            ->pluck('jurusan')
            ->all();

        $educations = MemberProfile::query()
            ->whereNotNull('pendidikan_terakhir')
            ->where('pendidikan_terakhir', '!=', '')
            ->distinct()
            ->orderBy('pendidikan_terakhir')
            ->pluck('pendidikan_terakhir')
            ->all();

        return collect(array_merge($levels, $majors, $educations))
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->unique(fn ($v) => mb_strtolower($v))
            ->values()
            ->all();
    }

    /**
     * Gather distinct non-empty referral codes entered by participants.
     *
     * @return array<int, string>
     */
    public static function codeReffOptions(): array
    {
        return MemberProfile::query()
            ->whereNotNull('code_reff')
            ->where('code_reff', '!=', '')
            ->distinct()
            ->orderBy('code_reff')
            ->pluck('code_reff')
            ->map(fn ($v) => mb_strtoupper(trim((string) $v)))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Normalize either single scalar or array request input into a clean unique string list.
     *
     * @return array<int, string>
     */
    private static function normalizeMultiInput(mixed $raw): array
    {
        $items = is_array($raw) ? $raw : (filled($raw) ? [$raw] : []);

        return collect($items)
            ->map(fn ($v) => trim((string) $v))
            ->filter(fn ($v) => $v !== '')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Extract normalized filter array (multi-value arrays per category) from an HTTP request.
     *
     * @return array{
     *   q: string|null,
     *   code_reff: array<int, string>,
     *   pendidikan: array<int, string>,
     *   tahap: array<int, string>,
     *   progres: array<int, string>,
     *   penempatan: array<int, string>
     * }
     */
    public static function extractFromRequest(Request $request): array
    {
        return [
            'q' => trim((string) $request->input('q', '')) ?: null,
            'code_reff' => self::normalizeMultiInput($request->input('code_reff')),
            'pendidikan' => self::normalizeMultiInput($request->input('pendidikan')),
            'tahap' => self::normalizeMultiInput($request->input('tahap')),
            'progres' => self::normalizeMultiInput($request->input('progres')),
            'penempatan' => self::normalizeMultiInput($request->input('penempatan')),
        ];
    }

    /**
     * Apply directory search and multi-value multi-criteria filters to a User (role = member) query.
     *
     * @param  array<string, mixed>  $filters
     */
    public static function apply(Builder $query, array $filters): Builder
    {
        if (filled($filters['q'] ?? null)) {
            $search = (string) $filters['q'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('profile', function ($p) use ($search) {
                        $p->where('code_reff', 'like', "%{$search}%")
                            ->orWhere('jurusan', 'like', "%{$search}%")
                            ->orWhere('jurusan_sma', 'like', "%{$search}%")
                            ->orWhere('skill', 'like', "%{$search}%")
                            ->orWhere('pendidikan_terakhir', 'like', "%{$search}%")
                            ->orWhere('nama_sekolah', 'like', "%{$search}%")
                            ->orWhere('tahun_lulus', 'like', "%{$search}%")
                            ->orWhere('universitas', 'like', "%{$search}%");
                    })
                    ->orWhereHas('latestPlacement', function ($pl) use ($search) {
                        $pl->where('perusahaan', 'like', "%{$search}%")
                            ->orWhere('posisi', 'like', "%{$search}%");
                    });
            });
        }

        $codeReffs = self::normalizeMultiInput($filters['code_reff'] ?? []);
        if (! empty($codeReffs)) {
            $includeEmpty = in_array('__empty__', $codeReffs, true);
            $specificCodes = array_values(array_filter($codeReffs, fn ($v) => $v !== '__empty__'));

            $query->where(function ($outer) use ($includeEmpty, $specificCodes) {
                if ($includeEmpty) {
                    $outer->whereDoesntHave('profile')
                        ->orWhereHas('profile', function ($p) {
                            $p->whereNull('code_reff')->orWhere('code_reff', '');
                        });
                }

                if (! empty($specificCodes)) {
                    $method = $includeEmpty ? 'orWhereHas' : 'whereHas';
                    $outer->{$method}('profile', function ($p) use ($specificCodes) {
                        $p->where(function ($sub) use ($specificCodes) {
                            foreach ($specificCodes as $code) {
                                $sub->orWhere('code_reff', 'like', "%{$code}%");
                            }
                        });
                    });
                }
            });
        }

        $pendidikans = self::normalizeMultiInput($filters['pendidikan'] ?? []);
        if (! empty($pendidikans)) {
            $query->whereHas('profile', function ($p) use ($pendidikans) {
                $p->where(function ($sub) use ($pendidikans) {
                    foreach ($pendidikans as $edu) {
                        $sub->orWhere('pendidikan_terakhir', 'like', "%{$edu}%")
                            ->orWhere('nama_sekolah', 'like', "%{$edu}%")
                            ->orWhere('jurusan', 'like', "%{$edu}%")
                            ->orWhere('tahun_lulus', 'like', "%{$edu}%")
                            ->orWhere('jurusan_sma', 'like', "%{$edu}%")
                            ->orWhere('sekolah_sma', 'like', "%{$edu}%")
                            ->orWhere('universitas', 'like', "%{$edu}%");
                    }
                });
            });
        }

        $validStageKeys = array_keys(MemberProfile::stageList());
        $tahaps = array_values(array_intersect(
            self::normalizeMultiInput($filters['tahap'] ?? []),
            $validStageKeys
        ));
        if (! empty($tahaps)) {
            $query->whereHas('profile', fn ($p) => $p->whereIn('tahap_saat_ini', $tahaps));
        }

        $progressOptions = self::progressOptions();
        $progresKeys = array_values(array_intersect(
            self::normalizeMultiInput($filters['progres'] ?? []),
            array_keys($progressOptions)
        ));
        if (! empty($progresKeys)) {
            $stagesUnion = [];
            $includeNoProfile = false;

            foreach ($progresKeys as $pk) {
                $cfg = $progressOptions[$pk];
                $stagesUnion = array_merge($stagesUnion, $cfg['stages']);
                if ($cfg['include_no_profile']) {
                    $includeNoProfile = true;
                }
            }
            $stagesUnion = array_values(array_unique($stagesUnion));

            $query->where(function ($q) use ($stagesUnion, $includeNoProfile) {
                $q->whereHas('profile', fn ($p) => $p->whereIn('tahap_saat_ini', $stagesUnion));
                if ($includeNoProfile) {
                    $q->orWhereDoesntHave('profile');
                }
            });
        }

        $validPlacementKeys = array_keys(self::placementOptions());
        $penempatans = array_values(array_intersect(
            self::normalizeMultiInput($filters['penempatan'] ?? []),
            $validPlacementKeys
        ));
        if (! empty($penempatans)) {
            $includeNoPlacement = in_array('proses', $penempatans, true);
            $query->where(function ($q) use ($penempatans, $includeNoPlacement) {
                $q->whereHas('latestPlacement', fn ($p) => $p->whereIn('status', $penempatans));
                if ($includeNoPlacement) {
                    $q->orWhereDoesntHave('latestPlacement');
                }
            });
        }

        return $query;
    }
}
