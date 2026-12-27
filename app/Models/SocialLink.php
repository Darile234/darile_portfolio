<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteContent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['platform', 'label', 'url', 'is_visible', 'sort_order'])]
class SocialLink extends Model
{
    use FlushesSiteContent, HasFactory;

    /** Platforms with a dedicated icon in <x-brand-icon>. */
    public const PLATFORMS = [
        'github' => 'GitHub',
        'linkedin' => 'LinkedIn',
        'x' => 'X (Twitter)',
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'youtube' => 'YouTube',
        'telegram' => 'Telegram',
        'whatsapp' => 'WhatsApp',
        'tiktok' => 'TikTok',
        'website' => 'Website',
        'other' => 'Other',
    ];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function displayName(): string
    {
        return $this->label ?: (self::PLATFORMS[$this->platform] ?? ucfirst($this->platform));
    }
}
