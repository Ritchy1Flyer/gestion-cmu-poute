@extends('layouts.default-dasbord')

@section('title', 'Détails du Carnet: ' . ($carnet->numero_carnet ?? 'CARNET-001-XYZ'))

@section('css')
    {{-- <style>
        /* Styles personnalisés complémentaires */
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stats-card .card-body {
            padding: 1.5rem;
        }

        .progress-circle {
            width: 60px;
            height: 60px;
        }

        .beneficiaire-avatar {
            position: relative;
        }

        .beneficiaire-avatar .avatar-sm {
            width: 2rem;
            height: 2rem;
        }

        .document-icon {
            width: 2.5rem;
            height: 2.5rem;
            background: var(--tblr-primary);
            color: white;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .timeline-item {
            border-left: 2px solid var(--tblr-border-color);
            padding-left: 1rem;
            margin-left: 0.5rem;
            padding-bottom: 1rem;
        }

        .timeline-item:last-child {
            border-left-color: transparent;
        }

        .timeline-dot {
            width: 0.75rem;
            height: 0.75rem;
            background: var(--tblr-primary);
            border-radius: 50%;
            position: absolute;
            left: -0.4rem;
            top: 0.25rem;
        }

        @media (max-width: 768px) {
            .col-responsive {
                margin-bottom: 1rem;
            }
        }
    </style> --}}

    <style>
        /* Styles pour une application de santé */

        .card-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
            display: flex;
            align-items: center;
        }

        .card-title .icon {
            margin-right: 0.5rem;
            width: 1.25rem;
            height: 1.25rem;
            fill: #2fb344;
        }

        .card-body {
            padding: 1.5rem;
        }

        .badge-status {
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-actif {
            background-color: #2fb344;
            color: white;
        }

        .badge-paye {
            background-color: #2fb344;
            color: white;
        }

        .badge-expire {
            background-color: #e74c3c;
            color: white;
        }

        .badge-en-attente {
            background-color: #f39c12;
            color: white;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-size: 0.875rem;
            color: #7f8c8d;
            font-weight: 500;
        }

        .info-value {
            font-size: 0.875rem;
            color: #2c3e50;
            font-weight: 600;
        }

        .info-value.large {
            font-size: 1.125rem;
            font-weight: 700;
        }

        .progress-simple {
            height: 8px;
            background-color: #ecf0f1;
            border-radius: 4px;
            overflow: hidden;
            margin: 0.5rem 0;
        }

        .progress-bar-simple {
            height: 100%;
            background-color: #2fb344;
        }

        .avatar-simple {
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            background-color: #ecf0f1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #7f8c8d;
            margin-right: 1rem;
        }

        .avatar-simple img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .avatar-simple.avatar-lg {
            width: 4rem;
            height: 4rem;
        }

        .table-simple {
            width: 100%;
            border-collapse: collapse;
        }

        .table-simple th {

            padding: 0.75rem;
            text-align: left;
            font-size: 0.875rem;
            font-weight: 600;
            color: #7f8c8d;
            border-bottom: 1px solid #e0e0e0;
        }

        .table-simple td {
            padding: 1rem 0.75rem;
            border-bottom: 1px solid #f3f4f6;
            font-size: 0.875rem;
            color: #2c3e50;
            vertical-align: middle;
        }

        .table-simple tr:hover {
            background-color: #f9f9f9;
        }

        .nav-tabs-simple {
            border-bottom: 1px solid #e0e0e0;
            margin-bottom: 1rem;
        }

        .nav-tabs-simple .nav-link {
            border: none;
            border-bottom: 2px solid transparent;
            color: #7f8c8d;
            padding: 0.75rem 1rem;
            font-weight: 500;
            text-decoration: none;
        }

        .nav-tabs-simple .nav-link.active {
            color: #2c3e50;
            border-bottom-color: #2fb344;
            background: none;
        }

        .btn-simple {
            padding: 0.5rem 1rem;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            background: white;
            color: #2c3e50;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.2s ease;
        }

        .btn-simple:hover {
            background-color: #f0f0f0;
            border-color: #d1d1d1;
            color: #2c3e50;
            text-decoration: none;
        }

        .btn-simple.btn-primary {
            background-color: #2fb344;
            border-color: #2fb344;
            color: white;
        }

        .btn-simple.btn-primary:hover {
            background-color: #279b37;
            border-color: #279b37;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #7f8c8d;
        }

        .empty-state .icon {
            width: 3rem;
            height: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
            fill: #bdc3c7;
        }

        @media (max-width: 768px) {
            .row-responsive {
                flex-direction: column;
            }

            .col-responsive {
                width: 100%;
                margin-bottom: 1rem;
            }

            .table-simple {
                font-size: 0.8125rem;
            }

            .table-simple th,
            .table-simple td {
                padding: 0.5rem;
            }

            .nav-tabs-simple {
                overflow-x: auto;
                white-space: nowrap;
            }
        }

        .mb-1-5 {
            margin-bottom: 1.5rem;
        }

        .mt-1-5 {
            margin-top: 1.5rem;
        }

        .p-0 {
            padding: 0;
        }

        .text-muted {
            color: #7f8c8d;
        }

        .text-dark {
            color: #2c3e50;
        }

        .fw-semibold {
            font-weight: 600;
        }

        .fw-bold {
            font-weight: 700;
        }
    </style>
@endsection

@section('contenu')
    <div class="page-wrapper">
        <!-- En-tête de page -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            Gestion des Carnets
                        </div>
                        <h2 class="page-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
                                <line x1="8" y1="21" x2="16" y2="21" />
                                <line x1="12" y1="17" x2="12" y2="21" />
                            </svg>
                            {{ $carnet->numero_carnet ?? 'CARNET-001-XYZ' }}
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('carnet.index') }}" class="btn btn-outline-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16" height="16"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1" />
                                </svg>
                                Retour à la liste
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16" height="16"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M12 5l0 14" />
                                        <path d="M5 12l14 0" />
                                    </svg>
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                            data-bs-target="#modal-add-beneficiaire">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16"
                                                height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                <path d="M12 5l0 14" />
                                                <path d="M5 12l14 0" />
                                            </svg>
                                            Ajouter Bénéficiaire
                                        </a></li>
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                            data-bs-target="#modal-add-cotisation">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16"
                                                height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12" />
                                                <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4" />
                                            </svg>
                                            Ajouter Cotisation
                                        </a></li>
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                            data-bs-target="#modal-add-document">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16"
                                                height="16" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                <path
                                                    d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                            </svg>
                                            Ajouter Document
                                        </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <!-- Alertes -->
                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l5 5l10 -10" />
                                </svg>
                            </div>
                            <div>{{ session('success') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M18 6l-12 12" />
                                    <path d="M6 6l12 12" />
                                </svg>
                            </div>
                            <div>{{ session('error') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <!-- Statistiques rapides -->
                <div class="row row-cards mb-4">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="bg-primary text-white avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">
                                            {{ $carnet->beneficiaires->count() ?? 5 }} Bénéficiaires
                                        </div>
                                        <div class="text-muted">
                                            sur 18 maximum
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
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12" />
                                                <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">
                                            {{ number_format($carnet->cotisations->sum('montant') ?? 4800, 0) }} XOF
                                        </div>
                                        <div class="text-muted">
                                            Total cotisations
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
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                <path
                                                    d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">
                                            {{ $carnet->documents->count() ?? 8 }} Documents
                                        </div>
                                        <div class="text-muted">
                                            Bons & Lettres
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
                                        @php
                                            $status = $carnet->status;
                                            $statusColor =
                                                $status === 'actif'
                                                    ? 'success'
                                                    : ($status === 'inactif'
                                                        ? 'warning'
                                                        : 'secondary');
                                        @endphp
                                        <span class="bg-{{ $statusColor }} text-white avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M5 12l5 5l10 -10" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">
                                            Statut
                                        </div>
                                        <div class="text-muted">
                                            @if ($status === 'actif')
                                                <span class="badge bg-success">Actif</span>
                                            @elseif($status === 'inactif')
                                                <span class="badge bg-warning">En attente</span>
                                            @else
                                                <span class="badge bg-secondary">Inconnu</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row row-cards">
                    <!-- Colonne gauche -->
                    <div class="col-lg-4 col-responsive">
                        <!-- Aperçu du Carnet -->
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
                                        <line x1="8" y1="21" x2="16" y2="21" />
                                        <line x1="12" y1="17" x2="12" y2="21" />
                                    </svg>
                                    Aperçu du Carnet
                                </h3>
                                @php
                                    $status = $carnet->status; // Cela appelle automatiquement le mutateur getStatusAttribute()
                                @endphp

                                @if ($status === 'actif')
                                    <span class="badge bg-success px-3 py-2" style="font-size: 13px;">Actif</span>
                                @elseif($status === 'inactif')
                                    <span class="badge bg-warning px-3 py-2" style="font-size: 13px;">En attente</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2" style="font-size: 13px;">Inconnu</span>
                                @endif
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <div class="info-label">Numéro de Carnet</div>
                                        <div class="info-value large">{{ $carnet->numero_carnet ?? 'CARNET-001-XYZ' }}
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="info-label">Type de Carnet</div>
                                        <div class="info-value large">{{ $carnet->type_carnet ?? 'Familial' }}</div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16"
                                                height="16" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                                                <path d="M16 3v4" />
                                                <path d="M8 3v4" />
                                                <path d="M4 11h16" />
                                            </svg>
                                            <span class="info-label">Créé le:</span>
                                        </div>
                                        <div class="info-value">
                                            {{ $carnet->date_creation?->format('d/m/Y') ?? '01/01/2023' }}
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16"
                                                height="16" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M5 12l5 5l10 -10" />
                                            </svg>
                                            <span class="info-label">Expire le:</span>
                                        </div>
                                        <div class="info-value">
                                            {{ $carnet->date_expiration?->format('d/m/Y') ?? '31/12/2025' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16"
                                                height="16" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                            </svg>
                                            <span class="info-label">Bénéficiaires:</span>
                                        </div>
                                        <span class="info-value">{{ $carnet->beneficiaires->count() ?? 5 }} / 18</span>
                                    </div>
                                    <div class="progress-simple">
                                        <div class="progress-bar-simple"
                                            style="width: {{ (($carnet->beneficiaires->count() ?? 5) / 18) * 100 }}%">
                                        </div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="d-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16"
                                            height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12" />
                                            <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4" />
                                        </svg>
                                        <span class="info-label">Total Cotisations:</span>
                                    </div>
                                    <span
                                        class="info-value large">{{ number_format($carnet->cotisations->sum('montant') ?? 4800, 2) }}
                                        XOF</span>
                                </div>
                            </div>
                        </div>
                        <!-- Informations Adhérent -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations Adhérent</h3>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar-simple avatar-lg">
                                        @if ($carnet->adherent->photoProfil)
                                            <img src="{{ asset('storage/' . $carnet->adherent->photoProfil) }}"
                                                alt="Photo de profil">
                                        @else
                                            {{ strtoupper(substr($carnet->adherent->user->nom_complet ?? 'D', 0, 1) . substr($carnet->adherent->user->prenom ?? 'J', 0, 1)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">
                                            {{ $carnet->adherent->user->nom_complet ?? 'Dupont Jean' }}
                                        </div>
                                        <div class="text-muted">
                                            {{ $carnet->adherent->user->email ?? 'jean.dupont@example.com' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Numéro CNI:</span>
                                    <span class="info-value">{{ $carnet->adherent->numCni ?? '1234567890' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Téléphone:</span>
                                    <span class="info-value">{{ $carnet->adherent->telephone ?? '0612345678' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Lieu de Naissance:</span>
                                    <span class="info-value">{{ $carnet->adherent->lieu_naissance ?? 'Paris' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Date d'Entrée:</span>
                                    <span
                                        class="info-value">{{ $carnet->adherent->date_entree?->format('d/m/Y') ?? '01/01/2023' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Colonne droite -->
                    <div class="col-lg-8">
                        <!-- Liste des Bénéficiaires -->
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Liste des Bénéficiaires</h3>
                                <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modal-add-beneficiaire">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M12 5l0 14" />
                                        <path d="M5 12l14 0" />
                                    </svg>
                                    Ajouter
                                </a>
                            </div>
                            <div class="card-body p-0">
                                <table class="table-simple">
                                    <thead>
                                        <tr>
                                            <th>Photo</th>
                                            <th>Nom Complet</th>
                                            <th>Code Bénéficiaire</th>
                                            <th>Date d'Entrée</th>
                                            <th>Statut Cotisation</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($carnet->beneficiaires as $index => $beneficiaire)
                                            <tr>
                                                <td>
                                                    <div class="avatar-simple">
                                                        @if ($beneficiaire->photoProfil)
                                                            <img src="{{ asset('storage/' . $beneficiaire->photoProfil) }}"
                                                                alt="Photo profil">
                                                        @else
                                                            {{ strtoupper(substr($beneficiaire->user->nom ?? 'B', 0, 1) . substr($beneficiaire->user->prenom ?? 'P', 0, 1)) }}
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="fw-semibold">
                                                    {{ $beneficiaire->user->nom_complet ?? 'BeneficiaireNom' . ($index + 1) . ' BeneficiairePrenom' . ($index + 1) }}
                                                </td>
                                                <td>{{ $beneficiaire->code_beneficiaire ?? 'CODEBENEF' . ($index + 1) }}
                                                </td>
                                                <td>{{ $beneficiaire->date_entree?->format('d/m/Y') ?? '0' . ($index + 1) . '/01/2023' }}
                                                </td>
                                                <td>
                                                    @php
                                                        $status = $beneficiaire->statut_cotisation;
                                                    @endphp

                                                    @if ($status === 'paye')
                                                        <span class="badge bg-success px-3 py-2"
                                                            style="font-size: 13px;">Payé
                                                        </span>
                                                    @elseif($status === 'expire')
                                                        <span class="badge bg-danger px-3 py-2"
                                                            style="font-size: 13px;">Expiré</span>
                                                    @else
                                                        <span class="badge bg-secondary px-3 py-2"
                                                            style="font-size: 13px;">Aucune</span>
                                                    @endif
                                                </td>
                                                <td> <a href="{{ route('carnet.info.beneficiaire', $beneficiaire->id) }}"
                                                        class="btn-simple">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="16" height="16" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                            <path
                                                                d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                        </svg>
                                                        Voir
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">
                                                    <div class="alert alert-info">
                                                        Aucune Bénéficiaires
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>



                        <!-- Résumé des Cotisations -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20"
                                        height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12" />
                                        <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4" />
                                    </svg>
                                    Résumé des Cotisations
                                </h3>
                                <div class="card-actions">
                                    <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modal-add-cotisation">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16"
                                            height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 5l0 14" />
                                            <path d="M5 12l14 0" />
                                        </svg>
                                        Ajouter
                                    </a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>Période</th>
                                            <th>Montant</th>
                                            <th>Date Paiement</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($carnet->cotisations as $cotisation)
                                            <tr>
                                                <td>{{ $cotisation->periodicite ?? 'Annuelle 2023' }}</td>
                                                <td>
                                                    <strong>{{ number_format($cotisation->montant ?? 1200, 0) }}
                                                        XOF</strong>
                                                </td>
                                                <td>{{ $cotisation->date_paiement?->format('d/m/Y') ?? '15/01/2023' }}</td>
                                                <td>
                                                    @php
                                                        $statut = $cotisation->statut ?? 'paye';
                                                    @endphp
                                                    @if ($statut === 'paye')
                                                        <span class="badge bg-success">Payé</span>
                                                    @elseif($statut === 'en_attente')
                                                        <span class="badge bg-warning">En attente</span>
                                                    @else
                                                        <span class="badge bg-danger">Expiré</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4">
                                                    <div class="empty">
                                                        <div class="empty-img">
                                                            <img src="/placeholder.svg?height=128&width=128"
                                                                height="128" alt="">
                                                        </div>
                                                        <p class="empty-title">Aucune cotisation</p>
                                                        <p class="empty-subtitle text-muted">
                                                            Aucune cotisation n'a été enregistrée pour ce carnet.
                                                        </p>
                                                        <div class="empty-action">
                                                            <a href="#" class="btn btn-primary"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#modal-add-cotisation">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="16" height="16" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <path d="M12 5l0 14" />
                                                                    <path d="M5 12l14 0" />
                                                                </svg>
                                                                Ajouter une cotisation
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if ($carnet->cotisations->count() > 0)
                                <div class="card-footer">
                                    <div class="d-flex align-items-center">
                                        <span class="me-auto">
                                            <strong>Total des cotisations:
                                                {{ number_format($carnet->cotisations->sum('montant') ?? 4800, 2) }}
                                                XOF</strong>
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Documents -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20"
                                        height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                    </svg>
                                    Documents
                                </h3>
                                <div class="card-actions">
                                    <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modal-add-document">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16"
                                            height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 5l0 14" />
                                            <path d="M5 12l14 0" />
                                        </svg>
                                        Ajouter
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Onglets -->
                                <ul class="nav nav-tabs" data-bs-toggle="tabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a href="#tabs-bons-pharmacie" class="nav-link active" data-bs-toggle="tab"
                                            aria-selected="true" role="tab">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16"
                                                height="16" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M4.5 12.5l8 -8a4.94 4.94 0 0 1 7 7l-8 8a4.94 4.94 0 0 1 -7 -7" />
                                                <path d="M8.5 8.5l7 7" />
                                            </svg>
                                            Bons de Pharmacie
                                            <span
                                                class="badge bg-red ms-auto">{{ $carnet->documents->where('typeDocument', \App\Enums\Prestations\TypeDocument::BON_DE_PHARMACIE->value)->count() }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a href="#tabs-lettres-garantie" class="nav-link" data-bs-toggle="tab"
                                            aria-selected="false" role="tab" tabindex="-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16"
                                                height="16" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M9 12l2 2l4 -4" />
                                                <path d="M21 12c-1 0 -3 1 -3 3s2 3 3 3s3 -1 3 -3s-2 -3 -3 -3" />
                                                <path
                                                    d="M10 12h-5a2 2 0 0 1 -2 -2v-6a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-1" />
                                            </svg>
                                            Lettres de Garantie
                                            <span
                                                class="badge bg-blue ms-auto">{{ $carnet->documents->where('typeDocument', \App\Enums\Prestations\TypeDocument::LETTRE_DE_GARANTIE->value)->count() }}</span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <!-- Bons de Pharmacie -->
                                    <div class="tab-pane active show" id="tabs-bons-pharmacie" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-vcenter">
                                                <thead>
                                                    <tr>
                                                        <th>Bénéficiaire</th>
                                                        <th>Date Émission</th>
                                                        <th>Date Expiration</th>
                                                        <th>Statut</th>
                                                        <th class="w-1"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($carnet->documents->where('typeDocument', \App\Enums\Prestations\TypeDocument::BON_DE_PHARMACIE->value) as $document)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="avatar avatar-sm me-3">
                                                                        {{ strtoupper(substr($document->beneficiare->user->nom ?? 'B', 0, 1)) }}
                                                                    </span>
                                                                    <div>
                                                                        <div class="font-weight-medium">
                                                                            {{ $document->beneficiare->user->nom_complet ?? 'Nom Bénéficiaire' }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ $document->date_emission->format('d/m/Y') ?? '05/01/2024' }}
                                                            </td>
                                                            <td>{{ $document->date_expiration->format('d/m/Y') ?? '05/07/2024' }}
                                                            </td>
                                                            <td>
                                                                @if ($document->is_actif)
                                                                    <span class="badge bg-success">Actif</span>
                                                                @else
                                                                    <span class="badge bg-danger">Expiré</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <div class="btn-list flex-nowrap">
                                                                    <a href="{{ route('gerant.prestation.pdf', $document->id) }}"
                                                                        class="btn btn-white btn-sm" target="_blank">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="icon" width="16" height="16"
                                                                            viewBox="0 0 24 24" stroke-width="2"
                                                                            stroke="currentColor" fill="none"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none" />
                                                                            <path
                                                                                d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                                                                            <path
                                                                                d="M11 16a1 1 0 0 1 2 0v3a1 1 0 0 1 -2 0v-3z" />
                                                                            <path
                                                                                d="M9 16a1 1 0 0 1 2 0v3a1 1 0 0 1 -2 0v-3z" />
                                                                            <path
                                                                                d="M15 16a1 1 0 0 1 2 0v3a1 1 0 0 1 -2 0v-3z" />
                                                                        </svg>
                                                                        PDF
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="5">
                                                                <div class="empty">
                                                                    <div class="empty-img">
                                                                        <img src="/placeholder.svg?height=128&width=128"
                                                                            height="128" alt="">
                                                                    </div>
                                                                    <p class="empty-title">Aucun bon de pharmacie</p>
                                                                    <p class="empty-subtitle text-muted">
                                                                        Aucun bon de pharmacie n'a été créé pour ce carnet.
                                                                    </p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <!-- Lettres de Garantie -->
                                    <div class="tab-pane" id="tabs-lettres-garantie" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-vcenter">
                                                <thead>
                                                    <tr>
                                                        <th>Bénéficiaire</th>
                                                        <th>Date Émission</th>
                                                        <th>Date Expiration</th>
                                                        <th>Statut</th>
                                                        <th class="w-1"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($carnet->documents->where('typeDocument', \App\Enums\Prestations\TypeDocument::LETTRE_DE_GARANTIE->value) as $document)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="avatar avatar-sm me-3">
                                                                        {{ strtoupper(substr($document->beneficiare->user->nom ?? 'B', 0, 1)) }}
                                                                    </span>
                                                                    <div>
                                                                        <div class="font-weight-medium">
                                                                            {{ $document->beneficiare->user->nom_complet ?? 'Nom Bénéficiaire' }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ $document->date_emission->format('d/m/Y') ?? '10/03/2024' }}
                                                            </td>
                                                            <td>{{ $document->date_expiration->format('d/m/Y') ?? '10/09/2024' }}
                                                            </td>
                                                            <td>
                                                                @if ($document->is_actif)
                                                                    <span class="badge bg-success">Actif</span>
                                                                @else
                                                                    <span class="badge bg-danger">Expiré</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <div class="btn-list flex-nowrap">
                                                                    <a href="{{ route('gerant.prestation.pdf', $document->id) }}"
                                                                        class="btn btn-white btn-sm" target="_blank">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="icon" width="16" height="16"
                                                                            viewBox="0 0 24 24" stroke-width="2"
                                                                            stroke="currentColor" fill="none"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none" />
                                                                            <path
                                                                                d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                                                                            <path
                                                                                d="M11 16a1 1 0 0 1 2 0v3a1 1 0 0 1 -2 0v-3z" />
                                                                            <path
                                                                                d="M9 16a1 1 0 0 1 2 0v3a1 1 0 0 1 -2 0v-3z" />
                                                                            <path
                                                                                d="M15 16a1 1 0 0 1 2 0v3a1 1 0 0 1 -2 0v-3z" />
                                                                        </svg>
                                                                        PDF
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="5">
                                                                <div class="empty">
                                                                    <div class="empty-img">
                                                                        <img src="/placeholder.svg?height=128&width=128"
                                                                            height="128" alt="">
                                                                    </div>
                                                                    <p class="empty-title">Aucune lettre de garantie</p>
                                                                    <p class="empty-subtitle text-muted">
                                                                        Aucune lettre de garantie n'a été créée pour ce
                                                                        carnet.
                                                                    </p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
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
    </div>

    @include('gerant.adherents.carnet.components.modal-carnet.modal-beneficiaire')
    @include('gerant.adherents.carnet.components.modal-carnet.modal-cotisation')
    @include('gerant.adherents.carnet.components.modal-carnet.modal-document')

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if ($errors->any())
                var modal = new bootstrap.Modal(document.getElementById('modal-users'));
                modal.show();
            @endif
        });

        document.addEventListener("DOMContentLoaded", function() {
            @if ($errors->any())
                var modal = new bootstrap.Modal(document.getElementById('modal-cotisation'));
                modal.show();
            @endif
        });
    </script>
@endsection
