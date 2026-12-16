<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureOwner
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->role !== 'owner') {
            abort(403, 'Hanya owner yang dapat melihat log aktivitas.');
        }

        return $next($request);
    }
}
