<?php

namespace App\Support;

/**
 * Curated technology logos stored in resources/icons/tech (synced by scripts/sync-tech-icons.mjs).
 */
class TechIcons
{
    /** @var array<string, array{name: string, color: string}>|null */
    private static ?array $index = null;

    /** @var array<string, string> */
    private static array $svgCache = [];

    /** @return array<string, array{name: string, color: string}> */
    private static function index(): array
    {
        if (self::$index === null) {
            $file = resource_path('icons/tech/index.json');
            self::$index = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
        }

        return self::$index;
    }

    /** @return array<string, string> slug => display name */
    public static function available(): array
    {
        return array_map(fn (array $icon) => $icon['name'], self::index());
    }

    public static function exists(?string $slug): bool
    {
        return $slug !== null && array_key_exists($slug, self::index());
    }

    /** Brand colour (hex, already lightened to white when too dark for the black background). */
    public static function color(?string $slug): ?string
    {
        return self::exists($slug) ? self::index()[$slug]['color'] : null;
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
