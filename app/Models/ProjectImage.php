<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteContent;
use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['project_id', 'path', 'alt', 'caption', 'width', 'height', 'sort_order'])]
class ProjectImage extends Model
{
    use FlushesSiteContent, HasFactory;

    protected static function booted(): void
    {
        static::deleted(fn (ProjectImage $image) => Media::delete($image->path));
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => Storage::disk('public')->url($this->path));
    }
}
