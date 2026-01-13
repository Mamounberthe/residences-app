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
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'capacity' => 'nullable|integer|min:1',
            'type' => 'nullable|in:residentiel,commercial,mixte',
            'description' => 'nullable|string|max:1000',
            'facilities' => 'nullable|string|max:1000',
            'rules' => 'nullable|string|max:1000',
            'status' => 'required|in:actif,inactif,maintenance',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        // Gestion du fichier photo
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('residences', 'public');
            $validated['photo'] = $photoPath;
        }

        Residence::create($validated);
        return redirect()->route('admin.residences.index')->with('success', 'Résidence créée avec succès !');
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

