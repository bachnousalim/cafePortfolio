<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $totalUsers = User::count();
        $totalClients = User::whereHas('role', function ($query) {
            $query->where('slug', 'client');
        })->count();
        $totalCafes = Cafe::count();
        $publishedCafes = Cafe::where('is_published', true)->count();
        
        $recentClients = User::whereHas('role', function ($query) {
            $query->where('slug', 'client');
        })->latest()->take(5)->get();
        
        $recentCafes = Cafe::with('user')->latest()->take(5)->get();
        
        $recentUsers = User::latest()->take(5)->get();
        
        return view('admin.dashboard-new', compact(
            'totalUsers',
            'totalClients',
            'totalCafes',
            'publishedCafes',
            'recentUsers'
        ));
    }
} 