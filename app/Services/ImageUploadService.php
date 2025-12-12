<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;

class ImageUploadService
{
    protected ?ImageManager $imageManager = null;

    public function __construct()
    {
        try {
            if (extension_loaded('gd')) {
                $this->imageManager = new ImageManager(new GdDriver());
            } elseif (extension_loaded('imagick')) {
                $this->imageManager = new ImageManager(new ImagickDriver());
            }
        } catch (\Throwable $e) {
            $this->imageManager = null;
        }
    }

    public function upload(UploadedFile $file, string $path): string
    {
        $disk = 'public';
        $storedPath = $file->store($path, $disk);

        // Resize to max width 1200px preserving aspect ratio (best effort)
        if ($this->imageManager) {
            try {
                $full = Storage::disk($disk)->path($storedPath);
                $image = $this->imageManager->read($full);
                if ($image->width() > 1200) {
                    $image->scale(width: 1200);
                    $image->save($full, 85);
                }
            } catch (\Throwable $e) {
                // fallback: keep original without resizing
            }
        }

        return $storedPath; // e.g. products/xxx.jpg
    }

    public function delete(string $path): void
    {
        Storage::disk('public')->delete($path);
    }

    public function resize(string $path, int $width, int $height): void
    {
        if (!$this->imageManager) {
            return;
        }
        try {
            $disk = 'public';
            $full = Storage::disk($disk)->path($path);
            $image = $this->imageManager->read($full);
            $image->cover($width, $height);
            $image->save($full, 85);
        } catch (\Throwable $e) {
            // keep original when resize fails
        }
    }
}
