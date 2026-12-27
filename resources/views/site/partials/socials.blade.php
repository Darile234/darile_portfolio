{{-- Circular social icons. Optional $class (list classes), $size ('md'|'sm'). --}}
@if ($socials->isNotEmpty())
    <ul class="{{ $class ?? 'flex flex-wrap items-center gap-3' }}">
        @foreach ($socials as $social)
            <li>
                <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer me"
                   @class([
                       'flex items-center justify-center rounded-full border-2 border-white/80 text-white transition duration-300 hover:-translate-y-0.5 hover:border-gold hover:text-gold',
                       'size-12' => ($size ?? 'md') === 'md',
                       'size-9 border' => ($size ?? 'md') === 'sm',
                   ])
                   aria-label="{{ $social->displayName() }} (opens in a new tab)">
                    <x-brand-icon :name="$social->platform" @class(['size-5' => ($size ?? 'md') === 'md', 'size-4' => ($size ?? 'md') === 'sm']) />
                </a>
            </li>
        @endforeach
    </ul>
@endif
