<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Upload an image and store it in the appropriate folder
     *
     * @param UploadedFile $file
     * @param string $type (logo, cover, menu, gallery)
     * @param int $cafeId
     * @param string|null $oldImagePath
     * @return string
     */
    public function uploadImage(UploadedFile $file, string $type, int $cafeId, ?string $oldImagePath = null): string
    {
        // Delete old image if exists
        if ($oldImagePath) {
            $this->deleteImage($oldImagePath);
        }

        // Generate unique filename
        $filename = $this->generateUniqueFilename($file);
        
        // Determine the folder path based on type and cafe
        $folderPath = $this->getFolderPath($type, $cafeId);
        
        // Ensure the directory exists
        Storage::disk('public')->makeDirectory($folderPath);
        
        // Store the file
        $filePath = $file->storeAs($folderPath, $filename, 'public');
        
        return $filePath;
    }

    /**
     * Delete an image from storage
     *
     * @param string $imagePath
     * @return bool
     */
    public function deleteImage(?string $imagePath): bool
    {
        if (!$imagePath) {
            return false;
        }

        if (Storage::disk('public')->exists($imagePath)) {
            return Storage::disk('public')->delete($imagePath);
        }

        return false;
    }

    /**
     * Get the folder path for a specific type and cafe
     *
     * @param string $type
     * @param int $cafeId
     * @return string
     */
    private function getFolderPath(string $type, int $cafeId): string
    {
        $basePath = "cafes/{$cafeId}";
        
        switch ($type) {
            case 'logo':
                return "{$basePath}/logos";
            case 'cover':
                return "{$basePath}/covers";
            case 'menu':
                return "{$basePath}/menu";
            case 'gallery':
                return "{$basePath}/gallery";
            default:
                return "{$basePath}/misc";
        }
    }

    /**
     * Generate a unique filename for the uploaded file
     *
     * @param UploadedFile $file
     * @return string
     */
    private function generateUniqueFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $timestamp = now()->format('Y-m-d_H-i-s');
        $random = Str::random(8);
        
        return "{$name}_{$timestamp}_{$random}.{$extension}";
    }

    /**
     * Get the full URL for an image
     *
     * @param string|null $imagePath
     * @return string|null
     */
    public function getImageUrl(?string $imagePath): ?string
    {
        if (!$imagePath) {
            return null;
        }

        return Storage::disk('public')->url($imagePath);
    }

    /**
     * Check if an image exists
     *
     * @param string|null $imagePath
     * @return bool
     */
    public function imageExists(?string $imagePath): bool
    {
        if (!$imagePath) {
            return false;
        }

        return Storage::disk('public')->exists($imagePath);
    }

    /**
     * Get image size in bytes
     *
     * @param string $imagePath
     * @return int
     */
    public function getImageSize(string $imagePath): int
    {
        if ($this->imageExists($imagePath)) {
            return Storage::disk('public')->size($imagePath);
        }

        return 0;
    }

    /**
     * Get image dimensions
     *
     * @param string $imagePath
     * @return array|null
     */
    public function getImageDimensions(string $imagePath): ?array
    {
        if (!$this->imageExists($imagePath)) {
            return null;
        }

        $fullPath = Storage::disk('public')->path($imagePath);
        
        if (file_exists($fullPath)) {
            $imageInfo = getimagesize($fullPath);
            if ($imageInfo) {
                return [
                    'width' => $imageInfo[0],
                    'height' => $imageInfo[1],
                    'mime' => $imageInfo['mime']
                ];
            }
        }

        return null;
    }

    /**
     * Clean up orphaned images for a cafe
     *
     * @param int $cafeId
     * @return int Number of files deleted
     */
    public function cleanupOrphanedImages(int $cafeId): int
    {
        $cafePath = "cafes/{$cafeId}";
        $deletedCount = 0;

        if (Storage::disk('public')->exists($cafePath)) {
            $files = Storage::disk('public')->allFiles($cafePath);
            
            foreach ($files as $file) {
                // Check if the file is still referenced in the database
                $isReferenced = $this->isImageReferenced($file, $cafeId);
                
                if (!$isReferenced) {
                    Storage::disk('public')->delete($file);
                    $deletedCount++;
                }
            }
        }

        return $deletedCount;
    }

    /**
     * Check if an image is still referenced in the database
     *
     * @param string $imagePath
     * @param int $cafeId
     * @return bool
     */
    private function isImageReferenced(string $imagePath, int $cafeId): bool
    {
        // Check in cafes table
        $cafe = \App\Models\Cafe::where('id', $cafeId)
            ->where(function($query) use ($imagePath) {
                $query->where('logo', $imagePath)
                      ->orWhere('cover_image', $imagePath);
            })->exists();

        if ($cafe) {
            return true;
        }

        // Check in menu items
        $menuItem = \App\Models\MenuItem::whereHas('menuCategory', function($query) use ($cafeId) {
            $query->where('cafe_id', $cafeId);
        })->where('image', $imagePath)->exists();

        if ($menuItem) {
            return true;
        }

        // Check in gallery images
        $galleryImage = \App\Models\GalleryImage::whereHas('gallery', function($query) use ($cafeId) {
            $query->where('cafe_id', $cafeId);
        })->where('image', $imagePath)->exists();

        return $galleryImage;
    }
} 