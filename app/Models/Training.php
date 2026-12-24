<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class Training extends Model
{
    use HasFactory;

    private const CODE_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    protected $fillable = [
        'trainer_id',
        'session_code',
        'is_invite_only',
        'judul',
        'materi',
        'tipe',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'lokasi',
        'link_meeting',
        'platform',
        'attendance_code_encrypted',
        'attendance_code_hash',
        'attendance_code_hint',
        'attendance_code_updated_at',
        'reminder_sent_at',
    ];

    protected $hidden = [
        'attendance_code_encrypted',
        'attendance_code_hash',
    ];

    protected $casts = [
        'is_invite_only' => 'boolean',
        'tanggal' => 'date',
        'attendance_code_updated_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
    ];

    public function scopeVisibleToMember($query, User $member)
    {
        return $query->where(function ($q) use ($member) {
            $q->where('is_invite_only', false)
                ->orWhereHas('attendances', fn ($att) => $att->where('member_id', $member->id));
        });
    }

    protected static function booted(): void
    {
        static::creating(function (self $training) {
            if (blank($training->session_code)) {
                $training->session_code = self::generateNextSessionCode();
            } else {
                $training->session_code = self::normalizeSessionCode($training->session_code);
            }
        });
    }

    public static function formatSessionCode(int $number): string
    {
        return '#plth' . str_pad((string) max(1, $number), 2, '0', STR_PAD_LEFT);
    }

    public static function normalizeSessionCode(?string $raw): ?string
    {
        if (! filled($raw)) {
            return null;
        }

        $clean = strtolower(trim($raw));
        if (! str_starts_with($clean, '#')) {
            $clean = '#' . $clean;
        }

        return $clean;
    }

    public static function generateNextSessionCode(): string
    {
        $maxNum = 0;
        $codes = self::whereNotNull('session_code')->pluck('session_code');

        foreach ($codes as $code) {
            if (preg_match('/^#plth(\d+)$/i', (string) $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        if ($maxNum === 0) {
            $maxNum = (int) (self::max('id') ?? 0);
        }

        do {
            $maxNum++;
            $candidate = self::formatSessionCode($maxNum);
        } while (self::where('session_code', $candidate)->exists());

        return $candidate;
    }

    public function getDisplayCodeAttribute(): string
    {
        return $this->session_code ?: self::formatSessionCode((int) $this->id);
    }

    public function scopeSearchTagOrTitle($query, string $search)
    {
        $trimmed = trim($search);
        if ($trimmed === '') {
            return $query;
        }

        $normalizedTag = ltrim($trimmed, '#');

        return $query->where(function ($q) use ($trimmed, $normalizedTag) {
            $q->where('session_code', 'like', "%{$normalizedTag}%")
              ->orWhere('judul', 'like', "%{$trimmed}%")
              ->orWhere('materi', 'like', "%{$trimmed}%");
        });
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(TrainingAttendance::class, 'training_id');
    }

    public function modules(): HasMany
    {
        return $this->hasMany(TrainingModule::class, 'training_id');
    }

    public function isOffline(): bool
    {
        return $this->tipe === 'offline';
    }

    public function isOnline(): bool
    {
        return $this->tipe === 'online';
    }

    public static function normalizeAttendanceCode(string $rawCode): string
    {
        return mb_strtoupper(trim($rawCode));
    }

    public static function digestAttendanceCode(int $trainingId, string $normalizedCode): string
    {
        return hash_hmac('sha256', $trainingId . ':' . $normalizedCode, (string) config('app.key'));
    }

    public static function generateUniqueAttendanceCode(): string
    {
        $alphabet = self::CODE_ALPHABET;
        $max = strlen($alphabet) - 1;
        $existingPlain = self::whereNotNull('attendance_code_encrypted')
            ->get()
            ->map(fn (self $t) => $t->decryptAttendanceCode())
            ->filter()
            ->all();

        for ($attempt = 0; $attempt < 15; $attempt++) {
            $chars = '';
            for ($i = 0; $i < 6; $i++) {
                $chars .= $alphabet[random_int(0, $max)];
            }
            $code = 'SES-' . substr($chars, 0, 4) . '-' . substr($chars, 4, 2);
            if (! in_array($code, $existingPlain, true)) {
                return $code;
            }
        }

        return 'SES-' . strtoupper(bin2hex(random_bytes(3)));
    }

    public static function maskAttendanceCodeHint(string $normalizedCode): string
    {
        $len = mb_strlen($normalizedCode);
        if ($len <= 4) {
            return str_repeat('*', $len);
        }

        return mb_substr($normalizedCode, 0, 2) . str_repeat('*', max(4, $len - 4)) . mb_substr($normalizedCode, -2);
    }

    public function setAttendanceCode(string $rawCode): void
    {
        $normalized = self::normalizeAttendanceCode($rawCode);

        $this->update([
            'attendance_code_encrypted' => Crypt::encryptString($normalized),
            'attendance_code_hash' => self::digestAttendanceCode($this->id, $normalized),
            'attendance_code_hint' => self::maskAttendanceCodeHint($normalized),
            'attendance_code_updated_at' => now(),
        ]);
    }

    public static function isCodeUsedByOtherSession(string $rawCode, ?int $excludeTrainingId = null): bool
    {
        $normalized = self::normalizeAttendanceCode($rawCode);

        return self::query()
            ->when($excludeTrainingId, fn ($q) => $q->where('id', '!=', $excludeTrainingId))
            ->whereNotNull('attendance_code_encrypted')
            ->get()
            ->contains(fn (self $other) => $other->decryptAttendanceCode() === $normalized);
    }

    /**
     * Guarantee each training session has its own unique encrypted attendance code.
     */
    public function ensureAttendanceCode(): string
    {
        $existing = $this->decryptAttendanceCode();
        if (filled($existing) && filled($this->attendance_code_hash)) {
            return $existing;
        }

        $code = self::generateUniqueAttendanceCode();
        $this->setAttendanceCode($code);

        return $code;
    }

    public function decryptAttendanceCode(): ?string
    {
        if (! $this->attendance_code_encrypted) {
            return null;
        }

        try {
            return Crypt::decryptString($this->attendance_code_encrypted);
        } catch (DecryptException) {
            return null;
        }
    }

    public function verifyAttendanceCode(?string $candidate): bool
    {
        if (! filled($candidate) || ! $this->attendance_code_hash) {
            return false;
        }

        $normalized = self::normalizeAttendanceCode($candidate);
        $digest = self::digestAttendanceCode($this->id, $normalized);

        return hash_equals($this->attendance_code_hash, $digest);
    }
}
