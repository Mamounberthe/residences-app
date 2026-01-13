<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contrat;
use App\Models\Client as ClientModel;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ContratController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $client = Auth::user()->client;
        
        if (!$client) {
            return redirect()->route('dashboard')
                ->with('error', 'Aucun profil client associé à votre compte');
        }

        $contrats = Contrat::where('client_id', $client->id)
            ->with(['logement.residence', 'reservation'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('client.contrats.index', compact('contrats'));
    }

    public function show(Contrat $contrat)
    {
        // Vérifier que le contrat appartient bien au client connecté
        $client = Auth::user()->client;
        
        if ($contrat->client_id !== $client->id) {
            abort(403, 'Accès non autorisé');
        }

        $contrat->load(['logement.residence', 'reservation']);
        
        return view('client.contrats.show', compact('contrat'));
    }

    public function signForm($hash)
    {
        $contrat = Contrat::where('hash_verification', $hash)->firstOrFail();
        
        // Vérifier que le contrat appartient bien au client connecté
        $client = Auth::user()->client;
        
        if ($contrat->client_id !== $client->id) {
            abort(403, 'Accès non autorisé');
        }

        if (!$contrat->canBeSigned()) {
            return view('client.contrats.sign-error', [
                'contrat' => $contrat,
                'error' => 'Ce contrat ne peut plus être signé'
            ]);
        }

        if ($contrat->date_signature_client) {
            return view('client.contrats.sign-error', [
                'contrat' => $contrat,
                'error' => 'Vous avez déjà signé ce contrat'
            ]);
        }

        return view('client.contrats.sign', compact('contrat'));
    }

    public function sign(Request $request, Contrat $contrat)
    {
        // Vérifier que le contrat appartient bien au client connecté
        $client = Auth::user()->client;
        
        if ($contrat->client_id !== $client->id) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        if (!$contrat->canBeSigned()) {
            return response()->json(['error' => 'Ce contrat ne peut pas être signé'], 403);
        }

        if ($contrat->date_signature_client) {
            return response()->json(['error' => 'Vous avez déjà signé ce contrat'], 403);
        }

        $request->validate([
            'signature' => 'required|string',
            'accept_terms' => 'required|accepted',
        ]);

        // Enregistrer la signature (en pratique, ce serait une signature numérique ou base64)
        $signatureData = $request->input('signature');
        
        $contrat->signByClient($signatureData);

        // Si le propriétaire a déjà signé, marquer comme complètement signé
        if ($contrat->is_fully_signed) {
            $contrat->markAsSigned();
            
            // Notifier le propriétaire (TODO: implémenter la notification)
        }

        return response()->json([
            'success' => true,
            'message' => 'Contrat signé avec succès',
            'redirect_url' => route('client.contrats.show', $contrat)
        ]);
    }

    public function download(Contrat $contrat)
    {
        // Vérifier que le contrat appartient bien au client connecté
        $client = Auth::user()->client;
        
        if ($contrat->client_id !== $client->id) {
            abort(403, 'Accès non autorisé');
        }

        if (!$contrat->chemin_pdf) {
            return back()->with('error', 'Le PDF n\'a pas été généré');
        }

        return Storage::download($contrat->chemin_pdf, 'contrat_' . $contrat->reference . '.pdf');
    }

    public function verify($hash)
    {
        $contrat = Contrat::where('hash_verification', $hash)->firstOrFail();
        
        // Page de vérification publique (accessible sans auth pour vérification)
        return view('client.contrats.verify', compact('contrat'));
    }

    // API pour obtenir les détails d'un contrat
    public function apiShow(Contrat $contrat)
    {
        // Vérifier que le contrat appartient bien au client connecté
        $client = Auth::user()->client;
        
        if ($contrat->client_id !== $client->id) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $contrat->load(['logement.residence', 'reservation']);

        return response()->json([
            'contrat' => $contrat,
            'can_sign' => $contrat->canBeSigned() && !$contrat->date_signature_client,
            'is_signed' => (bool) $contrat->date_signature_client,
            'is_fully_signed' => $contrat->is_fully_signed,
            'verification_url' => $contrat->verification_url,
        ]);
    }

    // API pour obtenir l'historique des signatures
    public function apiSignatureHistory(Contrat $contrat)
    {
        // Vérifier que le contrat appartient bien au client connecté
        $client = Auth::user()->client;
        
        if ($contrat->client_id !== $client->id) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $history = [
            'client_signature' => [
                'signed' => (bool) $contrat->date_signature_client,
                'date' => $contrat->date_signature_client ? $contrat->date_signature_client->format('d/m/Y H:i') : null,
                'ip_address' => request()->ip(), // En pratique, stocker l'IP lors de la signature
            ],
            'proprietaire_signature' => [
                'signed' => (bool) $contrat->date_signature_proprietaire,
                'date' => $contrat->date_signature_proprietaire ? $contrat->date_signature_proprietaire->format('d/m/Y H:i') : null,
            ],
            'status' => $contrat->status,
            'is_valid' => $contrat->isValid(),
        ];

        return response()->json($history);
    }
}
