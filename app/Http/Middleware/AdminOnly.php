<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Cek apakah user adalah instance Admin
        if (!$user || !($user instanceof \App\Models\Admin)) {
            return response()->json([
                'message' => 'Akses ditolak. Hanya untuk Admin.',
            ], 403);
        }

        return $next($request);
    }
}
