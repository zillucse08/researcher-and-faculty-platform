<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
    ];

    /**
     * Only the plain [value, type] pair is cached, not the Eloquent model
     * itself -- see the note on Person::owner() for why caching whole
     * models via a persistent store is unsafe.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $cached = Cache::rememberForever("site_setting.{$key}", function () use ($key) {
            $setting = static::query()->where('key', $key)->first();

            return $setting ? ['value' => $setting->value, 'type' => $setting->type] : null;
        });

        if (! $cached) {
            return $default;
        }

        return match ($cached['type']) {
            'boolean' => filter_var($cached['value'], FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $cached['value'],
            'json' => json_decode($cached['value'], true),
            default => $cached['value'],
        };
    }

    public static function set(string $key, mixed $value, string $type = 'string'): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $type === 'json' ? json_encode($value) : $value,
                'type' => $type,
            ]
        );

        Cache::forget("site_setting.{$key}");
    }
}
