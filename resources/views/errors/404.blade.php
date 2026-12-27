@extends('errors.layout')
@section('code', '404')
@section('title', 'Page not found')
@section('message', 'The page you are looking for does not exist or has been moved.')
@section('action')
    <a href="{{ url('/') }}" class="btn-gold"><i data-lucide="arrow-left" class="size-4"></i> Back to home</a>
    <a href="{{ url('/projects') }}" class="btn-outline">View projects</a>
@endsection
