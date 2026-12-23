<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberDeletionHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_user_id',
        'member_name',
        'member_email',
        'code_reff',
        'no_hp',
        'nik',
        'alamat',
        'pendidikan',
        'tahap_terakhir',
        'status_penempatan',
        'member_registered_at',
        'member_snapshot',
        'deleted_by_type',
        'deleted_by_user_id',
        'deleted_by_name',
        'ip_address',
        'user_agent',
        'alasan',
        'deleted_at',
    ];

    protected $casts = [
        'member_snapshot' => 'array',
        'member_registered_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by_user_id');
    }

    public function isSystemDeletion(): bool
    {
        return $this->deleted_by_type === 'sistem';
    }
}
