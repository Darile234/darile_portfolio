<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Technology;
use App\Services\ImageProcessor;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private readonly ImageProcessor $images) {}

    public function index(Request $request): View
    {
        $filter = $request->query('filter');

        $projects = Project::query()
            ->withCount('images')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%'.$request->query('q').'%')
                ->orWhere('category', 'like', '%'.$request->query('q').'%')))
            ->when($filter === 'published', fn ($q) => $q->published())
            ->when($filter === 'draft', fn ($q) => $q->where('is_published', false))
            ->when($filter === 'featured', fn ($q) => $q->featured())
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.projects.index', compact('projects', 'filter'));
    }

    public function create(): View
    {
        return view('admin.projects.form', ['project' => new Project(['status' => ProjectStatus::InProgress])]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = DB::transaction(function () use ($request) {
            $project = new Project($request->projectData());
            $this->handleCover($request, $project);
            $project->save();
            $project->technologies()->sync($this->technologyPivot($request));

            return $project;
        });

        Activity::record('created', "Created project \"{$project->title}\"", $project);

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Project created. You can now add screenshots below.');
    }

    public function edit(Project $project): View
    {
        $project->load(['images', 'technologies']);

        return view('admin.projects.form', compact('project'));
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        DB::transaction(function () use ($request, $project) {
            $project->fill($request->projectData());
            $this->handleCover($request, $project);
            $project->save();
            $project->technologies()->sync($this->technologyPivot($request));
        });

        Activity::record('updated', "Updated project \"{$project->title}\"", $project);

        return redirect()->route('admin.projects.edit', $project)->with('success', 'Project saved.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $title = $project->title;
        $project->delete();

        Activity::record('deleted', "Deleted project \"{$title}\"");

        return redirect()->route('admin.projects.index')->with('success', "Project \"{$title}\" deleted.");
    }

    /** Quick publish / feature switches from the list. */
    public function toggle(Request $request, Project $project): RedirectResponse
    {
        $field = $request->validate(['field' => ['required', 'in:is_published,is_featured']])['field'];

        $project->update([$field => ! $project->{$field}]);

        $state = match ($field) {
            'is_published' => $project->is_published ? 'Published' : 'Unpublished',
            'is_featured' => $project->is_featured ? 'Featured' : 'Unfeatured',
        };
        Activity::record($field === 'is_published' ? 'published' : 'featured', "{$state} project \"{$project->title}\"", $project);

        return back()->with('success', "{$state} \"{$project->title}\".");
    }

    private function handleCover(ProjectRequest $request, Project $project): void
    {
        if ($request->hasFile('cover')) {
            Media::delete($project->getOriginal('cover_image'));
            $project->cover_image = $this->images->store($request->file('cover'), 'projects', 1920, 1200)['path'];
        } elseif ($request->boolean('remove_cover')) {
            Media::delete($project->cover_image);
            $project->cover_image = null;
        }
    }

    /** @return array<int, array{sort_order: int}> technology id => pivot data */
    private function technologyPivot(ProjectRequest $request): array
    {
        return collect(Technology::idsFromNames($request->technologyNames()))
            ->mapWithKeys(fn ($id, $i) => [$id => ['sort_order' => $i]])
            ->all();
    }
}
