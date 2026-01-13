@extends('layouts.app')

@section('title', 'Documents du Client - ' . $client->nom_complet)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clients</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.clients.show', $client) }}">{{ $client->nom_complet }}</a></li>
<li class="breadcrumb-item active">Documents</li>
@endsection

@section('page-title', 'Documents du Client')
@section('page-subtitle', 'Gérez les documents de {{ $client->nom_complet }}')

@section('content')
<div class="container-fluid">
    <!-- Informations client -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-1">{{ $client->nom_complet }}</h5>
                    <p class="text-muted mb-0">{{ $client->email }} | {{ $client->telephone }}</p>
                </div>
                <div class="col-md-4 text-right">
                    <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour au client
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Photo du client -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Photo du Client</h6>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            @if($client->photo)
                                <img src="{{ $client->photo_url }}" alt="Photo du client" class="img-thumbnail" style="max-width: 200px;">
                            @else
                                <div class="text-center">
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 150px;">
                                        <span class="text-white font-weight-bold" style="font-size: 3rem;">{{ substr($client->prenom, 0, 1) }}{{ substr($client->nom, 0, 1) }}</span>
                                    </div>
                                    <p class="text-muted mt-2">Aucune photo</p>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <h6>Actions</h6>
                            <div class="btn-group">
                                <button class="btn btn-outline-primary" onclick="document.getElementById('photoUpload').click()">
                                    <i class="fas fa-upload"></i> Changer la photo
                                </button>
                                @if($client->photo)
                                    <button class="btn btn-outline-danger" onclick="deletePhoto()">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                @endif
                            </div>
                            <form id="photoForm" action="#" method="POST" enctype="multipart/form-data" class="d-none">
                                @csrf
                                <input type="file" id="photoUpload" name="photo" accept="image/*" onchange="uploadPhoto(this)">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents additionnels -->
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Documents Additionnels</h6>
            <button class="btn btn-primary" onclick="document.getElementById('documentUpload').click()">
                <i class="fas fa-plus"></i> Ajouter un document
            </button>
        </div>
        <div class="card-body">
            <form id="documentForm" action="#" method="POST" enctype="multipart/form-data" class="d-none">
                @csrf
                <input type="file" id="documentUpload" name="documents[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="uploadDocuments(this)">
            </form>

            @if($documents && count($documents) > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom du fichier</th>
                                <th>Type</th>
                                <th>Taille</th>
                                <th>Date d'ajout</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($documents as $index => $document)
                                <tr>
                                    <td>
                                        <i class="fas fa-file-{{ getFileIcon($document) }}"></i>
                                        {{ basename($document) }}
                                    </td>
                                    <td>{{ getFileType($document) }}</td>
                                    <td>{{ formatFileSize(getFileSize($document)) }}</td>
                                    <td>{{ getFileDate($document) }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ asset('storage/' . $document) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> Voir
                                            </a>
                                            <a href="{{ asset('storage/' . $document) }}" download class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-download"></i> Télécharger
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteDocument('{{ $document }}')">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun document</h5>
                    <p class="text-muted">Ajoutez des documents pour ce client.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function uploadPhoto(input) {
    if (input.files && input.files[0]) {
        var formData = new FormData(document.getElementById('photoForm'));
        
        $.ajax({
            url: '{{ route("admin.clients.update", $client) }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                alert('Erreur lors du téléchargement de la photo');
            }
        });
    }
}

function deletePhoto() {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette photo ?')) {
        // Implementer la suppression de photo
        alert('Fonctionnalité à implémenter');
    }
}

function uploadDocuments(input) {
    if (input.files && input.files.length > 0) {
        var formData = new FormData(document.getElementById('documentForm'));
        
        $.ajax({
            url: '{{ route("admin.clients.update", $client) }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                alert('Erreur lors du téléchargement des documents');
            }
        });
    }
}

function deleteDocument(documentPath) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
        $.ajax({
            url: '{{ route("admin.clients.delete-document", $client) }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                document_path: documentPath
            },
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                alert('Erreur lors de la suppression du document');
            }
        });
    }
}

// Fonctions utilitaires (à implémenter côté serveur)
function getFileIcon(filename) {
    var ext = filename.split('.').pop().toLowerCase();
    var icons = {
        'pdf': 'pdf',
        'doc': 'word',
        'docx': 'word',
        'jpg': 'image',
        'jpeg': 'image',
        'png': 'image'
    };
    return icons[ext] || 'alt';
}

function getFileType(filename) {
    var ext = filename.split('.').pop().toUpperCase();
    return ext;
}

function getFileSize(path) {
    // Retourner une taille estimée
    return 1024 * 100; // 100KB par défaut
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    var k = 1024;
    var sizes = ['Bytes', 'KB', 'MB', 'GB'];
    var i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function getFileDate(path) {
    return new Date().toLocaleDateString();
}
</script>
@endpush
