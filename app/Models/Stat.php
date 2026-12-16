<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Stat extends Model
{
    protected $fillable = ['value', 'label', 'label_ar', 'icon', 'sort_order', 'is_enabled'];

    protected $casts = ['is_enabled' => 'boolean'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('de.home.stats'));
        static::deleted(fn () => Cache::forget('de.home.stats'));
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_enabled', true)->orderBy('sort_order')->orderBy('id')->limit(4);
    }

    public function localizedLabel(): ?string
    {
        return app()->isLocale('ar') ? ($this->label_ar ?: $this->label) : $this->label;
    }

    public function localizedValue(): string
    {
        return app()->isLocale('ar') ? strtr((string) $this->value, ['0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩']) : (string) $this->value;
    }
}
