<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display the menu management page.
     *
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Http\Response
     */
    public function index(Cafe $cafe)
    {
        if ($cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $categories = $cafe->menuCategories()->with('menuItems')->get();
        
        return view('client.menu.index', compact('cafe', 'categories'));
    }

    /**
     * Store a new menu category.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Http\Response
     */
    public function storeCategory(Request $request, Cafe $cafe)
    {
        if ($cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $cafe->menuCategories()->create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Category created successfully!');
    }

    /**
     * Update a menu category.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MenuCategory  $category
     * @return \Illuminate\Http\Response
     */
    public function updateCategory(Request $request, MenuCategory $category)
    {
        if ($category->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Category updated successfully!');
    }

    /**
     * Delete a menu category.
     *
     * @param  \App\Models\MenuCategory  $category
     * @return \Illuminate\Http\Response
     */
    public function destroyCategory(MenuCategory $category)
    {
        if ($category->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $category->delete();

        return back()->with('success', 'Category deleted successfully!');
    }

    /**
     * Store a new menu item.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MenuCategory  $category
     * @return \Illuminate\Http\Response
     */
    public function storeItem(Request $request, MenuCategory $category)
    {
        if ($category->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_available' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $menuItem = $category->menuItems()->create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'is_available' => $request->boolean('is_available', true),
        ]);

        // Upload image if provided
        if ($request->hasFile('image')) {
            $menuItem->uploadImage($request->file('image'), 'menu', 'image');
        }

        return back()->with('success', 'Item created successfully!');
    }

    /**
     * Update a menu item.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MenuItem  $item
     * @return \Illuminate\Http\Response
     */
    public function updateItem(Request $request, MenuItem $item)
    {
        if ($item->menuCategory->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_available' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $item->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'is_available' => $request->boolean('is_available', true),
        ]);

        // Upload image if provided
        if ($request->hasFile('image')) {
            $item->uploadImage($request->file('image'), 'menu', 'image');
        }

        return back()->with('success', 'Item updated successfully!');
    }

    /**
     * Delete a menu item.
     *
     * @param  \App\Models\MenuItem  $item
     * @return \Illuminate\Http\Response
     */
    public function destroyItem(MenuItem $item)
    {
        if ($item->menuCategory->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $item->delete();

        return back()->with('success', 'Item deleted successfully!');
    }

    /**
     * Toggle the availability of a menu item.
     *
     * @param  \App\Models\MenuItem  $item
     * @return \Illuminate\Http\Response
     */
    public function toggleItemAvailability(MenuItem $item)
    {
        if ($item->menuCategory->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $item->update(['is_available' => !$item->is_available]);

        $status = $item->is_available ? 'available' : 'unavailable';
        return back()->with('success', "Item marked as {$status}!");
    }
} 