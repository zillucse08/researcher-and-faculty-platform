<?php

namespace App\Models;

use App\Enums\ProfessionalActivityType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfessionalActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'person_id',
        'activity_type',
        'title',
        'organization',
        'role',
        'location',
        'start_date',
        'end_date',
        'event_date',
        'description',
        'external_url',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'activity_type' => ProfessionalActivityType::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'event_date' => 'date',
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
