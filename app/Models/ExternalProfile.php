<?php

namespace App\Models;

use App\Enums\ExternalProfilePlatform;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExternalProfile extends Model
{
    protected $fillable = [
        'person_id',
        'platform',
        'label',
        'url',
        'username',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'platform' => ExternalProfilePlatform::class,
            'is_visible' => 'boolean',
        ];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
