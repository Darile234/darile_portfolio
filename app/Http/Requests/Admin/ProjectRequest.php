<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProjectStatus;
use App\Support\Uploads;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $project = $this->route('project');

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170', 'alpha_dash:ascii', Rule::unique('projects', 'slug')->ignore($project?->id)],
            'category' => ['nullable', 'string', 'max:80'],
            'summary' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:20000'],
            'role' => ['nullable', 'string', 'max:150'],
            'key_features' => ['nullable', 'string', 'max:6000'],
            'technologies' => ['nullable', 'string', 'max:1000'],
            'live_url' => ['nullable', 'url:http,https', 'max:500'],
            'repository_url' => ['nullable', 'url:http,https', 'max:500'],
            'status' => ['required', Rule::enum(ProjectStatus::class)],
            'started_at' => ['nullable', 'date'],
            'completed_at' => ['nullable', 'date', 'after_or_equal:started_at'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'cover' => ['nullable', Uploads::image(8192, 600, 400)],
            'cover_alt' => ['nullable', 'string', 'max:200'],
            'remove_cover' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'live_url' => 'live website URL',
            'repository_url' => 'GitHub repository URL',
            'completed_at' => 'completion date',
            'started_at' => 'start date',
        ];
    }

    /** Validated attributes ready for Project::fill(). */
    public function projectData(): array
    {
        $data = $this->safe()->except(['cover', 'remove_cover', 'technologies', 'key_features']);
        $data['key_features'] = Uploads::lines($this->input('key_features')) ?: null;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    /** @return array<int, string> */
    public function technologyNames(): array
    {
        return array_slice(array_filter(array_map('trim', explode(',', (string) $this->input('technologies')))), 0, 30);
    }
}
