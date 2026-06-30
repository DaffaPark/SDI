<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $userRoles = $request->session()->get('roles', []);

        \Log::info('Middleware CheckRole', [
            'required' => $roles,
            'user_roles' => $userRoles,
        ]);

        foreach ($roles as $role) {
            if (in_array($role, $userRoles)) {
                return $next($request);
            }
        }

        abort(403, 'Akses ditolak');
    }
}