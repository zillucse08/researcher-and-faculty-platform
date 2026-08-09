<?php

namespace App\Filament\Resources\ExternalProfileResource\Pages;

use App\Filament\Resources\ExternalProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListExternalProfiles extends ListRecords
{
    protected static string $resource = ExternalProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
