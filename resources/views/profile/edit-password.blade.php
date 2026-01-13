@extends('layouts.app')

@section('title', 'Modifier le Mot de Passe')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item"><a href="{{ route('profile.index') }}">Profil</a></li>
<li class="breadcrumb-item active">Mot de Passe</li>
@endsection

@section('page-title', 'Modifier le Mot de Passe')
@section('page-subtitle', 'Mettez à jour votre mot de passe pour sécuriser votre compte')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Modifier le Mot de Passe</h6>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                        @csrf
                        @method('put')

                        <div>
                            <x-input-label for="current_password" value="Mot de Passe Actuel" />
                            <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password" value="Nouveau Mot de Passe" />
                            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" value="Confirmer le Nouveau Mot de Passe" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>Enregistrer</x-primary-button>
                            
                            @if (session('status') === 'password-updated')
                                <p
                                    x-data="{ show: true }"
                                    x-show="show"
                                    x-transition
                                    x-init="setTimeout(() => show = false, 2000)"
                                    class="text-sm text-gray-600"
                                >
                                    Mot de passe mis à jour avec succès !
                                </p>
                            @endif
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
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide success messages
    setTimeout(function() {
        const alerts = document.querySelectorAll('[x-data*="show: true"]');
        alerts.forEach(function(alert) {
            if (alert.xData && alert.xData.show === true) {
                setTimeout(function() {
                    alert.xData.show = false;
                }, 2000);
            }
        });
    }, 100);
});
</script>
@endpush
