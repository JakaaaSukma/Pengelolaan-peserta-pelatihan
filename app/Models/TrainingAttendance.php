<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_id',
        'member_id',
        'status_kehadiran',
        'nilai',
        'catatan',
        'reschedule_reason',
        'reschedule_requested_at',
        'rejection_reason',
        'rejected_at',
        'checked_in_at',
    ];

    protected $casts = [
        'reschedule_requested_at' => 'datetime',
        'rejected_at' => 'datetime',
        'checked_in_at' => 'datetime',
    ];

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class, 'training_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }
}

