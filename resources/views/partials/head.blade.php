{{-- Shared <head> contents for the public site and the admin dashboard. --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#080808">

<title>{{ $title ?? config('app.name') }}</title>

<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

{{-- Applies the saved light/dark choice before first paint (default: dark). --}}
<script nonce="{{ Vite::cspNonce() }}">(function(d){d.classList.add('no-js');var t;try{t=localStorage.getItem('dw-theme')}catch(e){}t=t==='light'?'light':'dark';d.setAttribute('data-theme',t);if(t==='light'){var m=document.querySelector('meta[name=theme-color]');if(m)m.setAttribute('content','#FAF7EF')}})(document.documentElement);</script>
@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
