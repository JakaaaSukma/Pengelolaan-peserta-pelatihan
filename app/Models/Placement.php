<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Placement extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'perusahaan',
        'posisi',
        'tanggal_mulai',
        'status',
        'rejection_reason',
        'rejected_at',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'rejected_at' => 'datetime',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }
}

