<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Depense;
use App\Models\Residence;
use App\Models\Logement;

class DepenseController extends Controller
{
    private function getRoutePrefix()
    {
        return auth()->user()->role === 'manager' ? 'manager.' : 'admin.';
    }

    private function getViewPath($view)
    {
        $role = auth()->user()->role;
        if ($role === 'manager') {
            $managerView = "manager.depenses.{$view}";
            if (view()->exists($managerView)) {
                return $managerView;
            }
        }
        return "admin.depenses.{$view}";
    }

    public function index()
    {
        $depenses = Depense::with(['residence', 'logement.residence'])
            ->orderBy('date_depense', 'desc')
            ->get();
        return view($this->getViewPath('index'), compact('depenses'));
    }

    public function create()
    {
        $residences = Residence::all();
        $logements = Logement::with('residence')->get();
        return view($this->getViewPath('create'), compact('residences', 'logements'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'residence_id' => 'nullable|exists:residences,id',
            'logement_id' => 'nullable|exists:logements,id',
            'montant' => 'required|numeric|min:0',
            'date_depense' => 'required|date',
            'categorie' => 'required|in:maintenance,nettoyage,reparation,fournitures,autres',
            'description' => 'required|string',
            'fournisseur' => 'nullable|string|max:255',
            'facture_reference' => 'nullable|string|max:255',
        ]);

        // Au moins une des deux (residence_id ou logement_id) doit être renseignée
        if (!$validated['residence_id'] && !$validated['logement_id']) {
            return back()->withErrors(['residence_id' => 'Vous devez sélectionner au moins une résidence ou un logement.'])->withInput();
        }

        Depense::create($validated);

        $routePrefix = $this->getRoutePrefix();
        return redirect()->route($routePrefix . 'depenses.index')->with('success', 'Dépense enregistrée avec succès.');
    }

    public function show(Depense $depense)
    {
        $depense->load(['residence', 'logement.residence']);
        return view('admin.depenses.show', compact('depense'));
    }

    public function edit(Depense $depense)
    {
        $residences = Residence::all();
        $logements = Logement::with('residence')->get();
        return view('admin.depenses.edit', compact('depense', 'residences', 'logements'));
    }

    public function update(Request $request, Depense $depense)
    {
        $validated = $request->validate([
            'residence_id' => 'nullable|exists:residences,id',
            'logement_id' => 'nullable|exists:logements,id',
            'montant' => 'required|numeric|min:0',
            'date_depense' => 'required|date',
            'categorie' => 'required|in:maintenance,nettoyage,reparation,fournitures,autres',
            'description' => 'required|string',
            'fournisseur' => 'nullable|string|max:255',
            'facture_reference' => 'nullable|string|max:255',
        ]);

        // Au moins une des deux (residence_id ou logement_id) doit être renseignée
        if (!$validated['residence_id'] && !$validated['logement_id']) {
            return back()->withErrors(['residence_id' => 'Vous devez sélectionner au moins une résidence ou un logement.'])->withInput();
        }

        $depense->update($validated);

        return redirect()->route('admin.depenses.index')->with('success', 'Dépense modifiée avec succès.');
    }

    public function destroy(Depense $depense)
    {
        // Règle métier : Pas de suppression (audit obligatoire)
        return back()->with('error', 'La suppression des dépenses est interdite (audit obligatoire).');
    }
}

