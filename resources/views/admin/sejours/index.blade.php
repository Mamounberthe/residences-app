@extends('layouts.app')

@section('title', 'Séjours - GestResa')

@section('breadcrumb')
<li class="breadcrumb-item active">Séjours</li>
@endsection

@section('page-title', 'Séjours')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Séjours</h1>
        <a href="{{ route('admin.sejours.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Ajouter un séjour
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Logement</th>
                            <th>Date d'arrivée</th>
                            <th>Date de départ</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sejours as $sejour)
                            <tr>
                                <td>{{ $sejour->id }}</td>
                                <td>{{ $sejour->client->firstname }} {{ $sejour->client->lastname }}</td>
                                <td>{{ $sejour->logement->reference }}</td>
                                <td>{{ \Carbon\Carbon::parse($sejour->date_entree)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($sejour->date_sortie_prevue)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $sejour->status === 'actif' ? 'success' : 'secondary' }}">
                                        {{ $sejour->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.sejours.show', $sejour) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.sejours.edit', $sejour) }}" 
                                           class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($sejour->status === 'actif')
                                            <form method="POST" action="{{ route('admin.sejours.cloturer', $sejour) }}" 
                                                  class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir clôturer ce séjour ?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    <div class="flex flex-col items-center">
                                        <i data-lucide="calendar-check" class="w-12 h-12 text-gray-400 mb-4"></i>
                                        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun séjour trouvé</h3>
                                        <p class="text-gray-500 mb-4">Commencez par ajouter votre premier séjour</p>
                                        <a href="{{ route('admin.sejours.create') }}" 
                                           class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition-colors">
                                            <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                                            Nouveau séjour
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
    @if(method_exists($sejours, 'links') && $sejours->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Affichage de {{ $sejours->firstItem() }} à {{ $sejours->lastItem() }} 
                    sur {{ $sejours->total() }} résultats
                </div>
                {{ $sejours->links('pagination::tailwind') }}
            </div>
        </div>
    @endif
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center">
                <i data-lucide="calendar-check" class="w-6 h-6 text-green-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Séjours actifs</p>
                <p class="text-2xl font-bold text-gray-900">{{ $sejoursActifs ?? 0 }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-gray-50 rounded-lg flex items-center justify-center">
                <i data-lucide="calendar-x" class="w-6 h-6 text-gray-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Séjours terminés</p>
                <p class="text-2xl font-bold text-gray-900">{{ $sejoursTermines ?? 0 }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                <i data-lucide="calendar-plus" class="w-6 h-6 text-blue-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Ce mois</p>
                <p class="text-2xl font-bold text-gray-900">{{ $sejoursMois ?? 0 }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-purple-50 rounded-lg flex items-center justify-center">
                <i data-lucide="trending-up" class="w-6 h-6 text-purple-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Durée moyenne</p>
                <p class="text-2xl font-bold text-gray-900">{{ $dureeMoyenne ?? 0 }}j</p>
            </div>
        </div>
    </div>
</div>
@endsection

