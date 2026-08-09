<?php

namespace App\Filament\Resources\PublicationResource\Pages;

use App\Filament\Concerns\HandlesMediaUploads;
use App\Filament\Resources\PublicationResource;
use App\Filament\Resources\PublicationResource\Concerns\SyncsPublicationAuthors;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Carbon;

class CreatePublication extends CreateRecord
{
    use HandlesMediaUploads;
    use SyncsPublicationAuthors;

    protected static string $resource = PublicationResource::class;

    protected array $pendingAuthors = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->pendingAuthors = $data['authors'] ?? [];
        unset($data['authors']);

        $pdfMedia = $this->syncMediaFromPath($data['pdf_path'] ?? null, null);
        unset($data['pdf_path']);
        $data['pdf_media_id'] = $pdfMedia?->id;

        if (blank($data['publication_year'] ?? null) && filled($data['publication_date'] ?? null)) {
            $data['publication_year'] = Carbon::parse($data['publication_date'])->year;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->syncAuthorsFromRepeaterState($this->record, $this->pendingAuthors);
    }
}
