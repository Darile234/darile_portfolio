@props(['title', 'description' => null])
<section {{ $attributes->class(['card p-6 sm:p-8']) }}>
    <div class="mb-6 border-b border-line pb-4">
        <h2 class="text-2xl text-white">{{ $title }}</h2>
        @if ($description)<p class="mt-1 text-sm text-silver">{{ $description }}</p>@endif
    </div>
    <div class="space-y-6">{{ $slot }}</div>
</section>
