<?php

namespace App\Filament\Resources\NewsPostResource\Pages;

use App\Filament\Concerns\HandlesMediaUploads;
use App\Filament\Resources\NewsPostResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNewsPost extends CreateRecord
{
    use HandlesMediaUploads;

    protected static string $resource = NewsPostResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $imageMedia = $this->syncMediaFromPath($data['featured_image_path'] ?? null, null);
        unset($data['featured_image_path']);
        $data['featured_image_media_id'] = $imageMedia?->id;

        return $data;
    }
}
