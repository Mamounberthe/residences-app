<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardRedirectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\PublicController;

// Routes publiques
Route::get('/', [PublicController::class, 'index'])->name('public.home');
Route::get('/catalogue', [PublicController::class, 'catalogue'])->name('public.catalogue');
Route::get('/logement/{id}', [PublicController::class, 'showLogement'])->name('public.logement.show');
Route::get('/reservation/{id}', [PublicController::class, 'reservation'])->name('public.reservation.form');
Route::post('/reservation/{id}', [PublicController::class, 'submitReservation'])->name('public.reservation.submit');
Route::get('/reservation/confirmation/{id}', [PublicController::class, 'reservationConfirmation'])->name('public.reservation.confirmation');

// API publique pour vérification de disponibilités
Route::get('/api/check-disponibilites', [PublicController::class, 'checkDisponibilitesApi'])->name('api.check-disponibilites');

Route::get('/dashboard', [DashboardRedirectController::class, 'redirect'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Back-office ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Dashboard API Routes
    Route::get('dashboard/stats', [DashboardController::class, 'getDashboardStats'])->name('dashboard.stats');
    Route::get('dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');

    // Resources
    Route::resource('residences', App\Http\Controllers\Admin\ResidenceController::class);
    Route::resource('logements', App\Http\Controllers\Admin\LogementController::class);

    // Séjours
    Route::post('sejours/{sejour}/cloturer', [App\Http\Controllers\Admin\SejourController::class, 'cloturer'])->name('sejours.cloturer');
    Route::resource('sejours', App\Http\Controllers\Admin\SejourController::class);

    // Paiements
    Route::resource('paiements', App\Http\Controllers\Admin\PaiementController::class);

    // Dépenses
    Route::resource('depenses', App\Http\Controllers\Admin\DepenseController::class);

    // Réservations
    Route::get('reservations', [App\Http\Controllers\Admin\ReservationController::class, 'index'])->name('reservations.index');
    Route::get('reservations/create', [App\Http\Controllers\Admin\ReservationController::class, 'create'])->name('reservations.create');
    Route::post('reservations', [App\Http\Controllers\Admin\ReservationController::class, 'store'])->name('reservations.store');
    Route::get('reservations/{reservation}', [App\Http\Controllers\Admin\ReservationController::class, 'show'])->name('reservations.show');
    Route::post('reservations/{reservation}/confirmer', [App\Http\Controllers\Admin\ReservationController::class, 'confirmer'])->name('reservations.confirmer');
    Route::post('reservations/{reservation}/annuler', [App\Http\Controllers\Admin\ReservationController::class, 'annuler'])->name('reservations.annuler');
    Route::post('reservations/{reservation}/convertir-sejour', [App\Http\Controllers\Admin\ReservationController::class, 'convertirEnSejour'])->name('reservations.convertir-sejour');

    // Incidents
    Route::post('incidents/{incident}/resoudre', [App\Http\Controllers\Admin\IncidentController::class, 'resoudre'])->name('incidents.resoudre');
    Route::resource('incidents', App\Http\Controllers\Admin\IncidentController::class);

    // Clients
    Route::get('clients/export', [App\Http\Controllers\Admin\ClientController::class, 'export'])->name('clients.export');
    Route::get('clients/dashboard', [App\Http\Controllers\Admin\ClientController::class, 'dashboard'])->name('clients.dashboard');
    Route::get('clients/search', [App\Http\Controllers\Admin\ClientController::class, 'search'])->name('clients.search');
    Route::post('clients/{client}/toggle-status', [App\Http\Controllers\Admin\ClientController::class, 'toggleStatus'])->name('clients.toggle-status');
    Route::get('clients/{client}/documents', [App\Http\Controllers\Admin\ClientController::class, 'documents'])->name('clients.documents');
    Route::post('clients/{client}/delete-document', [App\Http\Controllers\Admin\ClientController::class, 'deleteDocument'])->name('clients.delete-document');
    Route::resource('clients', App\Http\Controllers\Admin\ClientController::class);

    // Contrats
    Route::get('contrats/verify/{hash}', [App\Http\Controllers\Admin\ContratController::class, 'verify'])->name('contrats.verify');
    Route::post('contrats/{contrat}/generate-pdf', [App\Http\Controllers\Admin\ContratController::class, 'generatePdf'])->name('contrats.generate-pdf');
    Route::post('contrats/{contrat}/generate-qrcode', [App\Http\Controllers\Admin\ContratController::class, 'generateQrCode'])->name('contrats.generate-qrcode');
    Route::post('contrats/{contrat}/send-signature', [App\Http\Controllers\Admin\ContratController::class, 'sendForSignature'])->name('contrats.send-signature');
    Route::post('contrats/{contrat}/sign-proprietaire', [App\Http\Controllers\Admin\ContratController::class, 'signByProprietaire'])->name('contrats.sign-proprietaire');
    Route::get('contrats/{contrat}/download', [App\Http\Controllers\Admin\ContratController::class, 'download'])->name('contrats.download');
    Route::resource('contrats', App\Http\Controllers\Admin\ContratController::class);

    // Rapports
    Route::get('rapports', [App\Http\Controllers\Admin\RapportController::class, 'index'])->name('rapports.index');
    Route::get('rapports/financiers', [App\Http\Controllers\Admin\RapportController::class, 'financiers'])->name('rapports.financiers');
    Route::get('rapports/occupation', [App\Http\Controllers\Admin\RapportController::class, 'occupation'])->name('rapports.occupation');
    Route::post('rapports/export', [App\Http\Controllers\Admin\RapportController::class, 'export'])->name('rapports.export');

    // Paramètres
    Route::get('settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    Route::post('settings/clear-cache', [App\Http\Controllers\Admin\SettingController::class, 'clearCache'])->name('settings.clear-cache');
    Route::post('settings/backup', [App\Http\Controllers\Admin\SettingController::class, 'backup'])->name('settings.backup');

    // Notifications
    Route::get('notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/create', [App\Http\Controllers\Admin\NotificationController::class, 'create'])->name('notifications.create');
    Route::post('notifications', [App\Http\Controllers\Admin\NotificationController::class, 'store'])->name('notifications.store');
    Route::get('notifications/{notification}', [App\Http\Controllers\Admin\NotificationController::class, 'show'])->name('notifications.show');
    Route::get('notifications/{notification}/edit', [App\Http\Controllers\Admin\NotificationController::class, 'edit'])->name('notifications.edit');
    Route::put('notifications/{notification}', [App\Http\Controllers\Admin\NotificationController::class, 'update'])->name('notifications.update');
    Route::delete('notifications/{notification}', [App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('notifications/{notification}/mark-as-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('notifications/{notification}/mark-as-unread', [App\Http\Controllers\Admin\NotificationController::class, 'markAsUnread'])->name('notifications.mark-as-unread');
    Route::post('notifications/{notification}/archive', [App\Http\Controllers\Admin\NotificationController::class, 'archive'])->name('notifications.archive');
    Route::post('notifications/{notification}/unarchive', [App\Http\Controllers\Admin\NotificationController::class, 'unarchive'])->name('notifications.unarchive');
    Route::post('notifications/mark-all-as-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read');
    Route::post('notifications/bulk-action', [App\Http\Controllers\Admin\NotificationController::class, 'bulkAction'])->name('notifications.bulk-action');
    Route::get('notifications/search', [App\Http\Controllers\Admin\NotificationController::class, 'search'])->name('notifications.search');
    Route::get('notifications/unread', [App\Http\Controllers\Admin\NotificationController::class, 'getUnreadNotifications'])->name('notifications.unread');
    Route::get('notifications/stats', [App\Http\Controllers\Admin\NotificationController::class, 'getStats'])->name('notifications.stats');

    // Recherche
    Route::get('search', [App\Http\Controllers\Admin\SearchController::class, 'index'])->name('search');
});

// Back-office GESTIONNAIRE
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'managerDashboard'])->name('dashboard');

    // Dashboard API Routes
    Route::get('dashboard/stats', [DashboardController::class, 'getDashboardStats'])->name('dashboard.stats');
    Route::get('dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');

    // Accès aux logements (consultation seulement pour manager)
    Route::prefix('logements')->name('manager.logements.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\LogementController::class, 'index'])->name('index');
        Route::get('{logement}', [App\Http\Controllers\Admin\LogementController::class, 'show'])->name('show');
    });

    // Accès limité pour le gestionnaire
    Route::resource('sejours', App\Http\Controllers\Admin\SejourController::class)->only(['index', 'show', 'create', 'store']);
    Route::post('sejours/{sejour}/cloturer', [App\Http\Controllers\Admin\SejourController::class, 'cloturer'])->name('sejours.cloturer');

    // Accès aux finances limité (consultation seulement)
    Route::resource('paiements', App\Http\Controllers\Admin\PaiementController::class)->only(['index', 'show', 'create', 'store']);
    Route::resource('depenses', App\Http\Controllers\Admin\DepenseController::class)->only(['index', 'show', 'create', 'store']);

    // Accès aux incidents
    Route::resource('incidents', App\Http\Controllers\Admin\IncidentController::class)->only(['index', 'show', 'create', 'store', 'edit']);
    Route::post('incidents/{incident}/resoudre', [App\Http\Controllers\Admin\IncidentController::class, 'resoudre'])->name('incidents.resoudre');

    // Clients
    Route::resource('clients', App\Http\Controllers\Admin\ClientController::class)->only(['index', 'show', 'create', 'store']);
});

