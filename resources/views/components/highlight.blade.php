@props(['text' => null, 'class' => 'text-gold'])

{{-- Plain text where *words in asterisks* are shown highlighted. Everything is escaped first. --}}
{!! preg_replace('/\*([^*]+)\*/', '<span class="'.e($class).'">$1</span>', e((string) $text)) !!}
