<?php

namespace App\Support;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

/**
 * Shared upload validation rules. Extensions AND the detected MIME type are checked;
 * SVG is never accepted for uploads (it can carry scripts).
 */
class Uploads
{
    public const IMAGE_TYPES = ['jpg', 'jpeg', 'png', 'webp'];

    public static function image(int $maxKb = 8192, int $minWidth = 1, int $minHeight = 1): File
    {
        return File::image()
            ->types(self::IMAGE_TYPES)
            ->max($maxKb)
            ->dimensions(Rule::dimensions()->minWidth($minWidth)->minHeight($minHeight)->maxWidth(8000)->maxHeight(8000));
    }

    public static function pdf(int $maxKb = 10240): File
    {
        return File::types(['pdf'])->max($maxKb);
    }

    /** Turns a textarea with one entry per line into a clean array. */
    public static function lines(?string $text, int $maxItems = 30): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($line) => trim(ltrim(trim($line), "-•* \t")))
            ->filter()
            ->take($maxItems)
            ->values()
            ->all();
    }
}
