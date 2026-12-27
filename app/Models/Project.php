<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use App\Models\Concerns\FlushesSiteContent;
use App\Models\Concerns\HasSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'title', 'slug', 'category', 'summary', 'description', 'role', 'key_features',
    'cover_image', 'cover_alt', 'live_url', 'repository_url', 'status',
    'started_at', 'completed_at', 'is_featured', 'is_published', 'published_at',
    'sort_order', 'meta_description',
])]
class Project extends Model
{
    use FlushesSiteContent, HasFactory, HasSlug;

    protected string $slugSource = 'title';

    protected function casts(): array
    {
        return [
            'key_features' => 'array',
            'status' => ProjectStatus::class,
            'started_at' => 'date',
            'completed_at' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Record the first time a project is published.
        static::saving(function (Project $project) {
            if ($project->is_published && ! $project->published_at) {
                $project->published_at = now();
            }
        });

        // Remove the cover and every screenshot file when a project is deleted.
        static::deleting(function (Project $project) {
            Media::delete($project->cover_image);
            $project->images()->get()->each->delete();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class)->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('completed_at')->orderByDesc('id');
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => $this->cover_image ? Storage::disk('public')->url($this->cover_image) : null);
    }
}
