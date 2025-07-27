<?php

namespace App\Traits;

use App\Services\ImageService;
use Illuminate\Http\UploadedFile;

trait HasImages
{
    /**
     * Upload and store an image
     *
     * @param UploadedFile $file
     * @param string $type
     * @param string $field
     * @return bool
     */
    public function uploadImage(UploadedFile $file, string $type, string $field = 'image'): bool
    {
        $imageService = app(ImageService::class);
        
        // Get cafe ID (assuming the model has a cafe relationship or is a cafe)
        $cafeId = $this->getCafeId();
        
        // Get old image path
        $oldImagePath = $this->{$field};
        
        // Upload new image
        $newImagePath = $imageService->uploadImage($file, $type, $cafeId, $oldImagePath);
        
        // Update the model
        $this->update([$field => $newImagePath]);
        
        return true;
    }

    /**
     * Delete an image
     *
     * @param string $field
     * @return bool
     */
    public function deleteImage(string $field = 'image'): bool
    {
        $imageService = app(ImageService::class);
        
        $imagePath = $this->{$field};
        $deleted = $imageService->deleteImage($imagePath);
        
        if ($deleted) {
            $this->update([$field => null]);
        }
        
        return $deleted;
    }

    /**
     * Get the image URL
     *
     * @param string $field
     * @return string|null
     */
    public function getImageUrl(string $field = 'image'): ?string
    {
        $imageService = app(ImageService::class);
        return $imageService->getImageUrl($this->{$field});
    }

    /**
     * Check if image exists
     *
     * @param string $field
     * @return bool
     */
    public function hasImage(string $field = 'image'): bool
    {
        $imageService = app(ImageService::class);
        return $imageService->imageExists($this->{$field});
    }

    /**
     * Get image size
     *
     * @param string $field
     * @return int
     */
    public function getImageSize(string $field = 'image'): int
    {
        $imageService = app(ImageService::class);
        return $imageService->getImageSize($this->{$field});
    }

    /**
     * Get image dimensions
     *
     * @param string $field
     * @return array|null
     */
    public function getImageDimensions(string $field = 'image'): ?array
    {
        $imageService = app(ImageService::class);
        return $imageService->getImageDimensions($this->{$field});
    }

    /**
     * Get the cafe ID for this model
     *
     * @return int
     */
    protected function getCafeId(): int
    {
        // If this is a Cafe model
        if ($this instanceof \App\Models\Cafe) {
            return $this->id;
        }
        
        // If this model has a cafe relationship
        if (method_exists($this, 'cafe')) {
            return $this->cafe->id;
        }
        
        // If this model has a cafe_id field
        if (isset($this->cafe_id)) {
            return $this->cafe_id;
        }
        
        // If this model has a menuCategory relationship (for MenuItem)
        if (method_exists($this, 'menuCategory')) {
            return $this->menuCategory->cafe_id;
        }
        
        // If this model has a gallery relationship (for GalleryImage)
        if (method_exists($this, 'gallery')) {
            return $this->gallery->cafe_id;
        }
        
        throw new \Exception('Unable to determine cafe ID for this model');
    }

    /**
     * Boot the trait
     */
    protected static function bootHasImages()
    {
        static::deleting(function ($model) {
            // Delete all images when the model is deleted
            $imageService = app(ImageService::class);
            
            // Get all image fields
            $imageFields = $model->getImageFields();
            
            foreach ($imageFields as $field) {
                if ($model->{$field}) {
                    $imageService->deleteImage($model->{$field});
                }
            }
        });
    }

    /**
     * Get the image fields for this model
     *
     * @return array
     */
    protected function getImageFields(): array
    {
        // Default image fields based on model type
        if ($this instanceof \App\Models\Cafe) {
            return ['logo', 'cover_image'];
        }
        
        if ($this instanceof \App\Models\MenuItem) {
            return ['image'];
        }
        
        if ($this instanceof \App\Models\GalleryImage) {
            return ['image'];
        }
        
        return ['image'];
    }
} 