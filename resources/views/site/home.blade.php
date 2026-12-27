<x-layouts.site>
    {{-- The hero photograph is the largest element on screen: let the browser fetch it before anything else. --}}
    @if (! empty($site['profile_photo']))
        <x-slot:head>
            @php
                $heroDisk = Storage::disk('public');
                $heroSmall = \App\Services\ImageProcessor::smallPath($site['profile_photo']);
                $heroWebp = Str::beforeLast($site['profile_photo'], '.').'.webp';
            @endphp
            @if ($heroDisk->exists($heroSmall) && $heroDisk->exists($heroWebp))
                <link rel="preload" as="image" type="image/webp" fetchpriority="high"
                      imagesrcset="{{ $heroDisk->url($heroSmall) }} {{ \App\Services\ImageProcessor::SMALL_WIDTH }}w, {{ $heroDisk->url($heroWebp) }} {{ getimagesize($heroDisk->path($site['profile_photo']))[0] ?? 1254 }}w"
                      imagesizes="(min-width: 1024px) 50vw, 100vw">
            @endif
        </x-slot:head>
    @endif

    @php
        $owner = $site['owner_name'] ?? 'Darile Wilson';
        $firstName = Str::upper(Str::before($owner, ' '));
        $lastName = Str::upper(Str::after($owner, ' '));
    @endphp

    {{-- ============================== HERO ============================== --}}
    <section id="home" class="relative overflow-hidden border-b border-gold/30">
        @include('site.partials.streaks', ['variant' => 'hero'])

        {{-- Two columns on desktop: the text never overlaps the photograph. --}}
        <div class="container-dw relative grid pt-[72px] lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)] lg:items-center lg:gap-10">
            <div class="order-2 animate-fade-up pt-6 pb-16 lg:order-1 lg:py-20">
                @if (($site['availability_enabled'] ?? '0') === '1' && ! empty($site['availability_text']))
                    <p class="mb-6 inline-flex items-center gap-2.5 rounded-full border border-white/10 bg-white/[0.06] px-4 py-1.5 text-sm font-medium text-white backdrop-blur">
                        <span class="relative flex size-2.5"><span class="absolute inline-flex size-full animate-ping rounded-full bg-success opacity-60"></span><span class="relative inline-flex size-2.5 rounded-full bg-success"></span></span>
                        {{ $site['availability_text'] }}
                    </p>
                @endif

                <h1 class="font-display text-[3.1rem] leading-[0.95] font-bold tracking-tight text-white min-[400px]:text-6xl sm:text-7xl lg:text-6xl xl:text-7xl">
                    {{ $firstName }} <span class="text-gold">{{ $lastName }}</span>
                </h1>

                <p class="mt-4 text-base font-medium tracking-[0.38em] text-white uppercase sm:text-2xl sm:tracking-[0.42em]">{{ $site['professional_title'] ?? 'Software Engineer' }}</p>
                <span aria-hidden="true" class="mt-5 block h-1 w-56 rounded-full bg-gradient-to-r from-gold via-gold/70 to-transparent sm:w-72"></span>

                @if (filled($site['hero_headline'] ?? null) || filled($site['hero_subheadline'] ?? null))
                    <p class="mt-8 text-xl leading-snug font-medium text-white sm:text-2xl">
                        <x-highlight :text="$site['hero_headline'] ?? ''" />
                        @if (filled($site['hero_subheadline'] ?? null))
                            <span class="block"><x-highlight :text="$site['hero_subheadline']" /></span>
                        @endif
                    </p>
                @endif

                @if (! empty($site['hero_intro']))
                    <p class="mt-5 max-w-lg text-base leading-relaxed text-silver">{{ $site['hero_intro'] }}</p>
                @endif

                <div class="mt-9 flex flex-col gap-4 min-[480px]:flex-row">
                    <a href="{{ route('projects.index') }}" class="btn-gold px-7 py-3.5 text-base">
                        <i data-lucide="code" class="size-5"></i> View My Projects <i data-lucide="arrow-right" class="size-5"></i>
                    </a>
                    <a href="#contact" class="btn-outline px-7 py-3.5 text-base">
                        <i data-lucide="mail" class="size-5"></i> Contact Me
                    </a>
                </div>

                @if ($socials->isNotEmpty())
                    <div class="mt-9">@include('site.partials.socials')</div>
                @endif
            </div>

            {{-- The whole square photograph (head to laptop), aligned to the bottom edge of the hero. --}}
            <div class="relative isolate order-1 mx-auto aspect-square w-full max-w-[560px] lg:order-2 lg:max-w-none lg:self-end">
                {{-- Subtle gold light behind the photograph --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-[6%_8%_0_8%] -z-10 rounded-full bg-[radial-gradient(ellipse_at_55%_35%,rgba(212,175,55,0.30),rgba(184,150,62,0.10)_45%,transparent_70%)] blur-2xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute right-[10%] bottom-0 left-[10%] h-px bg-gradient-to-r from-transparent via-gold to-transparent"></div>
                @include('site.partials.portrait', ['variant' => 'hero'])
            </div>
        </div>
    </section>

    {{-- ============================== ABOUT ============================== --}}
    @php
            // Quick facts are always listed; one not filled in yet shows a neutral "being updated" note.
            $facts = [
                ['🎓', 'Education', $site['about_fact_education'] ?? null],
                ['💼', 'Experience', $site['about_fact_experience'] ?? null],
                ['🎯', 'Career Goal', $site['about_fact_goal'] ?? null],
            ];
            $more = array_filter([
                ['about_background', 'Background', 'briefcase'],
                ['about_interests', 'Interests', 'sparkles'],
                ['about_objectives', 'Career objectives', 'award'],
            ], fn ($item) => filled($site[$item[0]] ?? null));
        @endphp
        <section id="about" class="relative scroll-mt-16 border-b border-gold/20 bg-gradient-to-b from-ink to-ink-soft py-14 sm:py-16">
            <div class="container-dw">
                <div class="grid items-center gap-10 lg:grid-cols-[260px_minmax(0,1fr)_auto_minmax(0,320px)]">
                    <div class="reveal">@include('site.partials.portrait', ['variant' => 'about'])</div>

                    <div class="reveal">
                        <h2 class="section-title">About <span class="text-gold">Me</span></h2>
                        @if (filled($site['about_intro'] ?? null))
                            <x-rich-text :text="$site['about_intro']" class="mt-3 !text-base text-white/85 sm:!text-lg" />
                        @else
                            <p class="mt-3 text-base text-silver sm:text-lg">My full introduction is being updated. In the meantime, feel free to get in touch.</p>
                        @endif
                        @if ($more)
                            <button type="button" class="btn-outline btn-sm mt-6" data-disclosure="about-more" aria-expanded="false" aria-controls="about-more">
                                <span data-disclosure-label>Learn More</span> <i data-lucide="arrow-right" class="size-4"></i>
                            </button>
                        @else
                            {{-- No longer biography yet: continue to the experience section. --}}
                            <a href="#experience" class="btn-outline btn-sm mt-6">Learn More <i data-lucide="arrow-right" class="size-4"></i></a>
                        @endif
                    </div>

                    {{-- Small gold divider: vertical on desktop, horizontal on smaller screens --}}
                    <span aria-hidden="true" class="block h-px w-24 rounded-full bg-gradient-to-r from-gold to-gold/0 lg:h-40 lg:w-0.5 lg:bg-gradient-to-b lg:from-gold/0 lg:via-gold lg:to-gold/0"></span>

                    <ul class="reveal space-y-6" aria-label="Quick facts">
                        @foreach ($facts as [$emoji, $label, $value])
                            <li class="flex items-start gap-4">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl border border-gold/40 bg-gold/5 text-xl leading-none" aria-hidden="true">{{ $emoji }}</span>
                                <span>
                                    <span class="block font-semibold text-white">{{ $label }}</span>
                                    <span @class(['block text-sm', 'text-silver' => filled($value), 'text-silver italic' => blank($value)])>{{ filled($value) ? $value : 'Being updated' }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if ($more)
                    <div id="about-more" hidden class="mt-10 grid gap-6 md:grid-cols-2">
                        @foreach ($more as [$key, $label, $icon])
                            <div @class(['card p-7', 'md:col-span-2' => $loop->last && $loop->count % 2 === 1])>
                                <p class="mb-4 flex items-center gap-3 text-xs font-semibold tracking-[0.25em] text-gold uppercase"><i data-lucide="{{ $icon }}" class="size-4"></i>{{ $label }}</p>
                                <x-rich-text :text="$site[$key]" class="!text-base" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

    {{-- ============================== SKILLS ============================== --}}
    @php $allSkills = $skillGroups->flatMap(fn ($group) => $group['skills']); @endphp
        <section id="skills" class="relative scroll-mt-16 border-b border-gold/20 bg-gradient-to-b from-ink-soft to-ink py-14 sm:py-16">
            <div class="container-dw">
                @include('site.partials.section-heading', [
                    'title' => 'My <span class="text-gold">Technical Skills</span>',
                    'intro' => 'Technologies I work with to build modern solutions',
                    'class' => 'mb-8',
                ])

                @if ($allSkills->isNotEmpty())
                <ul class="reveal flex flex-wrap gap-x-3 gap-y-5 sm:gap-x-5">
                    @foreach ($allSkills as $skill)
                        <li class="group flex w-[72px] flex-col items-center gap-2 text-center sm:w-[84px]" @if ($skill->description) title="{{ $skill->description }}" @endif>
                            <span class="flex size-16 items-center justify-center rounded-xl border border-line bg-gradient-to-b from-charcoal-light to-ink-soft shadow-lg shadow-black/40 transition duration-300 group-hover:-translate-y-1 group-hover:border-gold/60 sm:size-[72px]">
                                <x-tech-icon :name="$skill->icon" colored class="size-9 sm:size-10" />
                            </span>
                            <span class="text-xs leading-tight font-medium text-white sm:text-sm">{{ $skill->name }}</span>
                            @if ($skill->level)
                                <span class="-mt-1 text-[0.65rem] font-semibold tracking-wide text-gold/90 uppercase">{{ $skill->level->label() }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
                @else
                    @include('site.partials.section-empty', ['icon' => 'code', 'message' => 'My technical skills are being updated.'])
                @endif
            </div>
        </section>

    {{-- ============================== PROJECTS ============================== --}}
    @php
            $featured = $projects->where('is_featured', true)->take(2);
            $others = $projects->diff($featured);
        @endphp
        <section id="projects" class="relative scroll-mt-16 overflow-hidden border-b border-gold/30 py-14 sm:py-20">
            @include('site.partials.streaks', ['variant' => 'projects'])
            <div class="container-dw relative">
                <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-start">
                    @include('site.partials.section-heading', [
                        'title' => 'Featured <span class="text-gold">Projects</span>',
                        'intro' => 'Some of my recent work and contributions',
                        'class' => '',
                    ])
                    <a href="{{ route('projects.index') }}" class="btn-outline btn-sm reveal w-fit shrink-0 sm:mt-2">View All Projects <i data-lucide="arrow-right" class="size-4"></i></a>
                </div>

                @if ($featured->isNotEmpty())
                    <div class="space-y-6 lg:max-w-[64%]">
                        @foreach ($featured as $project)
                            <div class="reveal">@include('site.partials.project-featured')</div>
                        @endforeach
                    </div>
                @endif

                @if ($others->isNotEmpty())
                    <div @class(['grid gap-6 md:grid-cols-2 lg:grid-cols-3', 'mt-10' => $featured->isNotEmpty()])>
                        @foreach ($others as $project)
                            <div class="reveal" style="transition-delay: {{ ($loop->index % 3) * 90 }}ms">@include('site.partials.project-card')</div>
                        @endforeach
                    </div>
                @endif

                @if ($projects->isEmpty())
                    @include('site.partials.section-empty', ['icon' => 'folder-kanban', 'message' => 'Project case studies are being prepared and will appear here soon.'])
                @endif
            </div>
        </section>

    {{-- ============================== EXPERIENCE ============================== --}}
        <section id="experience" class="section relative scroll-mt-16 border-b border-line">
            <div class="container-dw">
                @include('site.partials.section-heading', ['title' => 'Work <span class="text-gold">Experience</span>', 'intro' => 'Where I have worked and what I contributed'])

                @if ($experiences->isNotEmpty())
                <ol class="relative ml-2 space-y-6 border-l border-gold/30 pl-8 md:ml-3">
                    @foreach ($experiences as $job)
                        <li class="reveal relative">
                            <span aria-hidden="true" class="absolute top-7 -left-[39px] size-3.5 rounded-full border-2 border-gold bg-ink"></span>
                            <article class="card p-6 sm:p-8">
                                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
                                    <div>
                                        <h3 class="text-2xl font-semibold text-white">{{ $job->job_title }}</h3>
                                        <p class="mt-1 text-silver">{{ $job->organization }}@if ($job->location)<span class="text-silver"> · {{ $job->location }}</span>@endif</p>
                                    </div>
                                    <div class="sm:text-right">
                                        <p class="text-sm font-semibold text-gold">{{ $job->period }}</p>
                                        @if ($job->employment_type)<p class="mt-0.5 text-xs text-silver">{{ $job->employment_type }}</p>@endif
                                    </div>
                                </div>
                                @if ($job->description)<p class="mt-4 leading-relaxed text-silver">{{ $job->description }}</p>@endif
                                @if (! empty($job->responsibilities))
                                    <ul class="mt-5 space-y-2.5">
                                        @foreach ($job->responsibilities as $item)
                                            <li class="flex gap-3 text-silver"><span class="mt-[0.6em] size-1.5 shrink-0 rounded-full bg-gold"></span>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                @if (! empty($job->achievements))
                                    <div class="mt-6 rounded-xl border-l-2 border-gold/60 bg-gold/[0.05] p-5">
                                        <p class="mb-3 flex items-center gap-2 text-xs font-semibold tracking-[0.2em] text-gold uppercase"><i data-lucide="award" class="size-4"></i> Key achievements</p>
                                        <ul class="space-y-2">
                                            @foreach ($job->achievements as $item)
                                                <li class="text-sm text-white/90">{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </article>
                        </li>
                    @endforeach
                </ol>
                @else
                    @include('site.partials.section-empty', ['icon' => 'briefcase', 'message' => 'Professional experience details are being updated.'])
                @endif
            </div>
        </section>

    {{-- ============================== EDUCATION ============================== --}}
        <section id="education" class="section relative scroll-mt-16 border-b border-line bg-ink-soft">
            <div class="container-dw">
                @include('site.partials.section-heading', ['title' => 'My <span class="text-gold">Education</span>', 'intro' => 'Academic background and qualifications'])

                @if ($education->isNotEmpty())
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($education as $entry)
                        <article class="card card-hover reveal flex flex-col p-7">
                            <div class="mb-6 flex items-center justify-between gap-4">
                                <span class="flex size-12 items-center justify-center rounded-xl border border-gold/40 bg-gold/5 text-gold"><i data-lucide="graduation-cap" class="size-6"></i></span>
                                @if ($entry->period)<span class="text-sm font-medium text-silver">{{ $entry->period }}</span>@endif
                            </div>
                            <h3 class="text-2xl font-semibold text-white">{{ $entry->qualification }}</h3>
                            @if ($entry->field_of_study)<p class="mt-1 text-gold">{{ $entry->field_of_study }}</p>@endif
                            @if ($entry->institution)<p class="mt-3 text-sm text-silver">{{ $entry->institution }}@if ($entry->location) · {{ $entry->location }}@endif</p>@endif
                            @if ($entry->grade)<p class="mt-2 text-sm text-silver/80">{{ $entry->grade }}</p>@endif
                            @if ($entry->description)<p class="mt-4 text-sm leading-relaxed text-silver">{{ $entry->description }}</p>@endif
                        </article>
                    @endforeach
                </div>
                @else
                    @include('site.partials.section-empty', ['icon' => 'graduation-cap', 'message' => 'Education details are being updated.'])
                @endif
            </div>
        </section>

    {{-- ============================== CV BAND ============================== --}}
    @if ($sections['cv'])
        <section class="relative overflow-hidden border-b border-line py-16">
            @include('site.partials.streaks', ['variant' => 'projects'])
            <div class="container-dw reveal relative flex flex-col items-center gap-6 text-center">
                <h2 class="section-title max-w-3xl">Want the full picture? <span class="text-gold">Download my CV.</span></h2>
                <a href="{{ route('cv.download') }}" class="btn-gold"><i data-lucide="download" class="size-4"></i> Download CV (PDF)</a>
            </div>
        </section>
    @endif

    {{-- ============================== CONTACT ============================== --}}
    <section id="contact" class="section relative scroll-mt-16">
        <div class="container-dw">
            @include('site.partials.section-heading', [
                'title' => 'Get In <span class="text-gold">Touch</span>',
                'align' => 'center',
                'intro' => 'Have a project, an opportunity or a question? Send a message and I will get back to you.',
            ])

            @php $hasDetails = $socials->isNotEmpty() || filled($site['contact_email'] ?? null) || filled($site['contact_phone'] ?? null) || filled($site['contact_location'] ?? null); @endphp
            <div @class(['grid gap-12 lg:gap-16', 'lg:grid-cols-[0.8fr_1.2fr]' => $hasDetails, 'mx-auto max-w-3xl' => ! $hasDetails])>
                @if ($hasDetails)<div class="reveal">@include('site.partials.contact-details')</div>@endif
                <div class="card reveal relative p-6 sm:p-10">@include('site.partials.contact-form')</div>
            </div>
        </div>
    </section>
</x-layouts.site>
