<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ProfessionalActivityType: string implements HasLabel
{
    case Membership = 'membership';
    case EditorialRole = 'editorial_role';
    case ReviewerRole = 'reviewer_role';
    case ConferenceService = 'conference_service';
    case InvitedTalk = 'invited_talk';
    case Workshop = 'workshop';
    case ProfessionalLeadership = 'professional_leadership';
    case AcademicService = 'academic_service';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::Membership => 'Membership',
            self::EditorialRole => 'Editorial Role',
            self::ReviewerRole => 'Reviewer Role',
            self::ConferenceService => 'Conference Service',
            self::InvitedTalk => 'Invited Talk',
            self::Workshop => 'Workshop',
            self::ProfessionalLeadership => 'Professional Leadership',
            self::AcademicService => 'Academic Service',
            self::Other => 'Other',
        };
    }
}
