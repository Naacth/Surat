<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDivisionAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $division = null): Response
    {
        $user = auth()->user();
        
        // Admin dan pimpinan bisa akses semua
        if ($user->isAdmin() || $user->isPimpinan()) {
            return $next($request);
        }
        
        // Staff hanya bisa akses sesuai divisinya
        if ($user->isStaff()) {
            if ($division && $user->division !== $division) {
                abort(403, 'Anda tidak memiliki akses ke divisi ini.');
            }
        }
        
        return $next($request);
    }
}