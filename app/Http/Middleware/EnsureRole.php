<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        $allowed = $roles;
        if (in_array('admin', $roles, true)) {
            $allowed[] = 'coordinador';
        }

        if (! $user || ! in_array($user->role, $allowed, true)) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        if (! $user->is_active) {
            abort(403, 'Tu usuario está desactivado.');
        }

        return $next($request);
    }
}
