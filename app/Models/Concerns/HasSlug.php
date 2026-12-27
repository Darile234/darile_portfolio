<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Fills the "slug" column from another attribute (when empty) and keeps it unique.
 * The model may define $slugSource (defaults to "name").
 */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            $source = $model->slugSource ?? 'name';

            // Slugs are generated once; editing the title later does not change the URL.
            $base = filled($model->slug) ? Str::slug($model->slug) : Str::slug((string) $model->{$source});
            $model->slug = $model->uniqueSlug($base ?: Str::lower(Str::random(8)));
        });
    }

    protected function uniqueSlug(string $base): string
    {
        $slug = $base;
        $i = 2;

        while (static::query()->where('slug', $slug)->whereKeyNot($this->getKey())->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
