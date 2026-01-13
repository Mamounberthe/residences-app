<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Afficher le formulaire pour compléter le profil client
     */
    public function complete()
    {
        $user = Auth::user();
        $client = Client::where('user_id', $user->id)->first();
        
        return view('auth.complete-profile', compact('user', 'client'));
    }
    
    /**
     * Traiter la soumission du profil client
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'adresse' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'infos_bancaires' => 'nullable|string|max:1000',
        ]);
        
        // Créer le profil client
        Client::create(array_merge($validated, [
            'user_id' => $user->id,
            'nom' => $user->name,
            'email' => $user->email,
            'statut' => 'actif',
        ]));
        
        return redirect()->route('dashboard')
            ->with('success', 'Votre profil client a été complété avec succès !');
    }
}
