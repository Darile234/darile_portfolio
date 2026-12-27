<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Design System — Darile Wilson'])
</head>
<body>
    {{-- TEMPORARY design-system preview. Replaced by the real home page in Phase 4. --}}
    <main class="container-dw section space-y-20">
        <header class="flex flex-wrap items-center justify-between gap-6">
            <x-logo />
            <span class="badge-gold"><i data-lucide="sparkles" class="size-3.5"></i> Design system preview</span>
        </header>

        <section class="space-y-6 animate-fade-up">
            <p class="eyebrow">Dream big. Build better.</p>
            <h1 class="section-title">Building digital solutions.<br><span class="text-gold-gradient italic">Turning ideas into powerful technology.</span></h1>
            <p class="max-w-2xl text-lg leading-relaxed text-silver">Typography: Cormorant Garamond for headings, Manrope for body text. This page only exists to verify the palette, type and components.</p>
            <div class="flex flex-wrap gap-4">
                <a href="#" class="btn-gold">View my projects <i data-lucide="arrow-right" class="size-4"></i></a>
                <a href="#" class="btn-outline">Contact me</a>
                <a href="#" class="btn-ghost">Ghost</a>
                <button class="btn-danger btn-sm">Danger</button>
            </div>
        </section>

        <div class="gold-rule"></div>

        <section class="grid gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ([['ink','#080808','Deep Black'],['charcoal','#171717','Charcoal'],['gold','#D4AF37','Royal Gold'],['gold-muted','#B8963E','Muted Gold'],['white','#FFFFFF','Pure White'],['silver','#A3A3A3','Silver Grey']] as [$token,$hex,$name])
                <div class="card p-4">
                    <div class="mb-3 h-16 border border-line" style="background: {{ $hex }}"></div>
                    <p class="text-sm font-semibold">{{ $name }}</p>
                    <p class="text-xs text-silver">{{ $hex }} · <code>{{ $token }}</code></p>
                </div>
            @endforeach
        </section>

        <section class="grid gap-6 md:grid-cols-2">
            <article class="card card-hover reveal p-8">
                <span class="badge-gold mb-4">Featured</span>
                <h3 class="mb-3 text-3xl">Project card</h3>
                <p class="text-silver">Cards lift slightly and gain a gold edge on hover.</p>
                <div class="mt-6 flex gap-4 text-silver">
                    <x-brand-icon name="github" class="size-5 hover:text-gold" />
                    <x-brand-icon name="linkedin" class="size-5 hover:text-gold" />
                    <x-brand-icon name="x" class="size-5 hover:text-gold" />
                    <i data-lucide="mail" class="size-5"></i>
                </div>
            </article>
            <form class="card reveal space-y-5 p-8" onsubmit="return false">
                <div>
                    <label for="demo-name" class="field-label">Full name</label>
                    <input id="demo-name" class="field" placeholder="Your name">
                </div>
                <div>
                    <label for="demo-msg" class="field-label">Message</label>
                    <textarea id="demo-msg" class="field" rows="3" placeholder="Write a message"></textarea>
                    <p class="field-error">Example validation message.</p>
                </div>
                <button class="btn-gold w-full"><i data-lucide="send" class="size-4"></i> Send</button>
            </form>
        </section>
    </main>
</body>
</html>
