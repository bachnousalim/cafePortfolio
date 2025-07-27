<?php

namespace App\Http\Middleware;

use App\Models\Cafe;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CafeOwnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cafeId = $request->route('cafe');
        
        if ($cafeId instanceof Cafe) {
            $cafeId = $cafeId->id;
        }
        
        if (!auth()->check() || 
            (!auth()->user()->isAdmin() && 
             !auth()->user()->cafes()->where('id', $cafeId)->exists())) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
} 