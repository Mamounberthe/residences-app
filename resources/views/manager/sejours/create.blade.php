
@extends('layouts.app')

@section('title', 'Nouveau Séjour - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('manager.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('manager.sejours.index') }}">Séjours</a></li>
<li class="breadcrumb-item active">Nouveau séjour</li>
@endsection

@section('page-title', 'Créer un Nouveau Séjour')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-calendar-plus me-2"></i>
                        Enregistrement d'un nouveau séjour
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('manager.sejours.store') }}">
                        @csrf

                        <!-- Étape 1: Sélection du logement -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-home me-2"></i>1. Sélection du logement
                            </h5>
                            <div class="card border-primary">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="logement_id" class="form-label required">
                                            <i class="fas fa-bed me-1"></i>Logement
                                        </label>
                                        <select class="form-select @error('logement_id') is-invalid @enderror"
                                                id="logement_id" name="logement_id" required>
                                            <option value="">Sélectionnez un logement...</option>
                                            @foreach($logements as $logement)
                                                <option value="{{ $logement->id }}"
                                                        {{ old('logement_id') == $logement->id ? 'selected' : '' }}
                                                        data-residence="{{ $logement->residence->name }}"
                                                        data-type="{{ $logement->type }}"
                                                        data-price="{{ $logement->prix_nuit ?? 0 }}">
                                                    {{ $logement->reference }} - {{ $logement->residence->name }}
                                                    ({{ $logement->type }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('logement_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Info logement sélectionné -->
                                    <div id="logement-info" class="alert alert-info d-none">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <strong>Résidence:</strong><br>
                                                <span id="info-residence"></span>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Type:</strong><br>
                                                <span id="info-type"></span>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Prix/nuit:</strong><br>
                                                <span id="info-price"></span> FCFA
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Étape 2: Informations client -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-user me-2"></i>2. Informations client
                            </h5>
                            <div class="card border-primary">
                                <div class="card-body">
                                    <!-- Recherche de client existant -->
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-search me-1"></i>Rechercher un client existant
                                        </label>
                                        <select class="form-select" id="client-search">
                                            <option value="">Rechercher par nom, email ou téléphone...</option>
                                            @foreach($clients as $client)
                                                <option value="{{ $client->id }}"
                                                        data-firstname="{{ $client->firstname }}"
                                                        data-lastname="{{ $client->lastname }}"
                                                        data-email="{{ $client->email }}"
                                                        data-phone="{{ $client->phone }}"
                                                        data-cin="{{ $client->cin }}"
                                                        data-adresse="{{ $client->adresse }}">
                                                    {{ $client->firstname }} {{ $client->lastname }}
                                                    ({{ $client->email ?? 'Pas d\'email' }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Laissez vide pour créer un nouveau client</small>
                                    </div>

                                    <hr>

                                    <!-- Formulaire client -->
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="client_firstname" class="form-label required">
                                                <i class="fas fa-user me-1"></i>Prénom
                                            </label>
                                            <input type="text" class="form-control @error('client_firstname') is-invalid @enderror"
                                                   id="client_firstname" name="client_firstname"
                                                   value="{{ old('client_firstname') }}" required>
                                            @error('client_firstname')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="client_lastname" class="form-label required">
                                                Nom
                                            </label>
                                            <input type="text" class="form-control @error('client_lastname') is-invalid @enderror"
                                                   id="client_lastname" name="client_lastname"
                                                   value="{{ old('client_lastname') }}" required>
                                            @error('client_lastname')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="client_email" class="form-label">
                                                <i class="fas fa-envelope me-1"></i>Email
                                            </label>
                                            <input type="email" class="form-control @error('client_email') is-invalid @enderror"
                                                   id="client_email" name="client_email"
                                                   value="{{ old('client_email') }}">
                                            @error('client_email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="client_phone" class="form-label required">
                                                <i class="fas fa-phone me-1"></i>Téléphone
                                            </label>
                                            <input type="tel" class="form-control @error('client_phone') is-invalid @enderror"
                                                   id="client_phone" name="client_phone"
                                                   value="{{ old('client_phone') }}" required>
                                            @error('client_phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="client_cin" class="form-label">
                                                <i class="fas fa-id-card me-1"></i>CIN / Passeport
                                            </label>
                                            <input type="text" class="form-control @error('client_cin') is-invalid @enderror"
                                                   id="client_cin" name="client_cin"
                                                   value="{{ old('client_cin') }}">
                                            @error('client_cin')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="client_adresse" class="form-label">
                                                <i class="fas fa-map-marker-alt me-1"></i>Adresse
                                            </label>
                                            <input type="text" class="form-control @error('client_adresse') is-invalid @enderror"
                                                   id="client_adresse" name="client_adresse"
                                                   value="{{ old('client_adresse') }}">
                                            @error('client_adresse')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Étape 3: Dates du séjour -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-calendar-alt me-2"></i>3. Dates du séjour
                            </h5>
                            <div class="card border-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="date_entree" class="form-label required">
                                                <i class="fas fa-sign-in-alt me-1"></i>Date d'entrée
                                            </label>
                                            <input type="date" class="form-control @error('date_entree') is-invalid @enderror"
                                                   id="date_entree" name="date_entree"
                                                   value="{{ old('date_entree', date('Y-m-d')) }}"
                                                   min="{{ date('Y-m-d') }}" required>
                                            @error('date_entree')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="date_sortie_prevue" class="form-label required">
                                                <i class="fas fa-sign-out-alt me-1"></i>Date de sortie prévue
                                            </label>
                                            <input type="date" class="form-control @error('date_sortie_prevue') is-invalid @enderror"
                                                   id="date_sortie_prevue" name="date_sortie_prevue"
                                                   value="{{ old('date_sortie_prevue') }}" required>
                                            @error('date_sortie_prevue')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Calcul du nombre de nuits -->
                                    <div id="nights-calculation" class="alert alert-secondary d-none">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>Durée du séjour:</strong>
                                                <span id="nights-count">0</span> nuit(s)
                                            </div>
                                            <div>
                                                <strong>Coût estimé:</strong>
                                                <span id="estimated-cost">0</span> FCFA
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Étape 4: Observations -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-sticky-note me-2"></i>4. Observations (optionnel)
                            </h5>
                            <div class="card border-primary">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="observations" class="form-label">
                                            <i class="fas fa-comment me-1"></i>Observations
                                        </label>
                                        <textarea class="form-control @error('observations') is-invalid @enderror"
                                                  id="observations" name="observations"
                                                  rows="3">{{ old('observations') }}</textarea>
                                        @error('observations')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">
                                            Informations complémentaires sur le séjour (préférences, besoins spéciaux, etc.)
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons de soumission -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('manager.sejours.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Créer le séjour
                            </button>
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
        const logementSelect = document.getElementById('logement_id');
        const logementInfo = document.getElementById('logement-info');
        const clientSearch = document.getElementById('client-search');

        const clientFirstname = document.getElementById('client_firstname');
        const clientLastname = document.getElementById('client_lastname');
        const clientEmail = document.getElementById('client_email');
        const clientPhone = document.getElementById('client_phone');
        const clientCin = document.getElementById('client_cin');
        const clientAdresse = document.getElementById('client_adresse');

        const dateEntree = document.getElementById('date_entree');
        const dateSortie = document.getElementById('date_sortie_prevue');
        const nightsCalculation = document.getElementById('nights-calculation');
        const nightsCount = document.getElementById('nights-count');
        const estimatedCost = document.getElementById('estimated-cost');

        // Afficher les infos du logement sélectionné
        logementSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                document.getElementById('info-residence').textContent = selectedOption.dataset.residence;
                document.getElementById('info-type').textContent = selectedOption.dataset.type;
                document.getElementById('info-price').textContent =
                    parseInt(selectedOption.dataset.price).toLocaleString('fr-FR');
                logementInfo.classList.remove('d-none');
                updateCostCalculation();
            } else {
                logementInfo.classList.add('d-none');
            }
        });

        // Remplir automatiquement les infos client
        clientSearch.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                clientFirstname.value = selectedOption.dataset.firstname;
                clientLastname.value = selectedOption.dataset.lastname;
                clientEmail.value = selectedOption.dataset.email;
                clientPhone.value = selectedOption.dataset.phone;
                clientCin.value = selectedOption.dataset.cin;
                clientAdresse.value = selectedOption.dataset.adresse;
            }
        });

        // Calculer la durée et le coût
        function updateCostCalculation() {
            if (!dateEntree.value || !dateSortie.value || !logementSelect.value) {
                nightsCalculation.classList.add('d-none');
                return;
            }

            const start = new Date(dateEntree.value);
            const end = new Date(dateSortie.value);
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            const selectedOption = logementSelect.options[logementSelect.selectedIndex];
            const pricePerNight = parseInt(selectedOption.dataset.price) || 0;
            const totalCost = diffDays * pricePerNight;

            nightsCount.textContent = diffDays;
            estimatedCost.textContent = totalCost.toLocaleString('fr-FR');
            nightsCalculation.classList.remove('d-none');
        }

        dateEntree.addEventListener('change', updateCostCalculation);
        dateSortie.addEventListener('change', updateCostCalculation);

        // Validation des dates
        dateEntree.addEventListener('change', function() {
            if (dateSortie.value && dateSortie.value <= this.value) {
                dateSortie.value = '';
                alert('La date de sortie doit être après la date d\'entrée');
            }
            dateSortie.min = this.value;
        });

        // Initialiser les infos si des valeurs existent déjà
        if (logementSelect.value) {
            logementSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush

@push('styles')
<style>
    .required:after {
        content: " *";
        color: red;
    }
</style>
@endpush
