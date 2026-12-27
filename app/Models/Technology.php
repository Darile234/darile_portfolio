<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

#[Fillable(['name', 'slug'])]
class Technology extends Model
{
    use HasFactory, HasSlug;

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }

    /**
     * Turn a list of names (e.g. ["Laravel", "MySQL"]) into technology ids, creating missing ones.
     *
     * @param  array<int, string>  $names
     * @return array<int, int>
     */
    public static function idsFromNames(array $names): array
    {
        return collect($names)
            ->map(fn ($n) => trim((string) $n))
            ->filter()
            ->unique(fn ($n) => Str::lower($n))
            ->map(fn ($n) => static::query()->firstOrCreate(['slug' => Str::slug($n)], ['name' => $n])->id)
            ->values()
            ->all();
    }
}
