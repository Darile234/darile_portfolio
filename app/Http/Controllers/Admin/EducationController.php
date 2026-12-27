<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EducationRequest;
use App\Models\Activity;
use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(): View
    {
        return view('admin.education.index', ['entries' => Education::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.education.form', ['entry' => new Education(['is_visible' => true])]);
    }

    public function store(EducationRequest $request): RedirectResponse
    {
        $entry = Education::create($request->educationData());
        Activity::record('created', "Added qualification \"{$entry->qualification}\"", $entry);

        return redirect()->route('admin.education.index')->with('success', 'Qualification added.');
    }

    public function edit(Education $education): View
    {
        return view('admin.education.form', ['entry' => $education]);
    }

    public function update(EducationRequest $request, Education $education): RedirectResponse
    {
        $education->update($request->educationData());
        Activity::record('updated', "Updated qualification \"{$education->qualification}\"", $education);

        return redirect()->route('admin.education.index')->with('success', 'Qualification saved.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        $name = $education->qualification;
        $education->delete();
        Activity::record('deleted', "Deleted qualification \"{$name}\"");

        return redirect()->route('admin.education.index')->with('success', 'Qualification deleted.');
    }
}
