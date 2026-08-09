<?php

namespace App\Filament\Resources\ResearchInterestResource\Pages;

use App\Filament\Resources\ResearchInterestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResearchInterest extends EditRecord
{
    protected static string $resource = ResearchInterestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
