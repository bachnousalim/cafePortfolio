<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CafeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
    $cafes = Cafe::where('user_id', Auth::id())->latest()->get();
        return view('client.cafes.index', compact('cafes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create()
    {
        $templates = Template::where('is_active', true)->get();
        return view('client.cafes.create', compact('templates'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'template_id' => 'required|exists:templates,id',
        ]);

        $cafe = Cafe::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'website' => $request->website,
            'city' => $request->city,
            'state' => $request->state,
            'zip_code' => $request->zip_code,
            'country' => $request->country,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'is_published' => false,
        ]);

        // Handle image uploads (optional)
        if ($request->hasFile('logo')) {
            // Store under cafes/{id}/logos and update 'logo' field
            $cafe->uploadImage($request->file('logo'), 'logo', 'logo');
        }

        if ($request->hasFile('cover_image')) {
            // Store under cafes/{id}/covers and update 'cover_image' field
            $cafe->uploadImage($request->file('cover_image'), 'cover', 'cover_image');
        }

        // Attach the template
        $cafe->templates()->attach($request->template_id, ['is_active' => true]);

        return redirect()->route('client.cafes.index')->with('success', 'Cafe created successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Contracts\View\View
     */
    public function show(Cafe $cafe)
    {
    if ($cafe->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $activeTemplate = $cafe->activeTemplate();
        $templates = Template::where('is_active', true)->get();

        return view('client.cafes.show', compact('cafe', 'activeTemplate', 'templates'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(Cafe $cafe)
    {
    if ($cafe->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        $templates = Template::where('is_active', true)->get();
        return view('client.cafes.edit', compact('cafe', 'templates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Cafe $cafe)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email|max:255',
        'address' => 'nullable|string|max:255',
        'city' => 'nullable|string|max:100',
        'state' => 'nullable|string|max:100',
        'zip_code' => 'nullable|string|max:20',
        'country' => 'nullable|string|max:100',
        'website' => 'nullable|url|max:255',
        'description' => 'nullable|string',
        'opening_hours' => 'nullable|array',   // <-- important
        'opening_hours.*' => 'nullable|string|max:100', // each day
        'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        'template_id' => 'nullable|exists:templates,id',
    ]);

    // Save cafe info (excluding files; files handled via ImageService below)
    $cafe->update(collect($validated)->except(['logo', 'cover_image'])->toArray());

    // Handle images via ImageService for consistent paths
    if ($request->hasFile('logo')) {
        $cafe->uploadImage($request->file('logo'), 'logo', 'logo');
    }

    if ($request->hasFile('cover_image')) {
        $cafe->uploadImage($request->file('cover_image'), 'cover', 'cover_image');
    }

    // Update template relation
    if ($request->filled('template_id')) {
        $cafe->templates()->syncWithoutDetaching([
            $request->template_id => ['is_active' => true]
        ]);
    }

    return redirect()->route('client.cafes.show', $cafe)->with('success', 'Cafe updated successfully.');
}


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Cafe $cafe)
    {
    if ($cafe->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        $cafe->delete();
        return redirect()->route('client.cafes.index')->with('success', 'Cafe deleted successfully!');
    }

    /**
     * Toggle the publish status of the cafe.
     *
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Http\RedirectResponse
     */
    public function togglePublish(Cafe $cafe)
    {
    if ($cafe->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        $cafe->update(['is_published' => !$cafe->is_published]);

        $status = $cafe->is_published ? 'published' : 'unpublished';
        return back()->with('success', "Cafe {$status} successfully!");
    }

    /**
     * Preview the cafe with a specific template.
     *
     * @param  \App\Models\Cafe  $cafe
     * @param  string  $template
     * @return \Illuminate\Contracts\View\View
     */
    public function preview(Cafe $cafe, $template)
    {
    if ($cafe->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Get the template by ID and use its slug
        $templateModel = \App\Models\Template::findOrFail($template);

        return view("templates.{$templateModel->slug}.index", compact('cafe', 'templateModel'));
    }

    /**
     * Set the template for the cafe.
     *
     * @param  \App\Models\Cafe  $cafe
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setTemplate(Cafe $cafe, Request $request)
    {
    if ($cafe->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'template_id' => 'required|exists:templates,id',
        ]);

        $cafe->templates()->sync([$request->template_id => ['is_active' => true]]);

        return back()->with('success', 'Template updated successfully!');
    }
}
