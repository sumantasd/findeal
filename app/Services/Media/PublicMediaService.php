<?php

namespace App\Services\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PublicMediaService
{
    /**
     * Store a public CMS file on Laravel's `public` disk and return both disk path and `/storage/...` URL.
     *
     * @return array{disk_path: string, url: string}
     */
    public static function storeCmsFile(UploadedFile $file, string $directory = 'uploads/cms'): array
    {
        $cleanDir = trim($directory, '/');
        $diskPath = Storage::disk('public')->putFile($cleanDir, $file);

        $rawUrl = Storage::disk('public')->url($diskPath);
        $parsedPath = parse_url($rawUrl, PHP_URL_PATH);
        $publicUrl = $parsedPath ?: ('/storage/' . ltrim($diskPath, '/'));
        $publicUrl = self::collapseDoubleStoragePrefix($publicUrl);

        return [
            'disk_path' => $diskPath,
            'url'       => $publicUrl,
        ];
    }

    /**
     * Delete a previously uploaded public CMS file (supports both `/storage/...` and legacy `/uploads/...`).
     */
    public static function deletePublicFile(?string $pathOrUrl): void
    {
        if (!$pathOrUrl) {
            return;
        }

        $path = parse_url($pathOrUrl, PHP_URL_PATH) ?: $pathOrUrl;
        $path = self::collapseDoubleStoragePrefix($path);
        $trimmed = ltrim($path, '/');

        if (str_starts_with($trimmed, 'storage/')) {
            $diskRelative = ltrim(substr($trimmed, strlen('storage/')), '/');
            if ($diskRelative !== '' && Storage::disk('public')->exists($diskRelative)) {
                Storage::disk('public')->delete($diskRelative);
            }
            return;
        }

        if (str_starts_with($trimmed, 'uploads/')) {
            if (Storage::disk('public')->exists($trimmed)) {
                Storage::disk('public')->delete($trimmed);
            }

            $uploadsRoot = realpath(public_path('uploads'));
            $fullPath = realpath(public_path($trimmed));
            if ($uploadsRoot && $fullPath && str_starts_with($fullPath, $uploadsRoot) && is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    /**
     * Resolve any stored CMS path (new `/storage/...`, legacy `/uploads/...`, static `/images/...`, or external URL)
     * with existence verification and graceful fallback.
     */
    public static function resolve(?string $pathOrUrl, ?string $fallback = null): ?string
    {
        $fallbackUrl = $fallback ? self::normalizeStaticFallback($fallback) : null;

        if (!$pathOrUrl || trim($pathOrUrl) === '') {
            return $fallbackUrl;
        }

        $trimmedInput = trim($pathOrUrl);

        if (preg_match('#^https?://#i', $trimmedInput)) {
            $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
            $urlHost = parse_url($trimmedInput, PHP_URL_HOST);
            $urlPath = parse_url($trimmedInput, PHP_URL_PATH) ?: '';

            if ($appHost && $urlHost && strcasecmp($appHost, $urlHost) === 0 && str_contains($urlPath, '/storage/')) {
                $trimmedInput = $urlPath;
            } else {
                return $trimmedInput;
            }
        }

        $normalized = self::collapseDoubleStoragePrefix($trimmedInput);
        $trimmed = ltrim($normalized, '/');

        if (str_starts_with($trimmed, 'storage/')) {
            $diskRelative = ltrim(substr($trimmed, strlen('storage/')), '/');
            if ($diskRelative !== '' && Storage::disk('public')->exists($diskRelative)) {
                return '/storage/' . $diskRelative;
            }
            return $fallbackUrl;
        }

        if (str_starts_with($trimmed, 'uploads/')) {
            if (Storage::disk('public')->exists($trimmed)) {
                return '/storage/' . $trimmed;
            }
            if (is_file(public_path($trimmed))) {
                return '/' . $trimmed;
            }
            return $fallbackUrl;
        }

        if (is_file(public_path($trimmed))) {
            return '/' . $trimmed;
        }

        return $fallbackUrl;
    }

    private static function collapseDoubleStoragePrefix(string $path): string
    {
        return (string) preg_replace('#^(/storage)+/#', '/storage/', $path);
    }

    private static function normalizeStaticFallback(string $fallback): string
    {
        if (preg_match('#^https?://#i', $fallback)) {
            return $fallback;
        }

        return '/' . ltrim($fallback, '/');
    }
}
