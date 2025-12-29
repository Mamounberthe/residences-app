<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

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
    Route::resource('sejours', App\Http\Controllers\Admin\SejourController::class);
    Route::post('sejours/{sejour}/cloturer', [App\Http\Controllers\Admin\SejourController::class, 'cloturer'])->name('sejours.cloturer');

    // Paiements
    Route::resource('paiements', App\Http\Controllers\Admin\PaiementController::class);

    // Dépenses
    Route::resource('depenses', App\Http\Controllers\Admin\DepenseController::class);

    // Réservations
    Route::get('reservations', [App\Http\Controllers\Admin\ReservationController::class, 'index'])->name('reservations.index');
    Route::get('reservations/{reservation}', [App\Http\Controllers\Admin\ReservationController::class, 'show'])->name('reservations.show');
    Route::post('reservations/{reservation}/confirmer', [App\Http\Controllers\Admin\ReservationController::class, 'confirmer'])->name('reservations.confirmer');
    Route::post('reservations/{reservation}/annuler', [App\Http\Controllers\Admin\ReservationController::class, 'annuler'])->name('reservations.annuler');
    Route::post('reservations/{reservation}/convertir-sejour', [App\Http\Controllers\Admin\ReservationController::class, 'convertirEnSejour'])->name('reservations.convertir-sejour');

    // Incidents
    Route::resource('incidents', App\Http\Controllers\Admin\IncidentController::class);
    Route::post('incidents/{incident}/resoudre', [App\Http\Controllers\Admin\IncidentController::class, 'resoudre'])->name('incidents.resoudre');

    // Clients
    Route::resource('clients', App\Http\Controllers\Admin\ClientController::class);

    // Rapports
    Route::get('rapports', [App\Http\Controllers\Admin\RapportController::class, 'index'])->name('rapports.index');
    Route::get('rapports/financiers', [App\Http\Controllers\Admin\RapportController::class, 'financiers'])->name('rapports.financiers');
    Route::get('rapports/occupation', [App\Http\Controllers\Admin\RapportController::class, 'occupation'])->name('rapports.occupation');

    // Paramètres
    Route::get('settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

    // Notifications
    Route::get('notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/mark-as-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');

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
    Route::resource('logements', App\Http\Controllers\Admin\LogementController::class)->only(['index', 'show']);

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

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Profile settings
    Route::get('/profile/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::post('/profile/settings', [ProfileController::class, 'updateSettings'])->name('profile.update-settings');
});

require __DIR__.'/auth.php';
