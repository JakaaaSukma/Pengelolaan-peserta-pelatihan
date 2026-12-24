<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\MemberProfile;
use App\Models\PsikotestAttempt;
use App\Models\User;
use App\Services\ButaWarnaBank;
use App\Services\KraepelinScoringService;
use App\Services\MemberDirectoryFilter;
use App\Services\SimplePdfExporter;
use App\Services\SimpleXlsxExporter;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;

class ExportController extends Controller
{
    public function exportMembers(Request $request): Response|RedirectResponse
    {
        $validated = $request->validate([
            'scope' => ['nullable', 'in:all,selected,filtered'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer'],
            'q' => ['nullable', 'string', 'max:200'],
            'code_reff' => ['nullable'],
            'pendidikan' => ['nullable'],
            'tahap' => ['nullable'],
            'progres' => ['nullable'],
            'penempatan' => ['nullable'],
            'format' => ['nullable', 'in:xlsx,csv,pdf'],
        ]);

        $scope = $validated['scope'] ?? 'all';
        $format = $validated['format'] ?? 'xlsx';

        $query = User::where('role', 'member')
            ->with(['profile', 'latestPlacement'])
            ->orderBy('name');

        if ($scope === 'selected') {
            $ids = array_values(array_unique(array_map('intval', $validated['member_ids'] ?? [])));
            if (empty($ids)) {
                return back()->withErrors([
                    'export_members' => 'Pilih minimal 1 member terlebih dahulu untuk opsi Member Terpilih.',
                ]);
            }
            $query->whereIn('id', $ids);
        } elseif ($scope === 'filtered') {
            MemberDirectoryFilter::apply($query, MemberDirectoryFilter::extractFromRequest($request));
        }

        $members = $query->get();

        // Headers explicitly exclude any profile photo / avatar / credential fields
        $headers = [
            'No',
            'ID Member',
            'Nama Lengkap',
            'Email Akun',
            'Email Aktif',
            'Code Reff',
            'Umur (Tahun)',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'NIK',
            'No. KK',
            'Kewarganegaraan',
            'Golongan Darah',
            'Tinggi Badan (cm)',
            'Berat Badan (kg)',
            'Agama',
            'Status Pernikahan',
            'Status PTKP',
            'No. HP',
            'Alamat KTP',
            'Kota/Kab KTP',
            'Provinsi KTP',
            'Alamat Domisili',
            'Pendidikan Terakhir',
            'Nama Sekolah / Kampus',
            'Jurusan',
            'Tahun Lulus',
            'Pengalaman Kerja',
            'Keahlian / Skill',
            'Sertifikat',
            'Bidang Minat',
            'Lokasi Minat',
            'Tujuan Perusahaan',
            'Ekspektasi Gaji',
            'Nama Ayah',
            'Pekerjaan Ayah',
            'Nama Ibu',
            'Pekerjaan Ibu',
            'Nama Kontak Darurat',
            'No. Telepon Keluarga',
            'Hubungan Keluarga',
            'No. NPWP',
            'Alamat NPWP',
            'Tanggal Vaksin 1',
            'Jenis Vaksin 1',
            'Tempat Vaksin 1',
            'Tahap Karir Saat Ini',
            'Progres (%)',
            'Status Kelengkapan Profil',
            'Status Berkas Pelamaran PDF',
            'Perusahaan Penempatan',
            'Posisi Penempatan',
            'Status Penempatan',
        ];

        $dataRows = [];
        $stageCounts = array_fill_keys(array_keys(MemberProfile::stageList()), 0);
        $completeProfileCount = 0;
        $uploadedPdfCount = 0;

        foreach ($members as $idx => $member) {
            $profile = $member->profile;
            $placement = $member->latestPlacement;
            $tahapKey = $profile?->tahap_saat_ini ?? 'pendaftaran';

            if (array_key_exists($tahapKey, $stageCounts)) {
                $stageCounts[$tahapKey]++;
            }
            if ($profile?->is_profile_complete) {
                $completeProfileCount++;
            }
            if (filled($profile?->berkas_lamaran_path)) {
                $uploadedPdfCount++;
            }

            $umur = $this->calculateAge($profile?->tanggal_lahir);

            $dataRows[] = [
                $idx + 1,
                $member->id,
                $member->name,
                $member->email,
                $profile?->email_aktif ?? '-',
                $profile?->code_reff ?? '-',
                $umur,
                $profile?->tempat_lahir ?? '-',
                $profile?->tanggal_lahir?->format('Y-m-d') ?? '-',
                $profile?->jenis_kelamin ?? '-',
                $profile?->nik ?? '-',
                $profile?->no_kk ?? '-',
                $profile?->kewarganegaraan ?? '-',
                $profile?->golongan_darah ?? '-',
                $profile?->tinggi_badan ?? '-',
                $profile?->berat_badan ?? '-',
                $profile?->agama ?? '-',
                $profile?->status_nikah_singkat ?? $profile?->status_pernikahan ?? '-',
                $profile?->status_ptkp ?? '-',
                $profile?->no_hp ?? '-',
                $profile?->alamat_ktp ?? '-',
                $profile?->kota_ktp ?? '-',
                $profile?->provinsi_ktp ?? '-',
                $profile?->alamat_domisili ?? $profile?->alamat ?? '-',
                $profile?->pendidikan_terakhir ?? '-',
                $profile?->nama_sekolah ?? $profile?->universitas ?? $profile?->sekolah_sma ?? '-',
                $profile?->jurusan ?? $profile?->jurusan_sma ?? '-',
                $profile?->tahun_lulus ?? '-',
                $profile?->pengalaman_kerja ?? '-',
                $profile?->skill ?? '-',
                $profile?->sertifikat ?? '-',
                $profile?->bidang_minat ?? '-',
                $profile?->lokasi_minat ?? '-',
                $profile?->tujuan_perusahaan ?? '-',
                $profile?->ekspektasi_gaji ?? '-',
                $profile?->nama_ayah ?? '-',
                $profile?->pekerjaan_ayah ?? '-',
                $profile?->nama_ibu ?? '-',
                $profile?->pekerjaan_ibu ?? '-',
                $profile?->nama_keluarga_darurat ?? '-',
                $profile?->no_telepon_keluarga ?? '-',
                $profile?->hubungan_keluarga ?? '-',
                $profile?->no_npwp ?? '-',
                $profile?->alamat_npwp ?? '-',
                $profile?->tanggal_vaksin_1?->format('Y-m-d') ?? '-',
                $profile?->jenis_vaksin_1 ?? '-',
                $profile?->tempat_vaksin_1 ?? '-',
                MemberProfile::stageList()[$tahapKey]['label'] ?? $tahapKey,
                $profile?->progress_percentage ?? 16,
                $profile?->is_profile_complete ? 'Lengkap' : 'Belum Lengkap',
                filled($profile?->berkas_lamaran_path) ? 'Sudah Unggah PDF' : 'Belum Unggah',
                $placement?->perusahaan ?? '-',
                $placement?->posisi ?? '-',
                $placement?->status ?? 'proses',
            ];
        }

        $scopeLabel = match ($scope) {
            'selected' => 'Member Terpilih',
            'filtered' => 'Hasil Filter Pencarian',
            default => 'Seluruh Member',
        };

        $sheet1Rows = array_merge(
            [[
                'DATA JUMLAH & PROFIL MEMBER (TANPA FOTO PROFIL)',
                'Jumlah Total Member: ' . $members->count(),
                'Cakupan: ' . $scopeLabel,
                'Diekspor: ' . now()->format('d M Y H:i'),
            ]],
            [$headers],
            $dataRows
        );

        $summaryRows = [
            ['RINGKASAN JUMLAH MEMBER', 'Keterangan', 'Jumlah'],
            ['Ringkasan Umum', 'Jumlah Total Member Terekspor', $members->count()],
            ['Kelengkapan Data', 'Profil Sudah Lengkap', $completeProfileCount],
            ['Kelengkapan Data', 'Profil Belum Lengkap', max(0, $members->count() - $completeProfileCount)],
            ['Berkas Pelamaran', 'Sudah Unggah PDF 8-in-1', $uploadedPdfCount],
        ];
        foreach (MemberProfile::stageList() as $key => $meta) {
            $summaryRows[] = ['Tahapan Karir', $meta['label'], $stageCounts[$key] ?? 0];
        }

        $dateStamp = now()->format('Ymd_His');

        if ($format === 'pdf') {
            $pdf = new SimplePdfExporter();
            $stageBreakdown = collect(MemberProfile::stageList())
                ->map(fn ($meta, $key) => $meta['label'] . ': ' . ($stageCounts[$key] ?? 0))
                ->implode(', ');

            $pdfRows = [];
            foreach ($members as $idx => $member) {
                $profile = $member->profile;
                $placement = $member->latestPlacement;
                $tahapKey = $profile?->tahap_saat_ini ?? 'pendaftaran';
                $umur = $this->calculateAge($profile?->tanggal_lahir);
                $alamat = trim(implode(' / Dom: ', array_filter([
                    $profile?->alamat_ktp,
                    $profile?->alamat_domisili ?? $profile?->alamat,
                ]))) ?: '-';
                $pendidikan = trim(implode(' · ', array_filter([
                    $profile?->pendidikan_terakhir,
                    $profile?->nama_sekolah ?? $profile?->universitas ?? $profile?->sekolah_sma,
                    $profile?->jurusan ?? $profile?->jurusan_sma,
                    $profile?->tahun_lulus ? 'Lulus ' . $profile->tahun_lulus : null,
                ]))) ?: '-';
                $penempatan = $placement?->perusahaan
                    ? ($placement->perusahaan . ' (' . ($placement->status ?? '-') . ')')
                    : ($profile?->tujuan_perusahaan ?? '-');

                $pdfRows[] = [
                    $idx + 1,
                    $member->name,
                    $member->email . ($profile?->no_hp ? ' · ' . $profile->no_hp : ''),
                    $umur,
                    $alamat,
                    $pendidikan,
                    $penempatan,
                    (MemberProfile::stageList()[$tahapKey]['label'] ?? $tahapKey) . ($profile?->is_profile_complete ? ' (Lengkap)' : ' (Proses)'),
                ];
            }

            $pdf->renderTablePages(
                'DATA JUMLAH & PROFIL MEMBER (TANPA FOTO PROFIL)',
                [
                    'Jumlah Total Member: ' . $members->count(),
                    'Cakupan: ' . $scopeLabel,
                    'Dicetak: ' . now()->format('d M Y H:i'),
                ],
                ['No', 'Nama Lengkap', 'Email & No. HP', 'Umur', 'Alamat KTP & Domisili', 'Pendidikan & Jurusan', 'Tujuan / Penempatan', 'Tahap & Status'],
                [24, 110, 125, 34, 185, 118, 102, 86],
                $pdfRows,
                'Ringkasan Tahap: ' . $stageBreakdown
            );

            return $pdf->download("data-profil-member-{$dateStamp}.pdf");
        }

        if ($format === 'csv') {
            return SimpleXlsxExporter::downloadCsv(
                $sheet1Rows,
                "data-profil-member-{$dateStamp}.csv"
            );
        }

        return SimpleXlsxExporter::downloadXlsx(
            [
                ['name' => 'Data Profil Member', 'rows' => $sheet1Rows, 'header_row' => 1],
                ['name' => 'Ringkasan Jumlah', 'rows' => $summaryRows, 'header_row' => 0],
            ],
            "data-profil-member-{$dateStamp}.xlsx"
        );
    }

    public function exportPsikotest(Request $request): Response|RedirectResponse
    {
        $validated = $request->validate([
            'test_type' => ['required', 'in:matematika_dasar,kraepelin,buta_warna,both'],
            'member_scope' => ['required', 'in:single,selected,all'],
            'member_id' => ['required_if:member_scope,single', 'nullable', 'integer'],
            'member_ids' => ['required_if:member_scope,selected', 'nullable', 'array'],
            'member_ids.*' => ['integer'],
            'format' => ['nullable', 'in:xlsx,csv,pdf'],
        ], [
            'test_type.required' => 'Pilih jenis psikotest yang ingin di-export.',
            'member_id.required_if' => 'Pilih 1 member yang akan di-export.',
            'member_ids.required_if' => 'Pilih minimal 1 member untuk di-export.',
        ]);

        $testType = $validated['test_type'];
        $scope = $validated['member_scope'];
        $format = $validated['format'] ?? 'xlsx';

        $query = User::where('role', 'member')
            ->with(['profile', 'psikotestAttempts.answers'])
            ->orderBy('name');

        if ($scope === 'single') {
            $singleId = (int) ($validated['member_id'] ?? 0);
            $exists = User::where('id', $singleId)->where('role', 'member')->exists();
            if (! $exists) {
                return back()->withErrors([
                    'export_psikotest' => 'Member yang dipilih tidak valid.',
                ]);
            }
            $query->where('id', $singleId);
        } elseif ($scope === 'selected') {
            $ids = array_values(array_unique(array_map('intval', $validated['member_ids'] ?? [])));
            if (empty($ids)) {
                return back()->withErrors([
                    'export_psikotest' => 'Pilih minimal 1 member untuk opsi Beberapa Member.',
                ]);
            }
            $query->whereIn('id', $ids);
        }

        $members = $query->get();

        foreach ($members as $member) {
            foreach ($member->psikotestAttempts as $attempt) {
                if (in_array($attempt->test_type, ['matematika_dasar', 'buta_warna'], true)) {
                    $attempt->syncExpirationIfNeeded();
                }
            }
        }

        $dateStamp = now()->format('Ymd_His');
        $scopeSlug = match ($scope) {
            'single' => '1-member',
            'selected' => 'member-terpilih',
            default => 'seluruh-member',
        };
        $typeSlug = match ($testType) {
            'matematika_dasar' => 'matematika-dasar',
            'kraepelin' => 'kraepelin',
            'buta_warna' => 'buta-warna',
            default => 'matematika-dan-kraepelin',
        };

        $mathRows = $this->buildMatematikaRows($members);
        $kraepelinRows = $this->buildKraepelinRows($members);
        $butaWarnaRows = $this->buildButaWarnaRows($members);

        if ($format === 'pdf') {
            $pdf = new SimplePdfExporter();

            if ($testType === 'buta_warna') {
                $bwPdfRows = [];
                foreach ($members as $idx => $member) {
                    $profile = $member->profile;
                    $attempt = $this->pickLatestAttempt($member, 'buta_warna');
                    $cls = ($attempt && $attempt->status !== 'in_progress') ? ButaWarnaBank::classify($attempt) : null;

                    $bwPdfRows[] = [
                        $idx + 1,
                        $member->name,
                        $member->email,
                        $this->calculateAge($profile?->tanggal_lahir),
                        $profile?->jurusan ?? $profile?->pendidikan_terakhir ?? '-',
                        $cls ? $cls['label'] : 'Belum Mengerjakan',
                        $attempt ? ($attempt->correct_count . '/' . $attempt->total_questions) : '-',
                        $attempt ? (string) $attempt->wrong_count : '-',
                        $attempt ? (round((float) $attempt->score_percentage, 2) . '%') : '-',
                        $attempt?->submitted_at?->format('d M Y H:i') ?? '-',
                    ];
                }

                $pdf->renderTablePages(
                    'HASIL PSIKOTEST - TES BUTA WARNA (ISHIHARA)',
                    ['Jumlah Member: ' . $members->count(), 'Diekspor: ' . now()->format('d M Y H:i')],
                    ['No', 'Nama Member', 'Email', 'Umur', 'Pendidikan', 'Kesimpulan', 'Benar', 'Salah', 'Skor', 'Selesai'],
                    [22, 115, 115, 30, 85, 145, 45, 38, 45, 100],
                    $bwPdfRows,
                    'TalentTrack · Skrining Penglihatan Warna Ishihara Peserta'
                );

                return $pdf->download("psikotest-{$typeSlug}-{$scopeSlug}-{$dateStamp}.pdf");
            }

            if (in_array($testType, ['matematika_dasar', 'both'], true)) {
                $mathPdfRows = [];
                foreach ($members as $idx => $member) {
                    $profile = $member->profile;
                    $attempt = $this->pickLatestAttempt($member, 'matematika_dasar');
                    $statusLabel = $attempt
                        ? match ($attempt->status) {
                            'submitted' => 'Selesai Dikirim',
                            'expired' => 'Waktu Habis',
                            default => 'Berlangsung',
                        }
                        : 'Belum Mengerjakan';

                    $mathPdfRows[] = [
                        $idx + 1,
                        $member->name,
                        $member->email,
                        $this->calculateAge($profile?->tanggal_lahir),
                        $profile?->jurusan ?? $profile?->pendidikan_terakhir ?? '-',
                        $statusLabel,
                        $attempt ? ($attempt->answered_count . '/' . $attempt->total_questions) : '-',
                        $attempt ? (string) $attempt->correct_count : '-',
                        $attempt ? (string) $attempt->wrong_count : '-',
                        $attempt ? (string) $attempt->unanswered_count : '-',
                        $attempt ? (round((float) $attempt->score_percentage, 2) . '%') : '-',
                        $attempt?->submitted_at?->format('d M Y H:i') ?? '-',
                    ];
                }

                $pdf->renderTablePages(
                    'HASIL PSIKOTEST - TES MATEMATIKA DASAR',
                    ['Jumlah Member: ' . $members->count(), 'Diekspor: ' . now()->format('d M Y H:i')],
                    ['No', 'Nama Member', 'Email', 'Umur', 'Pendidikan', 'Status', 'Dijawab', 'Benar', 'Salah', 'Kosong', 'Skor', 'Selesai'],
                    [22, 120, 120, 32, 95, 74, 46, 40, 40, 42, 48, 105],
                    $mathPdfRows,
                    'TalentTrack · Evaluasi Psikotest Matematika Dasar Peserta'
                );
            }

            if (in_array($testType, ['kraepelin', 'both'], true)) {
                foreach ($members as $member) {
                    $kraepelinAttempt = $this->pickLatestAttempt($member, 'kraepelin');
                    $eval = $kraepelinAttempt ? KraepelinScoringService::evaluateAttempt($kraepelinAttempt) : null;
                    $submittedText = $kraepelinAttempt?->submitted_at
                        ? ('Tanggal Tes: ' . $kraepelinAttempt->submitted_at->format('d M Y H:i'))
                        : 'Status: Belum Mengerjakan';

                    $pdf->renderKraepelinTemplatePage($member->name, $eval, $submittedText);
                }
            }

            return $pdf->download("psikotest-{$typeSlug}-{$scopeSlug}-{$dateStamp}.pdf");
        }

        if ($format === 'csv') {
            if ($testType === 'matematika_dasar') {
                return SimpleXlsxExporter::downloadCsv($mathRows, "psikotest-{$typeSlug}-{$scopeSlug}-{$dateStamp}.csv");
            }
            if ($testType === 'kraepelin') {
                return SimpleXlsxExporter::downloadCsv($kraepelinRows, "psikotest-{$typeSlug}-{$scopeSlug}-{$dateStamp}.csv");
            }
            if ($testType === 'buta_warna') {
                return SimpleXlsxExporter::downloadCsv($butaWarnaRows, "psikotest-{$typeSlug}-{$scopeSlug}-{$dateStamp}.csv");
            }

            return SimpleXlsxExporter::downloadCsv(
                $this->buildCombinedSummaryRows($members),
                "psikotest-{$typeSlug}-{$scopeSlug}-{$dateStamp}.csv"
            );
        }

        $sheets = [];
        if ($testType === 'both') {
            $sheets[] = [
                'name' => 'Ringkasan Psikotest',
                'rows' => $this->buildCombinedSummaryRows($members),
                'header_row' => 1,
            ];
        }
        if (in_array($testType, ['matematika_dasar', 'both'], true)) {
            $sheets[] = [
                'name' => 'Matematika Dasar',
                'rows' => $mathRows,
                'header_row' => 1,
            ];
        }
        if (in_array($testType, ['kraepelin', 'both'], true)) {
            $sheets[] = [
                'name' => 'Tes Kraepelin',
                'rows' => $kraepelinRows,
                'header_row' => 1,
            ];
        }
        if ($testType === 'buta_warna') {
            $sheets[] = [
                'name' => 'Tes Buta Warna',
                'rows' => $butaWarnaRows,
                'header_row' => 1,
            ];
        }

        return SimpleXlsxExporter::downloadXlsx($sheets, "psikotest-{$typeSlug}-{$scopeSlug}-{$dateStamp}.xlsx");
    }

    /**
     * @param  Collection<int, User>  $members
     * @return array<int, array<int, string|int|float|null>>
     */
    private function buildButaWarnaRows(Collection $members): array
    {
        $headers = [
            'No',
            'Nama Member',
            'Email Akun',
            'Umur (Tahun)',
            'Pendidikan / Jurusan',
            'Status Tes',
            'Kesimpulan Skrining',
            'Benar',
            'Salah',
            'Tidak Dijawab',
            'Skor Akurasi (%)',
            'Waktu Selesai',
        ];

        $rows = [[
            'HASIL PSIKOTEST - TES BUTA WARNA (ISHIHARA)',
            'Jumlah Member: ' . $members->count(),
            'Diekspor: ' . now()->format('d M Y H:i'),
        ], $headers];

        foreach ($members as $idx => $member) {
            $profile = $member->profile;
            $attempt = $this->pickLatestAttempt($member, 'buta_warna');

            if (! $attempt) {
                $rows[] = [
                    $idx + 1,
                    $member->name,
                    $member->email,
                    $this->calculateAge($profile?->tanggal_lahir),
                    $profile?->jurusan ?? $profile?->pendidikan_terakhir ?? '-',
                    'Belum Mengerjakan',
                    '-',
                    '-',
                    '-',
                    '-',
                    '-',
                    '-',
                ];
                continue;
            }

            $cls = $attempt->status !== 'in_progress' ? ButaWarnaBank::classify($attempt) : null;
            $rows[] = [
                $idx + 1,
                $member->name,
                $member->email,
                $this->calculateAge($profile?->tanggal_lahir),
                $profile?->jurusan ?? $profile?->pendidikan_terakhir ?? '-',
                $attempt->status === 'submitted' ? 'Selesai Dikirim' : ($attempt->status === 'expired' ? 'Waktu Habis' : 'Berlangsung'),
                $cls['label'] ?? '-',
                $attempt->correct_count,
                $attempt->wrong_count,
                $attempt->unanswered_count,
                round((float) $attempt->score_percentage, 2),
                $attempt->submitted_at?->format('d M Y H:i') ?? '-',
            ];
        }

        return $rows;
    }

    /**
     * @param  Collection<int, User>  $members
     * @return array<int, array<int, string|int|float|null>>
     */
    private function buildMatematikaRows(Collection $members): array
    {
        $headers = [
            'No',
            'Nama Member',
            'Email Akun',
            'Umur (Tahun)',
            'Pendidikan / Jurusan',
            'Status Tes',
            'Total Soal',
            'Terjawab',
            'Benar',
            'Salah',
            'Tidak Dijawab',
            'Skor Akhir (%)',
            'Waktu Mulai',
            'Waktu Selesai',
        ];
        for ($q = 1; $q <= 20; $q++) {
            $headers[] = "Soal {$q} (Jawab / Status)";
        }

        $rows = [[
            'HASIL PSIKOTEST - MATEMATIKA DASAR',
            'Jumlah Member: ' . $members->count(),
            'Diekspor: ' . now()->format('d M Y H:i'),
        ], $headers];

        foreach ($members as $idx => $member) {
            $profile = $member->profile;
            $attempt = $this->pickLatestAttempt($member, 'matematika_dasar');

            if (! $attempt) {
                $row = [
                    $idx + 1,
                    $member->name,
                    $member->email,
                    $this->calculateAge($profile?->tanggal_lahir),
                    $profile?->jurusan ?? $profile?->pendidikan_terakhir ?? '-',
                    'Belum Mengerjakan',
                    0,
                    0,
                    0,
                    0,
                    0,
                    0,
                    '-',
                    '-',
                ];
                for ($q = 1; $q <= 20; $q++) {
                    $row[] = '-';
                }
                $rows[] = $row;
                continue;
            }

            $statusLabel = match ($attempt->status) {
                'submitted' => 'Selesai Dikirim',
                'expired' => 'Waktu Habis',
                default => 'Sedang Berlangsung',
            };

            $row = [
                $idx + 1,
                $member->name,
                $member->email,
                $this->calculateAge($profile?->tanggal_lahir),
                $profile?->jurusan ?? $profile?->pendidikan_terakhir ?? '-',
                $statusLabel,
                $attempt->total_questions,
                $attempt->answered_count,
                $attempt->correct_count,
                $attempt->wrong_count,
                $attempt->unanswered_count,
                round((float) $attempt->score_percentage, 2),
                $attempt->started_at?->format('d M Y H:i:s') ?? '-',
                $attempt->submitted_at?->format('d M Y H:i:s') ?? '-',
            ];

            $answersByOrder = $attempt->answers->keyBy('question_order');
            for ($q = 1; $q <= 20; $q++) {
                $ans = $answersByOrder->get($q);
                if (! $ans) {
                    $row[] = '-';
                    continue;
                }
                if ($ans->member_answer === null || $ans->member_answer === '') {
                    $row[] = 'Kosong';
                    continue;
                }
                $state = $ans->is_correct === true ? 'Benar' : ($ans->is_correct === false ? 'Salah' : 'Tercatat');
                $row[] = $ans->member_answer . ' (' . $state . ')';
            }

            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * @param  Collection<int, User>  $members
     * @return array<int, array<int, string|int|float|null>>
     */
    private function buildKraepelinRows(Collection $members): array
    {
        $headers = [
            'No',
            'Nama Member',
            'Email Akun',
            'Umur (Tahun)',
            'Pendidikan / Jurusan',
            'Status Tes',
            'Jumlah Lajur',
            'Total Diisi',
            'Benar',
            'Salah',
            'Terlewat',
            'Ketelitian (%)',
            'Panker (Kecepatan)',
            'Kategori Panker',
            'Janker (Ritme)',
            'Kategori Janker',
            'Tianker (Error + Skip)',
            'Kategori Tianker',
            'Hanker (Daya Tahan)',
            'Kategori Hanker',
            'Regresi a (Intercept)',
            'Regresi b (Slope)',
            'Perpindahan Tab (x)',
            'Waktu Mulai',
            'Waktu Selesai',
        ];

        for ($col = 1; $col <= 50; $col++) {
            $headers[] = "Lajur {$col} (y)";
        }

        $rows = [[
            'HASIL PSIKOTEST - TES KRAEPELIN',
            'Jumlah Member: ' . $members->count(),
            'Diekspor: ' . now()->format('d M Y H:i'),
        ], $headers];

        foreach ($members as $idx => $member) {
            $profile = $member->profile;
            $attempt = $this->pickLatestAttempt($member, 'kraepelin');

            if (! $attempt) {
                $row = [
                    $idx + 1,
                    $member->name,
                    $member->email,
                    $this->calculateAge($profile?->tanggal_lahir),
                    $profile?->jurusan ?? $profile?->pendidikan_terakhir ?? '-',
                    'Belum Mengerjakan',
                    0, 0, 0, 0, 0, 0,
                    '-', '-', '-', '-', '-', '-', '-', '-', '-', '-',
                    0,
                    '-',
                    '-',
                ];
                for ($col = 1; $col <= 50; $col++) {
                    $row[] = '-';
                }
                $rows[] = $row;
                continue;
            }

            $eval = KraepelinScoringService::evaluateAttempt($attempt);
            $scoring = $eval['scoring'] ?? null;
            $recap = $eval['recap'] ?? null;
            $yCols = $recap['y'] ?? [];

            $statusLabel = match ($attempt->status) {
                'submitted' => 'Selesai Dikirim',
                'expired' => 'Waktu Habis',
                default => 'Sedang Berlangsung',
            };

            $row = [
                $idx + 1,
                $member->name,
                $member->email,
                $this->calculateAge($profile?->tanggal_lahir),
                $profile?->jurusan ?? $profile?->pendidikan_terakhir ?? '-',
                $statusLabel,
                $attempt->total_questions,
                $eval['diisi_total'] ?? $attempt->answered_count,
                $recap['benar'] ?? $attempt->correct_count,
                $recap['salah'] ?? $attempt->wrong_count,
                $recap['terlewat'] ?? $attempt->unanswered_count,
                $eval['accuracy'] ?? round((float) $attempt->score_percentage, 2),
                $scoring ? round($scoring['panker']['nilai'], 2) : '-',
                $scoring['panker']['kategori'] ?? '-',
                $scoring ? round($scoring['janker']['nilai'], 3) : '-',
                $scoring['janker']['kategori'] ?? '-',
                $scoring['tianker']['nilai'] ?? '-',
                $scoring['tianker']['kategori'] ?? '-',
                $scoring ? round($scoring['hanker']['nilai'], 2) : '-',
                $scoring['hanker']['kategori'] ?? '-',
                $scoring ? round($scoring['regresi']['a'], 3) : '-',
                $scoring ? round($scoring['regresi']['b'], 4) : '-',
                $eval['tab_switch_count'] ?? (int) ($attempt->meta_json['tab_switch_count'] ?? 0),
                $attempt->started_at?->format('d M Y H:i:s') ?? '-',
                $attempt->submitted_at?->format('d M Y H:i:s') ?? '-',
            ];

            for ($col = 0; $col < 50; $col++) {
                $row[] = array_key_exists($col, $yCols) ? $yCols[$col] : '-';
            }

            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * @param  Collection<int, User>  $members
     * @return array<int, array<int, string|int|float|null>>
     */
    private function buildCombinedSummaryRows(Collection $members): array
    {
        $headers = [
            'No',
            'Nama Member',
            'Email Akun',
            'Umur (Tahun)',
            'Pendidikan / Jurusan',
            'Status Matematika Dasar',
            'Matematika Benar / Total',
            'Skor Matematika (%)',
            'Status Tes Kraepelin',
            'Kraepelin Total Diisi',
            'Kraepelin Ketelitian (%)',
            'Panker (Kecepatan)',
            'Janker (Ritme)',
            'Tianker (Error+Skip)',
            'Hanker (Daya Tahan)',
            'Perpindahan Tab (x)',
        ];

        $rows = [[
            'RINGKASAN HASIL PSIKOTEST MEMBER (MATEMATIKA DASAR & KRAEPELIN)',
            'Jumlah Member: ' . $members->count(),
            'Diekspor: ' . now()->format('d M Y H:i'),
        ], $headers];

        foreach ($members as $idx => $member) {
            $profile = $member->profile;
            $math = $this->pickLatestAttempt($member, 'matematika_dasar');
            $kraepelin = $this->pickLatestAttempt($member, 'kraepelin');
            $eval = $kraepelin ? KraepelinScoringService::evaluateAttempt($kraepelin) : null;
            $scoring = $eval['scoring'] ?? null;

            $rows[] = [
                $idx + 1,
                $member->name,
                $member->email,
                $this->calculateAge($profile?->tanggal_lahir),
                $profile?->jurusan ?? $profile?->pendidikan_terakhir ?? '-',
                $math ? ucfirst(str_replace('_', ' ', $math->status)) : 'Belum Mengerjakan',
                $math ? ($math->correct_count . '/' . $math->total_questions) : '-',
                $math ? round((float) $math->score_percentage, 2) : '-',
                $kraepelin ? ucfirst(str_replace('_', ' ', $kraepelin->status)) : 'Belum Mengerjakan',
                $kraepelin ? ($eval['diisi_total'] ?? $kraepelin->answered_count) : '-',
                $kraepelin ? ($eval['accuracy'] ?? round((float) $kraepelin->score_percentage, 2)) : '-',
                $scoring ? (round($scoring['panker']['nilai'], 2) . ' (' . $scoring['panker']['kategori'] . ')') : '-',
                $scoring ? (round($scoring['janker']['nilai'], 3) . ' (' . $scoring['janker']['kategori'] . ')') : '-',
                $scoring ? ($scoring['tianker']['nilai'] . ' (' . $scoring['tianker']['kategori'] . ')') : '-',
                $scoring ? (round($scoring['hanker']['nilai'], 2) . ' (' . $scoring['hanker']['kategori'] . ')') : '-',
                $eval['tab_switch_count'] ?? (int) ($kraepelin?->meta_json['tab_switch_count'] ?? 0),
            ];
        }

        return $rows;
    }

    private function pickLatestAttempt(User $member, string $testType): ?PsikotestAttempt
    {
        $attempts = $member->psikotestAttempts
            ->where('test_type', $testType)
            ->sortByDesc('id');

        return $attempts->firstWhere('status', 'submitted')
            ?? $attempts->first();
    }

    private function calculateAge(mixed $birthDate): int|string
    {
        if (! $birthDate) {
            return '-';
        }

        try {
            return Carbon::parse($birthDate)->age;
        } catch (\Throwable) {
            return '-';
        }
    }
}
