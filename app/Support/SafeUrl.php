<?php

namespace App\Support;

/**
 * Laravel's url()->previous() trusts the Referer header, which another site can set.
 * These helpers only ever return a URL on this application's own host.
 */
class SafeUrl
{
    public static function previous(string $fallback): string
    {
        return self::sameHost(url()->previous($fallback)) ? url()->previous($fallback) : $fallback;
    }

    public static function sameHost(?string $url): bool
    {
        if (blank($url)) {
            return false;
        }

        $target = parse_url($url);
        $app = parse_url(url('/'));

        return isset($target['host'], $app['host'])
            && strcasecmp($target['host'], $app['host']) === 0
            && ($target['port'] ?? null) === ($app['port'] ?? null)
            && in_array($target['scheme'] ?? '', ['http', 'https'], true);
    }
}
