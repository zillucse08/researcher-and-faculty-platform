<?php

namespace App\Filament\Widgets;

use App\Models\Person;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $person = Person::owner();

        return [
            Stat::make('Publications', $person?->publications()->count() ?? 0),
            Stat::make('Research Projects', $person?->researchProjects()->count() ?? 0),
            Stat::make('Research Interests', $person?->researchInterests()->count() ?? 0),
            Stat::make('Courses', $person?->courses()->count() ?? 0),
            Stat::make('Awards', $person?->awards()->count() ?? 0),
            Stat::make('Professional Activities', $person?->professionalActivities()->count() ?? 0),
            Stat::make('News Posts', $person?->newsPosts()->count() ?? 0),
            Stat::make('Academic Affiliations', $person?->academicAffiliations()->count() ?? 0),
            Stat::make('Education', $person?->educations()->count() ?? 0),
            Stat::make('Experience', $person?->experiences()->count() ?? 0),
            Stat::make('External Profiles', $person?->externalProfiles()->count() ?? 0),
        ];
    }
}
