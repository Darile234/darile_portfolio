<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Project::published()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        $active = $categories->contains($request->query('category')) ? $request->query('category') : null;

        $projects = Project::published()
            ->with('technologies')
            ->when($active, fn ($q) => $q->where('category', $active))
            ->ordered()
            ->paginate(9)
            ->withQueryString();

        return view('site.projects.index', compact('projects', 'categories', 'active'));
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $project->load(['images', 'technologies']);

        // Neighbours in the same order as the listing, for "previous / next" navigation.
        $ordered = Project::published()->ordered()->get(['id', 'slug', 'title']);
        $index = $ordered->search(fn ($p) => $p->id === $project->id);

        return view('site.projects.show', [
            'project' => $project,
            'previous' => $index > 0 ? $ordered[$index - 1] : null,
            'next' => $ordered[$index + 1] ?? null,
        ]);
    }
}
