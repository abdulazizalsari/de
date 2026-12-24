<?php

namespace App\Models;

use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    protected $fillable = [
        'title', 'title_ar', 'slug', 'icon', 'summary', 'summary_ar',
        'problem', 'problem_ar', 'solution', 'solution_ar', 'example', 'example_ar', 'audience', 'audience_ar',
        'content', 'content_ar', 'image',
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

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (is_file(public_path($this->image))) {
            return asset($this->image);
        }

        return Storage::disk('public')->exists($this->image)
            ? Storage::disk('public')->url($this->image)
            : null;
    }
}
