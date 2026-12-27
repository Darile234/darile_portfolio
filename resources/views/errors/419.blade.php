@extends('errors.layout')
@section('code', '419')
@section('title', 'Page expired')
@section('message', 'Your session expired for security reasons. Please go back, refresh the page and try again.')
@section('action')
    <a href="{{ \App\Support\SafeUrl::previous(url('/')) }}" class="btn-gold"><i data-lucide="rotate-ccw" class="size-4"></i> Go back</a>
@endsection
