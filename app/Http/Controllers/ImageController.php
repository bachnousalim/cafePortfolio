<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use App\Models\MenuItem;
use App\Models\GalleryImage;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ImageController extends Controller
{
    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Upload a cafe logo
     */
    public function uploadCafeLogo(Request $request, Cafe $cafe): JsonResponse
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($cafe->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $cafe->uploadImage($request->file('logo'), 'logo', 'logo');
            
            return response()->json([
                'success' => true,
                'message' => 'Logo uploaded successfully',
                'image_url' => $cafe->getImageUrl('logo')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to upload logo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload a cafe cover image
     */
    public function uploadCafeCover(Request $request, Cafe $cafe): JsonResponse
    {
        $request->validate([
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        if ($cafe->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $cafe->uploadImage($request->file('cover_image'), 'cover', 'cover_image');
            
            return response()->json([
                'success' => true,
                'message' => 'Cover image uploaded successfully',
                'image_url' => $cafe->getImageUrl('cover_image')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to upload cover image: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload a menu item image
     */
    public function uploadMenuItemImage(Request $request, MenuItem $menuItem): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Check if user owns the cafe
        if ($menuItem->cafe->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $menuItem->uploadImage($request->file('image'), 'menu', 'image');
            
            return response()->json([
                'success' => true,
                'message' => 'Menu item image uploaded successfully',
                'image_url' => $menuItem->getImageUrl('image')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to upload menu item image: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload a gallery image
     */
    public function uploadGalleryImage(Request $request, GalleryImage $galleryImage): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        // Check if user owns the cafe
        if ($galleryImage->cafe->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $galleryImage->uploadImage($request->file('image'), 'gallery', 'image');
            
            return response()->json([
                'success' => true,
                'message' => 'Gallery image uploaded successfully',
                'image_url' => $galleryImage->getImageUrl('image')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to upload gallery image: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete an image
     */
    public function deleteImage(Request $request): JsonResponse
    {
        $request->validate([
            'model_type' => 'required|in:cafe,menu_item,gallery_image',
            'model_id' => 'required|integer',
            'field' => 'required|string'
        ]);

        try {
            $model = null;
            
            switch ($request->model_type) {
                case 'cafe':
                    $model = Cafe::findOrFail($request->model_id);
                    if ($model->user_id !== auth()->id()) {
                        return response()->json(['error' => 'Unauthorized'], 403);
                    }
                    break;
                    
                case 'menu_item':
                    $model = MenuItem::findOrFail($request->model_id);
                    if ($model->cafe->user_id !== auth()->id()) {
                        return response()->json(['error' => 'Unauthorized'], 403);
                    }
                    break;
                    
                case 'gallery_image':
                    $model = GalleryImage::findOrFail($request->model_id);
                    if ($model->cafe->user_id !== auth()->id()) {
                        return response()->json(['error' => 'Unauthorized'], 403);
                    }
                    break;
            }

            $model->deleteImage($request->field);
            
            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to delete image: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get image information
     */
    public function getImageInfo(Request $request): JsonResponse
    {
        $request->validate([
            'model_type' => 'required|in:cafe,menu_item,gallery_image',
            'model_id' => 'required|integer',
            'field' => 'required|string'
        ]);

        try {
            $model = null;
            
            switch ($request->model_type) {
                case 'cafe':
                    $model = Cafe::findOrFail($request->model_id);
                    break;
                    
                case 'menu_item':
                    $model = MenuItem::findOrFail($request->model_id);
                    break;
                    
                case 'gallery_image':
                    $model = GalleryImage::findOrFail($request->model_id);
                    break;
            }

            $info = [
                'has_image' => $model->hasImage($request->field),
                'image_url' => $model->getImageUrl($request->field),
                'image_size' => $model->getImageSize($request->field),
                'dimensions' => $model->getImageDimensions($request->field)
            ];
            
            return response()->json($info);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to get image info: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clean up orphaned images for a cafe
     */
    public function cleanupOrphanedImages(Cafe $cafe): JsonResponse
    {
        if ($cafe->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $deletedCount = $this->imageService->cleanupOrphanedImages($cafe->id);
            
            return response()->json([
                'success' => true,
                'message' => "Cleaned up {$deletedCount} orphaned images",
                'deleted_count' => $deletedCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to cleanup images: ' . $e->getMessage()
            ], 500);
        }
    }
} 