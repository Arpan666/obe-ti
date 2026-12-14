<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PeranMiddleware
{
    public function handle(Request $request, Closure $next, string ...$peran)
    {
        $user = $request->user();
        abort_unless($user && in_array($user->peran(), $peran, true), 403, 'Anda tidak berhak mengakses halaman ini.');

        return $next($request);
    }
}
