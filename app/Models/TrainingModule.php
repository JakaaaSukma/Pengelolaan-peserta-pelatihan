<?php

namespace App\Models;

use App\Services\SafeFileService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TrainingModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'trainer_id',
        'training_id',
        'judul',
        'deskripsi',
        'kategori',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'downloads_count',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'downloads_count' => 'integer',
    ];

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class, 'training_id');
    }

    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }
        return $bytes . ' B';
    }

    public function resolvedMimeType(): string
    {
        return match (strtolower((string) $this->file_type)) {
            'pdf' => 'application/pdf',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            default => 'application/octet-stream',
        };
    }

    public function hasStoredFile(): bool
    {
        return filled($this->file_path)
            && (Storage::disk('local')->exists($this->file_path) || Storage::disk('public')->exists($this->file_path));
    }

    public function streamFile(bool $download = false): StreamedResponse
    {
        $fallbackExt = strtolower((string) ($this->file_type ?: 'pdf'));

        return SafeFileService::streamPrivateOrLegacyFile(
            $this->file_path,
            $this->file_name ?: ('modul-' . $this->id . '.' . $fallbackExt),
            $this->resolvedMimeType(),
            $download
        );
    }

    public function isPdf(): bool
    {
        return strtolower($this->file_type) === 'pdf';
    }

    public function isPpt(): bool
    {
        return in_array(strtolower($this->file_type), ['ppt', 'pptx']);
    }

    public function getIconAttribute(): string
    {
        return $this->isPdf() ? 'picture_as_pdf' : 'co_present';
    }
}

