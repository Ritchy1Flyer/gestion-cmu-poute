@extends('layouts.default-dasbord')

@section('title', 'Détails du médicament')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            Administration
                        </div>
                        <h2 class="page-title">
                            {{ $medication->nom_commercial }}
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('admin.medications.edit', $medication) }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                    <path d="M16 5l3 3" />
                                </svg>
                                Modifier
                            </a>
                            <div class="dropdown">
                                <button class="btn dropdown-toggle" data-bs-toggle="dropdown">
                                    Actions
                                </button>
                                <div class="dropdown-menu">
                                    <form action="{{ route('admin.medications.destroy', $medication) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce médicament ?')">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <line x1="4" y1="7" x2="20" y2="7" />
                                                <line x1="10" y1="11" x2="10" y2="17" />
                                                <line x1="14" y1="11" x2="14" y2="17" />
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                            </svg>
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container-xl">
                <div class="row row-deck row-cards">
                    <!-- Informations principales -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations générales</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Nom commercial</label>
                                            <div class="form-control-plaintext">{{ $medication->nom_commercial }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">DCI / Principe actif</label>
                                            <div class="form-control-plaintext">
                                                <span
                                                    class="badge bg-secondary">{{ $medication->dci_principe_actif }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Classe thérapeutique</label>
                                            <div class="form-control-plaintext">{{ $medication->classe_therapeutique }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Sous-classe</label>
                                            <div class="form-control-plaintext">{{ $medication->sous_classe }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Dosage</label>
                                            <div class="form-control-plaintext">{{ $medication->dosage }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Forme galénique</label>
                                            <div class="form-control-plaintext">{{ $medication->forme_galenique }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Stock et disponibilité -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Disponibilité</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Prix MAJ</label>
                                            <div class="form-control-plaintext">
                                                {{ number_format($medication->prix_maj, 2) }} €</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tarif référence SEN-CSU</label>
                                            <div class="form-control-plaintext">
                                                {{ number_format($medication->tarif_ref_sen_csu, 2) }} €</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Disponible</label>
                                            <div class="form-control-plaintext">
                                                @if ($medication->is_available)
                                                    <span class="badge bg-success">Oui</span>
                                                @else
                                                    <span class="badge bg-danger">Non</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Prescription requise</label>
                                            <div class="form-control-plaintext">
                                                @if ($medication->requires_prescription)
                                                    <span class="badge bg-warning">Oui</span>
                                                @else
                                                    <span class="badge bg-info">Non</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Statistiques d'utilisation -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Statistiques d'utilisation</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6 col-lg-3">
                                        <div class="card card-sm">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-auto">
                                                        <span class="bg-primary text-white avatar">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M9 11l3 3l8 -8" />
                                                                <path
                                                                    d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                    <div class="col">
                                                        <div class="font-weight-medium">
                                                            {{ $medication->pharmacyRequestMedications()->count() }}
                                                        </div>
                                                        <div class="text-muted">
                                                            Demandes totales
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-lg-3">
                                        <div class="card card-sm">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-auto">
                                                        <span class="bg-success text-white avatar">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M5 12l5 5l10 -10" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                    <div class="col">
                                                        <div class="font-weight-medium">
                                                            {{ $medication->pharmacyRequestMedications()->whereHas('pharmacyRequest', function ($q) {$q->where('status', 'approved');})->count() }}
                                                        </div>
                                                        <div class="text-muted">
                                                            Demandes approuvées
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-lg-3">
                                        <div class="card card-sm">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-auto">
                                                        <span class="bg-warning text-white avatar">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <circle cx="12" cy="12" r="9" />
                                                                <polyline points="12,7 12,12 15,15" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                    <div class="col">
                                                        <div class="font-weight-medium">
                                                            {{ $medication->pharmacyRequestMedications()->whereHas('pharmacyRequest', function ($q) {$q->where('status', 'pending');})->count() }}
                                                        </div>
                                                        <div class="text-muted">
                                                            En attente
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-lg-3">
                                        <div class="card card-sm">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-auto">
                                                        <span class="bg-info text-white avatar">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                                                <path d="M12 7v5l3 3" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                    <div class="col">
                                                        <div class="font-weight-medium">
                                                            {{ $medication->pharmacyRequestMedications()->sum('quantity_requested') }}
                                                        </div>
                                                        <div class="text-muted">
                                                            Quantité demandée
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
                    <!-- Historique des demandes récentes -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Demandes récentes</h3>
                            </div>
                            <div class="card-body">
                                @if ($medication->pharmacyRequestMedications()->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-vcenter">
                                            <thead>
                                                <tr>
                                                    <th>Demande</th>
                                                    <th>Utilisateur</th>
                                                    <th>Quantité</th>
                                                    <th>Statut</th>
                                                    <th>Date</th>
                                                    <th class="w-1"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($medication->pharmacyRequestMedications()->with(['pharmacyRequest.user'])->latest()->take(10)->get() as $requestMedication)
                                                    <tr>
                                                        <td>
                                                            <a href="{{ route('admin.pharmacy-requests.show', $requestMedication->pharmacyRequest) }}"
                                                                class="text-reset">
                                                                #{{ $requestMedication->pharmacyRequest->id }}
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex py-1 align-items-center">
                                                                <span
                                                                    class="avatar me-2">{{ substr($requestMedication->pharmacyRequest->user->name, 0, 2) }}</span>
                                                                <div class="flex-fill">
                                                                    <div class="font-weight-medium">
                                                                        {{ $requestMedication->pharmacyRequest->user->name }}
                                                                    </div>
                                                                    <div class="text-muted">
                                                                        {{ $requestMedication->pharmacyRequest->user->email }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span
                                                                class="badge bg-secondary">{{ $requestMedication->quantity_requested }}</span>
                                                            @if ($requestMedication->quantity_approved)
                                                                <span
                                                                    class="badge bg-success ms-1">{{ $requestMedication->quantity_approved }}
                                                                    approuvées</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @php
                                                                $statusColors = [
                                                                    'pending' => 'warning',
                                                                    'approved' => 'success',
                                                                    'rejected' => 'danger',
                                                                    'delivered' => 'info',
                                                                ];
                                                                $statusLabels = [
                                                                    'pending' => 'En attente',
                                                                    'approved' => 'Approuvée',
                                                                    'rejected' => 'Rejetée',
                                                                    'delivered' => 'Livrée',
                                                                ];
                                                            @endphp
                                                            <span
                                                                class="badge bg-{{ $statusColors[$requestMedication->pharmacyRequest->status] ?? 'secondary' }}">
                                                                {{ $statusLabels[$requestMedication->pharmacyRequest->status] ?? $requestMedication->pharmacyRequest->status }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            {{ $requestMedication->created_at->format('d/m/Y H:i') }}
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('admin.pharmacy-requests.show', $requestMedication->pharmacyRequest) }}"
                                                                class="btn btn-sm btn-outline-primary">
                                                                Voir
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="empty">
                                        <div class="empty-img"><img src="{{ asset('img/undraw_medicine_b1ol.svg') }}"
                                                height="128" alt=""></div>
                                        <p class="empty-title">Aucune demande</p>
                                        <p class="empty-subtitle text-muted">
                                            Ce médicament n'a encore fait l'objet d'aucune demande.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.composants.footer')
    </div>

@endsection
