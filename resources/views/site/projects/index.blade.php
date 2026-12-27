<x-layouts.site title="Projects" description="Software projects by Darile Wilson — case studies, technologies and live demonstrations.">
    @include('site.partials.page-hero', [
        'eyebrow' => 'Portfolio',
        'title' => 'Projects &amp; <span class="text-gold">case studies</span>',
    ])

    <section class="section !pt-14">
        <div class="container-dw">
            @if ($categories->count() > 1)
                <nav class="mb-12 flex flex-wrap gap-3" aria-label="Filter projects by category">
                    <a href="{{ route('projects.index') }}" @class(['btn-sm btn', 'bg-gold-fill text-on-gold' => ! $active, 'border border-line text-silver hover:border-gold/50 hover:text-gold' => $active]) @if (! $active) aria-current="page" @endif>All</a>
                    @foreach ($categories as $category)
                        <a href="{{ route('projects.index', ['category' => $category]) }}" @class(['btn-sm btn', 'bg-gold-fill text-on-gold' => $active === $category, 'border border-line text-silver hover:border-gold/50 hover:text-gold' => $active !== $category]) @if ($active === $category) aria-current="page" @endif>{{ $category }}</a>
                    @endforeach
                </nav>
            @endif

            @if ($projects->isEmpty())
                <div class="card mx-auto max-w-xl p-12 text-center">
                    <i data-lucide="folder-kanban" class="mx-auto size-10 text-gold"></i>
                    <h2 class="mt-6 text-3xl text-white">Projects coming soon</h2>
                    <p class="mt-3 text-silver">New work is being prepared for publication. In the meantime, feel free to get in touch.</p>
                    <a href="{{ route('contact.create') }}" class="btn-outline mt-8">Contact me</a>
                </div>
            @else
                <h2 class="sr-only">All projects</h2>
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <div class="reveal" style="transition-delay: {{ ($loop->index % 3) * 90 }}ms">@include('site.partials.project-card')</div>
                    @endforeach
                </div>

                @if ($projects->hasPages())
                    <div class="mt-16">{{ $projects->links() }}</div>
                @endif
            @endif
        </div>
    </section>
</x-layouts.site>
