<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SkillRequest;
use App\Models\Activity;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        $categories = SkillCategory::ordered()->withCount('skills')->get();
        $skills = Skill::with('category')->ordered()->get()->groupBy(fn (Skill $s) => $s->skill_category_id ?? 0);

        return view('admin.skills.index', compact('categories', 'skills'));
    }

    public function create(): View
    {
        return view('admin.skills.form', [
            'skill' => new Skill(['is_visible' => true, 'skill_category_id' => request()->integer('category') ?: null]),
            'categories' => SkillCategory::ordered()->pluck('name', 'id'),
        ]);
    }

    public function store(SkillRequest $request): RedirectResponse
    {
        $skill = Skill::create($request->skillData());
        Activity::record('created', "Added skill \"{$skill->name}\"", $skill);

        return redirect()->route('admin.skills.index')->with('success', "Skill \"{$skill->name}\" added.");
    }

    public function edit(Skill $skill): View
    {
        return view('admin.skills.form', [
            'skill' => $skill,
            'categories' => SkillCategory::ordered()->pluck('name', 'id'),
        ]);
    }

    public function update(SkillRequest $request, Skill $skill): RedirectResponse
    {
        $skill->update($request->skillData());
        Activity::record('updated', "Updated skill \"{$skill->name}\"", $skill);

        return redirect()->route('admin.skills.index')->with('success', "Skill \"{$skill->name}\" saved.");
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $name = $skill->name;
        $skill->delete();
        Activity::record('deleted', "Deleted skill \"{$name}\"");

        return redirect()->route('admin.skills.index')->with('success', "Skill \"{$name}\" deleted.");
    }

    /** Quick show / hide from the list. */
    public function toggle(Skill $skill): RedirectResponse
    {
        $skill->update(['is_visible' => ! $skill->is_visible]);
        Activity::record('updated', ($skill->is_visible ? 'Showed' : 'Hid')." skill \"{$skill->name}\"", $skill);

        return back()->with('success', "\"{$skill->name}\" is now ".($skill->is_visible ? 'visible' : 'hidden').'.');
    }
}
