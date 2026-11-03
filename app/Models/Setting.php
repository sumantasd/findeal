<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value', 'group', 'label', 'type'];

    /**
     * Get a setting value by key with caching.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        try {
            return Cache::rememberForever('setting_' . $key, function () use ($key, $default) {
                $setting = static::where('key', $key)->first();
                return ($setting && $setting->value !== null && $setting->value !== '') ? $setting->value : $default;
            }) ?? $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /**
     * Set/update a setting value and invalidate its cache.
     */
    public static function set(string $key, ?string $value, string $group = 'general', ?string $label = null): self
    {
        Cache::forget('setting_' . $key);

        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group, 'label' => $label ?? ucfirst(str_replace('_', ' ', $key))]
        );
    }

    /**
     * Clear all cached settings.
     */
    public static function clearCache(): void
    {
        try {
            $keys = static::pluck('key');
            foreach ($keys as $key) {
                Cache::forget('setting_' . $key);
            }
        } catch (\Throwable $e) {
            // Silently ignore if cache clear fails
        }
    }
}
