<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  mixed ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        // kalau belum login atau role user tidak ada di daftar roles yang diizinkan
        if (! $user || ! in_array($user->role, $roles)) {
            return response()->json([
                'message' => 'Forbidden: role tidak diizinkan',
            ], 403);
        }

        return $next($request);
    }
}
