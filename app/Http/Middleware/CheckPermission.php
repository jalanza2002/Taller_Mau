<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Check whether the authenticated user has the required permission.
     */
    public function handle(
        Request $request,
        Closure $next,
        string $permission
    ): Response {

        /** @var User|null $user */
        $user = $request->user();

        // The user must be authenticated.
        if (!$user) {
            abort(401, 'Debes iniciar sesión para continuar.');
        }

        // Super administrators have full access.
        if ($user->role === UserRole::SUPER_ADMIN) {
            return $next($request);
        }

        // Check the assigned permission.
        if (!$user->hasPermission($permission)) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        return $next($request);
    }
}
