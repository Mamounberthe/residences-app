<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NotificationSystem;
use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $notifications = NotificationSystem::with(['user', 'client'])
            ->nonArchivees()
            ->recentes()
            ->get();

        $stats = [
            'total' => NotificationSystem::count(),
            'non_lues' => NotificationSystem::nonLues()->count(),
            'archivees' => NotificationSystem::archivees()->count(),
            'urgentes' => NotificationSystem::where('priorite', 'urgent')->count(),
        ];

        return view('admin.notifications.index', compact('notifications', 'stats'));
    }

    public function create()
    {
        $users = User::all();
        $clients = Client::all();
        
        return view('admin.notifications.create', compact('users', 'clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destinataire_type' => 'required|in:user,client,tous',
            'user_id' => 'required_if:destinataire_type,user|exists:users,id',
            'client_id' => 'required_if:destinataire_type,client|exists:clients,id',
            'titre' => 'required|string|max:255',
            'message' => 'required|string',
            'description' => 'nullable|string',
            'type' => 'required|in:info,success,warning,error,contrat,paiement,incident,systeme',
            'priorite' => 'required|in:low,medium,high,urgent',
            'action_text' => 'nullable|string|max:255',
            'action_url' => 'nullable|url',
            'icone' => 'nullable|string',
            'couleur' => 'nullable|string',
            'envoyer_email' => 'boolean',
            'envoyer_sms' => 'boolean',
            'envoyer_push' => 'boolean',
            'envoyer_whatsapp' => 'boolean',
            'date_programmee' => 'nullable|date',
        ]);

        // Créer les notifications selon le type de destinataire
        $notifications = [];
        
        if ($validated['destinataire_type'] === 'tous') {
            // Envoyer à tous les utilisateurs et clients
            foreach (User::all() as $user) {
                $notifications[] = $this->createNotificationForUser($user->id, $validated);
            }
            foreach (Client::all() as $client) {
                $notifications[] = $this->createNotificationForClient($client->id, $validated);
            }
        } elseif ($validated['destinataire_type'] === 'user') {
            $notifications[] = $this->createNotificationForUser($validated['user_id'], $validated);
        } elseif ($validated['destinataire_type'] === 'client') {
            $notifications[] = $this->createNotificationForClient($validated['client_id'], $validated);
        }

        return redirect()->route('admin.notifications.index')
            ->with('success', count($notifications) . ' notification(s) créée(s) avec succès');
    }

    public function show(NotificationSystem $notification)
    {
        $notification->load(['user', 'client']);
        return view('admin.notifications.show', compact('notification'));
    }

    public function edit(NotificationSystem $notification)
    {
        $users = User::all();
        $clients = Client::all();
        
        return view('admin.notifications.edit', compact('notification', 'users', 'clients'));
    }

    public function update(Request $request, NotificationSystem $notification)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'message' => 'required|string',
            'description' => 'nullable|string',
            'type' => 'required|in:info,success,warning,error,contrat,paiement,incident,systeme',
            'priorite' => 'required|in:low,medium,high,urgent',
            'action_text' => 'nullable|string|max:255',
            'action_url' => 'nullable|url',
            'icone' => 'nullable|string',
            'couleur' => 'nullable|string',
        ]);

        $notification->update($validated);

        return redirect()->route('admin.notifications.show', $notification)
            ->with('success', 'Notification mise à jour avec succès');
    }

    public function markAsRead(Request $request, NotificationSystem $notification)
    {
        $notification->marquerCommeLue();
        
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notification marquée comme lue');
    }

    public function markAsUnread(Request $request, NotificationSystem $notification)
    {
        $notification->marquerCommeNonLue();
        
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notification marquée comme non lue');
    }

    public function archive(Request $request, NotificationSystem $notification)
    {
        $notification->archiver();
        
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notification archivée');
    }

    public function unarchive(Request $request, NotificationSystem $notification)
    {
        $notification->desarchiver();
        
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notification désarchivée');
    }

    public function destroy(NotificationSystem $notification)
    {
        $notification->delete();

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification supprimée avec succès');
    }

    public function markAllAsRead()
    {
        $userId = Auth::id();
        $clientId = Auth::user()->client->id ?? null;

        $query = NotificationSystem::nonLues();
        
        if ($clientId) {
            $query->where('client_id', $clientId);
        } else {
            $query->where('user_id', $userId);
        }

        $count = $query->count();
        $query->update(['lu' => true, 'date_lecture' => now()]);

        return back()->with('success', $count . ' notification(s) marquée(s) comme lue(s)');
    }

    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:mark_read,mark_unread,archive,unarchive,delete',
            'notifications' => 'required|array',
            'notifications.*' => 'exists:notification_systems,id',
        ]);

        $notifications = NotificationSystem::whereIn('id', $validated['notifications']);
        $count = $notifications->count();

        switch ($validated['action']) {
            case 'mark_read':
                $notifications->update(['lu' => true, 'date_lecture' => now()]);
                $message = $count . ' notification(s) marquée(s) comme lue(s)';
                break;
            case 'mark_unread':
                $notifications->update(['lu' => false, 'date_lecture' => null]);
                $message = $count . ' notification(s) marquée(s) comme non lue(s)';
                break;
            case 'archive':
                $notifications->update(['archive' => true, 'date_archive' => now()]);
                $message = $count . ' notification(s) archivée(s)';
                break;
            case 'unarchive':
                $notifications->update(['archive' => false, 'date_archive' => null]);
                $message = $count . ' notification(s) désarchivée(s)';
                break;
            case 'delete':
                $notifications->delete();
                $message = $count . ' notification(s) supprimée(s)';
                break;
        }

        return back()->with('success', $message);
    }

    public function search(Request $request)
    {
        $terme = $request->get('q');
        $userId = Auth::id();
        $clientId = Auth::user()->client->id ?? null;

        $notifications = NotificationSystem::rechercher($terme, $userId, $clientId)
            ->limit(10)
            ->get(['id', 'titre', 'message', 'type', 'priorite', 'created_at']);

        return response()->json($notifications);
    }

    // API pour obtenir les notifications non lues
    public function getUnreadNotifications()
    {
        $userId = Auth::id();
        $clientId = Auth::user()->client->id ?? null;

        $query = NotificationSystem::nonLues()->nonArchivees()->parPriorite();
        
        if ($clientId) {
            $query->where('client_id', $clientId);
        } else {
            $query->where('user_id', $userId);
        }

        $notifications = $query->limit(5)->get();

        return response()->json([
            'notifications' => $notifications,
            'count' => $query->count()
        ]);
    }

    // API pour obtenir les statistiques des notifications
    public function getStats()
    {
        $userId = Auth::id();
        $clientId = Auth::user()->client->id ?? null;

        $query = NotificationSystem::query();
        
        if ($clientId) {
            $query->where('client_id', $clientId);
        } else {
            $query->where('user_id', $userId);
        }

        $stats = [
            'total' => $query->count(),
            'non_lues' => $query->nonLues()->count(),
            'archivees' => $query->archivees()->count(),
            'urgentes' => $query->where('priorite', 'urgent')->count(),
            'par_type' => $query->selectRaw('type, count(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type')
                ->toArray(),
        ];

        return response()->json($stats);
    }

    // Méthodes privées
    private function createNotificationForUser($userId, array $data)
    {
        return NotificationSystem::creerPourUser($userId, [
            'titre' => $data['titre'],
            'message' => $data['message'],
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'categorie' => 'admin',
            'priorite' => $data['priorite'],
            'action_text' => $data['action_text'] ?? null,
            'action_url' => $data['action_url'] ?? null,
            'icone' => $data['icone'] ?? null,
            'couleur' => $data['couleur'] ?? null,
            'date_programmee' => $data['date_programmee'] ?? null,
            'programme' => !empty($data['date_programmee']),
        ]);
    }

    private function createNotificationForClient($clientId, array $data)
    {
        return NotificationSystem::creerPourClient($clientId, [
            'titre' => $data['titre'],
            'message' => $data['message'],
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'categorie' => 'client',
            'priorite' => $data['priorite'],
            'action_text' => $data['action_text'] ?? null,
            'action_url' => $data['action_url'] ?? null,
            'icone' => $data['icone'] ?? null,
            'couleur' => $data['couleur'] ?? null,
            'date_programmee' => $data['date_programmee'] ?? null,
            'programme' => !empty($data['date_programmee']),
        ]);
    }
}
