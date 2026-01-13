<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logement;
use App\Models\Residence;
use Illuminate\Http\Request;

class LogementController extends Controller
{
    public function index()
    {
        $logements = Logement::with('residence')->get();
        return view('admin.logements.index', compact('logements'));
    }

    public function create()
    {
        $residences = Residence::all();
        return view('admin.logements.create', compact('residences'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'residence_id' => 'required|exists:residences,id',
            'reference' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'status' => 'required|in:disponible,occupé,maintenance',
            'surface' => 'nullable|integer',
            'prix_nuit' => 'nullable|numeric',
        ]);
        Logement::create($validated);
        return redirect()->route('admin.logements.index')->with('success', 'Logement créé');
    }

    public function show(Logement $logement)
    {
        $logement->load('residence');
        return view('admin.logements.show', compact('logement'));
    }

    public function edit(Logement $logement)
    {
        $residences = Residence::all();
        return view('admin.logements.edit', compact('logement', 'residences'));
    }

    public function update(Request $request, Logement $logement)
    {
        $validated = $request->validate([
            'residence_id' => 'required|exists:residences,id',
            'reference' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'status' => 'required|in:disponible,occupé,maintenance',
            'surface' => 'nullable|integer',
            'prix_nuit' => 'nullable|numeric',
        ]);
        $logement->update($validated);
        return redirect()->route('admin.logements.index')->with('success', 'Logement mis à jour');
    }

    public function destroy(Logement $logement)
    {
        // Suppression verrouillée pour traçabilité (pas de delete définitive)
        return back()->with('error', 'La suppression des logements est interdite (audit obligatoire).');
    }
}