// Routes publiques - Réservation
Route::prefix('reservation')->name('reservation.')->group(function () {
    Route::get('/', [App\Http\Controllers\Public\ReservationController::class, 'index'])->name('index');
    Route::get('/logement/{logement}', [App\Http\Controllers\Public\ReservationController::class, 'show'])->name('show');
    Route::post('/', [App\Http\Controllers\Public\ReservationController::class, 'store'])->name('store');
    Route::get('/confirmation/{reservation}', [App\Http\Controllers\Public\ReservationController::class, 'confirmation'])->name('confirmation');
});

// Routes publiques - Pages d'information
Route::prefix('portail-client')->group(function () {
    // À développer plus tard
});

Route::get('/about', function () {
    return view('public.about');
})->name('about');

Route::get('/features', function () {
    return view('public.features');
})->name('features');

Route::get('/contact', function () {
    return view('public.contact');
})->name('contact');

Route::get('/faq', function () {
    return view('public.faq');
})->name('faq');

Route::get('/docs', function () {
    return view('public.docs');
})->name('docs');

Route::get('/privacy', function () {
    return view('public.privacy');
})->name('privacy');

Route::get('/terms', function () {
    return view('public.terms');
})->name('terms');

// Portail Client
Route::middleware(['auth'])->prefix('client')->name('client.')->group(function () {
    // Dashboard client
    Route::get('dashboard', [App\Http\Controllers\Client\DashboardController::class, 'index'])->name('dashboard');
    
    // Mes contrats
    Route::get('contrats', [App\Http\Controllers\Client\ContratController::class, 'index'])->name('contrats.index');
    Route::get('contrats/{contrat}', [App\Http\Controllers\Client\ContratController::class, 'show'])->name('contrats.show');
    Route::get('contrats/sign/{hash}', [App\Http\Controllers\Client\ContratController::class, 'signForm'])->name('contrats.sign');
    Route::post('contrats/{contrat}/sign', [App\Http\Controllers\Client\ContratController::class, 'sign'])->name('contrats.sign.submit');
    Route::get('contrats/{contrat}/download', [App\Http\Controllers\Client\ContratController::class, 'download'])->name('contrats.download');
    
    // Mes paiements
    Route::get('paiements', [App\Http\Controllers\Client\PaiementController::class, 'index'])->name('paiements.index');
    Route::get('paiements/create', [App\Http\Controllers\Client\PaiementController::class, 'create'])->name('paiements.create');
    Route::post('paiements', [App\Http\Controllers\Client\PaiementController::class, 'store'])->name('paiements.store');
    
    // Mes reçus
    Route::get('recus', [App\Http\Controllers\Client\RecuController::class, 'index'])->name('recus.index');
    Route::get('recus/{recu}', [App\Http\Controllers\Client\RecuController::class, 'show'])->name('recus.show');
    Route::get('recus/{recu}/download', [App\Http\Controllers\Client\RecuController::class, 'download'])->name('recus.download');
    
    // Mes demandes (incidents)
    Route::get('incidents', [App\Http\Controllers\Client\IncidentController::class, 'index'])->name('incidents.index');
    Route::get('incidents/create', [App\Http\Controllers\Client\IncidentController::class, 'create'])->name('incidents.create');
    Route::post('incidents', [App\Http\Controllers\Client\IncidentController::class, 'store'])->name('incidents.store');
    Route::get('incidents/{incident}', [App\Http\Controllers\Client\IncidentController::class, 'show'])->name('incidents.show');
    
    // Catalogue des logements
    Route::get('logements', [App\Http\Controllers\Client\LogementController::class, 'index'])->name('logements.index');
    Route::get('logements/{logement}', [App\Http\Controllers\Client\LogementController::class, 'show'])->name('logements.show');
    
    // Mon logement actuel
    Route::get('mon-logement', [App\Http\Controllers\Client\LogementController::class, 'myCurrent'])->name('logements.current');

    // API Routes pour le client
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('dashboard/stats', [App\Http\Controllers\Client\DashboardController::class, 'getStats'])->name('dashboard.stats');
        Route::get('dashboard/notifications', [App\Http\Controllers\Client\DashboardController::class, 'getNotifications'])->name('dashboard.notifications');
        Route::get('dashboard/activity', [App\Http\Controllers\Client\DashboardController::class, 'getRecentActivity'])->name('dashboard.activity');
        
        Route::get('recus/list', [App\Http\Controllers\Client\RecuController::class, 'apiList'])->name('recus.api.list');
        Route::get('recus/{recu}', [App\Http\Controllers\Client\RecuController::class, 'apiShow'])->name('recus.api.show');
        Route::post('recus/{recu}/share-whatsapp', [App\Http\Controllers\Client\RecuController::class, 'shareWhatsApp'])->name('recus.share-whatsapp');
        Route::post('recus/{recu}/send-email', [App\Http\Controllers\Client\RecuController::class, 'sendEmail'])->name('recus.send-email');
        
        Route::get('contrats/{contrat}', [App\Http\Controllers\Client\ContratController::class, 'apiShow'])->name('contrats.api.show');
        Route::get('contrats/{contrat}/history', [App\Http\Controllers\Client\ContratController::class, 'apiSignatureHistory'])->name('contrats.api.history');
    });
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Profile settings
    Route::get('/profile/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::post('/profile/settings', [ProfileController::class, 'updateSettings'])->name('profile.update-settings');
});

// Client profile completion routes
Route::middleware('auth')->group(function () {
    Route::get('/register/complete', [App\Http\Controllers\Client\ProfileController::class, 'complete'])->name('client.profile.complete');
    Route::post('/register/complete', [App\Http\Controllers\Client\ProfileController::class, 'store'])->name('client.profile.store');
});

// Password routes
Route::middleware('auth')->group(function () {
    Route::get('/password/edit', [\App\Http\Controllers\Auth\PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [\App\Http\Controllers\Auth\PasswordController::class, 'update'])->name('password.update');
});

require __DIR__.'/auth.php';

// Routes publiques de vérification
Route::get('contrats/verify/{hash}', [App\Http\Controllers\Admin\ContratController::class, 'verify'])->name('contrats.verify');
Route::get('recus/verify/{hash}', [App\Http\Controllers\Client\RecuController::class, 'verify'])->name('recus.verify');
