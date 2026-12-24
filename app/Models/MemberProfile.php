<?php

namespace App\Models;

use App\Services\SafeFileService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MemberProfile extends Model
{
    use HasFactory;

    public const EDUCATION_LEVELS = [
        'SD' => 'SD',
        'SMP' => 'SMP',
        'SMA' => 'SMA',
        'SMK' => 'SMK',
        'D3' => 'D3',
        'S1' => 'S1',
        'S2' => 'S2',
        'S3' => 'S3',
    ];

    protected $fillable = [
        'user_id',
        'code_reff',
        'email_aktif',
        'nik',
        'no_kk',
        'kewarganegaraan',
        'tinggi_badan',
        'berat_badan',
        'provinsi_ktp',
        'kota_ktp',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'status_pernikahan',
        'status_nikah_singkat',
        'status_ptkp',
        'golongan_darah',
        'alamat',
        'alamat_ktp',
        'alamat_domisili',
        'nama_ibu',
        'pekerjaan_ibu',
        'nama_ayah',
        'pekerjaan_ayah',
        'no_hp',
        'no_telepon_keluarga',
        'nama_keluarga_darurat',
        'hubungan_keluarga',
        'foto',
        'pendidikan_terakhir',
        'nama_sekolah',
        'sekolah_dasar',
        'sekolah_smp',
        'sekolah_sma',
        'jurusan',
        'tahun_lulus',
        'jurusan_sma',
        'universitas',
        'no_npwp',
        'alamat_npwp',
        'agama',
        'tujuan_perusahaan',
        'tanggal_vaksin_1',
        'jenis_vaksin_1',
        'tempat_vaksin_1',
        'pengalaman_kerja',
        'skill',
        'sertifikat',
        'bidang_minat',
        'lokasi_minat',
        'ekspektasi_gaji',
        'cv_path',
        'berkas_lamaran_path',
        'berkas_lamaran_nama',
        'berkas_lamaran_uploaded_at',
        'bukti_follow_ig_1',
        'bukti_follow_ig_2',
        'joined_wa_channel',
        'tahap_saat_ini',
        'is_profile_complete',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_vaksin_1' => 'date',
        'berkas_lamaran_uploaded_at' => 'datetime',
        'is_profile_complete' => 'boolean',
        'joined_wa_channel' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Stream private bundled application PDF only after controller-level authorization.
     */
    public function streamBerkasLamaran(bool $download = false): StreamedResponse
    {
        if (! $this->berkas_lamaran_path || ! Storage::disk('local')->exists($this->berkas_lamaran_path)) {
            abort(404, 'Berkas pelamaran belum tersedia.');
        }

        $filename = $this->berkas_lamaran_nama ?: 'berkas-pelamaran-member.pdf';
        if (! str_ends_with(strtolower($filename), '.pdf')) {
            $filename .= '.pdf';
        }

        $headers = [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ];

        return $download
            ? Storage::disk('local')->download($this->berkas_lamaran_path, $filename, $headers)
            : Storage::disk('local')->response($this->berkas_lamaran_path, $filename, $headers);
    }

    public function streamCv(bool $download = false): StreamedResponse
    {
        return SafeFileService::streamPrivateOrLegacyFile(
            $this->cv_path,
            'cv-peserta-' . ($this->user_id ?: 'member') . '.pdf',
            'application/pdf',
            $download
        );
    }

    public function streamFollowProof(int $slot, bool $download = false): StreamedResponse
    {
        $path = $slot === 2 ? $this->bukti_follow_ig_2 : $this->bukti_follow_ig_1;
        $ext = strtolower(pathinfo((string) $path, PATHINFO_EXTENSION) ?: 'png');
        $mime = match ($ext) {
            'pdf' => 'application/pdf',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => 'image/png',
        };

        return SafeFileService::streamPrivateOrLegacyFile(
            $path,
            'bukti-follow-ig-' . $slot . '.' . $ext,
            $mime,
            $download
        );
    }

    public static function stageList(): array
    {
        return [
            'pendaftaran' => [
                'order' => 1,
                'key' => 'pendaftaran',
                'label' => 'Pendaftaran',
                'icon' => 'how_to_reg',
                'desc' => 'Akun terdaftar dalam sistem',
                'percentage' => 16,
            ],
            'melengkapi_data' => [
                'order' => 2,
                'key' => 'melengkapi_data',
                'label' => 'Melengkapi Data',
                'icon' => 'assignment_turned_in',
                'desc' => 'Pengisian berkas & profil pencari kerja',
                'percentage' => 33,
            ],
            'pelatihan' => [
                'order' => 3,
                'key' => 'pelatihan',
                'label' => 'Pelatihan',
                'icon' => 'school',
                'desc' => 'Mengikuti modul kejuruan dan workshop',
                'percentage' => 50,
            ],
            'evaluasi' => [
                'order' => 4,
                'key' => 'evaluasi',
                'label' => 'Evaluasi',
                'icon' => 'fact_check',
                'desc' => 'Uji kompetensi teknis dan soft-skills',
                'percentage' => 66,
            ],
            'interview' => [
                'order' => 5,
                'key' => 'interview',
                'label' => 'Interview',
                'icon' => 'contact_mail',
                'desc' => 'Wawancara dengan mitra industri/korporat',
                'percentage' => 83,
            ],
            'penempatan_kerja' => [
                'order' => 6,
                'key' => 'penempatan_kerja',
                'label' => 'Penempatan Kerja',
                'icon' => 'work',
                'desc' => 'Telah resmi disalurkan dan bekerja',
                'percentage' => 100,
            ],
        ];
    }

    public function getProgressPercentageAttribute(): int
    {
        $stages = self::stageList();
        return $stages[$this->tahap_saat_ini]['percentage'] ?? 16;
    }

    public function getAgeAttribute(): ?int
    {
        return $this->tanggal_lahir ? $this->tanggal_lahir->age : null;
    }

    public function getStageDetailsAttribute(): array
    {
        $all = self::stageList();
        $currentOrder = $all[$this->tahap_saat_ini]['order'] ?? 1;

        $result = [];
        foreach ($all as $key => $stage) {
            if ($stage['order'] < $currentOrder) {
                $status = 'selesai';
            } elseif ($stage['order'] === $currentOrder) {
                $status = 'berjalan';
            } else {
                $status = 'belum_mulai';
            }

            $result[] = array_merge($stage, [
                'status' => $status,
                'is_current' => ($stage['order'] === $currentOrder),
            ]);
        }

        return $result;
    }
}

