<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Award extends Model
{
    use HasFactory;

    protected $fillable = [
        'person_id',
        'title',
        'awarding_organization',
        'award_type',
        'award_date',
        'year',
        'description',
        'external_url',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'award_date' => 'date',
            'year' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
