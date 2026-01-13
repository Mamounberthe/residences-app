<?php

namespace App\Http\Middleware;

use App\Models\Client;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureClientProfile
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return  mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        // Si l'utilisateur est un client, vérifier qu'il a un profil client
        if ($user && $user->role === 'client') {
            $clientProfile = Client::where('user_id', $user->id)->first();
            
            if (!$clientProfile) {
                // Éviter les boucles de redirection
                if (!$request->is('register/complete*') && !$request->is('client/*')) {
                    return redirect()->route('client.profile.complete')
                        ->with('error', 'Votre profil client est incomplet. Veuillez compléter vos informations.');
                }
            }
        }
        
        return $next($request);
    }
}
