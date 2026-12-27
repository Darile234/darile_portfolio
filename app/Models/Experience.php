<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteContent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'organization', 'job_title', 'location', 'employment_type', 'start_date', 'end_date',
    'is_current', 'description', 'responsibilities', 'achievements', 'is_visible', 'sort_order',
])]
class Experience extends Model
{
    use FlushesSiteContent, HasFactory;

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'is_visible' => 'boolean',
            'responsibilities' => 'array',
            'achievements' => 'array',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    /** Most recent first; current roles on top. */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_current')->orderByDesc('start_date')->orderBy('sort_order');
    }

    protected function period(): Attribute
    {
        return Attribute::get(function () {
            $start = $this->start_date?->format('M Y');
            $end = $this->is_current ? 'Present' : $this->end_date?->format('M Y');

            return trim(implode(' — ', array_filter([$start, $end])));
        });
    }
}
