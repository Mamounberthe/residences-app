<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Residence;

class ResidenceController extends Controller
{
    public function index()
    {
        $residences = Residence::all();
        return view('admin.residences.index', compact('residences'));
    }
    public function create()
    {
        return view('admin.residences.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'description' => 'nullable',
        ]);
        Residence::create($validated);
        return redirect()->route('admin.residences.index')->with('success', 'Résidence créée');
    }
    public function show(Residence $residence)
    {
        return view('admin.residences.show', compact('residence'));
    }
    public function edit(Residence $residence)
    {
        return view('admin.residences.edit', compact('residence'));
    }
    public function update(Request $request, Residence $residence)
    {
        $validated = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'description' => 'nullable',
        ]);
        $residence->update($validated);
        return redirect()->route('admin.residences.index')->with('success', 'Résidence modifiée');
    }
    public function destroy(Residence $residence)
    {
        // Suppression verrouillée d'après les règles métier (soft delete possible, ici simple verrouillage)
        return back()->with('error', 'La suppression définitive des résidences est interdite (audit obligatoire).');
    }
}

