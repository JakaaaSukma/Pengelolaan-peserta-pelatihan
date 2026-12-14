<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PsikotestAnswer extends Model
{
    protected $fillable = [
        'attempt_id',
        'question_order',
        'question_number',
        'question_group',
        'question_text',
        'expected_display',
        'member_answer',
        'is_correct',
        'answered_at',
    ];

    protected $casts = [
        'question_order' => 'integer',
        'question_number' => 'integer',
        'is_correct' => 'boolean',
        'answered_at' => 'datetime',
    ];

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(PsikotestAttempt::class, 'attempt_id');
    }
}
