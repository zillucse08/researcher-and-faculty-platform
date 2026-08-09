<?php

namespace App\Filament\Support;

use App\Models\Media;
use Filament\Forms\Components\BaseFileUpload;
use Illuminate\Support\Facades\Storage;

/**
 * Filament's FileUpload always builds an already-uploaded file's preview
 * URL as Storage::disk($disk)->url($path) internally -- it has no idea our
 * Media table exists, so changing Media::getUrlAttribute() alone has no
 * effect here. This overrides that URL generation (via ->getUploadedFileUsing())
 * to route through MediaController instead, which is what actually fixes
 * the CORS-blocked "Waiting for size" preview (see MediaController's
 * docblock for the full explanation).
 */
class FilamentMediaResolver
{
    /**
     * @param  string | array<string, string> | null  $storedFileNames
     * @return array{name: string, size: int, type: ?string, url: string}|null
     */
    public static function resolve(BaseFileUpload $component, string $file, string|array|null $storedFileNames): ?array
    {
        $disk = $component->getDiskName();
        $directory = dirname($file);

        if ($directory === '.') {
            $directory = null;
        }

        $fileName = basename($file);

        $media = Media::query()
            ->where('disk', $disk)
            ->where('directory', $directory)
            ->where('file_name', $fileName)
            ->first();

        $name = ($component->isMultiple() ? ($storedFileNames[$file] ?? null) : $storedFileNames) ?? $fileName;

        return [
            'name' => $name,
            'size' => $media?->file_size ?? 0,
            'type' => $media?->mime_type,
            'url' => $media?->url ?? Storage::disk($disk)->url($file),
        ];
    }
}
