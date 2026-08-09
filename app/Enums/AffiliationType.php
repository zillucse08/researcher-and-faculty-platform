<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AffiliationType: string implements HasLabel
{
    case AcademicAppointment = 'academic_appointment';
    case ResearchAffiliation = 'research_affiliation';
    case LeadershipRole = 'leadership_role';
    case VisitingPosition = 'visiting_position';
    case IndustryAffiliation = 'industry_affiliation';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::AcademicAppointment => 'Academic Appointment',
            self::ResearchAffiliation => 'Research Affiliation',
            self::LeadershipRole => 'Leadership Role',
            self::VisitingPosition => 'Visiting Position',
            self::IndustryAffiliation => 'Industry Affiliation',
            self::Other => 'Other',
        };
    }
}
