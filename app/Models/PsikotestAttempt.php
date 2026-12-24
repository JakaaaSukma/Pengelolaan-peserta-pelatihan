<?php

namespace App\Models;

use App\Services\ButaWarnaBank;
use App\Services\MatematikaDasarBank;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class PsikotestAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'test_type',
        'status',
        'total_questions',
        'answered_count',
        'correct_count',
        'wrong_count',
        'unanswered_count',
        'score_percentage',
        'meta_json',
        'duration_seconds',
        'started_at',
        'expires_at',
        'submitted_at',
    ];

    protected $casts = [
        'total_questions' => 'integer',
        'answered_count' => 'integer',
        'correct_count' => 'integer',
        'wrong_count' => 'integer',
        'unanswered_count' => 'integer',
        'score_percentage' => 'float',
        'meta_json' => 'array',
        'duration_seconds' => 'integer',
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(PsikotestAnswer::class, 'attempt_id')->orderBy('question_order');
    }

    public function remainingSeconds(): int
    {
        if ($this->status !== 'in_progress' || ! $this->expires_at) {
            return 0;
        }

        return max(0, $this->expires_at->timestamp - now()->timestamp);
    }

    public function isTimeExpired(): bool
    {
        return $this->expires_at && now()->timestamp >= $this->expires_at->timestamp;
    }

    /**
     * Automatically close and grade the attempt when time runs out.
     */
    public function syncExpirationIfNeeded(): bool
    {
        if ($this->status === 'in_progress' && $this->isTimeExpired()) {
            $this->finalize('expired');

            return true;
        }

        return false;
    }

    /**
     * Grade all questions and lock the attempt.
     */
    public function finalize(string $status = 'submitted'): self
    {
        return DB::transaction(function () use ($status) {
            $locked = self::whereKey($this->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'in_progress') {
                return $locked;
            }

            $answers = $locked->answers()->get();
            $answered = 0;
            $correct = 0;
            $wrong = 0;
            $unanswered = 0;

            foreach ($answers as $ans) {
                $eval = $locked->test_type === 'buta_warna'
                    ? ButaWarnaBank::evaluateAnswer($ans->question_number, $ans->member_answer)
                    : MatematikaDasarBank::evaluateAnswer($ans->question_number, $ans->member_answer);
                $ans->is_correct = $eval;
                $ans->save();

                if ($eval === null) {
                    $unanswered++;
                } elseif ($eval === true) {
                    $answered++;
                    $correct++;
                } else {
                    $answered++;
                    $wrong++;
                }
            }

            $total = max(1, $answers->count());
            $scorePct = round(($correct / $total) * 100, 2);

            $locked->update([
                'status' => $status,
                'answered_count' => $answered,
                'correct_count' => $correct,
                'wrong_count' => $wrong,
                'unanswered_count' => $unanswered,
                'score_percentage' => $scorePct,
                'submitted_at' => $status === 'expired' ? $locked->expires_at : now(),
            ]);

            $this->refresh();

            return $this;
        });
    }
}
