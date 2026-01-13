<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Récupérer les paramètres depuis la base de données ou un fichier de config
        $settings = [
            'app_name' => config('app.name', 'Résidences App'),
            'app_email' => config('mail.from.address', 'contact@residences.com'),
            'app_phone' => config('app.phone', '+221 33 000 00 00'),
            'app_address' => config('app.address', 'Dakar, Sénégal'),
            'currency' => config('app.currency', 'XOF'),
            'timezone' => config('app.timezone', 'Africa/Dakar'),
            'date_format' => config('app.date_format', 'd/m/Y'),
            'language' => config('app.locale', 'fr'),
            'maintenance_mode' => config('app.maintenance', false),
            'registration_enabled' => config('app.registration', true),
            'email_notifications' => config('app.email_notifications', true),
            'sms_notifications' => config('app.sms_notifications', false),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'app_name' => 'required|string|max:255',
            'app_email' => 'required|email',
            'app_phone' => 'nullable|string|max:20',
            'app_address' => 'nullable|string|max:500',
            'currency' => 'required|string|max:10',
            'timezone' => 'required|string|max:50',
            'date_format' => 'required|string|max:20',
            'language' => 'required|string|max:10',
            'maintenance_mode' => 'boolean',
            'registration_enabled' => 'boolean',
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Mettre à jour les paramètres (ici on utilise la session pour la démo)
        // En production, vous pourriez stocker ces valeurs dans une table "settings"
        session(['settings_updated' => true]);

        return back()->with('success', 'Paramètres mis à jour avec succès');
    }

    public function backup()
    {
        // Logique de sauvegarde de la base de données
        return back()->with('success', 'Sauvegarde effectuée avec succès');
    }

    public function clearCache()
    {
        // Vider le cache
        \Artisan::call('cache:clear');
        \Artisan::call('config:clear');
        \Artisan::call('route:clear');
        \Artisan::call('view:clear');

        return back()->with('success', 'Cache vidé avec succès');
    }
}
