<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Translation extends Model
{
    protected $fillable = ['locale', 'group', 'key', 'value'];

    /**
     * Get all translations for a locale, cached forever until cleared.
     */
    public static function getForLocale(string $locale): array
    {
        try {
            return Cache::rememberForever("translations.{$locale}", function () use ($locale) {
                return static::where('locale', $locale)
                    ->get(['group', 'key', 'value'])
                    ->mapWithKeys(fn ($t) => ["{$t->group}.{$t->key}" => $t->value])
                    ->toArray();
            });
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Clear the cached translations for a locale.
     */
    public static function clearCache(string $locale): void
    {
        Cache::forget("translations.{$locale}");
    }
}
