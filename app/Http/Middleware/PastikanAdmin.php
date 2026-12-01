<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PastikanAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        abort_unless($user && $user->peran === 'admin' && $user->status === 'aktif', 403);

        return $next($request);
    }
}