<x-layouts.site>
    {{-- ============================== HERO ============================== --}}
    <section id="home" class="relative flex min-h-[100svh] items-center overflow-hidden pt-28 pb-20 lg:pt-32">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.025)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.025)_1px,transparent_1px)] bg-[size:72px_72px] [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_75%)]"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-1/4 -right-40 h-[520px] w-[520px] rounded-full bg-gold/10 blur-[140px]"></div>

        <div class="container-dw relative grid items-center gap-16 lg:grid-cols-[1.15fr_0.85fr] lg:gap-20">
            <div class="animate-fade-up">
                @if (($site['availability_enabled'] ?? '0') === '1' && ! empty($site['availability_text']))
                    <p class="mb-8 inline-flex items-center gap-3 border border-success/30 bg-success/5 px-4 py-2 text-xs font-semibold uppercase tracking-[0.22em] text-success">
                        <span class="relative flex size-2"><span class="absolute inline-flex size-full animate-ping rounded-full bg-success opacity-60"></span><span class="relative inline-flex size-2 rounded-full bg-success"></span></span>
                        {{ $site['availability_text'] }}
                    </p>
                @else
                    <p class="eyebrow mb-8">{{ $site['motto'] ?? 'Dream big. Build better.' }}</p>
                @endif

                <h1 class="font-display text-[3.4rem] leading-[0.92] font-semibold tracking-tight text-white sm:text-7xl lg:text-[6.2rem]">
                    {{ Str::upper(Str::before($site['owner_name'] ?? 'Darile Wilson', ' ')) }}<br>
                    <span class="text-gold-gradient">{{ Str::upper(Str::after($site['owner_name'] ?? 'Darile Wilson', ' ')) }}</span>
                </h1>

                <p class="mt-6 flex items-center gap-4 text-sm font-semibold uppercase tracking-[0.42em] text-silver sm:text-base">
                    <span class="h-px w-10 bg-gold"></span>{{ $site['professional_title'] ?? 'Software Engineer' }}
                </p>

                <p class="mt-10 max-w-xl font-display text-3xl leading-snug text-white sm:text-4xl">
                    {{ $site['hero_headline'] ?? '' }}
                    <span class="block italic text-gold-pale/90">{{ $site['hero_subheadline'] ?? '' }}</span>
                </p>

                @if (! empty($site['hero_intro']))
                    <p class="mt-6 max-w-xl text-base leading-relaxed text-silver sm:text-lg">{{ $site['hero_intro'] }}</p>
                @endif

                <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                    <a href="{{ route('projects.index') }}" class="btn-gold">
                        View my projects <i data-lucide="arrow-right" class="size-4"></i>
                    </a>
                    <a href="#contact" class="btn-outline">Contact me</a>
                </div>

                @if ($socials->isNotEmpty())
                    <div class="mt-10">@include('site.partials.socials')</div>
                @endif
            </div>

            <div class="animate-fade-up [animation-delay:150ms]">
                @include('site.partials.portrait', ['variant' => 'hero'])
            </div>
        </div>

        <a href="#{{ $sections['about'] ? 'about' : ($sections['skills'] ? 'skills' : 'contact') }}" class="absolute bottom-8 left-1/2 hidden -translate-x-1/2 flex-col items-center gap-2 text-[0.6rem] uppercase tracking-[0.4em] text-silver/60 transition hover:text-gold md:flex" aria-label="Scroll to next section">
            Scroll <i data-lucide="chevron-down" class="size-4 animate-bounce"></i>
        </a>
    </section>

    {{-- ============================== ABOUT ============================== --}}
    @if ($sections['about'])
        <section id="about" class="section relative border-t border-line">
            <div class="container-dw">
                @include('site.partials.section-heading', ['eyebrow' => 'About me', 'title' => 'The engineer <span class="italic text-gold">behind the code</span>'])

                <div @class(['grid gap-14 lg:gap-20', 'lg:grid-cols-[0.8fr_1.2fr]' => ! empty($site['profile_photo'])])>
                    @if (! empty($site['profile_photo']))
                        <div class="reveal">@include('site.partials.portrait', ['variant' => 'about'])</div>
                    @endif

                    <div class="reveal space-y-10">
                        <x-rich-text :text="$site['about_intro'] ?? null" class="[&_p:first-child]:font-display [&_p:first-child]:text-2xl [&_p:first-child]:leading-snug [&_p:first-child]:text-white sm:[&_p:first-child]:text-3xl" />

                        <div class="grid gap-6 sm:grid-cols-2">
                            @foreach ([['about_background', 'Background', 'briefcase'], ['about_interests', 'Interests', 'sparkles'], ['about_objectives', 'Career objectives', 'award']] as [$key, $label, $icon])
                                @if (! empty($site[$key]))
                                    <div @class(['card p-7', 'sm:col-span-2' => $key === 'about_objectives'])>
                                        <p class="mb-4 flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.25em] text-gold"><i data-lucide="{{ $icon }}" class="size-4"></i>{{ $label }}</p>
                                        <x-rich-text :text="$site[$key]" class="!text-base" />
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        @if ($sections['cv'])
                            <a href="{{ route('cv.download') }}" class="btn-outline"><i data-lucide="download" class="size-4"></i> Download my CV</a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ============================== SKILLS ============================== --}}
    @if ($skillGroups->isNotEmpty())
        <section id="skills" class="section relative border-t border-line bg-ink-soft">
            <div class="container-dw">
                @include('site.partials.section-heading', ['eyebrow' => 'Technical skills', 'title' => 'Tools of <span class="italic text-gold">the craft</span>'])

                <div class="space-y-14">
                    @foreach ($skillGroups as $group)
                        <div class="reveal">
                            <h3 class="mb-6 flex items-center gap-4 text-sm font-sans font-semibold uppercase tracking-[0.3em] text-silver">
                                {{ $group['name'] }} <span class="h-px flex-1 bg-line"></span>
                            </h3>
                            <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                                @foreach ($group['skills'] as $skill)
                                    <li class="card card-hover group flex items-start gap-4 p-5">
                                        <span class="flex size-12 shrink-0 items-center justify-center border border-line bg-ink text-silver transition group-hover:border-gold/50 group-hover:text-gold">
                                            <x-tech-icon :name="$skill->icon" class="size-6" />
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="font-semibold text-white">{{ $skill->name }}</p>
                                            @if ($skill->level)
                                                <div class="mt-2 flex items-center gap-3">
                                                    <span class="flex gap-1" aria-hidden="true">
                                                        @for ($i = 1; $i <= 4; $i++)
                                                            <span @class(['h-1 w-5', 'bg-gold' => $i <= $skill->level->rank(), 'bg-line' => $i > $skill->level->rank()])></span>
                                                        @endfor
                                                    </span>
                                                    <span class="text-[0.68rem] font-semibold uppercase tracking-[0.18em] text-silver">{{ $skill->level->label() }}</span>
                                                </div>
                                            @endif
                                            @if ($skill->description)
                                                <p class="mt-2 text-sm leading-relaxed text-silver">{{ $skill->description }}</p>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============================== PROJECTS ============================== --}}
    @if ($projects->isNotEmpty())
        <section id="projects" class="section relative border-t border-line">
            <div class="container-dw">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    @include('site.partials.section-heading', ['eyebrow' => 'Portfolio', 'title' => 'Selected <span class="italic text-gold">work</span>'])
                    @if ($projectCount > $projects->count())
                        <a href="{{ route('projects.index') }}" class="btn-outline reveal mb-14 shrink-0 sm:mb-16">All projects <i data-lucide="arrow-right" class="size-4"></i></a>
                    @endif
                </div>

                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <div class="reveal" style="transition-delay: {{ ($loop->index % 3) * 90 }}ms">@include('site.partials.project-card')</div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============================== EXPERIENCE ============================== --}}
    @if ($experiences->isNotEmpty())
        <section id="experience" class="section relative border-t border-line bg-ink-soft">
            <div class="container-dw">
                @include('site.partials.section-heading', ['eyebrow' => 'Experience', 'title' => 'Professional <span class="italic text-gold">journey</span>'])

                <ol class="relative ml-3 border-l border-line md:ml-0 md:border-l-0">
                    @foreach ($experiences as $job)
                        <li class="reveal relative pb-14 pl-10 last:pb-0 md:grid md:grid-cols-[220px_1fr] md:gap-12 md:pl-0">
                            <span aria-hidden="true" class="absolute top-1.5 -left-[7px] size-3.5 rotate-45 border border-gold bg-ink md:left-[213px]"></span>
                            <span aria-hidden="true" class="absolute top-0 bottom-0 left-[219px] hidden w-px bg-line md:block"></span>
                            <div class="mb-3 md:mb-0 md:pr-8 md:text-right">
                                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-gold">{{ $job->period }}</p>
                                @if ($job->employment_type)<p class="mt-1 text-xs uppercase tracking-[0.18em] text-silver/70">{{ $job->employment_type }}</p>@endif
                            </div>
                            <div class="md:pl-8">
                                <h3 class="text-3xl text-white">{{ $job->job_title }}</h3>
                                <p class="mt-1 text-silver">{{ $job->organization }}@if ($job->location)<span class="text-silver/60"> · {{ $job->location }}</span>@endif</p>
                                @if ($job->description)<p class="mt-4 leading-relaxed text-silver">{{ $job->description }}</p>@endif
                                @if (! empty($job->responsibilities))
                                    <ul class="mt-5 space-y-2.5">
                                        @foreach ($job->responsibilities as $item)
                                            <li class="flex gap-3 text-silver"><span class="mt-[0.7em] h-px w-3 shrink-0 bg-gold"></span>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                @if (! empty($job->achievements))
                                    <div class="mt-6 border-l-2 border-gold/60 bg-gold/[0.04] p-5">
                                        <p class="mb-3 flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.25em] text-gold"><i data-lucide="award" class="size-4"></i> Key achievements</p>
                                        <ul class="space-y-2">
                                            @foreach ($job->achievements as $item)
                                                <li class="text-sm text-white/90">{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- ============================== EDUCATION ============================== --}}
    @if ($education->isNotEmpty())
        <section id="education" class="section relative border-t border-line">
            <div class="container-dw">
                @include('site.partials.section-heading', ['eyebrow' => 'Education', 'title' => 'Academic <span class="italic text-gold">foundation</span>'])

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($education as $entry)
                        <article class="card card-hover reveal flex flex-col p-7">
                            <div class="mb-6 flex items-center justify-between">
                                <span class="flex size-12 items-center justify-center border border-gold/40 text-gold"><i data-lucide="graduation-cap" class="size-5"></i></span>
                                @if ($entry->period)<span class="text-xs font-semibold uppercase tracking-[0.2em] text-silver">{{ $entry->period }}</span>@endif
                            </div>
                            <h3 class="text-3xl text-white">{{ $entry->qualification }}</h3>
                            @if ($entry->field_of_study)<p class="mt-1 text-gold">{{ $entry->field_of_study }}</p>@endif
                            @if ($entry->institution)<p class="mt-3 text-sm text-silver">{{ $entry->institution }}@if ($entry->location) · {{ $entry->location }}@endif</p>@endif
                            @if ($entry->grade)<p class="mt-2 text-sm text-silver/80">{{ $entry->grade }}</p>@endif
                            @if ($entry->description)<p class="mt-4 text-sm leading-relaxed text-silver">{{ $entry->description }}</p>@endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============================== CV BAND ============================== --}}
    @if ($sections['cv'])
        <section class="relative overflow-hidden border-t border-line bg-ink-soft py-20">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(212,175,55,0.12),transparent_65%)]"></div>
            <div class="container-dw reveal relative flex flex-col items-center gap-8 text-center">
                <p class="eyebrow justify-center">Curriculum vitae</p>
                <h2 class="section-title max-w-3xl">Want the full picture? <span class="italic text-gold">Download my CV.</span></h2>
                <a href="{{ route('cv.download') }}" class="btn-gold"><i data-lucide="download" class="size-4"></i> Download CV (PDF)</a>
            </div>
        </section>
    @endif

    {{-- ============================== CONTACT ============================== --}}
    <section id="contact" class="section relative border-t border-line">
        <div class="container-dw">
            @include('site.partials.section-heading', [
                'eyebrow' => 'Contact',
                'title' => 'Let’s build something <span class="italic text-gold">exceptional</span>',
                'intro' => 'Have a project, an opportunity or a question? Send a message and I will get back to you.',
            ])

            @php($hasDetails = $socials->isNotEmpty() || filled($site['contact_email'] ?? null) || filled($site['contact_phone'] ?? null) || filled($site['contact_location'] ?? null))
            <div @class(['grid gap-14 lg:gap-20', 'lg:grid-cols-[0.8fr_1.2fr]' => $hasDetails, 'mx-auto max-w-3xl' => ! $hasDetails])>
                @if ($hasDetails)<div class="reveal">@include('site.partials.contact-details')</div>@endif
                <div class="card reveal relative p-6 sm:p-10">@include('site.partials.contact-form')</div>
            </div>
        </div>
    </section>
</x-layouts.site>
