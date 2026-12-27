<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Helpers for files on the public disk created by ImageProcessor (original + .webp sibling).
 */
class Media
{
    public static function delete(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $disk = Storage::disk('public');
        $disk->delete([$path, Str::beforeLast($path, '.').'.webp']);
    }

    public static function url(?string $path): ?string
    {
        return filled($path) ? Storage::disk('public')->url($path) : null;
    }
}
