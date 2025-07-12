@extends('layouts.default-dasbord')
@section('title', 'Détail de l\'Adhérent')
@section('contenu')

    <div class="page-wrapper">
        <!-- Header épuré comme dans l'image de référence -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle text-muted">
                            ADHÉRENT
                        </div>
                        <h2 class="page-title">
                            {{ $adherent->user->nom }} {{ $adherent->user->prenom }}
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('gerant.adherants.edit', $adherent->id) }}" class="btn btn-success">
                                <i class="ti ti-edit me-1"></i>
                                Modifier
                            </a>
                            <a href="{{ route('gerant.adherants.index') }}" class="btn btn-outline-secondary">
                                Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <!-- Messages d'alerte -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <i class="ti ti-check icon alert-icon"></i>
                            </div>
                            <div>
                                <h4 class="alert-title">Succès !</h4>
                                <div class="text-muted">{{ session('success') }}</div>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <i class="ti ti-x icon alert-icon"></i>
                            </div>
                            <div>
                                <h4 class="alert-title">Erreur !</h4>
                                <div class="text-muted">{{ session('error') }}</div>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <!-- Layout en 3 colonnes inspiré de l'image de référence -->
                <div class="row row-cards">


                    <div class="row mt-3">
                        <div class="col-sm-6 col-lg-3">
                            <div class="card card-sm">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="bg-primary text-white avatar">
                                                <i class="ti ti-currency-dollar"></i>
                                            </span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">
                                                Total Cotisations
                                            </div>
                                            <div class="text-muted">
                                                {{ $adherent->beneficiaire ? $adherent->beneficiaire->cotisations->count() : 0 }}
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
                                                <i class="ti ti-check"></i>
                                            </span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">
                                                Cotisations Payées
                                            </div>
                                            <div class="text-muted">
                                                {{ $adherent->beneficiaire ? $adherent->beneficiaire->cotisations->where('statut', 'payé')->count() : 0 }}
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
                                                <i class="ti ti-clock"></i>
                                            </span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">
                                                En Attente
                                            </div>
                                            <div class="text-muted">
                                                {{ $adherent->beneficiaire ? $adherent->beneficiaire->cotisations->where('statut', 'en_attente')->count() : 0 }}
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
                                            <span class="bg-danger text-white avatar">
                                                <i class="ti ti-x"></i>
                                            </span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">
                                                Expirées
                                            </div>
                                            <div class="text-muted">
                                                {{ $adherent->beneficiaire ? $adherent->beneficiaire->cotisations->where('statut', 'expiré')->count() : 0 }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Colonne 1: Informations Générales -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations Générales</h3>
                            </div>
                            <div class="card-body">
                                <!-- Photo de profil -->
                                <div class="text-center mb-4">
                                    @if ($adherent->photoProfil)
                                        <span class="avatar avatar-xl"
                                            style="background-image: url({{ Storage::url($adherent->photoProfil) }})"></span>
                                    @else
                                        <span class="avatar avatar-xl bg-secondary-lt">
                                            <i class="ti ti-user"></i>
                                        </span>
                                    @endif
                                    <h4 class="mt-2 mb-1">{{ $adherent->user->nom }} {{ $adherent->user->prenom }}</h4>
                                    <div class="text-muted">{{ $adherent->user->email }}</div>
                                </div>

                                <!-- Informations détaillées -->
                                <div class="mb-3">
                                    <label class="form-label">NUMÉRO CNI</label>
                                    <div class="form-control-plaintext">{{ $adherent->numCni ?? 'N/A' }}</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">STATUT</label>
                                    <div>
                                        <span class="badge bg-success">Actif</span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">DATE D'ADHÉSION</label>
                                    <div class="form-control-plaintext">
                                        {{ $adherent->date_entree?->format('d/m/Y à H:i') ?? 'N/A' }}</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">TÉLÉPHONE</label>
                                    <div class="form-control-plaintext">{{ $adherent->user->telephone ?? 'N/A' }}</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">ADRESSE</label>
                                    <div class="form-control-plaintext">{{ $adherent->user->adresse ?? 'N/A' }}</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">DATE DE NAISSANCE</label>
                                    <div class="form-control-plaintext">
                                        {{ $adherent->user->date_naissance?->format('d/m/Y') ?? 'N/A' }}</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">LIEU DE NAISSANCE</label>
                                    <div class="form-control-plaintext">{{ $adherent->lieu_naissance ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations du Carnet -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h3 class="card-title">Informations du Carnet</h3>
                            </div>
                            <div class="card-body">
                                @if ($adherent->carnet)
                                    <div class="mb-3">
                                        <label class="form-label">NUMÉRO DE CARNET</label>
                                        <div class="form-control-plaintext">{{ $adherent->carnet->numero_carnet }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">TYPE DE CARNET</label>
                                        <div>
                                            <span
                                                class="badge bg-primary">{{ $adherent->carnet->type_carnet->label() ?? 'N/A' }}</span>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">DATE DE CRÉATION</label>
                                        <div class="form-control-plaintext">
                                            {{ $adherent->carnet->date_creation?->format('d/m/Y') ?? 'N/A' }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">DATE D'EXPIRATION</label>
                                        <div class="form-control-plaintext">
                                            {{ $adherent->carnet->date_expiration?->format('d/m/Y') ?? 'N/A' }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">CODE BÉNÉFICIAIRE</label>
                                        <div class="form-control-plaintext fw-bold text-primary">
                                            {{ $adherent->beneficiaire->code_beneficiaire ?? 'N/A' }}</div>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        Aucun carnet associé à cet adhérent.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>



                    <!-- Colonne 2: Historique des Cotisations -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Historique des Cotisations</h3>
                            </div>
                            <div class="card-body">
                                @if ($adherent->beneficiaire && $adherent->beneficiaire->cotisations->isNotEmpty())
                                    <div class="table-responsive">
                                        <table class="table table-vcenter">
                                            <thead>
                                                <tr>
                                                    <th>PÉRIODICITÉ</th>
                                                    <th>MONTANT</th>
                                                    <th>DATE DE PAIEMENT</th>
                                                    <th>DATE D'EXPIRATION</th>
                                                    <th>STATUT</th>
                                                    <th>ACTIONS</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($adherent->beneficiaire->cotisations as $cotisation)
                                                    <tr>
                                                        <td>{{ $cotisation->periodicite }}</td>
                                                        <td class="fw-bold">
                                                            {{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA
                                                        </td>
                                                        <td>{{ $cotisation->date_paiement?->format('d/m/Y') ?? 'N/A' }}
                                                        </td>
                                                        <td>{{ $cotisation->date_expiration_calculee?->format('d/m/Y') ?? 'N/A' }}
                                                        </td>
                                                        <td>
                                                            @if ($cotisation->statut == 'payé')
                                                                <span class="badge bg-success">Payé</span>
                                                            @elseif($cotisation->statut == 'expiré')
                                                                <span class="badge bg-danger">Expiré</span>
                                                            @else
                                                                <span class="badge bg-secondary">Inconnu</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="btn-list">
                                                                <button class="btn btn-sm btn-outline-primary">
                                                                    <i class="ti ti-edit"></i>
                                                                </button>
                                                                <button class="btn btn-sm btn-outline-danger"
                                                                    onclick="if(confirm('Supprimer cette cotisation ?')) { document.getElementById('delete-cotisation-{{ $cotisation->id }}').submit(); }">
                                                                    <i class="ti ti-trash"></i>
                                                                </button>
                                                                <form id="delete-cotisation-{{ $cotisation->id }}"
                                                                    action="{{ route('gerant.cotisations.destroy', $cotisation->id) }}"
                                                                    method="POST" style="display: none;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        <div class="d-flex align-items-center">
                                            <i class="ti ti-info-circle me-2"></i>
                                            <div>
                                                <strong>Aucune cotisation</strong><br>
                                                <small class="text-muted">Aucune cotisation enregistrée pour cet
                                                    adhérent.</small>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Statistiques rapides -->

                    </div>
                </div>
            </div>
        </div>

        @include('layouts.composants.footer')
    </div>

    @push('styles')
        <style>
            .page-pretitle {
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                line-height: 1.5;
                color: #6c757d;
            }

            .page-title {
                font-size: 1.75rem;
                font-weight: 600;
                line-height: 1.25;
                color: #1e293b;
                margin: 0;
            }

            .card {
                border: 1px solid #e2e8f0;
                border-radius: 0.5rem;
                box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            }

            .card-header {
                background-color: #fff;
                border-bottom: 1px solid #e2e8f0;
                padding: 1rem 1.5rem;
            }

            .card-title {
                font-size: 1.125rem;
                font-weight: 600;
                color: #1e293b;
                margin: 0;
            }

            .card-body {
                padding: 1.5rem;
            }

            .form-label {
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                color: #6b7280;
                margin-bottom: 0.25rem;
            }

            .form-control-plaintext {
                padding: 0.25rem 0;
                font-weight: 500;
                color: #1e293b;
                border-bottom: 1px solid #f1f5f9;
                margin-bottom: 0.5rem;
            }

            .btn {
                border-radius: 0.375rem;
                font-weight: 500;
            }

            .btn-success {
                background-color: #10b981;
                border-color: #10b981;
            }

            .btn-success:hover {
                background-color: #059669;
                border-color: #059669;
            }

            .badge {
                font-size: 0.75rem;
                font-weight: 500;
                padding: 0.25rem 0.5rem;
                border-radius: 0.25rem;
            }

            .table th {
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                color: #6b7280;
                border-bottom: 2px solid #e5e7eb;
                padding: 0.75rem;
            }

            .table td {
                padding: 0.75rem;
                border-bottom: 1px solid #f1f5f9;
            }

            .avatar {
                border: 2px solid #e5e7eb;
            }

            .avatar-xl {
                width: 80px;
                height: 80px;
            }

            .card-sm .card-body {
                padding: 1rem;
            }

            .alert {
                border-radius: 0.5rem;
                border: none;
            }

            .alert-icon {
                width: 1.5rem;
                height: 1.5rem;
                margin-right: 0.75rem;
                margin-top: 0.125rem;
            }

            .text-muted {
                color: #6b7280 !important;
            }

            .fw-bold {
                font-weight: 600 !important;
            }

            .bg-primary {
                background-color: #3b82f6 !important;
            }

            .bg-success {
                background-color: #10b981 !important;
            }

            .bg-warning {
                background-color: #f59e0b !important;
            }

            .bg-danger {
                background-color: #ef4444 !important;
            }
        </style>
    @endpush

@endsection
