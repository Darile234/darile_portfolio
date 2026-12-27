<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProficiencyLevel;
use App\Support\TechIcons;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80', Rule::unique('skills', 'name')->ignore($this->route('skill')?->id)],
            'skill_category_id' => ['nullable', 'integer', Rule::exists('skill_categories', 'id')],
            'level' => ['nullable', Rule::enum(ProficiencyLevel::class)],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', Rule::in(array_keys(TechIcons::available()))],
            'is_visible' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    /** @return array<string, mixed> */
    public function skillData(): array
    {
        return ['sort_order' => (int) $this->input('sort_order', 0)] + $this->validated();
    }
}
