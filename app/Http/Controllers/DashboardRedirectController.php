<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardRedirectController extends Controller
{
    /**
     * Rediriger vers le bon dashboard selon le rôle
     */
    public function redirect(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect('/');
        }
        
        // Redirection selon le rôle
        if ($user->role === 'admin' || $user->role === 'manager') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'client') {
            // Vérifier si le client a un profil
            $clientProfile = \App\Models\Client::where('user_id', $user->id)->first();
            
            if (!$clientProfile) {
                return redirect()->route('client.profile.complete')
                    ->with('error', 'Votre profil client est incomplet. Veuillez compléter vos informations.');
            }
            
            return redirect()->route('client.dashboard');
        } else {
            return redirect('/');
        }
    }
}
