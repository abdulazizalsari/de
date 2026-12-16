<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

final class ProgramPhoto
{
    private const DEFAULTS = ['sales-management', 'store-chat', 'accounting-crm'];

    public static function store(UploadedFile $file): string
    {
        $path = $file->getRealPath();
        $info = $path ? @getimagesize($path) : false;
        if (! $info || $file->getSize() > 5120 * 1024 ||
            ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) ||
            $info[0] * $info[1] > 40000000) {
            throw self::invalid();
        }

        $source = @imagecreatefromstring(file_get_contents($path));
        if (! $source) {
            throw self::invalid();
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $cropWidth = min($width, (int) round($height * 1.5));
        $cropHeight = min($height, max(1, (int) round($width / 1.5)));
        $disk = Storage::disk('public');
        $prefix = 'programs/'.Str::uuid();
        try {
            foreach ([600, 1200] as $size) {
                $target = imagecreatetruecolor($size, $size * 2 / 3);
                imagefill($target, 0, 0, imagecolorallocate($target, 255, 255, 255));
                imagecopyresampled($target, $source, 0, 0, intdiv($width - $cropWidth, 2),
                    intdiv($height - $cropHeight, 2), $size, imagesy($target), $cropWidth, $cropHeight);
                ob_start();
                try {
                    $ok = imagewebp($target, null, 84);
                    $bytes = ob_get_contents();
                } finally {
                    ob_end_clean();
                }
                if (! $ok || ! $bytes || ! $disk->put("$prefix-$size.webp", $bytes, 'public')) {
                    throw new RuntimeException('Failed to save program photo.');
                }
            }
        } catch (\Throwable $error) {
            $disk->delete(["$prefix-600.webp", "$prefix-1200.webp"]);
            throw $error;
        }

        return "$prefix-1200.webp";
    }

    private static function invalid(): ValidationException
    {
        return ValidationException::withMessages(['data.image' => app()->isLocale('ar')
            ? 'اختر صورة JPG أو PNG أو WebP حتى 5 ميغابايت و40 ميغابكسل.'
            : 'Choose a JPG, PNG or WebP up to 5 MB and 40 megapixels.']);
    }

    public static function forCard(Product $product): array
    {
        $large = (string) $product->image;
        $disk = Storage::disk('public');
        if (preg_match('~^programs/[a-f0-9-]+-1200\.webp$~D', $large)) {
            $small = str_replace('-1200.webp', '-600.webp', $large);
            if ($disk->exists($large) && $disk->exists($small)) {
                return [$disk->url($small), $disk->url($large),
                    $product->localized('image_alt') ?: $product->localized('name')];
            }
        }

        $slug = in_array($product->slug, self::DEFAULTS, true) ? $product->slug : self::DEFAULTS[0];

        return [asset("images/programs/$slug-600.webp"), asset("images/programs/$slug-1200.webp"),
            $product->localized('name')];
    }
}
