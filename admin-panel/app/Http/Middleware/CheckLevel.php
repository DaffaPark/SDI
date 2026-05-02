<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckLevel
{
    public function handle(Request $request, Closure $next, $minLevel = 1)
    {
        $userLevel = session('id_level', 0);

        if ($userLevel >= (int) $minLevel) {
            return $next($request);
        }

        abort(403, 'Akses ditolak: level tidak mencukupi');
    }
}