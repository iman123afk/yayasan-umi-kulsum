<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

trait HasImage
{
    public function generateThumbnail($image_path, $thumbnail_path)
    {
        if (!Storage::disk('public')->exists($thumbnail_path)) {
            Storage::disk('public')->makeDirectory($thumbnail_path);
        }

        // Generate and save thumbnail
        $image = Image::make(storage_path('app/public/' . $image_path));
        $image->fit(300, 300);
        $image->save(storage_path('app/public/' . $thumbnail_path . '/' . basename($image_path)));
    }

    public function getThumbnailUrlAttribute()
    {
        $thumbnail_path = 'thumbnails/' . basename($this->image_path);
        if (!Storage::disk('public')->exists('thumbnails/' . basename($this->image_path))) {
            $this->generateThumbnail($this->image_path, 'thumbnails');
        }
        return asset('storage/thumbnails/' . basename($this->image_path));
    }

    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }

    public static function bootHasImage()
    {
        static::creating(function ($model) {
            if (request()->hasFile('image')) {
                $model->handleImageUpload(request()->file('image'));
            }
        });

        static::updating(function ($model) {
            if (request()->hasFile('image')) {
                $model->handleImageUpload(request()->file('image'));
            }
        });

        static::deleting(function ($model) {
            $model->deleteImages();
        });
    }

    protected function handleImageUpload($file)
    {
        // Delete old images if updating
        if ($this->image_path) {
            $this->deleteImages();
        }

        $path = $file->store('galeri', 'public');
        $this->image_path = $path;

        // Compress original image
        $image = Image::make(storage_path('app/public/' . $path));
        $image->save(quality: 60);

        // Generate thumbnail
        $this->generateThumbnail($path, 'thumbnails');
    }

    protected function deleteImages()
    {
        if (!$this->image_path) {
            return;
        }

        $path_parts = pathinfo($this->image_path);
        $thumbnail_path = $path_parts['dirname'] . '/thumbnails/' . $path_parts['filename'] . '_thumb.' . $path_parts['extension'];

        // Delete original and thumbnail
        Storage::disk('public')->delete($this->image_path);
        Storage::disk('public')->delete($thumbnail_path);
    }
} 