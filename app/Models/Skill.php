<?php

namespace App\Models;

use App\Enums\ProficiencyLevel;
use App\Models\Concerns\FlushesSiteContent;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['skill_category_id', 'name', 'slug', 'level', 'description', 'icon', 'is_visible', 'sort_order'])]
class Skill extends Model
{
    use FlushesSiteContent, HasFactory, HasSlug;

    protected function casts(): array
    {
        return [
            'level' => ProficiencyLevel::class,
            'is_visible' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(SkillCategory::class, 'skill_category_id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
