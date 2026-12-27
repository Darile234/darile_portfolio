<x-layouts.admin title="Skills">
    <x-admin.page-header title="Technical skills" eyebrow="Skills" description="Only visible skills appear on your website. Set a proficiency level you are comfortable claiming.">
        <x-slot:actions>
            <a href="{{ route('admin.skills.create') }}" class="btn-gold"><i data-lucide="plus" class="size-4"></i> New skill</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="grid gap-8 xl:grid-cols-[1fr_340px]">
        <div class="min-w-0 space-y-8">
            @forelse ($categories->push((object) ['id' => 0, 'name' => 'Uncategorised']) as $category)
                @php($group = $skills->get($category->id, collect()))
                @continue($category->id === 0 && $group->isEmpty())
                <section class="card">
                    <header class="flex items-center justify-between border-b border-line px-6 py-4">
                        <h2 class="text-2xl text-white">{{ $category->name }} <span class="ml-2 font-sans text-sm text-silver">{{ $group->count() }}</span></h2>
                        @if ($category->id)
                            <a href="{{ route('admin.skills.create', ['category' => $category->id]) }}" class="btn-ghost btn-sm"><i data-lucide="plus" class="size-3.5"></i> Add</a>
                        @endif
                    </header>
                    @if ($group->isEmpty())
                        <p class="px-6 py-6 text-sm text-silver">No skills in this category yet.</p>
                    @else
                        <ul class="divide-y divide-line">
                            @foreach ($group as $skill)
                                <li class="flex items-center gap-4 px-6 py-4">
                                    <span @class(['flex size-10 shrink-0 items-center justify-center border border-line', 'text-gold' => $skill->is_visible, 'text-silver/50' => ! $skill->is_visible])><x-tech-icon :name="$skill->icon" class="size-5" /></span>
                                    <div class="min-w-0 flex-1">
                                        <p @class(['font-semibold', 'text-white' => $skill->is_visible, 'text-silver' => ! $skill->is_visible])>{{ $skill->name }}</p>
                                        <p class="text-xs text-silver">{{ $skill->level?->label() ?? 'No level set' }} · order {{ $skill->sort_order }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.skills.toggle', $skill) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" title="{{ $skill->is_visible ? 'Hide from website' : 'Show on website' }}"><x-admin.status-badge :on="$skill->is_visible" on-label="Visible" off-label="Hidden" /></button>
                                    </form>
                                    <a href="{{ route('admin.skills.edit', $skill) }}" class="p-2 text-silver transition hover:text-gold" aria-label="Edit {{ $skill->name }}"><i data-lucide="pencil" class="size-4"></i></a>
                                    <x-admin.delete-button :action="route('admin.skills.destroy', $skill)" compact label="Delete {{ $skill->name }}" confirm="Delete the skill “{{ $skill->name }}”?" />
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @empty
            @endforelse

            @if ($skills->isEmpty())
                <x-admin.empty-state icon="sparkles" title="No skills yet" text="Add the technologies you work with.">
                    <a href="{{ route('admin.skills.create') }}" class="btn-gold"><i data-lucide="plus" class="size-4"></i> New skill</a>
                </x-admin.empty-state>
            @endif
        </div>

        <aside class="space-y-6">
            <x-admin.form-section title="Categories" description="Group skills on the website. Deleting a category keeps its skills.">
                @foreach ($categories->where('id', '!=', 0) as $category)
                    <details class="group border border-line bg-ink-soft" @if ($errors->category->any() && old('category_id') == $category->id) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-sm text-white">
                            <span>{{ $category->name }} <span class="text-silver">({{ $category->skills_count }})</span></span>
                            <i data-lucide="chevron-down" class="size-4 text-silver transition group-open:rotate-180"></i>
                        </summary>
                        <form method="POST" action="{{ route('admin.skill-categories.update', $category) }}" class="space-y-3 border-t border-line p-4">
                            @csrf @method('PUT')
                            <input type="hidden" name="category_id" value="{{ $category->id }}">
                            <label class="sr-only" for="cat-name-{{ $category->id }}">Name</label>
                            <input id="cat-name-{{ $category->id }}" name="name" value="{{ $category->name }}" required maxlength="80" class="field py-2 text-sm">
                            <div class="flex gap-2">
                                <label class="sr-only" for="cat-order-{{ $category->id }}">Order</label>
                                <input id="cat-order-{{ $category->id }}" name="sort_order" type="number" min="0" value="{{ $category->sort_order }}" class="field w-20 py-2 text-sm" title="Display order">
                                <button class="btn-outline btn-sm flex-1">Save</button>
                            </div>
                        </form>
                        <div class="border-t border-line px-4 py-2 text-right">
                            <x-admin.delete-button :action="route('admin.skill-categories.destroy', $category)" compact label="Delete category {{ $category->name }}" confirm="Delete the category “{{ $category->name }}”? Its skills will be kept as uncategorised." />
                        </div>
                    </details>
                @endforeach

                <form method="POST" action="{{ route('admin.skill-categories.store') }}" class="space-y-3 border-t border-line pt-6">
                    @csrf
                    <label for="new-category" class="field-label">New category</label>
                    <input id="new-category" name="name" required maxlength="80" placeholder="e.g. DevOps" value="{{ old('category_id') ? '' : old('name') }}" class="field @if ($errors->category->has('name') && ! old('category_id')) border-danger @endif">
                    @if ($errors->category->has('name'))<p class="field-error">{{ $errors->category->first('name') }}</p>@endif
                    <button class="btn-outline btn-sm w-full"><i data-lucide="plus" class="size-3.5"></i> Add category</button>
                </form>
            </x-admin.form-section>
        </aside>
    </div>
</x-layouts.admin>
