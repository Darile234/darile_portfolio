<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Re-encodes uploaded images with GD: fixes phone rotation, resizes, strips metadata
 * (and anything hidden inside the file) and writes an optimised original plus a WebP copy.
 */
class ImageProcessor
{
    /**
     * @param  int  $maxWidth  longest allowed width in pixels
     * @param  int  $maxHeight  longest allowed height in pixels
     * @param  float|null  $cropRatio  width/height ratio to centre-crop to (e.g. 4/5), or null to keep the original ratio
     * @param  bool  $cropFromTop  keep the top of the image when cropping vertically (portraits)
     * @return array{path: string, width: int, height: int}
     */
    public function store(
        UploadedFile $file,
        string $directory,
        int $maxWidth = 1920,
        int $maxHeight = 1920,
        ?float $cropRatio = null,
        bool $cropFromTop = false,
        int $quality = 85,
    ): array {
        $source = $this->load($file->getRealPath());
        $source = $this->applyExifOrientation($source, $file->getRealPath());

        [$srcX, $srcY, $srcW, $srcH] = $this->cropBox(imagesx($source), imagesy($source), $cropRatio, $cropFromTop);

        $scale = min(1, $maxWidth / $srcW, $maxHeight / $srcH);
        $width = max(1, (int) round($srcW * $scale));
        $height = max(1, (int) round($srcH * $scale));

        $hasAlpha = $this->hasTransparency($source);
        $canvas = imagecreatetruecolor($width, $height);
        if ($hasAlpha) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        }
        imagecopyresampled($canvas, $source, 0, 0, $srcX, $srcY, $width, $height, $srcW, $srcH);
        imagedestroy($source);

        $name = trim($directory, '/').'/'.Str::lower(Str::random(24));
        $extension = $hasAlpha ? 'png' : 'jpg';
        $disk = Storage::disk('public');

        $disk->put("{$name}.{$extension}", $this->encode($canvas, $extension, $quality));
        $disk->put("{$name}.webp", $this->encode($canvas, 'webp', $quality));
        imagedestroy($canvas);

        return ['path' => "{$name}.{$extension}", 'width' => $width, 'height' => $height];
    }

    /** @return \GdImage */
    private function load(string $path)
    {
        $info = @getimagesize($path);
        $image = match ($info[2] ?? null) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            default => false,
        };

        if (! $image) {
            throw new RuntimeException('The image could not be read.');
        }

        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        return $image;
    }

    /** Rotates phone photos according to their EXIF orientation (when the exif extension is available). */
    private function applyExifOrientation($image, string $path)
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $orientation = (int) (@exif_read_data($path)['Orientation'] ?? 1);

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => null,
        };

        if ($rotated) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    /** @return array{0: int, 1: int, 2: int, 3: int} x, y, width, height of the area to keep */
    private function cropBox(int $w, int $h, ?float $ratio, bool $fromTop): array
    {
        if (! $ratio) {
            return [0, 0, $w, $h];
        }

        if ($w / $h > $ratio) {
            $newW = (int) round($h * $ratio);

            return [(int) (($w - $newW) / 2), 0, $newW, $h];
        }

        $newH = (int) round($w / $ratio);
        $y = $fromTop ? (int) round(($h - $newH) * 0.15) : (int) (($h - $newH) / 2);

        return [0, $y, $w, $newH];
    }

    private function hasTransparency($image): bool
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $step = max(1, (int) (min($w, $h) / 40));

        for ($x = 0; $x < $w; $x += $step) {
            for ($y = 0; $y < $h; $y += $step) {
                if ((imagecolorat($image, $x, $y) >> 24) & 0x7F) {
                    return true;
                }
            }
        }

        return false;
    }

    private function encode($image, string $format, int $quality): string
    {
        ob_start();
        match ($format) {
            'jpg' => (function () use ($image, $quality) {
                imageinterlace($image, true); // progressive JPEG
                imagejpeg($image, null, $quality);
            })(),
            'png' => imagepng($image, null, 8),
            'webp' => imagewebp($image, null, $quality),
        };

        return (string) ob_get_clean();
    }
}
