<?php

namespace App\Filament\Resources\AcademicAffiliationResource\Pages;

use App\Filament\Resources\AcademicAffiliationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAcademicAffiliation extends EditRecord
{
    protected static string $resource = AcademicAffiliationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
