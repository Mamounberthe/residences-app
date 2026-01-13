@extends('layouts.app')

@section('title', 'Paramètres')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item active">Paramètres</li>
@endsection

@section('page-title', 'Paramètres de l\'Application')
@section('page-subtitle', 'Configurez les paramètres généraux du système')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Configuration Générale</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf
                        
                        <!-- Informations de l'application -->
                        <h5 class="text-primary mb-3">Informations de l'Application</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="app_name" class="form-label">Nom de l'application</label>
                                <input type="text" class="form-control @error('app_name') is-invalid @enderror" 
                                       id="app_name" name="app_name" value="{{ old('app_name', $settings['app_name']) }}" required>
                                @error('app_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="app_email" class="form-label">Email de contact</label>
                                <input type="email" class="form-control @error('app_email') is-invalid @enderror" 
                                       id="app_email" name="app_email" value="{{ old('app_email', $settings['app_email']) }}" required>
                                @error('app_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="app_phone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control @error('app_phone') is-invalid @enderror" 
                                       id="app_phone" name="app_phone" value="{{ old('app_phone', $settings['app_phone']) }}">
                                @error('app_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="app_address" class="form-label">Adresse</label>
                                <input type="text" class="form-control @error('app_address') is-invalid @enderror" 
                                       id="app_address" name="app_address" value="{{ old('app_address', $settings['app_address']) }}">
                                @error('app_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Paramètres régionaux -->
                        <h5 class="text-primary mb-3 mt-4">Paramètres Régionaux</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="currency" class="form-label">Devise</label>
                                <select class="form-control @error('currency') is-invalid @enderror" 
                                        id="currency" name="currency">
                                    <option value="XOF" {{ old('currency', $settings['currency']) == 'XOF' ? 'selected' : '' }}>XOF (FCFA)</option>
                                    <option value="EUR" {{ old('currency', $settings['currency']) == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                    <option value="USD" {{ old('currency', $settings['currency']) == 'USD' ? 'selected' : '' }}>USD ($)</option>
                                </select>
                                @error('currency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="timezone" class="form-label">Fuseau horaire</label>
                                <select class="form-control @error('timezone') is-invalid @enderror" 
                                        id="timezone" name="timezone">
                                    <option value="Africa/Dakar" {{ old('timezone', $settings['timezone']) == 'Africa/Dakar' ? 'selected' : '' }}>Africa/Dakar</option>
                                    <option value="Europe/Paris" {{ old('timezone', $settings['timezone']) == 'Europe/Paris' ? 'selected' : '' }}>Europe/Paris</option>
                                    <option value="UTC" {{ old('timezone', $settings['timezone']) == 'UTC' ? 'selected' : '' }}>UTC</option>
                                </select>
                                @error('timezone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="date_format" class="form-label">Format de date</label>
                                <select class="form-control @error('date_format') is-invalid @enderror" 
                                        id="date_format" name="date_format">
                                    <option value="d/m/Y" {{ old('date_format', $settings['date_format']) == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY</option>
                                    <option value="m/d/Y" {{ old('date_format', $settings['date_format']) == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY</option>
                                    <option value="Y-m-d" {{ old('date_format', $settings['date_format']) == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD</option>
                                </select>
                                @error('date_format')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Paramètres système -->
                        <h5 class="text-primary mb-3 mt-4">Paramètres Système</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="language" class="form-label">Langue</label>
                                <select class="form-control @error('language') is-invalid @enderror" 
                                        id="language" name="language">
                                    <option value="fr" {{ old('language', $settings['language']) == 'fr' ? 'selected' : '' }}>Français</option>
                                    <option value="en" {{ old('language', $settings['language']) == 'en' ? 'selected' : '' }}>English</option>
                                </select>
                                @error('language')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Maintenance</label>
                                <div class="form-check mt-2">
                                    <input class="form-check-input @error('maintenance_mode') is-invalid @enderror" 
                                           type="checkbox" id="maintenance_mode" name="maintenance_mode" 
                                           value="1" {{ old('maintenance_mode', $settings['maintenance_mode']) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="maintenance_mode">
                                        Activer le mode maintenance
                                    </label>
                                </div>
                                @error('maintenance_mode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Notifications -->
                        <h5 class="text-primary mb-3 mt-4">Notifications</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input @error('registration_enabled') is-invalid @enderror" 
                                           type="checkbox" id="registration_enabled" name="registration_enabled" 
                                           value="1" {{ old('registration_enabled', $settings['registration_enabled']) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="registration_enabled">
                                        Activer les nouvelles inscriptions
                                    </label>
                                </div>
                                @error('registration_enabled')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input @error('email_notifications') is-invalid @enderror" 
                                           type="checkbox" id="email_notifications" name="email_notifications" 
                                           value="1" {{ old('email_notifications', $settings['email_notifications']) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="email_notifications">
                                        Activer les notifications email
                                    </label>
                                </div>
                                @error('email_notifications')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex justify-content-between mt-4">
                            <div>
                                <button type="button" class="btn btn-warning" onclick="clearCache()">
                                    <i class="fas fa-trash"></i> Vider le cache
                                </button>
                                <button type="button" class="btn btn-info ml-2" onclick="backupDatabase()">
                                    <i class="fas fa-download"></i> Sauvegarder
                                </button>
                            </div>
                            <div>
                                <button type="reset" class="btn btn-secondary mr-2">
                                    <i class="fas fa-redo"></i> Réinitialiser
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function clearCache() {
    if (confirm('Êtes-vous sûr de vouloir vider le cache ?')) {
        fetch('{{ route("admin.settings.clear-cache") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cache vidé avec succès');
            } else {
                alert('Erreur lors du vidage du cache');
            }
        })
        .catch(error => {
            alert('Erreur réseau');
        });
    }
}

function backupDatabase() {
    if (confirm('Êtes-vous sûr de vouloir lancer la sauvegarde ?')) {
        fetch('{{ route("admin.settings.backup") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Sauvegarde effectuée avec succès');
            } else {
                alert('Erreur lors de la sauvegarde');
            }
        })
        .catch(error => {
            alert('Erreur réseau');
        });
    }
}
</script>
@endpush
