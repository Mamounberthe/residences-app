<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contrat;
use App\Models\Reservation;
use App\Models\Logement;
use App\Models\Client;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContratSigneMail;
use Carbon\Carbon;

class ContratController extends Controller
{
    public function index()
    {
        $contrats = Contrat::with(['reservation', 'client', 'logement'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.contrats.index', compact('contrats'));
    }

    public function create()
    {
        $reservations = Reservation::whereDoesntHave('contrat')
            ->with(['client', 'logement'])
            ->get();
            
        return view('admin.contrats.create', compact('reservations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'type_contrat' => 'required|in:standard,court_terme,long_terme',
            'montant_total' => 'required|numeric|min:0',
            'caution' => 'required|numeric|min:0',
            'mode_paiement' => 'required|string',
            'clauses_specifiques' => 'nullable|array',
            'conditions_particulieres' => 'nullable|string',
        ]);

        $reservation = Reservation::findOrFail($validated['reservation_id']);
        
        // Créer le contrat
        $contrat = Contrat::create([
            'reservation_id' => $validated['reservation_id'],
            'client_id' => $reservation->client_id,
            'logement_id' => $reservation->logement_id,
            'type_contrat' => $validated['type_contrat'],
            'date_debut' => $reservation->date_debut,
            'date_fin' => $reservation->date_fin,
            'montant_total' => $validated['montant_total'],
            'caution' => $validated['caution'],
            'mode_paiement' => $validated['mode_paiement'],
            'clauses_specifiques' => $validated['clauses_specifiques'] ?? [],
            'conditions_particulieres' => $validated['conditions_particulieres'] ?? null,
            'status' => 'brouillon',
        ]);

        return redirect()->route('admin.contrats.show', $contrat)
            ->with('success', 'Contrat créé avec succès');
    }

    public function show(Contrat $contrat)
    {
        $contrat->load(['reservation', 'client', 'logement.residence']);
        return view('admin.contrats.show', compact('contrat'));
    }

    public function edit(Contrat $contrat)
    {
        if ($contrat->status === 'signe') {
            return back()->with('error', 'Impossible de modifier un contrat signé');
        }

        $contrat->load(['reservation', 'client', 'logement']);
        return view('admin.contrats.edit', compact('contrat'));
    }

    public function update(Request $request, Contrat $contrat)
    {
        if ($contrat->status === 'signe') {
            return back()->with('error', 'Impossible de modifier un contrat signé');
        }

        $validated = $request->validate([
            'type_contrat' => 'required|in:standard,court_terme,long_terme',
            'montant_total' => 'required|numeric|min:0',
            'caution' => 'required|numeric|min:0',
            'mode_paiement' => 'required|string',
            'clauses_specifiques' => 'nullable|array',
            'conditions_particulieres' => 'nullable|string',
        ]);

        $contrat->update($validated);

        return redirect()->route('admin.contrats.show', $contrat)
            ->with('success', 'Contrat mis à jour avec succès');
    }

    public function generatePdf(Contrat $contrat)
    {
        $contrat->load(['reservation', 'client', 'logement.residence']);
        
        // Générer le PDF
        $pdf = Pdf::loadView('admin.contrats.pdf', compact('contrat'))
            ->setPaper('a4')
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '20mm')
            ->setOption('margin-left', '15mm')
            ->setOption('margin-right', '15mm');

        // Sauvegarder le PDF
        $filename = 'contrats/contrat_' . $contrat->reference . '.pdf';
        Storage::put($filename, $pdf->output());
        
        // Mettre à jour le chemin du PDF
        $contrat->update(['chemin_pdf' => $filename]);

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="contrat_' . $contrat->reference . '.pdf"'
        ]);
    }

    public function generateQrCode(Contrat $contrat)
    {
        // Générer le QR code avec URL de vérification
        $qrCode = QrCode::format('png')
            ->size(200)
            ->generate($contrat->verification_url);

        // Sauvegarder le QR code
        $filename = 'qrcodes/qr_contrat_' . $contrat->reference . '.png';
        Storage::put($filename, $qrCode);
        
        // Mettre à jour le chemin du QR code
        $contrat->update(['qr_code_path' => $filename]);

        return response($qrCode, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'inline; filename="qr_contrat_' . $contrat->reference . '.png"'
        ]);
    }

    public function sendForSignature(Contrat $contrat)
    {
        if ($contrat->status !== 'brouillon') {
            return back()->with('error', 'Seuls les contrats en brouillon peuvent être envoyés pour signature');
        }

        // Générer le PDF et QR code si nécessaire
        if (!$contrat->chemin_pdf) {
            $this->generatePdf($contrat);
        }
        if (!$contrat->qr_code_path) {
            $this->generateQrCode($contrat);
        }

        // Mettre à jour le statut
        $contrat->markAsPendingSignature();
        $contrat->markAsSentByEmail();

        // Envoyer l'email au client
        try {
            Mail::to($contrat->client->email)->send(new ContratSigneMail($contrat));
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'envoi de l\'email: ' . $e->getMessage());
        }

        return back()->with('success', 'Contrat envoyé pour signature au client');
    }

    public function signByProprietaire(Request $request, Contrat $contrat)
    {
        if (!$contrat->canBeSigned()) {
            return back()->with('error', 'Ce contrat ne peut pas être signé');
        }

        $signature = $request->input('signature'); // En pratique, ce serait une signature numérique

        $contrat->signByProprietaire($signature);

        // Si le client a déjà signé, marquer comme complètement signé
        if ($contrat->is_fully_signed) {
            $contrat->markAsSigned();
            
            // Créer le séjour à partir de la réservation
            $reservation = $contrat->reservation;
            if ($reservation->status === 'confirmee') {
                app(ReservationController::class)->convertirEnSejour($reservation);
            }
        }

        return back()->with('success', 'Contrat signé par le propriétaire');
    }

    public function verify($hash)
    {
        $contrat = Contrat::where('hash_verification', $hash)->firstOrFail();
        
        return view('admin.contrats.verify', compact('contrat'));
    }

    public function download(Contrat $contrat)
    {
        if (!$contrat->chemin_pdf) {
            return back()->with('error', 'Le PDF n\'a pas été généré');
        }

        return Storage::download($contrat->chemin_pdf, 'contrat_' . $contrat->reference . '.pdf');
    }

    public function destroy(Contrat $contrat)
    {
        if ($contrat->status === 'signe') {
            return back()->with('error', 'Impossible de supprimer un contrat signé');
        }

        // Supprimer les fichiers associés
        if ($contrat->chemin_pdf) {
            Storage::delete($contrat->chemin_pdf);
        }
        if ($contrat->qr_code_path) {
            Storage::delete($contrat->qr_code_path);
        }

        $contrat->delete();

        return redirect()->route('admin.contrats.index')
            ->with('success', 'Contrat supprimé avec succès');
    }

    // API pour la signature du client (via portail client)
    public function clientSign(Request $request, Contrat $contrat)
    {
        if (!$contrat->canBeSigned()) {
            return response()->json(['error' => 'Ce contrat ne peut pas être signé'], 403);
        }

        $signature = $request->input('signature');
        
        $contrat->signByClient($signature);

        // Si le propriétaire a déjà signé, marquer comme complètement signé
        if ($contrat->is_fully_signed) {
            $contrat->markAsSigned();
            
            // Notifier le propriétaire
            // TODO: Implémenter la notification
        }

        return response()->json([
            'success' => true,
            'message' => 'Contrat signé avec succès',
            'status' => $contrat->status
        ]);
    }

    // Dashboard stats pour les contrats
    public function getStats()
    {
        $stats = [
            'total' => Contrat::count(),
            'brouillons' => Contrat::draft()->count(),
            'en_attente' => Contrat::pending()->count(),
            'signes' => Contrat::signed()->count(),
            'actifs' => Contrat::active()->count(),
            'expires' => Contrat::expired()->count(),
        ];

        return response()->json($stats);
    }
}
