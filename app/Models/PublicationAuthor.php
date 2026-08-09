<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PublicationAuthor extends Pivot
{
    protected $table = 'publication_authors';

    protected function casts(): array
    {
        return [
            'author_order' => 'integer',
            'is_corresponding' => 'boolean',
        ];
    }
}
