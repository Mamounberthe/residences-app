<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Sejour;
use App\Models\Logement;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['logement.residence', 'client'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.reservations.index', compact('reservations'));
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['logement.residence', 'client']);
        return view('admin.reservations.show', compact('reservation'));
    }

    public function confirmer(Reservation $reservation)
    {
        if ($reservation->status !== 'en_attente') {
            return back()->with('error', 'Seules les réservations en attente peuvent être confirmées.');
        }

        // Vérifier la disponibilité avant confirmation
        $disponible = $this->estDisponible($reservation->logement_id, $reservation->date_debut, $reservation->date_fin, $reservation->id);

        if (!$disponible) {
            return back()->with('error', 'Le logement n\'est plus disponible pour ces dates.');
        }

        $reservation->update(['status' => 'confirmee']);

        return back()->with('success', 'Réservation confirmée avec succès.');
    }

    public function annuler(Reservation $reservation)
    {
        if ($reservation->status === 'annulee') {
            return back()->with('error', 'Cette réservation est déjà annulée.');
        }

        $reservation->update(['status' => 'annulee']);

        return back()->with('success', 'Réservation annulée avec succès.');
    }

    public function convertirEnSejour(Reservation $reservation)
    {
        if ($reservation->status !== 'confirmee') {
            return back()->with('error', 'Seules les réservations confirmées peuvent être converties en séjour.');
        }

        // Vérifier qu'il n'y a pas déjà un séjour actif
        $sejourActif = Sejour::where('logement_id', $reservation->logement_id)
            ->where('status', 'actif')
            ->first();

        if ($sejourActif) {
            return back()->with('error', 'Ce logement a déjà un séjour actif.');
        }

        // Créer le séjour
        $sejour = Sejour::create([
            'logement_id' => $reservation->logement_id,
            'client_id' => $reservation->client_id,
            'date_entree' => $reservation->date_debut,
            'date_sortie_prevue' => $reservation->date_fin,
            'status' => 'actif',
            'observations' => 'Créé à partir de la réservation #' . $reservation->id,
        ]);

        // Mettre le logement en occupé
        $logement = Logement::find($reservation->logement_id);
        $logement->update(['status' => 'occupe']);

        // Marquer la réservation comme expirée (ou on peut la laisser confirmée)
        $reservation->update(['status' => 'expiree']);

        return redirect()->route('admin.sejours.show', $sejour)
            ->with('success', 'Réservation convertie en séjour avec succès.');
    }

    private function estDisponible($logementId, $dateDebut, $dateFin, $excludeReservationId = null)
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

        // Vérifier les réservations confirmées (en excluant celle en cours de traitement)
        $query = Reservation::where('logement_id', $logementId)
            ->where('status', 'confirmee');

        if ($excludeReservationId) {
            $query->where('id', '!=', $excludeReservationId);
        }

        $reservationConflict = $query->where(function ($query) use ($dateDebut, $dateFin) {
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

