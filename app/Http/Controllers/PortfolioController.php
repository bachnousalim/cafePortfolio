<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /**
     * Display the specified cafe portfolio.
     */
    public function show(Cafe $cafe)
    {
        // Check if the cafe is published
        if (!$cafe->is_published) {
            abort(404);
        }

        // Get the active template
        $template = $cafe->activeTemplate();
        
        if (!$template) {
            abort(404, 'This cafe does not have an active template.');
        }
        
        // Load all related data
        $cafe->load(['menuCategories.menuItems', 'galleries.galleryImages', 'socialLinks']);
        
        return view('templates.' . $template->slug . '.index', compact('cafe', 'template'));
    }
} 