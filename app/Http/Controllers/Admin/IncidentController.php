<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Incident;
use App\Models\Logement;
use App\Models\Sejour;
use Illuminate\Support\Facades\Auth;

class IncidentController extends Controller
{
    private function getRoutePrefix()
    {
        return auth()->user()->role === 'manager' ? 'manager.' : 'admin.';
    }

    private function getViewPath($view)
    {
        $role = auth()->user()->role;
        if ($role === 'manager') {
            $managerView = "manager.incidents.{$view}";
            if (view()->exists($managerView)) {
                return $managerView;
            }
        }
        return "admin.incidents.{$view}";
    }

    public function index()
    {
        $incidents = Incident::with(['logement.residence', 'sejour', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
          return view($this->getViewPath('index'), compact('incidents'));
    }

    public function create()
    {
        $logements = Logement::with('residence')->get();
        $sejours = Sejour::where('status', 'actif')->with(['logement.residence', 'client'])->get();
        return view($this->getViewPath('create'), compact('logements', 'sejours'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'logement_id' => 'required|exists:logements,id',
            'sejour_id' => 'nullable|exists:sejours,id',
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $incident = Incident::create([
            'logement_id' => $validated['logement_id'],
            'sejour_id' => $validated['sejour_id'] ?? null,
            'titre' => $validated['titre'],
            'description' => $validated['description'],
            'status' => 'ouvert',
            'user_id' => Auth::id(),
        ]);

          $routePrefix = $this->getRoutePrefix();
        return redirect()->route($routePrefix . 'incidents.index')->with('success', 'Incident déclaré avec succès.');

    }

    public function show(Incident $incident)
    {
        $incident->load(['logement.residence', 'sejour.client', 'user']);
        return view('admin.incidents.show', compact('incident'));
    }

     public function edit(Incident $incident)
    {
        // AJOUTER: Vérification pour manager
        if (auth()->user()->role === 'manager') {
            return redirect()->route('manager.incidents.show', $incident)
                ->with('error', 'Vous n\'avez pas la permission de modifier un incident.');
        }

        if ($incident->status === 'resolu') {
            return redirect()->route('admin.incidents.show', $incident)
                ->with('error', 'Un incident résolu ne peut pas être modifié.');
        }

        $logements = Logement::with('residence')->get();
        $sejours = Sejour::where('status', 'actif')->with(['logement.residence', 'client'])->get();
        return view($this->getViewPath('edit'), compact('incident', 'logements', 'sejours'));
    }

    public function update(Request $request, Incident $incident)
    {
        // AJOUTER: Vérification pour manager
        if (auth()->user()->role === 'manager') {
            return back()->with('error', 'Vous n\'avez pas la permission de modifier un incident.');
        }

        if ($incident->status === 'resolu') {
            return back()->with('error', 'Un incident résolu ne peut pas être modifié.');
        }

        $validated = $request->validate([
            'logement_id' => 'required|exists:logements,id',
            'sejour_id' => 'nullable|exists:sejours,id',
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:ouvert,en_cours,resolu',
        ]);

        $incident->update($validated);

        $routePrefix = $this->getRoutePrefix();
        return redirect()->route($routePrefix . 'incidents.index')->with('success', 'Incident modifié avec succès.');
    }

    public function resoudre(Request $request, Incident $incident)
    {
        if ($incident->status === 'resolu') {
            return back()->with('error', 'Cet incident est déjà résolu.');
        }

        $validated = $request->validate([
            'resolution' => 'required|string',
        ]);

        $incident->update([
            'status' => 'resolu',
            'resolution' => $validated['resolution'],
            'date_resolution' => now()->toDateString(),
        ]);

        return redirect()->route('admin.incidents.index')->with('success', 'Incident marqué comme résolu.');
    }

    public function destroy(Incident $incident)
    {
        // Règle métier : Pas de suppression (audit obligatoire)
        return back()->with('error', 'La suppression des incidents est interdite (audit obligatoire).');
    }
}
