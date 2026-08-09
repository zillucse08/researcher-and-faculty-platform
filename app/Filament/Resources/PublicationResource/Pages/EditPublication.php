<?php

namespace App\Filament\Resources\PublicationResource\Pages;

use App\Filament\Concerns\HandlesMediaUploads;
use App\Filament\Resources\PublicationResource;
use App\Filament\Resources\PublicationResource\Concerns\SyncsPublicationAuthors;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Carbon;

class EditPublication extends EditRecord
{
    use HandlesMediaUploads;
    use SyncsPublicationAuthors;

    protected static string $resource = PublicationResource::class;

    protected array $pendingAuthors = [];

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['pdf_path'] = $this->record->pdf?->path;

        $data['authors'] = $this->record->authors()->get()->map(fn ($author) => [
            'author_id' => $author->id,
            'author_role' => $author->pivot->author_role,
            'is_corresponding' => (bool) $author->pivot->is_corresponding,
        ])->all();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->pendingAuthors = $data['authors'] ?? [];
        unset($data['authors']);

        $pdfMedia = $this->syncMediaFromPath($data['pdf_path'] ?? null, $this->record->pdf);
        unset($data['pdf_path']);
        $data['pdf_media_id'] = $pdfMedia?->id;

        if (blank($data['publication_year'] ?? null) && filled($data['publication_date'] ?? null)) {
            $data['publication_year'] = Carbon::parse($data['publication_date'])->year;
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $this->syncAuthorsFromRepeaterState($this->record, $this->pendingAuthors);
    }
}
