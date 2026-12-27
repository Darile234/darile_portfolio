<x-layouts.site title="Contact" description="Get in touch with Darile Wilson, software engineer — projects, opportunities and collaborations.">
    @include('site.partials.page-hero', [
        'eyebrow' => 'Contact',
        'title' => 'Let’s build something <span class="italic text-gold">exceptional</span>',
        'intro' => 'Have a project, an opportunity or a question? Send a message and I will get back to you.',
    ])

    <section id="contact" class="section !pt-16">
        @php($hasDetails = $socials->isNotEmpty() || filled($site['contact_email'] ?? null) || filled($site['contact_phone'] ?? null) || filled($site['contact_location'] ?? null))
            <div @class(['container-dw grid gap-14 lg:gap-20', 'lg:grid-cols-[0.8fr_1.2fr]' => $hasDetails, 'mx-auto max-w-3xl' => ! $hasDetails])>
            @if ($hasDetails)<div>@include('site.partials.contact-details')</div>@endif
            <div class="card relative p-6 sm:p-10">@include('site.partials.contact-form')</div>
        </div>
    </section>
</x-layouts.site>
