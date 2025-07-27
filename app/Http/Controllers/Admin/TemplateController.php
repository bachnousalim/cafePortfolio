<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $templates = Template::latest()->get();
        $totalCafesWithTemplate = \App\Models\Cafe::whereHas('templates')->count();
        return view('admin.templates.index', compact('templates', 'totalCafesWithTemplate'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.templates.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:templates',
            'description' => 'nullable|string',
            'preview_url' => 'nullable|url',
            'config' => 'nullable|json',
            'is_active' => 'boolean',
        ]);

        $config = null;
        if ($request->filled('config')) {
            $config = json_decode($request->config, true);
        }

        Template::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'preview_url' => $request->preview_url,
            'config' => $config,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.templates.index')->with('success', 'Template créé avec succès !');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function show(Template $template)
    {
        return view('admin.templates.show', compact('template'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function edit(Template $template)
    {
        return view('admin.templates.edit', compact('template'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Template $template)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:templates,slug,' . $template->id,
            'description' => 'nullable|string',
            'preview_url' => 'nullable|url',
            'config' => 'nullable|json',
            'is_active' => 'boolean',
        ]);

        $config = null;
        if ($request->filled('config')) {
            $config = json_decode($request->config, true);
        }

        $template->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'preview_url' => $request->preview_url,
            'config' => $config,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.templates.index')->with('success', 'Template mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function destroy(Template $template)
    {
        if ($template->cafes()->count() > 0) {
            return redirect()->route('admin.templates.index')->with('error', 'Impossible de supprimer ce template car il est utilisé par des cafés.');
        }
        
        $template->delete();
        return redirect()->route('admin.templates.index')->with('success', 'Template supprimé avec succès !');
    }

    /**
     * Toggle the active status of the template.
     *
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function toggleActive(Template $template)
    {
        $template->update(['is_active' => !$template->is_active]);
        
        $status = $template->is_active ? 'activé' : 'désactivé';
        return back()->with('success', "Template {$status} avec succès !");
    }

    /**
     * Preview the template.
     *
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function preview(Template $template)
    {
        return view('admin.templates.preview', compact('template'));
    }
} 