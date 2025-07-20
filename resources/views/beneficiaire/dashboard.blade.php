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


    <style>
        :root {
            --tblr-primary: #2fb344;
            --tblr-primary-rgb: 47, 179, 68;
            --senegal-green: #00853f;
            --senegal-yellow: #fdef42;
            --senegal-red: #e31e24;
        }

        .health-card-container {
            perspective: 1000px;
            width: 100%;
            max-width: 600px;
        }

        .health-card {
            background: var(--tblr-card-bg, #ffffff);
            border-radius: var(--tblr-border-radius-lg, 12px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.05);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
            height: 320px;
            border: none;
        }

        .health-card:hover {
            transform: translateY(-5px) rotateX(5deg);
            box-shadow: 0 35px 70px rgba(0, 0, 0, 0.2),
                0 0 0 1px rgba(255, 255, 255, 0.1);
        }

        /* Bande décorative Sénégal */
        .senegal-accent {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg,
                    var(--senegal-green) 0%,
                    var(--senegal-yellow) 50%,
                    var(--senegal-red) 100%);
            z-index: 2;
        }

        /* Logo section */
        .logo-badge {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg,
                    var(--tblr-primary) 0%,
                    #4ade80 100%);
            border-radius: var(--tblr-border-radius, 6px);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(var(--tblr-primary-rgb), 0.3);
        }

        .org-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--tblr-primary);
            line-height: 1;
            margin-bottom: 2px;
        }

        .org-subtitle {
            font-size: 11px;
            color: var(--tblr-muted, #6c757d);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Drapeau Sénégal */
        .senegal-flag {
            width: 40px;
            height: 26px;
            border-radius: var(--tblr-border-radius, 6px);
            overflow: hidden;
            display: flex;
            box-shadow: var(--tblr-box-shadow-sm, 0 1px 2px rgba(0, 0, 0, 0.05));
            border: 1px solid var(--tblr-border-color, #dee2e6);
        }

        .flag-green {
            flex: 1;
            background: var(--senegal-green);
        }

        .flag-yellow {
            flex: 1;
            background: var(--senegal-yellow);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .flag-red {
            flex: 1;
            background: var(--senegal-red);
        }

        .flag-star {
            color: var(--senegal-green);
            font-size: 12px;
            font-weight: bold;
        }

        /* Photo et QR */
        .patient-photo {
            width: 70px;
            height: 85px;
            background: var(--tblr-bg-surface-secondary, #f8f9fa);
            border-radius: var(--tblr-border-radius, 6px);
            border: 3px solid var(--tblr-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--tblr-muted, #6c757d);
            font-size: 24px;
            margin-bottom: 8px;
            box-shadow: var(--tblr-box-shadow, 0 1px 3px rgba(0, 0, 0, 0.1));
        }

        .qr-badge {
            width: 35px;
            height: 35px;
            background: var(--tblr-dark, #1e293b);
            border-radius: var(--tblr-border-radius, 6px);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }

        /* Nom du patient */
        .patient-name {
            font-size: 20px;
            font-weight: 800;
            color: var(--tblr-body-color, #1e293b);
            margin-bottom: 4px;
            line-height: 1.2;
        }

        /* Code bénéficiaire */
        .beneficiary-badge {
            background: linear-gradient(135deg,
                    var(--tblr-primary) 0%,
                    #1e7e34 100%);
            color: white;
            padding: 8px 12px;
            border-radius: var(--tblr-border-radius, 6px);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-align: center;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(var(--tblr-primary-rgb), 0.3);
        }

        /* Couverture */
        .coverage-item {
            text-align: center;
        }

        .coverage-percentage {
            font-size: 16px;
            font-weight: 800;
            color: var(--tblr-primary);
            line-height: 1;
        }

        .coverage-label {
            font-size: 9px;
            color: var(--tblr-muted, #6c757d);
            font-weight: 500;
            text-transform: uppercase;
        }

        /* Validité */
        .validity-label {
            font-size: 9px;
            color: var(--tblr-muted, #6c757d);
            font-weight: 500;
            text-transform: uppercase;
        }

        .validity-date {
            font-size: 13px;
            font-weight: 700;
            color: var(--tblr-body-color, #1e293b);
        }

        /* Informations personnelles */
        .info-label {
            font-size: 10px;
            color: var(--tblr-muted, #6c757d);
            font-weight: 500;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .info-value {
            font-size: 12px;
            font-weight: 600;
            color: var(--tblr-body-color, #1e293b);
        }

        /* Animations */
        .health-card {
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px) rotateX(-10deg);
            }

            to {
                opacity: 1;
                transform: translateY(0) rotateX(0);
            }
        }

        /* Effet de brillance */
        .health-card::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.2),
                    transparent);
            transition: left 0.5s ease;
            z-index: 4;
            pointer-events: none;
        }

        .health-card:hover::after {
            left: 100%;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .health-card {
                height: 340px;
            }

            .patient-photo {
                width: 60px;
                height: 75px;
            }

            .patient-name {
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .health-card {
                height: 360px;
            }

            .logo-badge {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }

            .org-title {
                font-size: 16px;
            }

            .senegal-flag {
                width: 32px;
                height: 20px;
            }
        }
    </style>
@endsection

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h1 class="page-title">
                            Bienvenue sur l’espace des bénéficiaires de la CMU de Pout, {{ Auth::user()->nom_complet }} 👋
                        </h1>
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
                            <a href="#" class="btn btn-primary btn-5 d-none d-sm-inline-block" data-bs-toggle="modal"
                                data-bs-target="#modal-report">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-credit-card-pay">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 19h-6a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v4.5" />
                                    <path d="M3 10h18" />
                                    <path d="M16 19h6" />
                                    <path d="M19 16l3 3l-3 3" />
                                    <path d="M7.005 15h.005" />
                                    <path d="M11 15h2" />
                                </svg>
                                Ma Carte
                            </a>
                            <a href="#" class="btn btn-primary btn-6 d-sm-none btn-icon" data-bs-toggle="modal"
                                data-bs-target="#modal-report" aria-label="Create new report">

                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-2">
                                    <path d="M12 5l0 14" />
                                    <path d="M5 12l14 0" />
                                </svg>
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

                <div class="row mb-4">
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

                    <div class="col-lg-12">
                        <div class="card">
                            <div class="ratio ratio-21x9">
                                <div>
                                    <div id="map" class="w-100 h-100 rounded"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                {{-- Carte Beneficiaire --}}
                <div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog " role="document">
                        <div class="modal-content">
                            <div class="health-card-container">
                                <div class="card health-card">
                                    <!-- Bande décorative Sénégal -->
                                    <div class="senegal-accent"></div>

                                    <div class="card-body p-4 h-100 d-flex flex-column">
                                        <!-- Header avec logo et drapeau -->
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="logo-badge">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="icon icon-tabler icons-tabler-outline icon-tabler-activity">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M3 12h4l3 8l4 -16l3 8h4" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="org-title">CMU POUT</div>
                                                    <div class="org-subtitle">Carte de Santé</div>
                                                </div>
                                            </div>
                                            <div class="senegal-flag">
                                                <div class="flag-green"></div>
                                                <div class="flag-yellow">
                                                    <div class="flag-star">★</div>
                                                </div>
                                                <div class="flag-red"></div>
                                            </div>
                                        </div>

                                        <!-- Section principale -->
                                        <div class="row g-3 flex-fill">
                                            <div class="col-auto">
                                                <div class="d-flex flex-column align-items-center">
                                                    <div class="patient-photo">
                                                        @if ($beneficiaire->photoProfil)
                                                            <img src="{{ asset('storage/' . $beneficiaire->photoProfil) }}"
                                                                alt="Photo de profil">
                                                        @else
                                                            {{ strtoupper(substr($$beneficiaire->photoProfil->user->nom_complet ?? 'D', 0, 1) . substr($carnet->adherent->user->prenom ?? 'J', 0, 1)) }}
                                                        @endif
                                                    </div>
                                                    <div class="qr-badge">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                            class="icon icon-tabler icons-tabler-outline icon-tabler-qrcode">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path
                                                                d="M4 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                                            <path d="M7 17l0 .01" />
                                                            <path
                                                                d="M14 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                                            <path d="M7 7l0 .01" />
                                                            <path
                                                                d="M4 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                                            <path d="M17 7l0 .01" />
                                                            <path d="M14 14l3 0" />
                                                            <path d="M20 14l0 .01" />
                                                            <path d="M14 14l0 3" />
                                                            <path d="M14 20l3 0" />
                                                            <path d="M17 17l3 0" />
                                                            <path d="M20 17l0 3" />
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="patient-name">{{ $beneficiaire->user->nom_complet }}
                                                </div>

                                                <!-- Informations personnelles -->
                                                <div class="row g-2 mb-3">
                                                    <div class="col-6">
                                                        <div class="info-label">Né le</div>
                                                        <div class="info-value">
                                                            {{ $beneficiaire->user->date_naissance->format('d/m/Y') }}
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="info-label">Lieu</div>
                                                        <div class="info-value">{{ $beneficiaire->lieu_naissance }}
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="info-label">Téléphone</div>
                                                        <div class="info-value">{{ $beneficiaire->user->telephone }}</div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="info-label">Adresse</div>
                                                        <div class="info-value">{{ $beneficiaire->user->adresse }}</div>
                                                    </div>
                                                </div>

                                                <!-- Code bénéficiaire -->
                                                <div class="beneficiary-badge">
                                                    {{ $beneficiaire->code_beneficiaire }}</div>
                                            </div>
                                        </div>

                                        <!-- Footer avec couverture et validité -->
                                        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                                            <div class="d-flex gap-4">
                                                <div class="coverage-item">
                                                    <div class="coverage-percentage">80%</div>
                                                    <div class="coverage-label">Soins publics</div>
                                                </div>
                                                <div class="coverage-item">
                                                    <div class="coverage-percentage">50%</div>
                                                    <div class="coverage-label">Pharmacie</div>
                                                </div>
                                                <div class="coverage-item">
                                                    <div class="coverage-percentage">100%</div>
                                                    <div class="coverage-label">Urgences</div>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <div class="validity-label">Validé</div>
                                                <div class="validity-date">Illimitée</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                {{-- Fin Carte Beneficiaire --}}


            </div>
        @endsection
