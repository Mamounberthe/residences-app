<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Si l'utilisateur n'est pas connecté
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Vérifier si l'utilisateur a un des rôles autorisés
        $user = auth()->user();

        if (!in_array($user->role, $roles)) {
            // Redirection différente selon le rôle de l'utilisateur
            if ($user->role === 'manager') {
                return redirect()->route('manager.dashboard')
                    ->with('error', 'Vous n\'avez pas accès à cette section.');
            } elseif ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Vous n\'avez pas accès à cette section.');
            } else {
                abort(403, 'Accès non autorisé.');
            }
        }

        return $next($request);
    }
}
