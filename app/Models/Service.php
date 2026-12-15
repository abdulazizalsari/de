<?php

namespace App\Models;

use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    protected $fillable = [
        'title', 'title_ar', 'slug', 'icon', 'summary', 'summary_ar', 'content', 'content_ar', 'image',
        'seo_title', 'seo_title_ar', 'seo_description', 'seo_description_ar',
        'is_featured', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_published' => 'boolean'];
    }

    public function localized(string $field): mixed
    {
        return app()->isLocale('ar') ? ($this->{$field.'_ar'} ?: $this->{$field}) : $this->{$field};
    }
}
