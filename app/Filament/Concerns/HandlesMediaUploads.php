<?php

namespace App\Filament\Concerns;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;

trait HandlesMediaUploads
{
    /**
     * Reconcile a Filament FileUpload's resulting disk path with a normalized
     * Media record. Filament stores/removes the underlying file itself; this
     * only keeps our `media` table in sync with what is currently on disk.
     */
    protected function syncMediaFromPath(?string $path, ?Media $existingMedia, string $disk = 'public'): ?Media
    {
        if ($path === null) {
            $this->forgetMedia($existingMedia);

            return null;
        }

        if ($existingMedia && $existingMedia->path === $path) {
            return $existingMedia;
        }

        $this->forgetMedia($existingMedia);

        $fileName = basename($path);
        $directory = trim(substr($path, 0, -strlen($fileName)), '/');

        return Media::create([
            'disk' => $disk,
            'directory' => $directory ?: null,
            'file_name' => $fileName,
            'original_name' => $fileName,
            'mime_type' => Storage::disk($disk)->mimeType($path) ?: 'application/octet-stream',
            'extension' => pathinfo($fileName, PATHINFO_EXTENSION) ?: null,
            'file_size' => Storage::disk($disk)->size($path) ?: null,
        ]);
    }

    protected function forgetMedia(?Media $media): void
    {
        if (! $media) {
            return;
        }

        Storage::disk($media->disk)->delete($media->path);
        $media->delete();
    }
}
