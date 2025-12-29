<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ManagerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return redirect()->route('dashboard')
                ->with('error', 'Accès non autorisé. Droits de gestionnaire requis.');
        }

        return $next($request);
    }
}
