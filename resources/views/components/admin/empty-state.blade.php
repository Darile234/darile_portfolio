@props(['icon' => 'inbox', 'title', 'text' => null])
<div class="card flex flex-col items-center px-6 py-16 text-center">
    <span class="flex size-14 items-center justify-center border border-gold/40 text-gold"><i data-lucide="{{ $icon }}" class="size-6"></i></span>
    <h2 class="mt-6 text-3xl text-white">{{ $title }}</h2>
    @if ($text)<p class="mt-2 max-w-md text-silver">{{ $text }}</p>@endif
    @if ($slot->isNotEmpty())<div class="mt-8">{{ $slot }}</div>@endif
</div>
