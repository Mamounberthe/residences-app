<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sejour;
use App\Models\Logement;
use App\Models\Client;

class SejourController extends Controller
{
    // Méthode helper pour déterminer le préfixe de route
    private function getRoutePrefix()
    {
        return auth()->user()->role === 'manager' ? 'manager.' : 'admin.';
    }

    // Méthode helper pour déterminer la vue
    private function getViewPath($view)
    {
        $role = auth()->user()->role;
        if ($role === 'manager') {
            // Vérifier si la vue manager existe, sinon utiliser admin
            $managerView = "manager.sejours.{$view}";
            if (view()->exists($managerView)) {
                return $managerView;
            }
        }
        return "admin.sejours.{$view}";
    }

    public function index()
    {
        $sejours = Sejour::with(['logement', 'client'])->orderBy('date_entree', 'desc')->get();
        return view($this->getViewPath('index'), compact('sejours'));
    }

    public function create()
    {
        $logements = Logement::with('residence')->where('status', 'libre')->get();
        $clients = Client::all();
        return view($this->getViewPath('create'), compact('logements', 'clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'logement_id' => 'required|exists:logements,id',
            'client_firstname' => 'required|string|max:255',
            'client_lastname' => 'required|string|max:255',
            'client_email' => 'nullable|email|max:255',
            'client_phone' => 'required|string|max:255',
            'client_cin' => 'nullable|string|max:255',
            'client_adresse' => 'nullable|string',
            'date_entree' => 'required|date',
            'date_sortie_prevue' => 'required|date|after:date_entree',
            'observations' => 'nullable|string',
        ]);

        // Vérifier qu'il n'y a pas déjà un séjour actif pour ce logement
        $sejourActif = Sejour::where('logement_id', $validated['logement_id'])
            ->where('status', 'actif')
            ->first();

        if ($sejourActif) {
            return back()->withErrors(['logement_id' => 'Ce logement a déjà un séjour actif.'])->withInput();
        }

        // Créer ou retrouver le client
        $clientData = [
            'firstname' => $validated['client_firstname'],
            'lastname' => $validated['client_lastname'],
            'email' => $validated['client_email'],
            'phone' => $validated['client_phone'],
            'cin' => $validated['client_cin'],
            'adresse' => $validated['client_adresse'],
        ];

        $client = Client::firstOrCreate(
            ['email' => $validated['client_email'] ?? null],
            $clientData
        );

        // Si le client existe déjà, mettre à jour ses informations
        if ($client->exists) {
            $client->update($clientData);
        }

        // Créer le séjour
        $sejour = Sejour::create([
            'logement_id' => $validated['logement_id'],
            'client_id' => $client->id,
            'date_entree' => $validated['date_entree'],
            'date_sortie_prevue' => $validated['date_sortie_prevue'],
            'status' => 'actif',
            'observations' => $validated['observations'] ?? null,
        ]);

        // Mettre le logement en statut "occupé"
        $logement = Logement::find($validated['logement_id']);
        $logement->update(['status' => 'occupe']);

        $routePrefix = $this->getRoutePrefix();
        return redirect()->route($routePrefix . 'sejours.show', $sejour)->with('success', 'Séjour créé avec succès. Le logement est maintenant occupé.');
    }

    public function show(Sejour $sejour)
    {
        $sejour->load(['logement.residence', 'client']);
        return view($this->getViewPath('show'), compact('sejour'));
    }

    public function edit(Sejour $sejour)
    {
        // Le manager ne peut pas éditer les séjours (voir web.php)
        if (auth()->user()->role === 'manager') {
            return redirect()->route('manager.sejours.show', $sejour)
                ->with('error', 'Vous n\'avez pas la permission de modifier un séjour.');
        }

        if ($sejour->status === 'clos') {
            return redirect()->route('admin.sejours.show', $sejour)
                ->with('error', 'Un séjour clos ne peut pas être modifié.');
        }

        $logements = Logement::with('residence')->get();
        $clients = Client::all();
        return view($this->getViewPath('edit'), compact('sejour', 'logements', 'clients'));
    }

    public function update(Request $request, Sejour $sejour)
    {
        // Le manager ne peut pas éditer les séjours
        if (auth()->user()->role === 'manager') {
            return back()->with('error', 'Vous n\'avez pas la permission de modifier un séjour.');
        }

        if ($sejour->status === 'clos') {
            return back()->with('error', 'Un séjour clos ne peut pas être modifié.');
        }

        $validated = $request->validate([
            'logement_id' => 'required|exists:logements,id',
            'client_id' => 'required|exists:clients,id',
            'date_entree' => 'required|date',
            'date_sortie_prevue' => 'required|date|after:date_entree',
            'observations' => 'nullable|string',
        ]);

        // Si le logement change, vérifier disponibilité
        if ($sejour->logement_id != $validated['logement_id']) {
            $sejourActif = Sejour::where('logement_id', $validated['logement_id'])
                ->where('status', 'actif')
                ->where('id', '!=', $sejour->id)
                ->first();

            if ($sejourActif) {
                return back()->withErrors(['logement_id' => 'Ce logement a déjà un séjour actif.'])->withInput();
            }

            // Libérer l'ancien logement
            $ancienLogement = Logement::find($sejour->logement_id);
            $ancienLogement->update(['status' => 'libre']);

            // Occuper le nouveau logement
            $nouveauLogement = Logement::find($validated['logement_id']);
            $nouveauLogement->update(['status' => 'occupe']);
        }

        $sejour->update($validated);

        $routePrefix = $this->getRoutePrefix();
        return redirect()->route($routePrefix . 'sejours.index')->with('success', 'Séjour modifié avec succès.');
    }

    public function cloturer(Sejour $sejour)
    {
        if ($sejour->status === 'clos') {
            return back()->with('error', 'Ce séjour est déjà clos.');
        }

        $sejour->update([
            'status' => 'clos',
            'date_sortie_effective' => now()->toDateString(),
        ]);

        // Règle métier : Libérer le logement
        $logement = $sejour->logement;
        $logement->update(['status' => 'libre']);

        $routePrefix = $this->getRoutePrefix();
        return redirect()->route($routePrefix . 'sejours.index')->with('success', 'Séjour clôturé. Le logement est maintenant libre.');
    }

    public function destroy(Sejour $sejour)
    {
        // Règle métier : Pas de suppression (audit obligatoire)
        return back()->with('error', 'La suppression des séjours est interdite (audit obligatoire).');
    }
}
