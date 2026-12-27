<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteContent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * CV files are stored on the private "local" disk and only served through the download route.
 */
#[Fillable(['original_name', 'path', 'size', 'is_active'])]
class CvDocument extends Model
{
    use FlushesSiteContent, HasFactory;

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public static function current(): ?self
    {
        return static::active()->latest('id')->first();
    }

    /** Make this the only downloadable CV. */
    public function activate(): void
    {
        DB::transaction(function () {
            static::query()->whereKeyNot($this->getKey())->update(['is_active' => false]);
            $this->forceFill(['is_active' => true])->save();
        });
    }
}
