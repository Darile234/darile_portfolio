@props([
    'title' => null,          // page title (site title is appended)
    'description' => null,    // meta description
    'image' => null,          // absolute URL for social previews
    'type' => 'website',      // og:type
])
@php
    $siteTitle = $site['site_title'] ?? config('app.name');
    $fullTitle = $title ? $title.' — '.($site['owner_name'] ?? config('app.name')) : $siteTitle;
    $metaDescription = Str::limit(strip_tags($description ?? ($site['seo_description'] ?? '')), 160);
    $ogImage = $image ?? (! empty($site['og_image']) ? Storage::disk('public')->url($site['og_image']) : asset('images/brand/dw-og.png'));
    $favicon = ! empty($site['favicon']) ? Storage::disk('public')->url($site['favicon']) : null;
    $sameAs = $socials->pluck('url')->values()->all();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $fullTitle])
    @if ($favicon)
        <link rel="icon" href="{{ $favicon }}">
    @endif
    <meta name="description" content="{{ $metaDescription }}">
    @if (! empty($site['seo_keywords']))
        <meta name="keywords" content="{{ $site['seo_keywords'] }}">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="{{ $type }}">
    <meta property="og:site_name" content="{{ $siteTitle }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <script type="application/ld+json" nonce="{{ Vite::cspNonce() }}">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $site['owner_name'] ?? 'Darile Wilson',
        'jobTitle' => $site['professional_title'] ?? 'Software Engineer',
        'url' => url('/'),
        'image' => ! empty($site['profile_photo']) ? Storage::disk('public')->url($site['profile_photo']) : null,
        'sameAs' => $sameAs ?: null,
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    {{ $head ?? '' }}
</head>
<body class="min-h-screen bg-ink">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:bg-gold-fill focus:px-4 focus:py-2 focus:text-on-gold">Skip to content</a>

    @include('site.partials.header')

    <main id="main">
        {{ $slot }}
    </main>

    @include('site.partials.footer')
</body>
</html>
