<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use Illuminate\Http\Request;

class CafeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cafes = Cafe::with('user')->latest()->get();
        return view('admin.cafes.index', compact('cafes'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Http\Response
     */
    public function show(Cafe $cafe)
    {
        return view('admin.cafes.show', compact('cafe'));
    }

    /**
     * Toggle the publish status of the cafe.
     *
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Http\Response
     */
    public function togglePublish(Cafe $cafe)
    {
        $cafe->update(['is_published' => !$cafe->is_published]);
        
        $status = $cafe->is_published ? 'published' : 'unpublished';
        return back()->with('success', "Cafe {$status} successfully!");
    }

    /**
     * Preview the cafe.
     *
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Http\Response
     */
    public function preview(Cafe $cafe)
    {
        return view('admin.cafes.preview', compact('cafe'));
    }
} 