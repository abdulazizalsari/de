<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'name_ar', 'slug', 'eyebrow', 'eyebrow_ar', 'summary', 'summary_ar',
        'description', 'description_ar', 'features', 'features_ar', 'image', 'image_alt', 'image_alt_ar', 'status',
        'seo_title', 'seo_title_ar', 'seo_description', 'seo_description_ar',
        'is_featured', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'features_ar' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function localized(string $field): mixed
    {
        return app()->isLocale('ar') ? ($this->{$field.'_ar'} ?: $this->{$field}) : $this->{$field};
    }

    public function demoRequests()
    {
        return $this->hasMany(DemoRequest::class);
    }
}
