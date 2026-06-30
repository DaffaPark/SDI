<?php

namespace App\Http\Middleware;

use Closure;

class CheckLevel
{
    public function handle($request, Closure $next, ...$levels)
    {
        $userLevel = session('id_level', 0);
        
        if (empty($levels)) {
            abort(403, 'Akses ditolak');
        }
        
        $allowed = false;
        foreach ($levels as $level) {
            if (str_starts_with($level, '>=')) {
                $min = (int) substr($level, 2);
                if ($userLevel >= $min) {
                    $allowed = true;
                    break;
                }
            } elseif (str_starts_with($level, '<=')) {
                $max = (int) substr($level, 2);
                if ($userLevel <= $max) {
                    $allowed = true;
                    break;
                }
            } elseif (is_numeric($level)) {
                if ($userLevel == (int) $level) {
                    $allowed = true;
                    break;
                }
            }
        }
        
        if (!$allowed) {
            abort(403, 'Akses ditolak');
        }
        
        return $next($request);
    }
}