<?php

namespace App\Filament\Resources\ResearchInterestResource\Pages;

use App\Filament\Resources\ResearchInterestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResearchInterests extends ListRecords
{
    protected static string $resource = ResearchInterestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
