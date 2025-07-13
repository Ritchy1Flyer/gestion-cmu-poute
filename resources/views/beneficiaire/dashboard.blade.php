@extends('layouts.default-dasbord')

@section('title', 'Tableau de bord')

@section('css')
    <style>
        .card {
            height: 100%;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
        }

        .col-md-8,
        .col-md-4 {
            display: flex;
            flex-direction: column;
        }
    </style>
@endsection

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">
                            Bonjour {{ Auth::user()->nom_complet }} 👋
                        </h2>
                        <div class="text-muted mt-1">Voici un aperçu de vos services médicaux</div>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('pharmacy-requests-users.create') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Nouvelle demande
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <!-- Alerte statut cotisation -->
                @if ($cotisationStatus['statut'] === 'expire')
                    <div class="alert alert-warning alert-dismissible mb-4">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 9v2m0 4v.01" />
                                    <path
                                        d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="alert-title">Cotisation expirée !</h4>
                                Votre cotisation a expiré le {{ $cotisationStatus['date_expiration']->format('d/m/Y') }}.
                                Veuillez renouveler votre cotisation pour continuer à bénéficier des services.
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @elseif($cotisationStatus['statut'] === 'aucune')
                    <div class="alert alert-info alert-dismissible mb-4">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 8h.01" />
                                    <path d="M11 12h1v4h1" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="alert-title">Aucune cotisation</h4>
                                Vous n'avez pas encore effectué de cotisation. Contactez votre gestionnaire pour plus
                                d'informations.
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <!-- Statistiques principales -->
                <div class="row row-deck row-cards mb-4">
                    <!-- Demandes de pharmacie -->
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Total demandes</div>
                                </div>
                                <div class="h1 mb-3">{{ $pharmacyStats['total'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-primary" style="width: 100%" role="progressbar">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ms-2">
                                        <small class="text-muted">100%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">En attente</div>
                                </div>
                                <div class="h1 mb-3 text-warning">{{ $pharmacyStats['pending'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-warning"
                                                style="width: {{ $pharmacyStats['pending_percentage'] }}%"
                                                role="progressbar"></div>
                                        </div>
                                    </div>
                                    <div class="ms-2">
                                        <small class="text-muted">{{ $pharmacyStats['pending_percentage'] }}%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Approuvées</div>
                                </div>
                                <div class="h1 mb-3 text-success">{{ $pharmacyStats['approved'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-success"
                                                style="width: {{ $pharmacyStats['approved_percentage'] }}%"
                                                role="progressbar"></div>
                                        </div>
                                    </div>
                                    <div class="ms-2">
                                        <small class="text-muted">{{ $pharmacyStats['approved_percentage'] }}%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Montant total</div>
                                </div>
                                <div class="h1 mb-3 text-primary">
                                    {{ number_format($pharmacyStats['total_amount'], 0, ',', ' ') }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-primary" style="width: 75%" role="progressbar">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ms-2">
                                        <small class="text-muted">FCFA</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistiques secondaires -->
                <div class="row row-deck row-cards mb-4">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Documents actifs</div>
                                </div>
                                <div class="h1 mb-3 text-success">{{ $documentStats['actifs'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-success"
                                                style="width: {{ $documentStats['actifs_percentage'] }}%"
                                                role="progressbar"></div>
                                        </div>
                                    </div>
                                    <div class="ms-2">
                                        <small class="text-muted">{{ $documentStats['actifs_percentage'] }}%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Documents expirés</div>
                                </div>
                                <div class="h1 mb-3 text-danger">{{ $documentStats['expires'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-danger"
                                                style="width: {{ $documentStats['total'] > 0 ? round(($documentStats['expires'] / $documentStats['total']) * 100, 1) : 0 }}%"
                                                role="progressbar"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Attestations</div>
                                </div>
                                <div class="h1 mb-3 text-info">{{ $documentStats['attestations'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-info" style="width: 100%" role="progressbar">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Statut cotisation</div>
                                </div>
                                <div class="h1 mb-3 {{ $cotisationStatus['class'] }}">
                                    <span class="badge {{ $cotisationStatus['badge_class'] }}">
                                        {{ ucfirst($cotisationStatus['statut']) }}
                                    </span>
                                </div>
                                @if ($cotisationStatus['date_expiration'])
                                    <small class="text-muted">
                                        Expire le {{ $cotisationStatus['date_expiration']->format('d/m/Y') }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <div class="row row-deck row-cards">
                    <!-- Demandes récentes -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Demandes récentes</h3>
                                <div class="card-actions">
                                    <a href="{{ route('pharmacy-requests-users.index') }}"
                                        class="btn btn-outline-primary btn-sm">
                                        Voir toutes
                                    </a>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                @forelse($recentRequests as $request)
                                    <div class="d-flex align-items-center p-3 border-bottom">
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $request['request_number'] }}</div>
                                            <div class="text-muted">{{ Str::limit($request['medications'], 50) }}</div>
                                            <small
                                                class="text-muted">{{ $request['created_at']->diffForHumans() }}</small>
                                        </div>
                                        <div class="ms-auto text-end">
                                            @switch($request['status'])
                                                @case('pending')
                                                    <span class="badge bg-warning">En attente</span>
                                                @break

                                                @case('approved')
                                                    <span class="badge bg-success">Approuvée</span>
                                                @break

                                                @case('rejected')
                                                    <span class="badge bg-danger">Rejetée</span>
                                                @break

                                                @case('partial')
                                                    <span class="badge bg-info">Partielle</span>
                                                @break
                                            @endswitch
                                            @if ($request['estimated_amount'])
                                                <div class="text-muted small">
                                                    {{ number_format($request['estimated_amount'], 0, ',', ' ') }} FCFA
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    @empty
                                        <div class="text-center py-4">
                                            <div class="empty">
                                                <p class="empty-title">Aucune demande</p>
                                                <p class="empty-subtitle text-muted">Vous n'avez pas encore fait de demande.
                                                </p>
                                                <div class="empty-action">
                                                    <a href="{{ route('pharmacy-requests-users.create') }}"
                                                        class="btn btn-primary">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                            height="24" viewBox="0 0 24 24" stroke-width="2"
                                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <line x1="12" y1="5" x2="12"
                                                                y2="19" />
                                                            <line x1="5" y1="12" x2="19"
                                                                y2="12" />
                                                        </svg>
                                                        Créer ma première demande
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Actions rapides -->
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3 class="card-title">Actions rapides</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <a href="{{ route('pharmacy-requests-users.create') }}" class="card card-link">
                                                <div class="card-body text-center">
                                                    <span class="mb-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <line x1="12" y1="5" x2="12"
                                                                y2="19" />
                                                            <line x1="5" y1="12" x2="19"
                                                                y2="12" />
                                                        </svg>
                                                    </span>
                                                    <div class="text-primary">Nouvelle demande</div>
                                                    <div class="text-muted">Créer une demande de bon</div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <a href="{{ route('pharmacy-requests-users.index') }}" class="card card-link">
                                                <div class="card-body text-center">
                                                    <span class="mb-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M9 11l3 3l8 -8" />
                                                            <path
                                                                d="M20 12v6a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h9" />
                                                        </svg>
                                                    </span>
                                                    <div class="text-success">Mes demandes</div>
                                                    <div class="text-muted">Voir toutes mes demandes</div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <a href="{{ route('documents.index') }}" class="card card-link">
                                                <div class="card-body text-center">
                                                    <span class="mb-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-info"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                            <path
                                                                d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                        </svg>
                                                    </span>
                                                    <div class="text-info">Mes documents</div>
                                                    <div class="text-muted">Gérer mes documents</div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-12">
                                            <a href="{{ route('profile.show') }}" class="card card-link">
                                                <div class="card-body text-center">
                                                    <span class="mb-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-secondary"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <circle cx="12" cy="12" r="9" />
                                                            <circle cx="12" cy="10" r="3" />
                                                            <path
                                                                d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" />
                                                        </svg>
                                                    </span>
                                                    <div class="text-secondary">Mon profil</div>
                                                    <div class="text-muted">Gérer mes informations</div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div> --}}

                <div class="row">
                    <div class="col-md-8">
                        <div class="card h-100">
                            <div class="card-header">
                                <h3 class="card-title">Demandes récentes</h3>
                                <div class="card-actions">
                                    <a href="{{ route('pharmacy-requests-users.index') }}"
                                        class="btn btn-outline-primary btn-sm">
                                        Voir toutes
                                    </a>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                @forelse($recentRequests as $request)
                                    <div class="d-flex align-items-center p-3 border-bottom">
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $request['request_number'] }}</div>
                                            <div class="text-muted">{{ Str::limit($request['medications'], 50) }}</div>
                                            <small
                                                class="text-muted">{{ $request['created_at']->diffForHumans() }}</small>
                                        </div>
                                        <div class="ms-auto text-end">
                                            @switch($request['status'])
                                                @case('pending')
                                                    <span class="badge bg-warning">En attente</span>
                                                @break

                                                @case('approved')
                                                    <span class="badge bg-success">Approuvée</span>
                                                @break

                                                @case('rejected')
                                                    <span class="badge bg-danger">Rejetée</span>
                                                @break

                                                @case('partial')
                                                    <span class="badge bg-info">Partielle</span>
                                                @break
                                            @endswitch
                                            @if ($request['estimated_amount'])
                                                <div class="text-muted small">
                                                    {{ number_format($request['estimated_amount'], 0, ',', ' ') }} FCFA
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    @empty
                                        <div class="text-center py-4">
                                            <div class="empty">
                                                <p class="empty-title">Aucune demande</p>
                                                <p class="empty-subtitle text-muted">Vous n'avez pas encore fait de demande.
                                                </p>
                                                <div class="empty-action">
                                                    <a href="{{ route('pharmacy-requests-users.create') }}"
                                                        class="btn btn-primary">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                            height="24" viewBox="0 0 24 24" stroke-width="2"
                                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <line x1="12" y1="5" x2="12"
                                                                y2="19" />
                                                            <line x1="5" y1="12" x2="19"
                                                                y2="12" />
                                                        </svg>
                                                        Créer ma première demande
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <!-- Actions rapides -->
                        <div class="col-md-4">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h3 class="card-title">Actions rapides</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <a href="{{ route('pharmacy-requests-users.create') }}" class="card card-link">
                                                <div class="card-body text-center">
                                                    <span class="mb-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <line x1="12" y1="5" x2="12"
                                                                y2="19" />
                                                            <line x1="5" y1="12" x2="19"
                                                                y2="12" />
                                                        </svg>
                                                    </span>
                                                    <div class="text-primary">Nouvelle demande</div>
                                                    <div class="text-muted">Créer une demande de bon</div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <a href="{{ route('pharmacy-requests-users.index') }}" class="card card-link">
                                                <div class="card-body text-center">
                                                    <span class="mb-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M9 11l3 3l8 -8" />
                                                            <path
                                                                d="M20 12v6a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h9" />
                                                        </svg>
                                                    </span>
                                                    <div class="text-success">Mes demandes</div>
                                                    <div class="text-muted">Voir toutes mes demandes</div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <a href="{{ route('documents.index') }}" class="card card-link">
                                                <div class="card-body text-center">
                                                    <span class="mb-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-info"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                            <path
                                                                d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                        </svg>
                                                    </span>
                                                    <div class="text-primary">Mes documents</div>
                                                    <div class="text-muted">Gérer mes documents</div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-12">
                                            <a href="{{ route('profile.show') }}" class="card card-link">
                                                <div class="card-body text-center">
                                                    <span class="mb-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-secondary"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <circle cx="12" cy="12" r="9" />
                                                            <circle cx="12" cy="10" r="3" />
                                                            <path
                                                                d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" />
                                                        </svg>
                                                    </span>
                                                    <div class="text-primary">Mon profil</div>
                                                    <div class="text-muted">Gérer mes informations</div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        @endsection
