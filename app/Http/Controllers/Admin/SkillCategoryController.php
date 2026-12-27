<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\SkillCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SkillCategoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $category = SkillCategory::create($this->validated($request));
        Activity::record('created', "Created skill category \"{$category->name}\"", $category);

        return back()->with('success', "Category \"{$category->name}\" created.");
    }

    public function update(Request $request, SkillCategory $skillCategory): RedirectResponse
    {
        $skillCategory->update($this->validated($request, $skillCategory));
        Activity::record('updated', "Updated skill category \"{$skillCategory->name}\"", $skillCategory);

        return back()->with('success', "Category \"{$skillCategory->name}\" saved.");
    }

    public function destroy(SkillCategory $skillCategory): RedirectResponse
    {
        $name = $skillCategory->name;
        $skillCategory->delete(); // skills are kept and become uncategorised
        Activity::record('deleted', "Deleted skill category \"{$name}\"");

        return back()->with('success', "Category \"{$name}\" deleted. Its skills are now uncategorised.");
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?SkillCategory $category = null): array
    {
        $data = $request->validateWithBag('category', [
            'name' => ['required', 'string', 'max:80', Rule::unique('skill_categories', 'name')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);

        return ['sort_order' => (int) ($data['sort_order'] ?? 0)] + $data;
    }
}
