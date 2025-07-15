@extends('layouts.default-dasbord')

@section('title', 'Détails du Carnet: ' . ($carnet->numero_carnet ?? 'CARNET-001-XYZ'))

@section('css')
    <style>
        /* Tableau global globale */
        .card-table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        .card-table thead th {
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            color: #6c757d;
            padding: 1rem 0.75rem;
            background-color: #f9fafb;
            border-bottom: 2px solid #dee2e6;
        }

        .card-table tbody tr {
            transition: background-color 0.15s ease;
        }

        .card-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .card-table td {
            vertical-align: middle;
            padding: 1rem 0.75rem;
            border-top: 1px solid #dee2e6;
        }

        /* Avatar avec initiales */
        .avatar {
            width: 2rem;
            height: 2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.75rem;
            border-radius: 0.375rem;
            background-color: #6c757d;
            color: white;
        }

        /* Badge style */
        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
        }

        .badge-paye {
            background-color: #198754;
            color: white;
        }

        .badge-expire {
            background-color: #dc3545;
            color: white;
        }

        .badge-actif {
            background-color: #0d6efd;
            color: white;
        }

        .badge-secondary {
            background-color: #adb5bd;
            color: white;
        }

        /* Bouton dropdown actions */
        .btn-outline-success {
            border-color: #198754;
            color: #198754;
            font-size: 0.75rem;
        }

        .btn-outline-success:hover {
            background-color: #198754;
            color: white;
        }

        .btn-group .dropdown-menu {
            font-size: 0.875rem;
        }

        /* Petits textes secondaires */
        .text-muted {
            color: #6c757d !important;
        }

        .text-muted.small {
            font-size: 0.875rem;
        }

        /* Ligne de fond pour cotisation étendue */
        .bg-light {
            background-color: #f8f9fa !important;
        }

        .text-success {
            color: #198754 !important;
        }

        .fw-bold {
            font-weight: 600 !important;
        }

        .table-vcenter td,
        .table-vcenter th {
            vertical-align: middle;
        }

        /* Amélioration pagination */
        .card-footer {
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }

        /* Responsive behavior */
        @media (max-width: 768px) {
            .card-table thead {
                display: none;
            }

            .card-table tr {
                display: block;
                margin-bottom: 1rem;
                border-bottom: 1px solid #dee2e6;
            }

            .card-table td {
                display: flex;
                justify-content: space-between;
                padding: 0.75rem 1rem;
            }
        }

        /* fin style tableau */

        /* Info carnet */

        /* Style général de la carte */
        .card-overview {
            background: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .card-overview .card-header {
            background-color: #fff;
            border-bottom: none;
            padding: 1.5rem;
        }

        .card-overview .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
        }

        .card-overview .card-title svg {
            width: 1.5rem;
            height: 1.5rem;
            margin-right: 0.5rem;
        }

        .card-overview .badge {
            padding: 0.5rem 1rem;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 9999px;
        }

        .card-overview .card-body {
            padding: 1.5rem;
        }

        .card-overview .text-muted {
            font-size: 0.875rem;
            color: #6c757d !important;
            margin-bottom: 0.25rem;
        }

        .card-overview .fs-5 {
            font-size: 1.125rem !important;
        }

        .card-overview .fs-4 {
            font-size: 1.25rem !important;
        }

        .card-overview .progress {
            background-color: #e9ecef;
            height: 6px;
            border-radius: 6px;
        }

        .card-overview .progress-bar {
            border-radius: 6px;
        }

        @media (max-width: 576px) {
            .card-overview .row>div {
                margin-bottom: 1rem;
            }
        }

        /* fin Info carnet */

        /* info adherant  */
        .card .small {
            font-size: 0.875rem;
        }

        .card .text-dark {
            color: #343a40 !important;
        }

        /* fin  info adherant  */
    </style>
@endsection

