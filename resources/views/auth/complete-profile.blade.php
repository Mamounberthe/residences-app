@extends('layouts.guest')

@section('auth-title', 'Compléter votre profil')
@section('auth-icon', 'fa-user-edit')

@section('content')
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-card-header">
                <h2 class="auth-card-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Profil Client Incomplet
                </h2>
            </div>
            
            <div class="auth-card-body">
                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ session('error') }}
                    </div>
                @endif
                
                <p class="mb-4">
                    Votre compte utilisateur a été créé, mais votre profil client doit être complété pour accéder à votre espace personnel.
                </p>
                
                <div class="info-section">
                    <h6><i class="fas fa-info-circle me-2"></i> Informations requises</h6>
                    <p>Veuillez compléter les informations suivantes :</p>
                    <ul>
                        <li>Votre adresse complète</li>
                        <li>Votre numéro de téléphone valide</li>
                        <li>Vos informations de paiement</li>
                    </ul>
                </div>
                
                <form method="POST" action="{{ route('client.profile.store') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">Adresse complète</label>
                        <input type="text" name="adresse" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Téléphone</label>
                        <input type="tel" name="telephone" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Informations bancaires (optionnel)</label>
                        <textarea name="infos_bancaires" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('logout') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            Déconnexion
                        </a>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Compléter le profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
