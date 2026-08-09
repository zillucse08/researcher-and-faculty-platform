<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ExternalProfilePlatform: string implements HasLabel
{
    case LinkedIn = 'linkedin';
    case GoogleScholar = 'google_scholar';
    case Orcid = 'orcid';
    case ResearchGate = 'researchgate';
    case Scopus = 'scopus';
    case WebOfScience = 'web_of_science';
    case GitHub = 'github';
    case InstitutionalProfile = 'institutional_profile';
    case PersonalWebsite = 'personal_website';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::LinkedIn => 'LinkedIn',
            self::GoogleScholar => 'Google Scholar',
            self::Orcid => 'ORCID',
            self::ResearchGate => 'ResearchGate',
            self::Scopus => 'Scopus',
            self::WebOfScience => 'Web of Science',
            self::GitHub => 'GitHub',
            self::InstitutionalProfile => 'Institutional Profile',
            self::PersonalWebsite => 'Personal Website',
            self::Other => 'Other',
        };
    }
}
