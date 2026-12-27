<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Setting;
use App\Services\ImageProcessor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateImageVariants extends Command
{
    protected $signature = 'media:variants';

    protected $description = 'Create the small WebP versions of images uploaded before they were generated automatically';

    public function handle(ImageProcessor $images): int
    {
        $paths = collect([Setting::get('profile_photo')])
            ->merge(Project::query()->pluck('cover_image'))
            ->merge(ProjectImage::query()->pluck('path'))
            ->filter()->unique();

        $created = 0;
        foreach ($paths as $path) {
            if (! Storage::disk('public')->exists(ImageProcessor::smallPath($path)) && $images->makeSmallVariant($path)) {
                $created++;
                $this->line("  created {$path}");
            }
        }

        $this->info("{$created} small image(s) created, ".($paths->count() - $created).' already fine or too small.');

        return self::SUCCESS;
    }
}
