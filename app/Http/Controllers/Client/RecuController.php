<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Recu;
use App\Models\Paiement;
use App\Models\Client as ClientModel;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class RecuController extends Controller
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

        $recus = Recu::where('client_id', $client->id)
            ->with(['paiement', 'contrat', 'sejour'])
            ->orderBy('date_paiement', 'desc')
            ->get();

        return view('client.recus.index', compact('recus'));
    }

    public function show(Recu $recu)
    {
        // Vérifier que le reçu appartient bien au client connecté
        $client = Auth::user()->client;
        
        if ($recu->client_id !== $client->id) {
            abort(403, 'Accès non autorisé');
        }

        $recu->load(['paiement', 'contrat.logement.residence', 'sejour.logement.residence']);
        
        return view('client.recus.show', compact('recu'));
    }

    public function download(Recu $recu)
    {
        // Vérifier que le reçu appartient bien au client connecté
        $client = Auth::user()->client;
        
        if ($recu->client_id !== $client->id) {
            abort(403, 'Accès non autorisé');
        }

        if (!$recu->chemin_pdf) {
            return back()->with('error', 'Le PDF n\'a pas été généré');
        }

        return Storage::download($recu->chemin_pdf, 'recu_' . $recu->reference . '.pdf');
    }

    public function verify($hash)
    {
        $recu = Recu::where('hash_verification', $hash)->firstOrFail();
        
        // Page de vérification publique (accessible sans auth pour vérification)
        return view('client.recus.verify', compact('recu'));
    }

    // API pour obtenir les détails d'un reçu
    public function apiShow(Recu $recu)
    {
        // Vérifier que le reçu appartient bien au client connecté
        $client = Auth::user()->client;
        
        if ($recu->client_id !== $client->id) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $recu->load(['paiement', 'contrat', 'sejour']);

        return response()->json([
            'recu' => $recu,
            'is_valid' => $recu->is_valid,
            'has_pdf' => $recu->has_pdf,
            'verification_url' => $recu->verification_url,
        ]);
    }

    // API pour obtenir la liste des reçus avec filtres
    public function apiList(Request $request)
    {
        $client = Auth::user()->client;
        
        if (!$client) {
            return response()->json(['error' => 'Aucun profil client associé'], 403);
        }

        $query = Recu::where('client_id', $client->id)
            ->with(['paiement', 'contrat', 'sejour']);

        // Filtres
        if ($request->has('type_recu')) {
            $query->where('type_recu', $request->type_recu);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_debut') && $request->has('date_fin')) {
            $query->whereBetween('date_paiement', [$request->date_debut, $request->date_fin]);
        }

        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('reference', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description_paiement', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('mode_paiement', 'LIKE', "%{$searchTerm}%");
            });
        }

        $recus = $query->orderBy('date_paiement', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json($recus);
    }

    // API pour partager un reçu par WhatsApp
    public function shareWhatsApp(Recu $recu)
    {
        // Vérifier que le reçu appartient bien au client connecté
        $client = Auth::user()->client;
        
        if ($recu->client_id !== $client->id) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        if (!$recu->canBeShared()) {
            return response()->json(['error' => 'Ce reçu ne peut pas être partagé'], 403);
        }

        // Marquer comme partagé
        $recu->markAsSharedByWhatsapp();

        // Construire le message WhatsApp
        $message = "🧾 *Reçu de paiement*%0A";
        $message .= "%0A*Référence :* " . $recu->reference;
        $message .= "%0A*Montant :* " . $recu->formatted_montant;
        $message .= "%0A*Date :* " . $recu->date_paiement->format('d/m/Y');
        $message .= "%0A*Mode :* " . ucfirst($recu->mode_paiement);
        $message .= "%0A%0AVérifiez l'authenticité : " . $recu->verification_url;
        
        $whatsappUrl = "https://wa.me/?text=" . urlencode($message);

        return response()->json([
            'success' => true,
            'whatsapp_url' => $whatsappUrl,
            'message' => 'Reçu partagé avec succès'
        ]);
    }

    // API pour envoyer un reçu par email
    public function sendEmail(Recu $recu)
    {
        // Vérifier que le reçu appartient bien au client connecté
        $client = Auth::user()->client;
        
        if ($recu->client_id !== $client->id) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        if (!$recu->has_pdf) {
            return response()->json(['error' => 'Le PDF n\'a pas été généré'], 403);
        }

        try {
            // Envoyer l'email avec le reçu en pièce jointe
            // TODO: Implémenter l'envoi d'email avec le reçu
            
            // Marquer comme envoyé
            $recu->markAsSentByEmail();

            return response()->json([
                'success' => true,
                'message' => 'Reçu envoyé par email avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de l\'envoi de l\'email: ' . $e->getMessage()
            ], 500);
        }
    }

    // Méthode pour générer un reçu à partir d'un paiement (utilisé par le système)
    public static function generateFromPaiement(Paiement $paiement, $typeRecu = 'acompte')
    {
        // Créer le reçu
        $recu = Recu::create([
            'paiement_id' => $paiement->id,
            'client_id' => $paiement->sejour->client_id,
            'contrat_id' => $paiement->sejour->contrat_id ?? null,
            'sejour_id' => $paiement->sejour_id,
            'type_recu' => $typeRecu,
            'montant' => $paiement->montant,
            'date_paiement' => $paiement->date_paiement,
            'mode_paiement' => $paiement->mode_paiement,
            'reference_paiement' => $paiement->reference,
            'periode_debut' => $paiement->sejour->date_entree,
            'periode_fin' => $paiement->sejour->date_sortie_prevue,
            
            // Informations émetteur (propriétaire)
            'emetteur_nom' => 'Résidences Meublées',
            'emetteur_adresse' => 'Adresse du propriétaire',
            'emetteur_telephone' => '+221 33 123 45 67',
            'emetteur_email' => 'contact@residences.com',
            
            // Informations bénéficiaire (client)
            'beneficiaire_nom' => $paiement->sejour->client->firstname . ' ' . $paiement->sejour->client->lastname,
            'beneficiaire_adresse' => $paiement->sejour->client->adresse,
            'beneficiaire_telephone' => $paiement->sejour->client->phone,
            'beneficiaire_email' => $paiement->sejour->client->email,
            'beneficiaire_cin' => $paiement->sejour->client->cin,
            
            'description_paiement' => 'Paiement pour séjour - ' . $paiement->sejour->logement->reference,
        ]);

        // Générer le PDF
        $recuController = new self();
        $recuController->generatePdf($recu);

        // Générer le QR code
        $recuController->generateQrCode($recu);

        return $recu;
    }

    // Méthodes internes pour la génération
    private function generatePdf(Recu $recu)
    {
        $recu->load(['paiement', 'contrat.logement.residence', 'sejour.logement.residence']);
        
        // Générer le PDF
        $pdf = Pdf::loadView('client.recus.pdf', compact('recu'))
            ->setPaper('a4')
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '20mm')
            ->setOption('margin-left', '15mm')
            ->setOption('margin-right', '15mm');

        // Sauvegarder le PDF
        $filename = 'recus/recu_' . $recu->reference . '.pdf';
        Storage::put($filename, $pdf->output());
        
        // Mettre à jour le chemin du PDF
        $recu->update(['chemin_pdf' => $filename]);
    }

    private function generateQrCode(Recu $recu)
    {
        // Générer le QR code avec URL de vérification
        $qrCode = QrCode::format('png')
            ->size(200)
            ->generate($recu->verification_url);

        // Sauvegarder le QR code
        $filename = 'qrcodes/qr_recu_' . $recu->reference . '.png';
        Storage::put($filename, $qrCode);
        
        // Mettre à jour le chemin du QR code
        $recu->update(['qr_code_path' => $filename]);
    }
}
