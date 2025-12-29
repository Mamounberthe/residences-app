<?php
namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Logement;
use App\Models\Residence;
use App\Models\Client;
use App\Models\Reservation;
use App\Models\Sejour;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $residences = Residence::all();
        $dateDebut = $request->input('date_debut');
        $dateFin = $request->input('date_fin');
        $residenceId = $request->input('residence_id');
        $logements = collect();

        if ($dateDebut && $dateFin) {
            $logements = $this->getLogementsDisponibles($dateDebut, $dateFin, $residenceId);
        }

        return view('public.reservation.index', compact('residences', 'logements', 'dateDebut', 'dateFin', 'residenceId'));
    }

    public function show(Logement $logement, Request $request)
    {
        $dateDebut = $request->input('date_debut');
        $dateFin = $request->input('date_fin');

        if (!$dateDebut || !$dateFin) {
            return redirect()->route('reservation.index')->with('error', 'Veuillez sélectionner des dates.');
        }

        // Vérifier la disponibilité
        $disponible = $this->estDisponible($logement->id, $dateDebut, $dateFin);

        if (!$disponible) {
            return redirect()->route('reservation.index', [
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin
            ])->with('error', 'Ce logement n\'est plus disponible pour ces dates.');
        }

        $logement->load('residence');
        return view('public.reservation.show', compact('logement', 'dateDebut', 'dateFin'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'logement_id' => 'required|exists:logements,id',
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin' => 'required|date|after:date_debut',
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'cin' => 'nullable|string|max:255',
            'commentaires' => 'nullable|string',
        ]);

        // Vérifier la disponibilité
        if (!$this->estDisponible($validated['logement_id'], $validated['date_debut'], $validated['date_fin'])) {
            return back()->withErrors(['logement_id' => 'Ce logement n\'est plus disponible pour ces dates.'])->withInput();
        }

        // Créer ou récupérer le client
        $client = Client::firstOrCreate(
            ['email' => $validated['email']],
            [
                'firstname' => $validated['firstname'],
                'lastname' => $validated['lastname'],
                'phone' => $validated['phone'],
                'cin' => $validated['cin'] ?? null,
            ]
        );

        // Mettre à jour les infos du client si elles ont changé
        $client->update([
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'],
            'phone' => $validated['phone'],
            'cin' => $validated['cin'] ?? $client->cin,
        ]);

        // Créer la réservation
        $reservation = Reservation::create([
            'logement_id' => $validated['logement_id'],
            'client_id' => $client->id,
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'status' => 'en_attente',
            'commentaires' => $validated['commentaires'] ?? null,
        ]);

        return redirect()->route('reservation.confirmation', $reservation)->with('success', 'Votre réservation a été enregistrée avec succès. Elle est en attente de confirmation.');
    }

    public function confirmation(Reservation $reservation)
    {
        $reservation->load(['logement.residence', 'client']);
        return view('public.reservation.confirmation', compact('reservation'));
    }

    private function getLogementsDisponibles($dateDebut, $dateFin, $residenceId = null)
    {
        $query = Logement::with('residence')
            ->where('status', 'libre');

        if ($residenceId) {
            $query->where('residence_id', $residenceId);
        }

        $logements = $query->get();

        return $logements->filter(function ($logement) use ($dateDebut, $dateFin) {
            return $this->estDisponible($logement->id, $dateDebut, $dateFin);
        });
    }

    private function estDisponible($logementId, $dateDebut, $dateFin)
    {
        // Vérifier les séjours actifs
        $sejourConflict = Sejour::where('logement_id', $logementId)
            ->where('status', 'actif')
            ->where(function ($query) use ($dateDebut, $dateFin) {
                $query->whereBetween('date_entree', [$dateDebut, $dateFin])
                    ->orWhereBetween('date_sortie_prevue', [$dateDebut, $dateFin])
                    ->orWhere(function ($q) use ($dateDebut, $dateFin) {
                        $q->where('date_entree', '<=', $dateDebut)
                          ->where('date_sortie_prevue', '>=', $dateFin);
                    });
            })
            ->exists();

        if ($sejourConflict) {
            return false;
        }

        // Vérifier les réservations confirmées
        $reservationConflict = Reservation::where('logement_id', $logementId)
            ->where('status', 'confirmee')
            ->where(function ($query) use ($dateDebut, $dateFin) {
                $query->whereBetween('date_debut', [$dateDebut, $dateFin])
                    ->orWhereBetween('date_fin', [$dateDebut, $dateFin])
                    ->orWhere(function ($q) use ($dateDebut, $dateFin) {
                        $q->where('date_debut', '<=', $dateDebut)
                          ->where('date_fin', '>=', $dateFin);
                    });
            })
            ->exists();

        return !$reservationConflict;
    }
}

