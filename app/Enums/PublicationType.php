<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PublicationType: string implements HasLabel
{
    case JournalArticle = 'journal_article';
    case ConferencePaper = 'conference_paper';
    case BookChapter = 'book_chapter';
    case Book = 'book';
    case TechnicalReport = 'technical_report';
    case Patent = 'patent';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::JournalArticle => 'Journal Article',
            self::ConferencePaper => 'Conference Paper',
            self::BookChapter => 'Book Chapter',
            self::Book => 'Book',
            self::TechnicalReport => 'Technical Report',
            self::Patent => 'Patent',
            self::Other => 'Other',
        };
    }
}
