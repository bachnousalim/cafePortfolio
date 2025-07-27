<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    /**
     * Display the social links management page.
     *
     * @param  \App\Models\Cafe  $cafe
     * @return \Illuminate\Http\Response
     */
    public function index(Cafe $cafe)
    {
        if ($cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $socialLinks = $cafe->socialLinks()->get();
        
        return view('client.social_links.index', compact('cafe', 'socialLinks'));
    }

    /**
     * Store a new social link.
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
            'platform' => 'required|string|max:255',
            'url' => 'required|url|max:255',
            'is_active' => 'boolean',
        ]);

        $cafe->socialLinks()->create([
            'platform' => $request->platform,
            'url' => $request->url,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Social link created successfully!');
    }

    /**
     * Update a social link.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SocialLink  $socialLink
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SocialLink $socialLink)
    {
        if ($socialLink->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'platform' => 'required|string|max:255',
            'url' => 'required|url|max:255',
            'is_active' => 'boolean',
        ]);

        $socialLink->update([
            'platform' => $request->platform,
            'url' => $request->url,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Social link updated successfully!');
    }

    /**
     * Delete a social link.
     *
     * @param  \App\Models\SocialLink  $socialLink
     * @return \Illuminate\Http\Response
     */
    public function destroy(SocialLink $socialLink)
    {
        if ($socialLink->cafe->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $socialLink->delete();

        return back()->with('success', 'Social link deleted successfully!');
    }
} 