<?php

namespace App\Filament\Resources\ProfessionalActivityResource\Pages;

use App\Filament\Resources\ProfessionalActivityResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProfessionalActivity extends EditRecord
{
    protected static string $resource = ProfessionalActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
