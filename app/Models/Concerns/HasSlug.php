<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function (self $model): void {
            if (blank($model->slug)) {
                $model->slug = $model->makeUniqueSlug();
            }
        });
    }

    protected function slugSourceColumn(): string
    {
        return 'title';
    }

    protected function makeUniqueSlug(): string
    {
        $base = Str::slug($this->{$this->slugSourceColumn()});
        $slug = $base;
        $suffix = 1;

        while (
            static::query()
                ->where('person_id', $this->person_id)
                ->where('slug', $slug)
                ->exists()
        ) {
            $suffix++;
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }
}