@section('contenu')
    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <!-- Page pretitle -->
                        <div class="page-pretitle">
                            Gestion des Carnets
                        </div>
                        <h2 class="page-title">
                            Détails du Carnet : {{ $carnet->numero_carnet ?? 'CARNET-001-XYZ' }}
                        </h2>
                    </div>
                    <!-- Page actions -->
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('carnet.index') }}" class="btn btn-primary d-none d-sm-inline-block">
                                <!-- Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M18 6L6 18" />
                                    <path d="M6 6l12 12" />
                                </svg>
                                Fermer
                            </a>
                            <a href="{{ route('carnet.index') }}" class="btn btn-primary d-sm-none btn-icon"
                                aria-label="Fermer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M18 6L6 18" />
                                    <path d="M6 6l12 12" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="page-body">
            <div class="container-xl">
                <!-- Messages d'erreur et de succès -->
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <circle cx="12" cy="12" r="9" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="alert-title">Erreur!</h4>
                                <div class="text-muted">{{ session('error') }}</div>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l5 5l10 -10" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="alert-title">Succès!</h4>
                                <div class="text-muted">{{ session('success') }}</div>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <div class="row row-cards">
                    <!-- Single Column for all content -->
                    <div class="col-12">
                        {{-- Carnet Overview Card --> --}}
                        <div class="card mb-3 card-overview">
                            <div class="card-header border-0">
                                <div class="d-flex justify-content-between align-items-center w-100">
                                    <h3 class="card-title text-success fw-bold mb-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" />
                                            <path d="M12 4v16" />
                                            <path d="M4 12h16" />
                                        </svg>
                                        Aperçu du Carnet
                                    </h3>
                                    @php
                                        $carnetStatus = $carnet->status ?? 'actif';
                                        $badgeClass = match ($carnetStatus) {
                                            'actif' => 'bg-success',
                                            'inactif' => 'bg-secondary',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }} text-white text-uppercase">
                                        {{ ucfirst($carnetStatus) }}
                                    </span>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-sm-6">
                                        <div class="text-muted">Numéro de Carnet</div>
                                        <div class="fs-4 fw-bold">{{ $carnet->numero_carnet ?? 'CARNET-001-XYZ' }}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Type de Carnet</div>
                                        <div class="fs-4 fw-bold">{{ $carnet->type_carnet ?? 'Familial' }}</div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-6">
                                        <div class="text-muted">Créé le</div>
                                        <div class="fs-4 fw-bold">
                                            {{ $carnet->date_creation?->format('d/m/Y') ?? '01/01/2023' }}
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Expire le</div>
                                        <div class="fs-4 fw-bold text-danger">
                                            {{ $carnet->date_expiration?->format('d/m/Y') ?? '31/12/2025' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="text-muted">Bénéficiaires</span>
                                        <span class="text-secondary fw-bold">
                                            {{ $carnet->beneficiaires->count() ?? 0 }} / 18
                                        </span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" role="progressbar"
                                            style="width: {{ (($carnet->beneficiaires->count() ?? 0) / 18) * 100 }}%;"
                                            aria-valuenow="{{ $carnet->beneficiaires->count() ?? 0 }}" aria-valuemin="0"
                                            aria-valuemax="18">
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted fw-bold">Total des cotisations</span>
                                        <span class="fs-4 fw-bold text-success">
                                            {{ number_format($carnet->cotisations->sum('montant') ?? 0, 2) }} XOF
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- Informations Adhérent Card -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h3 class="card-title mb-4 fs-4 fw-bold">Informations Adhérent</h3>

                                <div class="d-flex align-items-center mb-4">
                                    <span class="avatar avatar-xl me-3">
                                        @if ($carnet->adherent->photoProfil)
                                            <img src="{{ asset('storage/' . $carnet->adherent->photoProfil) }}"
                                                alt="Photo de profil" class="rounded">
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-user text-muted" width="48"
                                                height="48" viewBox="0 0 24 24" stroke-width="1.5"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" />
                                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            </svg>
                                        @endif
                                    </span>
                                    <div>
                                        <div class="fw-semibold fs-5 mb-1">
                                            {{ $carnet->adherent->user->nom_complet ?? 'Dupont Jean' }}</div>
                                        <div class="text-muted small">
                                            {{ $carnet->adherent->user->email ?? 'jean.dupont@example.com' }}</div>
                                    </div>
                                </div>

                                <div class="row gx-3 gy-2">
                                    <div class="col-md-6 d-flex justify-content-between">
                                        <span class="text-muted small">Numéro CNI :</span>
                                        <span
                                            class="text-dark fw-normal">{{ $carnet->adherent->numCni ?? '1234567890' }}</span>
                                    </div>
                                    <div class="col-md-6 d-flex justify-content-between">
                                        <span class="text-muted small">Téléphone :</span>
                                        <span
                                            class="text-dark fw-normal">{{ $carnet->adherent->telephone ?? '0612345678' }}</span>
                                    </div>
                                    <div class="col-md-6 d-flex justify-content-between">
                                        <span class="text-muted small">Lieu de Naissance :</span>
                                        <span
                                            class="text-dark fw-normal">{{ $carnet->adherent->lieu_naissance ?? 'Paris' }}</span>
                                    </div>
                                    <div class="col-md-6 d-flex justify-content-between">
                                        <span class="text-muted small">Date d'Entrée :</span>
                                        <span
                                            class="text-dark fw-normal">{{ $carnet->adherent->date_entree?->format('d/m/Y') ?? '01/01/2023' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- Liste de Bénéficiaires -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        class="me-2 icon icon-tabler icon-tabler-users" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M5 21v-2a4 4 0 0 1 4 -4h6a4 4 0 0 1 4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    Liste des Bénéficiaires
                                </h3>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-vcenter table-nowrap card-table">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="text-nowrap">Photo</th>
                                                <th class="text-nowrap">Nom Complet</th>
                                                <th class="text-nowrap">Code Bénéficiaire</th>
                                                <th class="text-nowrap">Date d'Entrée</th>
                                                <th class="text-nowrap">Statut Cotisation</th>
                                                <th> </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($carnet->beneficiaires as $beneficiaire)
                                                <tr>
                                                    <td class="align-middle">
                                                        <span class="avatar avatar-sm">
                                                            @if ($beneficiaire->photoProfil)
                                                                <img src="{{ asset('storage/' . $beneficiaire->photoProfil) }}"
                                                                    alt="Photo profil" class="rounded">
                                                            @else
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="icon icon-tabler icon-tabler-user"
                                                                    width="24" height="24" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                                </svg>
                                                            @endif
                                                        </span>
                                                    </td>
                                                    <td class="align-middle fw-bold">
                                                        {{ $beneficiaire->user->nom_complet ?? 'Nom Prénom' }}
                                                        <div class="text-muted small">
                                                            {{ $beneficiaire->user->email ?? 'email@example.com' }}
                                                        </div>
                                                    </td>
                                                    <td class="align-middle">
                                                        <span
                                                            class="badge bg-primary-lt">{{ $beneficiaire->code_beneficiaire ?? 'BEN-000' }}</span>
                                                    </td>
                                                    <td class="align-middle">
                                                        {{ $beneficiaire->date_entree?->format('d/m/Y') ?? '01/01/2023' }}
                                                    </td>
                                                    <td class="align-middle">
                                                        @php
                                                            $cotisationStatus =
                                                                $beneficiaire->statut_cotisation ?? 'inconnu';
                                                            $badgeClass = match ($cotisationStatus) {
                                                                'paye' => 'bg-success',
                                                                'expire' => 'bg-danger',
                                                                'partiel' => 'bg-warning',
                                                                default => 'bg-secondary',
                                                            };
                                                        @endphp
                                                        <span class="badge {{ $badgeClass }}">
                                                            {{ ucfirst($cotisationStatus) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a class="btn btn-sm btn-outline-primary"
                                                                href="{{ route('carnet.info.beneficiaire', $beneficiaire->id) }}"
                                                                title="Voir les détails">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                    height="16" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="icon">
                                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                                                    </path>
                                                                    <circle cx="12" cy="12" r="3"></circle>
                                                                </svg>
                                                            </a>
                                                            <a class="btn btn-sm btn-outline-warning"href="#"
                                                                title="Modifier">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                    height="16" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="icon">
                                                                    <path
                                                                        d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                                    </path>
                                                                    <path
                                                                        d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z">
                                                                    </path>
                                                                </svg>
                                                            </a>
                                                            <div class="dropdown">
                                                                <button
                                                                    class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                                    data-bs-toggle="dropdown">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                        height="16" viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round"
                                                                        class="icon">
                                                                        <circle cx="12" cy="12" r="1">
                                                                        </circle>
                                                                        <circle cx="12" cy="5" r="1">
                                                                        </circle>
                                                                        <circle cx="12" cy="19" r="1">
                                                                        </circle>
                                                                    </svg>
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item text-danger" href="#">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            width="16" height="16"
                                                                            viewBox="0 0 24 24" fill="none"
                                                                            stroke="currentColor" stroke-width="2"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            class="icon me-2">
                                                                            <polyline points="3,6 5,6 21,6"></polyline>
                                                                            <path
                                                                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                                            </path>
                                                                        </svg>
                                                                        Supprimer
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted py-4">
                                                        <div class="empty">
                                                            <div class="empty-img">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="64" height="64" viewBox="0 0 24 24"
                                                                    stroke-width="1.5" stroke="currentColor"
                                                                    fill="none" stroke-linecap="round"
                                                                    stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <circle cx="12" cy="12" r="9" />
                                                                    <line x1="9" y1="10" x2="15"
                                                                        y2="10" />
                                                                    <line x1="9" y1="14" x2="15"
                                                                        y2="14" />
                                                                </svg>
                                                            </div>
                                                            <p class="empty-title">Aucun bénéficiaire</p>
                                                            <p class="empty-subtitle">Ce carnet ne contient encore aucun
                                                                bénéficiaire.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Résumé des Cotisations -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        class="me-2 icon icon-tabler icon-tabler-currency-dollar" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M12 3v18"></path>
                                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                    </svg>
                                    Résumé des Cotisations
                                </h3>
                            </div>

                            <div class="card-body">
                                <!-- Montant total -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="text-muted">Montant Total des Cotisations :</div>
                                    <div class="h3 text-success mb-0">
                                        {{ number_format($carnet->cotisations->sum('montant') ?? 4800, 2, ',', ' ') }} XOF
                                    </div>
                                </div>

                                <!-- Titre sous-section -->
                                <h4 class="mb-3 text-primary">Cotisations Récentes</h4>

                                <div class="table-responsive">
                                    <table class="table table-vcenter table-nowrap card-table">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="text-nowrap">Bénéficiaire</th>
                                                <th class="text-nowrap">Périodicité</th>
                                                <th class="text-nowrap">Montant</th>
                                                <th class="text-nowrap">Date Paiement</th>
                                                <th class="text-nowrap">Date Expiration</th>
                                                <th class="text-nowrap">Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($carnet->cotisations as $cotisation)
                                                @php
                                                    $beneficiaire = $cotisation->beneficiaire->user ?? null;
                                                    $cotisationStatus = strtolower($cotisation->statut ?? 'payé');
                                                    $badgeClass = match ($cotisationStatus) {
                                                        'payé' => 'bg-success',
                                                        'expiré' => 'bg-danger',
                                                        'en attente' => 'bg-warning',
                                                        default => 'bg-secondary',
                                                    };
                                                @endphp
                                                <tr>
                                                    <td class="align-middle">
                                                        <div class="d-flex align-items-center">
                                                            <span
                                                                class="avatar avatar-xs bg-primary-lt me-2 text-uppercase">
                                                                {{ strtoupper(substr($beneficiaire->nom ?? 'B', 0, 1) . substr($beneficiaire->prenom ?? 'P', 0, 1)) }}
                                                            </span>
                                                            <div>
                                                                <div class="fw-bold">
                                                                    {{ $beneficiaire->nom_complet ?? 'Nom Prénom' }}</div>
                                                                <div class="text-muted small">
                                                                    {{ $beneficiaire->email ?? 'email@example.com' }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-middle">
                                                        {{ ucfirst($cotisation->periodicite ?? 'Annuelle') }}
                                                    </td>
                                                    <td class="align-middle">
                                                        {{ number_format($cotisation->montant ?? 1200, 2, ',', ' ') }} XOF
                                                    </td>
                                                    <td class="align-middle">
                                                        {{ $cotisation->date_paiement?->format('d/m/Y') ?? 'N/A' }}
                                                    </td>
                                                    <td class="align-middle">
                                                        {{ $cotisation->date_expiration_calculee?->format('d/m/Y') ?? 'N/A' }}
                                                    </td>
                                                    <td class="align-middle">
                                                        <span class="badge {{ $badgeClass }}">
                                                            {{ ucfirst($cotisationStatus) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted py-4">
                                                        <div class="empty">
                                                            <div class="empty-img">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="64" height="64" viewBox="0 0 24 24"
                                                                    stroke-width="1.5" stroke="currentColor"
                                                                    fill="none" stroke-linecap="round"
                                                                    stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <circle cx="12" cy="12" r="9" />
                                                                    <line x1="9" y1="10" x2="15"
                                                                        y2="10" />
                                                                    <line x1="9" y1="14" x2="15"
                                                                        y2="14" />
                                                                </svg>
                                                            </div>
                                                            <p class="empty-title">Aucune cotisation</p>
                                                            <p class="empty-subtitle">Ce carnet ne contient encore aucune
                                                                cotisation.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Demandes de Documents -->
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20"
                                        height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 12h6"></path>
                                        <path d="M9 16h6"></path>
                                        <path d="M12 20v-4"></path>
                                        <path d="M14 3H6a2 2 0 0 0-2 2v16l4-4h6a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2z"></path>
                                    </svg>
                                    Demandes de Documents
                                </h3>
                                <a href="#" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16"
                                        height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="12" y1="5" x2="12" y2="19"></line>
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                    </svg>
                                    Nouvelle Demande
                                </a>
                            </div>

                            <div class="card-body p-0">
                                <!-- Tabs -->
                                <ul class="nav nav-tabs nav-tabs-alt" data-bs-toggle="tabs" role="tablist">
                                    <li class="nav-item">
                                        <a href="#tab-bons-pharmacie" class="nav-link active" data-bs-toggle="tab">Bons
                                            de Pharmacie</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#tab-lettres-garantie" class="nav-link" data-bs-toggle="tab">Lettres de
                                            Garantie</a>
                                    </li>
                                </ul>

                                <!-- Tab contents -->
                                <div class="tab-content">

                                    <!-- Bons de Pharmacie -->
                                    <div class="tab-pane active show" id="tab-bons-pharmacie">
                                        @include('gerant.adherents.carnet.components.documents-liste', [
                                            'documents' => $carnet->documents->where(
                                                'typeDocument',
                                                \App\Enums\Prestations\TypeDocument::BON_DE_PHARMACIE->value),
                                            'type' => 'bon de pharmacie',
                                        ])
                                    </div>

                                    <!-- Lettres de Garantie -->
                                    <div class="tab-pane" id="tab-lettres-garantie">
                                        @include('gerant.adherents.carnet.components.documents-liste', [
                                            'documents' => $carnet->documents->where(
                                                'typeDocument',
                                                \App\Enums\Prestations\TypeDocument::LETTRE_DE_GARANTIE->value),
                                            'type' => 'lettre de garantie',
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    @include('layouts.composants.footer')
@endsection
