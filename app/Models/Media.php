<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'disk',
        'directory',
        'file_name',
        'original_name',
        'mime_type',
        'extension',
        'file_size',
        'alt_text',
        'title',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }

    public function getPathAttribute(): string
    {
        return trim($this->directory.'/'.$this->file_name, '/');
    }

    /**
     * Routed through MediaController rather than the disk's own URL so the
     * request always reaches Laravel (needed to attach an
     * Access-Control-Allow-Origin header -- see MediaController) and so
     * public URLs stay stable if the underlying disk ever changes (e.g. to
     * S3).
     */
    public function getUrlAttribute(): string
    {
        return route('media.show', $this);
    }
}
