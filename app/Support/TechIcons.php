<?php

namespace App\Support;

/**
 * Curated technology logos stored in resources/icons/tech (synced by scripts/sync-tech-icons.mjs).
 */
class TechIcons
{
    /** @var array<string, string>|null */
    private static ?array $index = null;

    /** @var array<string, string|null> */
    private static array $svgCache = [];

    /** @return array<string, string> slug => display name */
    public static function available(): array
    {
        if (self::$index === null) {
            $file = resource_path('icons/tech/index.json');
            self::$index = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
        }

        return self::$index;
    }

    public static function exists(?string $slug): bool
    {
        return $slug !== null && array_key_exists($slug, self::available());
    }

    /** Raw SVG markup for a known slug (files are part of the codebase, never user uploads). */
    public static function svg(?string $slug): ?string
    {
        if (! self::exists($slug)) {
            return null;
        }

        return self::$svgCache[$slug] ??= (string) file_get_contents(resource_path("icons/tech/{$slug}.svg"));
    }
}
