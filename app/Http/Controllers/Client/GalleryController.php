<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Http\Response
     */
    public function index(Cafe $cafe)
    {
        if ($cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        $galleries = $cafe->galleries()->with('galleryImages')->get();
        return view('client.galleries.index', compact('cafe', 'galleries'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Cafe $cafe)
    {
        if ($cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $gallery = $cafe->galleries()->create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('client.galleries.index', $cafe)
            ->with('success', 'Galerie créée avec succès !');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Gallery  $gallery
     * @return \Illuminate\Http\Response
     */
    public function show(Gallery $gallery)
    {
        if ($gallery->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        return view('client.galleries.show', compact('gallery'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Gallery  $gallery
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Gallery $gallery)
    {
        if ($gallery->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $gallery->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Gallery updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Gallery  $gallery
     * @return \Illuminate\Http\Response
     */
    public function destroy(Gallery $gallery)
    {
        if ($gallery->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete all images
        foreach ($gallery->galleryImages as $image) {
            $image->deleteImage('image');
            $image->delete();
        }

        $gallery->delete();

        return redirect()->route('client.galleries.index', $gallery->cafe)
            ->with('success', 'Gallery deleted successfully!');
    }

    /**
     * Store a new image in the gallery.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Gallery  $gallery
     * @return \Illuminate\Http\Response
     */
    public function storeImage(Request $request, Gallery $gallery)
    {
        if ($gallery->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'image' => 'required|image|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            // Use database transaction to ensure data consistency
            return \DB::transaction(function () use ($request, $gallery) {
                // Upload image first to get the path
                $imageService = app(\App\Services\ImageService::class);
                $imagePath = $imageService->uploadImage(
                    $request->file('image'), 
                    'gallery', 
                    $gallery->cafe_id
                );

                // Create gallery image with the image path
                $galleryImage = $gallery->galleryImages()->create([
                    'image' => $imagePath,
                    'title' => $request->title,
                    'description' => $request->description,
                ]);

                return back()->with('success', 'Image uploaded successfully!');
            });
        } catch (\Exception $e) {
            // If there's an error, try to clean up any uploaded file
            if (isset($imagePath) && \Storage::disk('public')->exists($imagePath)) {
                \Storage::disk('public')->delete($imagePath);
            }
            
            return back()->withErrors(['image' => 'Erreur lors de l\'upload de l\'image: ' . $e->getMessage()]);
        }
    }

    /**
     * Get image data for editing.
     *
     * @param  \App\Models\GalleryImage  $image
     * @return \Illuminate\Http\JsonResponse
     */
    public function getImage(GalleryImage $image)
    {
        if ($image->gallery->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return response()->json([
            'id' => $image->id,
            'title' => $image->title,
            'description' => $image->description,
            'image_url' => $image->getImageUrl('image'),
            'created_at' => $image->created_at->format('d/m/Y H:i')
        ]);
    }

    /**
     * Update the specified image.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\GalleryImage  $image
     * @return \Illuminate\Http\Response
     */
    public function updateImage(Request $request, GalleryImage $image)
    {
        if ($image->gallery->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $image->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Image updated successfully!');
    }

    /**
     * Remove the specified image.
     *
     * @param  \App\Models\GalleryImage  $image
     * @return \Illuminate\Http\Response
     */
    public function destroyImage(GalleryImage $image)
    {
        if ($image->gallery->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete image using the new system
        $image->deleteImage('image');
        $image->delete();

        return back()->with('success', 'Image deleted successfully!');
    }
} 