<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SafeFileService
{
    public static function sanitizeFilename(string $rawName, string $fallbackName = 'dokumen.pdf'): string
    {
        $clean = preg_replace('/[^A-Za-z0-9\-_\. ]/', '_', basename($rawName));
        $clean = trim((string) $clean);

        return $clean !== '' ? substr($clean, 0, 180) : $fallbackName;
    }

    /**
     * Store an image after re-encoding via GD when available to strip EXIF metadata and trailing payloads.
     */
    public static function storeReencodedImage(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $ext = 'png';
        }

        if (function_exists('imagecreatefromstring')) {
            $raw = @file_get_contents($file->getRealPath());
            $image = $raw !== false ? @imagecreatefromstring($raw) : false;

            if ($image !== false) {
                $targetExt = ($ext === 'jpeg') ? 'jpg' : $ext;
                $relativePath = trim($directory, '/') . '/' . Str::random(40) . '.' . $targetExt;

                ob_start();
                $encoded = false;
                if ($targetExt === 'png' && function_exists('imagepng')) {
                    imagealphablending($image, false);
                    imagesavealpha($image, true);
                    $encoded = imagepng($image);
                } elseif ($targetExt === 'webp' && function_exists('imagewebp')) {
                    $encoded = imagewebp($image, null, 88);
                } elseif (function_exists('imagejpeg')) {
                    $encoded = imagejpeg($image, null, 88);
                    $relativePath = trim($directory, '/') . '/' . Str::random(40) . '.jpg';
                }
                $bytes = ob_get_clean();
                imagedestroy($image);

                if ($encoded && is_string($bytes) && $bytes !== '') {
                    Storage::disk($disk)->put($relativePath, $bytes);

                    return $relativePath;
                }
            }
        }

        return $file->store($directory, $disk);
    }

    /**
     * Stream a protected file stored on the private local disk (with optional legacy public fallback).
     */
    public static function streamPrivateOrLegacyFile(
        ?string $path,
        string $downloadName,
        string $mimeType,
        bool $download = false
    ): StreamedResponse {
        $disk = null;
        if (filled($path)) {
            if (Storage::disk('local')->exists($path)) {
                $disk = 'local';
            } elseif (Storage::disk('public')->exists($path)) {
                $disk = 'public';
            }
        }

        if ($disk === null) {
            abort(404, 'Berkas tidak ditemukan di penyimpanan server.');
        }

        $safeName = self::sanitizeFilename($downloadName, 'berkas');
        $dispositionType = $download ? HeaderUtils::DISPOSITION_ATTACHMENT : HeaderUtils::DISPOSITION_INLINE;
        $disposition = HeaderUtils::makeDisposition($dispositionType, $safeName, preg_replace('/[^\x20-\x7E]/', '_', $safeName) ?: 'berkas');

        return Storage::disk($disk)->response($path, $safeName, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => $disposition,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
