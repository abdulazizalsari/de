<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'group'];

    public const EFFECTS = ['desktop_cursor', 'mobile_touchfx'];

    public static function publicOptions(): array
    {
        return Cache::rememberForever('de.public.options', function () {
            $options = self::whereIn('key', [
                ...self::EFFECTS, 'phone', 'whatsapp', 'location', 'email', 'instagram', 'facebook',
                'linkedin', 'youtube', 'privacy_url', 'terms_url', 'privacy_url_ar', 'terms_url_ar',
            ])->pluck('value', 'key')->all();
            foreach (self::EFFECTS as $key) {
                $options[$key] = filter_var($options[$key] ?? true, FILTER_VALIDATE_BOOLEAN);
            }

            return $options;
        });
    }

    public static function saveEffects(bool $cursor, bool $touch): void
    {
        foreach (array_combine(self::EFFECTS, [$cursor, $touch]) as $key => $state) {
            self::updateOrCreate(['key' => $key], [
                'value' => $state ? '1' : '0', 'type' => 'boolean', 'group' => 'Pointer effects',
            ]);
        }
    }

    protected static function booted(): void
    {
        $forgetToggle = static function (self $setting): void {
            Cache::forget('de.public.options');
            if (in_array('homepage_stats_enabled', [$setting->key, $setting->getOriginal('key')], true)) {
                Cache::forget('de.home.stats.enabled');
            }
        };
        static::saved($forgetToggle);
        static::deleted($forgetToggle);
    }
}
