<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Publication extends Model
{
    use HasFactory;
    use HasSlug;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected $fillable = [
        'person_id',
        'publication_type',
        'title',
        'slug',
        'abstract',
        'journal_name',
        'conference_name',
        'publisher',
        'volume',
        'issue',
        'pages',
        'publication_date',
        'publication_year',
        'doi',
        'citation_text',
        'external_url',
        'pdf_media_id',
        'status',
        'is_featured',
        'sort_order',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'publication_type' => PublicationType::class,
            'status' => ContentStatus::class,
            'publication_date' => 'date',
            'publication_year' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function pdf(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'pdf_media_id');
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'publication_authors')
            ->using(PublicationAuthor::class)
            ->withPivot(['author_order', 'author_role', 'is_corresponding'])
            ->orderByPivot('author_order')
            ->withTimestamps();
    }

    public function researchProjects(): BelongsToMany
    {
        return $this->belongsToMany(ResearchProject::class, 'publication_research_project');
    }

    public function scopePublished($query)
    {
        return $query->where('status', ContentStatus::Published);
    }

    public function authorNamesList(): string
    {
        return $this->authors->pluck('display_name')->join(', ', ' & ');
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
