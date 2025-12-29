<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Sejour;

class PaiementController extends Controller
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
            $managerView = "manager.paiements.{$view}";
            if (view()->exists($managerView)) {
                return $managerView;
            }
        }
        return "admin.paiements.{$view}";
    }

    public function index()
    {
        $paiements = Paiement::with(['sejour.logement.residence', 'sejour.client'])
            ->orderBy('date_paiement', 'desc')
            ->get();
        return view($this->getViewPath('index'), compact('paiements'));
    }

    public function create(Request $request)
    {
        $sejours = Sejour::with(['logement.residence', 'client'])
            ->orderBy('date_entree', 'desc')
            ->get();

        $sejour_id = $request->get('sejour_id');

        return view($this->getViewPath('create'), compact('sejours', 'sejour_id'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sejour_id' => 'required|exists:sejours,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'required|in:especes,virement,cheque,carte',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        Paiement::create($validated);

        $routePrefix = $this->getRoutePrefix();
        return redirect()->route($routePrefix . 'paiements.index')->with('success', 'Paiement enregistré avec succès.');
    }

    public function show(Paiement $paiement)
    {
        $paiement->load(['sejour.logement.residence', 'sejour.client']);
        return view($this->getViewPath('show'), compact('paiement'));
    }

    public function edit(Paiement $paiement)
    {
        // Le manager ne peut pas éditer les paiements (voir web.php)
        if (auth()->user()->role === 'manager') {
            return redirect()->route('manager.paiements.show', $paiement)
                ->with('error', 'Vous n\'avez pas la permission de modifier un paiement.');
        }

        $paiement->load(['sejour.logement.residence', 'sejour.client']);
        $sejours = Sejour::with(['logement.residence', 'client'])
            ->orderBy('date_entree', 'desc')
            ->get();
        return view($this->getViewPath('edit'), compact('paiement', 'sejours'));
    }

    public function update(Request $request, Paiement $paiement)
    {
        // Le manager ne peut pas éditer les paiements
        if (auth()->user()->role === 'manager') {
            return back()->with('error', 'Vous n\'avez pas la permission de modifier un paiement.');
        }

        $validated = $request->validate([
            'sejour_id' => 'required|exists:sejours,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'required|in:especes,virement,cheque,carte',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $paiement->update($validated);

        $routePrefix = $this->getRoutePrefix();
        return redirect()->route($routePrefix . 'paiements.index')->with('success', 'Paiement modifié avec succès.');
    }

    public function destroy(Paiement $paiement)
    {
        // Règle métier : Pas de suppression (audit obligatoire)
        return back()->with('error', 'La suppression des paiements est interdite (audit obligatoire).');
    }
}
