<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $clients = Client::with(['user', 'contrats', 'sejours'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'required|string|max:20',
            'adresse' => 'required|string',
            'cin' => 'required|string|max:50|unique:clients,cin',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:255',
            'nationalite' => 'required|string|max:100',
            'profession' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'notes' => 'nullable|string',
        ]);

        // Créer l'utilisateur associé
        $user = User::create([
            'name' => $validated['prenom'] . ' ' . $validated['nom'],
            'email' => $validated['email'],
            'password' => Hash::make('password123'), // Mot de passe temporaire
            'role' => 'client',
        ]);

        // Gérer le téléchargement de la photo
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('clients/photos', 'public');
        }

        // Gérer les documents
        $documentsPaths = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $document) {
                $documentsPaths[] = $document->store('clients/documents', 'public');
            }
        }

        // Créer le client
        $client = Client::create([
            'user_id' => $user->id,
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'adresse' => $validated['adresse'],
            'cin' => $validated['cin'],
            'date_naissance' => $validated['date_naissance'],
            'lieu_naissance' => $validated['lieu_naissance'],
            'nationalite' => $validated['nationalite'],
            'profession' => $validated['profession'] ?? null,
            'photo' => $photoPath,
            'documents' => json_encode($documentsPaths),
            'notes' => $validated['notes'] ?? null,
            'statut' => 'actif',
        ]);

        return redirect()->route('admin.clients.show', $client)
            ->with('success', 'Client créé avec succès');
    }

    public function show(Client $client)
    {
        $client->load(['user', 'contrats.logement.residence', 'sejours.logement.residence', 'paiements']);
        
        return view('admin.clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $client->user_id,
            'telephone' => 'required|string|max:20',
            'adresse' => 'required|string',
            'cin' => 'required|string|max:50|unique:clients,cin,' . $client->id,
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:255',
            'nationalite' => 'required|string|max:100',
            'profession' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'notes' => 'nullable|string',
            'statut' => 'required|in:actif,inactif,suspendu',
        ]);

        // Mettre à jour l'utilisateur
        $client->user->update([
            'name' => $validated['prenom'] . ' ' . $validated['nom'],
            'email' => $validated['email'],
        ]);

        // Gérer la photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo
            if ($client->photo) {
                Storage::disk('public')->delete($client->photo);
            }
            $photoPath = $request->file('photo')->store('clients/photos', 'public');
            $validated['photo'] = $photoPath;
        }

        // Gérer les documents
        if ($request->hasFile('documents')) {
            $documentsPaths = json_decode($client->documents ?? '[]', true);
            
            foreach ($request->file('documents') as $document) {
                $documentsPaths[] = $document->store('clients/documents', 'public');
            }
            $validated['documents'] = json_encode($documentsPaths);
        }

        $client->update($validated);

        return redirect()->route('admin.clients.show', $client)
            ->with('success', 'Client mis à jour avec succès');
    }

    public function destroy(Client $client)
    {
        // Supprimer les fichiers associés
        if ($client->photo) {
            Storage::disk('public')->delete($client->photo);
        }

        $documents = json_decode($client->documents ?? '[]', true);
        foreach ($documents as $document) {
            Storage::disk('public')->delete($document);
        }

        // Supprimer l'utilisateur associé
        $client->user->delete();
        
        // Supprimer le client
        $client->delete();

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client supprimé avec succès');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $clients = Client::with(['user'])
            ->where(function ($q) use ($query) {
                $q->where('nom', 'LIKE', "%{$query}%")
                  ->orWhere('prenom', 'LIKE', "%{$query}%")
                  ->orWhere('email', 'LIKE', "%{$query}%")
                  ->orWhere('telephone', 'LIKE', "%{$query}%")
                  ->orWhere('cin', 'LIKE', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'nom', 'prenom', 'email', 'telephone', 'cin']);

        return response()->json($clients);
    }

    public function toggleStatus(Client $client)
    {
        $newStatus = $client->statut === 'actif' ? 'inactif' : 'actif';
        
        $client->update(['statut' => $newStatus]);

        return back()->with('success', "Statut du client mis à jour : {$newStatus}");
    }

    public function export(Request $request)
    {
        $clients = Client::with(['user', 'contrats', 'sejours'])
            ->orderBy('created_at', 'desc')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="clients_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($clients) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, [
                'ID', 'Nom', 'Prénom', 'Email', 'Téléphone', 'CIN', 
                'Date Naissance', 'Nationalité', 'Profession', 'Statut',
                'Nombre Contrats', 'Nombre Séjours', 'Date Création'
            ]);

            foreach ($clients as $client) {
                fputcsv($file, [
                    $client->id,
                    $client->nom ?? 'N/A',
                    $client->prenom ?? 'N/A',
                    $client->email ?? 'N/A',
                    $client->telephone ?? 'N/A',
                    $client->cin ?? 'N/A',
                    $client->date_naissance ? $client->date_naissance->format('d/m/Y') : 'N/A',
                    $client->nationalite ?? 'N/A',
                    $client->profession ?? 'N/A',
                    $client->statut ?? 'N/A',
                    $client->contrats ? $client->contrats->count() : 0,
                    $client->sejours ? $client->sejours->count() : 0,
                    $client->created_at ? $client->created_at->format('d/m/Y H:i') : 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function dashboard()
    {
        $stats = [
            'total_clients' => Client::count(),
            'clients_actifs' => Client::where('statut', 'actif')->count(),
            'clients_inactifs' => Client::where('statut', 'inactif')->count(),
            'clients_suspendus' => Client::where('statut', 'suspendu')->count(),
            'nouveau_clients_mois' => Client::where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        $recentClients = Client::with(['user'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $clientsByNationality = Client::selectRaw('nationalite, count(*) as count')
            ->groupBy('nationalite')
            ->orderBy('count', 'desc')
            ->take(10)
            ->get();

        return view('admin.clients.dashboard', compact('stats', 'recentClients', 'clientsByNationality'));
    }

    public function documents(Client $client)
    {
        $documents = json_decode($client->documents ?? '[]', true);
        
        return view('admin.clients.documents', compact('client', 'documents'));
    }

    public function deleteDocument(Client $client, Request $request)
    {
        $documentPath = $request->get('document_path');
        $documents = json_decode($client->documents ?? '[]', true);
        
        if (in_array($documentPath, $documents)) {
            // Supprimer le fichier
            Storage::disk('public')->delete($documentPath);
            
            // Retirer du tableau
            $documents = array_diff($documents, [$documentPath]);
            $client->update(['documents' => json_encode(array_values($documents))]);
        }

        return back()->with('success', 'Document supprimé avec succès');
    }
}
