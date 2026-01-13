<?php

namespace App\Http\Middleware;

use App\Models\Client;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un client
        if (!$user || $user->role !== 'client') {
            return redirect()->route('login')
                ->with('error', 'Accès réservé aux clients.');
        }
        
        // Vérifier que le client a un profil complet
        $clientProfile = Client::where('user_id', $user->id)->first();
        
        if (!$clientProfile) {
            // Autoriser l'accès à la page de complétion
            if (!$request->is('register/complete*')) {
                return redirect()->route('client.profile.complete')
                    ->with('error', 'Votre profil client est incomplet. Veuillez compléter vos informations.');
            }
        }
        
        return $next($request);
    }
}
