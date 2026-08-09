<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    /**
     * Streams a media file through Laravel rather than relying on the
     * public disk being served as a static file. Filament's FileUpload
     * fetches already-uploaded files in explicit CORS mode to render their
     * preview thumbnail, which the browser blocks without an
     * Access-Control-Allow-Origin header -- and neither `php artisan serve`
     * nor a typical Nginx `try_files` block ever routes a real static file
     * (which public/storage's symlink target is) through PHP, so no
     * middleware or config can attach that header to it. Routing through
     * this controller guarantees the request always reaches Laravel.
     */
    public function show(Media $media): StreamedResponse
    {
        return Storage::disk($media->disk)->response($media->path, $media->original_name, [
            'Access-Control-Allow-Origin' => '*',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
