<?php

namespace App\Filament\Resources\ProfessionalActivityResource\Pages;

use App\Filament\Resources\ProfessionalActivityResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProfessionalActivities extends ListRecords
{
    protected static string $resource = ProfessionalActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
