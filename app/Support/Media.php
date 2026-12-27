<?php

namespace App\Support;

use App\Services\ImageProcessor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Helpers for files on the public disk created by ImageProcessor (original + .webp sibling + small .webp).
 */
class Media
{
    public static function delete(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $disk = Storage::disk('public');
        $disk->delete([$path, Str::beforeLast($path, '.').'.webp', ImageProcessor::smallPath($path)]);
    }

    public static function url(?string $path): ?string
    {
        return filled($path) ? Storage::disk('public')->url($path) : null;
    }
}
