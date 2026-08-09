<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Author extends Model
{
    protected $fillable = [
        'given_name',
        'family_name',
        'display_name',
        'orcid',
        'affiliation',
    ];

    public function publications(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class, 'publication_authors')
            ->using(PublicationAuthor::class)
            ->withPivot(['author_order', 'author_role', 'is_corresponding'])
            ->orderByPivot('author_order')
            ->withTimestamps();
    }
}
