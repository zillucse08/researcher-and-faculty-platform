<?php

namespace App\Models;

use App\Enums\AffiliationType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicAffiliation extends Model
{
    protected $fillable = [
        'person_id',
        'title',
        'organization',
        'department_or_unit',
        'affiliation_type',
        'start_date',
        'end_date',
        'is_current',
        'is_primary',
        'sort_order',
        'website_url',
    ];

    protected function casts(): array
    {
        return [
            'affiliation_type' => AffiliationType::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'is_primary' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $affiliation): void {
            if ($affiliation->is_primary) {
                static::query()
                    ->where('person_id', $affiliation->person_id)
                    ->when($affiliation->exists, fn ($query) => $query->whereKeyNot($affiliation->getKey()))
                    ->update(['is_primary' => false]);
            }
        });
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function scopeCurrent($query)
    {
        return $query->where('is_current', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
