<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Person extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'display_name',
        'professional_title',
        'headline',
        'short_bio',
        'biography',
        'profile_photo_media_id',
        'email',
        'phone',
        'office_location',
        'department_text',
        'website_url',
        'cv_media_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function profilePhoto(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'profile_photo_media_id');
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cv_media_id');
    }

    public function academicAffiliations(): HasMany
    {
        return $this->hasMany(AcademicAffiliation::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(Education::class);
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class);
    }

    public function researchInterests(): HasMany
    {
        return $this->hasMany(ResearchInterest::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }

    public function researchProjects(): HasMany
    {
        return $this->hasMany(ResearchProject::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function awards(): HasMany
    {
        return $this->hasMany(Award::class);
    }

    public function professionalActivities(): HasMany
    {
        return $this->hasMany(ProfessionalActivity::class);
    }

    public function newsPosts(): HasMany
    {
        return $this->hasMany(NewsPost::class);
    }

    public function externalProfiles(): HasMany
    {
        return $this->hasMany(ExternalProfile::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * V1 targets a single academic owner. This returns that person without
     * forcing every admin form to expose a person picker. Only the id is
     * cached (not the model itself -- caching whole Eloquent models via a
     * persistent store like `database` serializes them with PHP's native
     * serialize(), which can come back as __PHP_Incomplete_Class); the
     * actual row is always fetched fresh by primary key. PersonObserver
     * clears the cache on any save/delete.
     */
    public static function owner(): ?self
    {
        $id = Cache::rememberForever('site.owner.id', fn () => static::query()->oldest('id')->value('id'));

        return $id ? static::find($id) : null;
    }
}
