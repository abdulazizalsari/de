<?php

namespace App\Support;

final class Media
{
    /**
     * Return the first generated image that matches the given base name.
     * Drop a file in public/images/generated/ (home-hero.png, about-workspace.webp, ...)
     * and the site will use it automatically without a code change.
     */
    public static function generated(string $name, ?string $fallback = null): ?string
    {
        foreach (['webp', 'png', 'jpg', 'jpeg', 'avif'] as $extension) {
            $relative = "images/generated/{$name}.{$extension}";
            $absolute = public_path($relative);

            if (is_file($absolute)) {
                return asset($relative).'?v='.filemtime($absolute);
            }
        }

        return $fallback ? asset($fallback) : null;
    }
}
