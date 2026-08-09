<?php

namespace App\Filament\Resources\AcademicAffiliationResource\Pages;

use App\Filament\Resources\AcademicAffiliationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAcademicAffiliations extends ListRecords
{
    protected static string $resource = AcademicAffiliationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
