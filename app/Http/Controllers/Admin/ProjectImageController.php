<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\ImageProcessor;
use App\Support\Uploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Screenshots attached to a project.
 */
class ProjectImageController extends Controller
{
    public const MAX_PER_PROJECT = 24;

    public function store(Request $request, Project $project, ImageProcessor $images): RedirectResponse
    {
        $remaining = self::MAX_PER_PROJECT - $project->images()->count();

        $request->validate([
            'screenshots' => ['required', 'array', 'min:1', 'max:'.max(1, min(10, $remaining))],
            'screenshots.*' => [Uploads::image(8192, 400, 300)],
        ], [
            'screenshots.max' => $remaining > 0
                ? "You can upload up to :max screenshots at a time (and {$remaining} more for this project)."
                : 'This project already has the maximum of '.self::MAX_PER_PROJECT.' screenshots.',
        ]);

        abort_if($remaining <= 0, 422);

        $order = (int) $project->images()->max('sort_order');
        foreach ($request->file('screenshots') as $file) {
            $stored = $images->store($file, "projects/{$project->id}", 1920, 1920);
            $project->images()->create($stored + ['sort_order' => ++$order]);
        }

        Activity::record('uploaded', 'Added '.count($request->file('screenshots'))." screenshot(s) to \"{$project->title}\"", $project);

        return redirect()->to(route('admin.projects.edit', $project).'#screenshots')->with('success', 'Screenshots uploaded.');
    }

    public function update(Request $request, Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $image->update($request->validate([
            'alt' => ['nullable', 'string', 'max:200'],
            'caption' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]));

        return redirect()->to(route('admin.projects.edit', $project).'#screenshots')->with('success', 'Screenshot details saved.');
    }

    public function destroy(Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $image->delete();
        Activity::record('deleted', "Removed a screenshot from \"{$project->title}\"", $project);

        return redirect()->to(route('admin.projects.edit', $project).'#screenshots')->with('success', 'Screenshot removed.');
    }
}
