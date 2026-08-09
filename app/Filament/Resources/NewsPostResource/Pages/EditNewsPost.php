<?php

namespace App\Filament\Resources\NewsPostResource\Pages;

use App\Filament\Concerns\HandlesMediaUploads;
use App\Filament\Resources\NewsPostResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNewsPost extends EditRecord
{
    use HandlesMediaUploads;

    protected static string $resource = NewsPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['featured_image_path'] = $this->record->featuredImage?->path;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $imageMedia = $this->syncMediaFromPath($data['featured_image_path'] ?? null, $this->record->featuredImage);
        unset($data['featured_image_path']);
        $data['featured_image_media_id'] = $imageMedia?->id;

        return $data;
    }
}
