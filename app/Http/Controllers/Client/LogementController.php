<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Logement;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher la liste des logements disponibles
     */
    public function index()
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un client
        if (!$user || $user->role !== 'client') {
            return redirect()->route('login')
                ->with('error', 'Accès réservé aux clients.');
        }
        
        $client = Client::where('user_id', $user->id)->first();
        
        if (!$client) {
            return redirect()->route('client.profile.complete')
                ->with('error', 'Votre profil client est incomplet. Veuillez compléter vos informations.');
        }

        // Afficher tous les logements disponibles
        $logements = Logement::with('residence')
            ->where('status', 'disponible')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('client.logements.index', compact('logements'));
    }

    /**
     * Afficher les détails d'un logement
     */
    public function show($id)
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un client
        if (!$user || $user->role !== 'client') {
            return redirect()->route('login')
                ->with('error', 'Accès réservé aux clients.');
        }
        
        $client = Client::where('user_id', $user->id)->first();
        
        if (!$client) {
            return redirect()->route('client.profile.complete')
                ->with('error', 'Votre profil client est incomplet. Veuillez compléter vos informations.');
        }

        $logement = Logement::with('residence')->findOrFail($id);

        return view('client.logements.show', compact('logement'));
    }

    /**
     * Afficher le logement actuel du client
     */
    public function myCurrent()
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un client
        if (!$user || $user->role !== 'client') {
            return redirect()->route('login')
                ->with('error', 'Accès réservé aux clients.');
        }
        
        $client = Client::where('user_id', $user->id)->first();
        
        if (!$client) {
            return redirect()->route('client.profile.complete')
                ->with('error', 'Votre profil client est incomplet. Veuillez compléter vos informations.');
        }

        // Récupérer le logement actuel du client via ses contrats
        $currentLogement = null;
        $activeContract = $client->contrats()
            ->where('status', 'actif')
            ->with('logement.residence')
            ->first();

        if ($activeContract) {
            $currentLogement = $activeContract->logement;
        }

        return view('client.logements.current', compact('currentLogement', 'activeContract'));
    }
}
