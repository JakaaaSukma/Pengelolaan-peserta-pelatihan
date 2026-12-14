<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class RegistrationToken extends Model
{
    private const CODE_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    protected $fillable = [
        'token_encrypted',
        'token_hash',
        'token_hint',
        'label',
        'is_active',
        'usage_count',
        'created_by',
        'rotated_at',
    ];

    protected $hidden = [
        'token_encrypted',
        'token_hash',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'usage_count' => 'integer',
        'rotated_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registeredUsers(): HasMany
    {
        return $this->hasMany(User::class, 'registration_token_id');
    }

    /**
     * Normalize token input for consistent uppercase comparison.
     */
    public static function normalize(string $rawToken): string
    {
        return mb_strtoupper(trim($rawToken));
    }

    /**
     * Compute keyed HMAC-SHA256 digest so raw DB dumps cannot be brute-forced offline without APP_KEY.
     */
    public static function digest(string $normalizedToken): string
    {
        return hash_hmac('sha256', $normalizedToken, (string) config('app.key'));
    }

    /**
     * Generate a cryptographically random 12-char registration token (GIK-XXXX-XXXX).
     */
    public static function generateSecureCode(): string
    {
        $alphabet = self::CODE_ALPHABET;
        $maxIndex = strlen($alphabet) - 1;
        $chars = '';

        for ($i = 0; $i < 8; $i++) {
            $chars .= $alphabet[random_int(0, $maxIndex)];
        }

        return 'GIK-' . substr($chars, 0, 4) . '-' . substr($chars, 4, 4);
    }

    /**
     * Produce a redacted hint safe for audit logs and rotation history tables.
     */
    public static function maskHint(string $normalizedToken): string
    {
        $length = mb_strlen($normalizedToken);
        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        $prefix = mb_substr($normalizedToken, 0, 2);
        $suffix = mb_substr($normalizedToken, -2);
        $middle = str_repeat('*', max(4, $length - 4));

        return $prefix . $middle . $suffix;
    }

    public static function active(): ?self
    {
        return self::where('is_active', true)->latest('id')->first();
    }

    /**
     * Ensure an active encrypted token exists without hardcoding a predictable default in source code.
     */
    public static function ensureInitialToken(?User $creator = null): self
    {
        $active = self::active();
        if ($active) {
            return $active;
        }

        return self::issue(self::generateSecureCode(), $creator, 'Token Awal Sistem');
    }

    /**
     * Issue a new encrypted registration token and atomically deactivate prior active tokens.
     */
    public static function issue(string $rawToken, ?User $trainer = null, ?string $label = null): self
    {
        $normalized = self::normalize($rawToken);
        $hash = self::digest($normalized);

        return DB::transaction(function () use ($normalized, $hash, $trainer, $label) {
            self::where('is_active', true)->update([
                'is_active' => false,
                'rotated_at' => now(),
            ]);

            $existing = self::where('token_hash', $hash)->first();
            if ($existing) {
                $existing->update([
                    'token_encrypted' => Crypt::encryptString($normalized),
                    'token_hint' => self::maskHint($normalized),
                    'label' => $label ?: $existing->label,
                    'is_active' => true,
                    'created_by' => $trainer?->id ?? $existing->created_by,
                    'rotated_at' => null,
                ]);

                return $existing->fresh();
            }

            return self::create([
                'token_encrypted' => Crypt::encryptString($normalized),
                'token_hash' => $hash,
                'token_hint' => self::maskHint($normalized),
                'label' => $label,
                'is_active' => true,
                'usage_count' => 0,
                'created_by' => $trainer?->id,
            ]);
        });
    }

    /**
     * Constant-time verification against the currently active encrypted token's keyed HMAC digest.
     */
    public static function verify(?string $candidate): ?self
    {
        if (! filled($candidate)) {
            return null;
        }

        $active = self::active();
        if (! $active) {
            return null;
        }

        $normalized = self::normalize($candidate);
        $candidateDigest = self::digest($normalized);

        if (! hash_equals($active->token_hash, $candidateDigest)) {
            return null;
        }

        return $active;
    }

    /**
     * Decrypt plaintext token strictly for authorized Trainer display/copying.
     */
    public function decryptPlainToken(): ?string
    {
        try {
            return Crypt::decryptString($this->token_encrypted);
        } catch (DecryptException) {
            return null;
        }
    }
}
