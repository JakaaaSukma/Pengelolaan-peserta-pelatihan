<?php

namespace App\Services;

use App\Models\MemberDeletionHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class MemberDeletionService
{
    /**
     * Permanently delete a member account while writing an immutable audit history record.
     *
     * @param  User|null  $actor  Trainer user performing deletion, or null when deleted by system.
     */
    public static function deleteMember(
        User $member,
        ?User $actor = null,
        ?string $ipAddress = null,
        ?string $reason = null,
        ?string $userAgent = null
    ): MemberDeletionHistory {
        if (! $member->isMember()) {
            throw new InvalidArgumentException('Hanya akun peserta (member) yang dapat dihapus.');
        }

        $member->loadMissing(['profile', 'latestPlacement']);
        $profile = $member->profile;
        $placement = $member->latestPlacement;

        $deletedByType = ($actor !== null && $actor->isTrainer()) ? 'instruktur' : 'sistem';
        $deletedByUserId = ($deletedByType === 'instruktur' && $actor) ? $actor->id : null;
        $deletedByName = $deletedByType === 'instruktur' && $actor
            ? $actor->name
            : 'Sistem';

        $resolvedIp = filled($ipAddress)
            ? substr(trim((string) $ipAddress), 0, 45)
            : ($deletedByType === 'instruktur' ? '127.0.0.1' : 'SYSTEM');

        $alamat = $profile?->alamat_domisili
            ?: $profile?->alamat_ktp
            ?: $profile?->alamat;

        $pendidikanParts = array_filter([
            $profile?->pendidikan_terakhir,
            $profile?->jurusan,
        ], fn ($val) => filled($val));
        $pendidikanLabel = count($pendidikanParts) > 0 ? implode(' - ', $pendidikanParts) : null;

        $snapshot = [
            'user_id' => $member->id,
            'name' => $member->name,
            'email' => $member->email,
            'registered_at' => $member->created_at?->toIso8601String(),
            'membership_duration_label' => $member->created_at ? $member->membership_duration_label : null,
            'code_reff' => $profile?->code_reff,
            'nik' => $profile?->nik,
            'no_kk' => $profile?->no_kk,
            'tempat_lahir' => $profile?->tempat_lahir,
            'tanggal_lahir' => $profile?->tanggal_lahir?->format('Y-m-d'),
            'usia' => $profile?->age,
            'jenis_kelamin' => $profile?->jenis_kelamin,
            'status_pernikahan' => $profile?->status_pernikahan,
            'no_hp' => $profile?->no_hp,
            'alamat_ktp' => $profile?->alamat_ktp,
            'alamat_domisili' => $profile?->alamat_domisili,
            'alamat' => $alamat,
            'pendidikan_terakhir' => $profile?->pendidikan_terakhir,
            'jurusan' => $profile?->jurusan,
            'skill' => $profile?->skill,
            'pengalaman_kerja' => $profile?->pengalaman_kerja,
            'bidang_minat' => $profile?->bidang_minat,
            'lokasi_minat' => $profile?->lokasi_minat,
            'tahap_saat_ini' => $profile?->tahap_saat_ini,
            'placement' => $placement ? [
                'perusahaan' => $placement->perusahaan,
                'posisi' => $placement->posisi,
                'status' => $placement->status,
                'tanggal_mulai' => $placement->tanggal_mulai?->format('Y-m-d'),
            ] : null,
        ];

        $localPaths = array_filter([
            $profile?->berkas_lamaran_path,
            $profile?->cv_path,
            $profile?->bukti_follow_ig_1,
            $profile?->bukti_follow_ig_2,
        ], fn ($p) => filled($p));

        $publicPaths = array_filter([
            $member->avatar,
            $profile?->foto,
            $profile?->cv_path,
            $profile?->bukti_follow_ig_1,
            $profile?->bukti_follow_ig_2,
        ], fn ($p) => filled($p) && ! str_starts_with((string) $p, 'http'));

        $history = DB::transaction(function () use (
            $member,
            $profile,
            $placement,
            $alamat,
            $pendidikanLabel,
            $snapshot,
            $deletedByType,
            $deletedByUserId,
            $deletedByName,
            $resolvedIp,
            $userAgent,
            $reason
        ) {
            $record = MemberDeletionHistory::create([
                'member_user_id' => $member->id,
                'member_name' => $member->name,
                'member_email' => $member->email,
                'code_reff' => $profile?->code_reff,
                'no_hp' => $profile?->no_hp,
                'nik' => $profile?->nik,
                'alamat' => $alamat,
                'pendidikan' => $pendidikanLabel,
                'tahap_terakhir' => $profile?->tahap_saat_ini ?? 'pendaftaran',
                'status_penempatan' => $placement?->status ?? 'proses',
                'member_registered_at' => $member->created_at,
                'member_snapshot' => $snapshot,
                'deleted_by_type' => $deletedByType,
                'deleted_by_user_id' => $deletedByUserId,
                'deleted_by_name' => $deletedByName,
                'ip_address' => $resolvedIp,
                'user_agent' => filled($userAgent) ? substr(trim((string) $userAgent), 0, 255) : null,
                'alasan' => filled($reason) ? substr(trim((string) $reason), 0, 500) : null,
                'deleted_at' => now(),
            ]);

            $member->delete();

            return $record;
        });

        self::cleanupFiles('local', $localPaths);
        self::cleanupFiles('public', $publicPaths);

        return $history;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private static function cleanupFiles(string $disk, array $paths): void
    {
        foreach ($paths as $path) {
            try {
                if (Storage::disk($disk)->exists($path)) {
                    Storage::disk($disk)->delete($path);
                }
            } catch (\Throwable) {
                // Keep audit deletion deterministic even if underlying file was already missing.
            }
        }
    }
}
