@extends('layouts.app')

@section('title', 'Mon Profil')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item active">Profil</li>
@endsection

@section('page-title', 'Mon Profil')
@section('page-subtitle', 'Gérez vos informations personnelles')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <!-- Avatar -->
                    <div class="mb-4">
                        @if(auth()->user()->profile_photo_url)
                            <img src="{{ auth()->user()->profile_photo_url }}" 
                                 alt="{{ auth()->user()->name }}" 
                                 class="rounded-circle" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto" 
                                 style="width: 120px; height: 120px;">
                                <span class="text-white font-weight-bold" style="font-size: 2.5rem;">
                                    {{ substr(auth()->user()->name, 0, 1) }}{{ substr(auth()->user()->name, -1) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Informations utilisateur -->
                    <h4 class="mb-1">{{ auth()->user()->name }}</h4>
                    <p class="text-muted mb-3">{{ auth()->user()->email }}</p>

                    <!-- Actions rapides -->
                    <div class="row justify-content-center">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-user-edit"></i> Modifier Profil
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('password.edit') }}" class="btn btn-warning btn-block">
                                <i class="fas fa-key"></i> Mot de Passe
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <button class="btn btn-danger btn-block" onclick="confirmDelete()">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </div>
                    </div>

                    <!-- Statistiques -->
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card border-left-info h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Date d'inscription
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ auth()->user()->created_at->format('d/m/Y') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-left-success h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Statut du compte
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        @if(auth()->user()->hasVerifiedEmail())
                                            <span class="text-success">Vérifié</span>
                                        @else
                                            <span class="text-warning">Non vérifié</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-left-primary h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Dernière connexion
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->format('d/m/Y H:i') : 'Jamais' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete() {
    if (confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.')) {
        window.location.href = '{{ route("profile.destroy") }}';
    }
}
</script>
@endpush
