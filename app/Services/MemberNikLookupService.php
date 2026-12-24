<?php

namespace App\Services;

use App\Models\MemberProfile;
use App\Models\User;

class MemberNikLookupService
{
    /**
     * Parse one or more NIK values separated by newline, comma, semicolon, or whitespace.
     *
     * @param  string|array<int, string>|null  $rawInput
     * @return array<int, string>
     */
    public static function parseNiks(string|array|null $rawInput): array
    {
        if ($rawInput === null) {
            return [];
        }

        $tokens = is_array($rawInput)
            ? $rawInput
            : (preg_split('/[\s,;]+/', trim($rawInput)) ?: []);

        $normalized = [];
        foreach ($tokens as $token) {
            $clean = preg_replace('/[^0-9A-Za-z]/', '', trim((string) $token)) ?? '';
            if ($clean !== '') {
                $normalized[] = $clean;
            }
        }

        return array_values(array_unique($normalized));
    }

    /**
     * Look up member accounts matching one or more NIKs and return matched records plus missing NIKs.
     *
     * @param  string|array<int, string>|null  $rawInput
     * @return array{
     *   matched: array<int, array{id: int, name: string, email: string, nik: string, code_reff: string, tahap_saat_ini: string, tahap_label: string, jurusan: string}>,
     *   not_found: array<int, string>,
     *   requested_count: int
     * }
     */
    public function lookup(string|array|null $rawInput): array
    {
        $requestedNiks = self::parseNiks($rawInput);
        if (empty($requestedNiks)) {
            return [
                'matched' => [],
                'not_found' => [],
                'requested_count' => 0,
            ];
        }

        $stages = MemberProfile::stageList();
        $members = User::where('role', 'member')
            ->with('profile:id,user_id,nik,code_reff,tahap_saat_ini,jurusan')
            ->whereHas('profile', function ($q) use ($requestedNiks) {
                $q->whereIn('nik', $requestedNiks);
            })
            ->get(['id', 'name', 'email']);

        $byNormalizedNik = [];
        foreach ($members as $member) {
            $cleanNik = preg_replace('/[^0-9A-Za-z]/', '', (string) ($member->profile?->nik ?? '')) ?? '';
            if ($cleanNik !== '' && ! isset($byNormalizedNik[$cleanNik])) {
                $byNormalizedNik[$cleanNik] = $member;
            }
        }

        $matched = [];
        $notFound = [];

        foreach ($requestedNiks as $nik) {
            $member = $byNormalizedNik[$nik] ?? null;
            if (! $member) {
                $notFound[] = $nik;
                continue;
            }

            $tahap = (string) ($member->profile?->tahap_saat_ini ?? 'pendaftaran');
            $matched[] = [
                'id' => (int) $member->id,
                'name' => (string) $member->name,
                'email' => (string) $member->email,
                'nik' => (string) ($member->profile?->nik ?? $nik),
                'code_reff' => (string) ($member->profile?->code_reff ?? ''),
                'tahap_saat_ini' => $tahap,
                'tahap_label' => $stages[$tahap]['label'] ?? ucfirst($tahap),
                'jurusan' => (string) ($member->profile?->jurusan ?? '-'),
            ];
        }

        return [
            'matched' => $matched,
            'not_found' => $notFound,
            'requested_count' => count($requestedNiks),
        ];
    }
}
