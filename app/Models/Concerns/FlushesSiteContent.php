<?php

namespace App\Models\Concerns;

use App\Support\SiteContent;

/**
 * Clears the cached public-site data whenever this model changes.
 */
trait FlushesSiteContent
{
    protected static function bootFlushesSiteContent(): void
    {
        static::saved(fn () => SiteContent::flush());
        static::deleted(fn () => SiteContent::flush());
    }
}
