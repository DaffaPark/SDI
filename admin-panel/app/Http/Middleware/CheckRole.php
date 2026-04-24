<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
{
    $userRoles = session('roles', []);
    
    // DEBUG: bisa ditambahkan log
    \Log::info('User roles: ' . json_encode($userRoles));
    
    foreach ($roles as $role) {
        if (in_array($role, $userRoles)) {
            return $next($request);
        }
    }
    
    abort(403, 'Unauthorized');
}
}
