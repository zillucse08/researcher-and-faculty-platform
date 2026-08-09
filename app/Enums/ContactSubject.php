<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ContactSubject: string implements HasLabel
{
    case GeneralInquiry = 'general_inquiry';
    case Collaboration = 'collaboration';
    case SpeakingInvitation = 'speaking_invitation';
    case StudentInquiry = 'student_inquiry';
    case Media = 'media';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::GeneralInquiry => 'General Inquiry',
            self::Collaboration => 'Research Collaboration',
            self::SpeakingInvitation => 'Speaking Invitation',
            self::StudentInquiry => 'Student Inquiry',
            self::Media => 'Media Inquiry',
            self::Other => 'Other',
        };
    }
}
