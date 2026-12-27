@if ($socials->isNotEmpty())
    <ul class="{{ $class ?? 'flex flex-wrap items-center gap-3' }}">
        @foreach ($socials as $social)
            <li>
                <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer me"
                   class="flex size-11 items-center justify-center border border-line text-silver transition duration-300 hover:-translate-y-0.5 hover:border-gold/60 hover:text-gold"
                   aria-label="{{ $social->displayName() }} (opens in a new tab)">
                    <x-brand-icon :name="$social->platform" class="size-[18px]" />
                </a>
            </li>
        @endforeach
    </ul>
@endif
