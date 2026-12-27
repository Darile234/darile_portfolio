<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteContent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'qualification', 'institution', 'field_of_study', 'location', 'start_date', 'end_date',
    'is_current', 'grade', 'description', 'is_visible', 'sort_order',
])]
class Education extends Model
{
    use FlushesSiteContent, HasFactory;

    protected $table = 'education';

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('end_date')->orderByDesc('start_date');
    }

    protected function period(): Attribute
    {
        return Attribute::get(function () {
            $start = $this->start_date?->format('Y');
            $end = $this->is_current ? 'Present' : $this->end_date?->format('Y');

            return $start && $end && $start === $end ? $end : trim(implode(' — ', array_filter([$start, $end])));
        });
    }
}
