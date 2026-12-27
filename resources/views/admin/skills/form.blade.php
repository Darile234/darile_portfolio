@php($editing = $skill->exists)
<x-layouts.admin :title="$editing ? 'Edit skill' : 'New skill'">
    <x-admin.page-header :title="$editing ? $skill->name : 'New skill'" eyebrow="Skills" :back="route('admin.skills.index')" />

    <form method="POST" action="{{ $editing ? route('admin.skills.update', $skill) : route('admin.skills.store') }}" class="max-w-3xl space-y-8">
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-admin.form-section title="Skill">
            <div class="grid gap-6 sm:grid-cols-2">
                <x-admin.input name="name" label="Name" :value="$skill->name" required maxlength="80" />
                <x-admin.select name="skill_category_id" label="Category" :options="$categories" :value="$skill->skill_category_id" placeholder="— Uncategorised —" />
                <x-admin.select name="level" label="Proficiency level" :options="\App\Enums\ProficiencyLevel::options()" :value="$skill->level" placeholder="— Not shown —" help="Beginner → Intermediate → Advanced → Expert." />
                <x-admin.input name="sort_order" label="Display order" type="number" min="0" max="65535" :value="$skill->sort_order ?? 0" help="Lower numbers appear first." />
            </div>
            <x-admin.textarea name="description" label="Short description" :value="$skill->description" rows="2" maxlength="500" help="Optional, e.g. what you use it for." />
            <x-admin.toggle name="is_visible" label="Visible on website" :checked="$skill->is_visible" />
        </x-admin.form-section>

        <x-admin.form-section title="Icon" description="Choose the technology logo shown next to this skill.">
            @php($currentIcon = old('icon', $skill->icon))
            <fieldset>
                <legend class="sr-only">Icon</legend>
                <div class="grid grid-cols-3 gap-2 sm:grid-cols-5 lg:grid-cols-7">
                    <label class="flex cursor-pointer flex-col items-center gap-2 border border-line p-3 text-center text-[0.65rem] text-silver transition hover:border-gold/50 has-[:checked]:border-gold has-[:checked]:bg-gold/10 has-[:checked]:text-gold">
                        <input type="radio" name="icon" value="" class="sr-only" @checked(! $currentIcon)>
                        <i data-lucide="code-2" class="size-6"></i> Generic
                    </label>
                    @foreach (\App\Support\TechIcons::available() as $slug => $label)
                        <label class="flex cursor-pointer flex-col items-center gap-2 border border-line p-3 text-center text-[0.65rem] text-silver transition hover:border-gold/50 has-[:checked]:border-gold has-[:checked]:bg-gold/10 has-[:checked]:text-gold">
                            <input type="radio" name="icon" value="{{ $slug }}" class="sr-only" @checked($currentIcon === $slug)>
                            <x-tech-icon :name="$slug" class="size-6" />
                            <span class="w-full truncate">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
            @error('icon')<p class="field-error">{{ $message }}</p>@enderror
        </x-admin.form-section>

        <div class="flex gap-3">
            <button type="submit" class="btn-gold" data-submit-once><i data-lucide="save" class="size-4"></i> {{ $editing ? 'Save changes' : 'Add skill' }}</button>
            <a href="{{ route('admin.skills.index') }}" class="btn-ghost">Cancel</a>
        </div>
    </form>
</x-layouts.admin>
