<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExperienceRequest;
use App\Models\Activity;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        return view('admin.experiences.index', ['experiences' => Experience::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.experiences.form', ['experience' => new Experience(['is_visible' => true])]);
    }

    public function store(ExperienceRequest $request): RedirectResponse
    {
        $experience = Experience::create($request->experienceData());
        Activity::record('created', "Added experience \"{$experience->job_title}\" at {$experience->organization}", $experience);

        return redirect()->route('admin.experiences.index')->with('success', 'Experience added.');
    }

    public function edit(Experience $experience): View
    {
        return view('admin.experiences.form', compact('experience'));
    }

    public function update(ExperienceRequest $request, Experience $experience): RedirectResponse
    {
        $experience->update($request->experienceData());
        Activity::record('updated', "Updated experience \"{$experience->job_title}\" at {$experience->organization}", $experience);

        return redirect()->route('admin.experiences.index')->with('success', 'Experience saved.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $label = "{$experience->job_title} at {$experience->organization}";
        $experience->delete();
        Activity::record('deleted', "Deleted experience \"{$label}\"");

        return redirect()->route('admin.experiences.index')->with('success', 'Experience deleted.');
    }
}
