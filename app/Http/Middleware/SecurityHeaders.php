<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds browser security headers, including a nonce-based Content Security Policy.
 * Inline <script> tags must carry nonce="{{ Vite::cspNonce() }}"; inline event
 * handlers (onclick=…) are not allowed — use data attributes + resources/js instead.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        Vite::useCspNonce();

        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        // Framing is denied everywhere, except responses that explicitly allow same-origin embedding (admin CV preview).
        if ($headers->get('X-Frame-Options') !== 'SAMEORIGIN') {
            $headers->set('X-Frame-Options', 'DENY');
        }
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        if ($request->isSecure() && app()->isProduction()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // PDFs and downloads keep their own headers; HTML gets the CSP.
        if (str_contains((string) $headers->get('Content-Type'), 'text/html')) {
            $headers->set('Content-Security-Policy', $this->policy());
        }

        return $response;
    }

    private function policy(): string
    {
        $nonce = Vite::cspNonce();

        // While `npm run dev` is running, allow the Vite dev server.
        $dev = Vite::isRunningHot() ? ' '.rtrim((string) file_get_contents(public_path('hot'))) : '';
        $devWs = $dev ? ' '.str_replace(['http://', 'https://'], ['ws://', 'wss://'], trim($dev)) : '';

        return implode('; ', array_filter([
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}'{$dev}",
            "style-src 'self' 'unsafe-inline'{$dev}",
            "img-src 'self' data: blob:",
            "font-src 'self' data:{$dev}",
            "connect-src 'self'{$dev}{$devWs}",
            "object-src 'none'",
            "frame-src 'self' blob:", // admin CV preview (stored file, or the PDF picked before uploading)
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
            app()->isProduction() ? 'upgrade-insecure-requests' : null,
        ]));
    }
}
