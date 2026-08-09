<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ResearchProject extends Model
{
    use HasFactory;
    use HasSlug;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected $fillable = [
        'person_id',
        'title',
        'slug',
        'summary',
        'description',
        'research_area',
        'role',
        'institution',
        'funding_organization',
        'funding_information',
        'start_date',
        'end_date',
        'status',
        'outcomes',
        'external_url',
        'is_featured',
        'sort_order',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function publications(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class, 'publication_research_project');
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
