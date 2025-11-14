<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UpdateLastSeen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Update last_seen setiap 1 menit untuk mengurangi database queries
            $user = Auth::user();
            if (!$user->last_seen || $user->last_seen->lt(now()->subMinute())) {
                $user->update(['last_seen' => now()]);
            }
        }
        
        return $next($request);
    }
}
