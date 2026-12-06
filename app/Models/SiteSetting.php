<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'label',
        'type',
        'value',
        'sort_order',
    ];

    public static function allMap(): array
    {
        try {
            if (! Schema::hasTable('site_settings')) {
                return [];
            }

            return Cache::rememberForever('site_settings_map', function () {
                return static::query()->pluck('value', 'key')->toArray();
            });
        } catch (\Throwable) {
            return [];
        }
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $map = static::allMap();

        return array_key_exists($key, $map) && $map[$key] !== null
            ? $map[$key]
            : $default;
    }

    public static function clearCache(): void
    {
        Cache::forget('site_settings_map');
    }
}
