<?php

namespace App\Filament\Resources\ExternalProfileResource\Pages;

use App\Filament\Resources\ExternalProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExternalProfile extends EditRecord
{
    protected static string $resource = ExternalProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
