<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Restringe el acceso según el rol del usuario.
 * Si se permite "admin", también se permite al coordinador.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        // El rol admin incluye al coordinador en el acceso funcional.
        $allowed = $roles;
        if (in_array('admin', $roles, true)) {
            $allowed[] = 'coordinador';
        }

        // Sin sesión o con rol no permitido: acceso denegado.
        if (! $user || ! in_array($user->role, $allowed, true)) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        // Una cuenta desactivada no puede usar el sistema.
        if (! $user->is_active) {
            abort(403, 'Tu usuario está desactivado.');
        }

        return $next($request);
    }
}
