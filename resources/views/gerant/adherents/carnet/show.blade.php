@extends('layouts.default-dasbord')

@section('title', 'Détails du Carnet: ' . ($carnet->numero_carnet ?? 'CMU2024001'))

@section('css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Variables de couleurs */
        :root {
            --primary: #2fb344;
            --primary-light: rgba(47, 179, 68, 0.1);
            --primary-dark: #1e7e34;
            --text-dark: #344054;
            --text-medium: #667085;
            --text-light: #98a2b3;
            --border-light: #e9ecef;
            --success: #2fb344;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
        }

        /* Typographie améliorée */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .card-title {
            font-weight: 600;
            color: var(--text-dark);
            letter-spacing: -0.01em;
        }

        .card-title {
            color: var(--primary);
            font-size: 1.1rem;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .page-pretitle {
            color: var(--text-medium);
            text-transform: uppercase;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        p {
            margin-bottom: 0.75rem;
        }

        strong {
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Cartes et conteneurs */
        .carnet-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: 0.75rem;
            padding: 1.75rem;
            margin-bottom: 1.75rem;
            box-shadow: 0 4px 12px rgba(47, 179, 68, 0.15);
            transition: all 0.3s ease;
        }

        .carnet-header h1 {
            font-weight: 700;
            margin-bottom: 1rem;
            color: white;
        }

        .info-card {
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .info-card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            border-bottom: 1px solid var(--border-light);
            padding: 1.25rem 1.5rem;
            background-color: white;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-footer {
            background-color: #f9fafb;
            border-top: 1px solid var(--border-light);
            padding: 1rem 1.5rem;
        }

        /* Navigation et onglets */
        .nav-pills {
            gap: 0.5rem;
        }

        .nav-pills .nav-link {
            border-radius: 0.5rem;
            padding: 0.75rem 1.25rem;
            font-weight: 500;
            color: var(--text-medium);
            border: 1px solid var(--border-light);
            transition: all 0.2s ease;
        }

        .nav-pills .nav-link:hover {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        .nav-pills .nav-link.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 2px 8px rgba(47, 179, 68, 0.25);
        }

        .nav-pills .nav-link .icon {
            stroke-width: 2;
        }

        /* Tableaux */
        .table {
            margin-bottom: 0;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--text-medium);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-light);
        }

        .table td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-light);
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .table-vcenter td {
            vertical-align: middle;
        }

        /* Badges et statuts */
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            border-radius: 0.375rem;
            font-size: 0.75rem;
        }

        .badge.fs-6 {
            font-size: 0.875rem !important;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
        }

        .badge-status {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }

        .bg-success {
            background-color: var(--success) !important;
        }

        .bg-warning {
            background-color: var(--warning) !important;
        }

        .bg-danger {
            background-color: var(--danger) !important;
        }

        .bg-info {
            background-color: var(--info) !important;
        }

        .bg-primary {
            background-color: var(--primary) !important;
        }

        .text-success {
            color: var(--success) !important;
        }

        .text-primary {
            color: var(--primary) !important;
        }

        /* Boutons */
        .btn {
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }

        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            border-radius: 0.375rem;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            box-shadow: 0 2px 8px rgba(47, 179, 68, 0.25);
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 2px 8px rgba(47, 179, 68, 0.25);
        }

        .btn-group .btn {
            border-radius: 0.375rem;
        }

        /* Icônes et avatars */
        .avatar {
            background-color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            overflow: hidden;
        }

        .avatar-sm {
            width: 2rem;
            height: 2rem;
            font-size: 0.75rem;
        }

        .avatar-xl {
            width: 4rem;
            height: 4rem;
            font-size: 1.5rem;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .prestation-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.75rem;
            transition: all 0.2s ease;
        }

        .prestation-pharmacy {
            background-color: rgba(47, 179, 68, 0.1);
            color: var(--primary);
        }

        .prestation-guarantee {
            background-color: rgba(47, 179, 68, 0.15);
            color: var(--primary-dark);
        }

        .prestation-certificate {
            background-color: rgba(47, 179, 68, 0.2);
            color: #155724;
        }

        /* Indicateurs et barres de progression */
        .progress-simple {
            height: 8px;
            background-color: #f1f5f9;
            border-radius: 4px;
            overflow: hidden;
            margin: 0.5rem 0;
        }

        .progress-bar-simple {
            height: 100%;
            background-color: var(--primary);
            border-radius: 4px;
            transition: width 0.5s ease;
        }

        /* Animations et transitions */
        .btn,
        .nav-link,
        .badge,
        .card {
            transition: all 0.2s ease-in-out;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .carnet-header {
                padding: 1.25rem;
            }

            .card-body,
            .card-header {
                padding: 1.25rem;
            }

            .table th,
            .table td {
                padding: 0.75rem;
            }

            .nav-pills .nav-link {
                padding: 0.5rem 0.75rem;
                font-size: 0.875rem;
            }

            .page-title {
                font-size: 1.25rem;
            }
        }

        /* Améliorations d'accessibilité */
        .fw-bold {
            font-weight: 600 !important;
        }

        .text-muted {
            color: var(--text-medium) !important;
        }

        /* Effets de survol */
        tr:hover {
            background-color: rgba(47, 179, 68, 0.02);
        }

        /* Filtres */
        .filter-buttons .btn.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 2px 8px rgba(47, 179, 68, 0.25);
        }

        .prestation-row {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .prestation-row.hidden {
            display: none;
        }

        .filter-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(47, 179, 68, 0.1);
            color: var(--primary);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.75rem;
            margin-left: 5px;
        }

        .empty-filter-message {
            display: none;
            padding: 2rem;
            text-align: center;
            color: var(--text-medium);
        }

        .empty-filter-message.visible {
            display: block;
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
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
                                <line x1="8" y1="21" x2="16" y2="21" />
                                <line x1="12" y1="17" x2="12" y2="21" />
                            </svg>
                            {{ $carnet->numero_carnet ?? 'CMU2024001' }}
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('carnet.index') }}" class="btn btn-outline-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16" height="16"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1" />
                                </svg>
                                Retour à la liste
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="16" height="16"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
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
                                                fill="none">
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
                                                fill="none">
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
                                                height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none">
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
                                    fill="none">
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
                                    fill="none">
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

                <!-- En-tête du carnet -->
                <div class="carnet-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="h2 mb-2">Carnet Numérique CMU</h1>
                            <div class="row">
                                <div class="col-sm-6">
                                    <p class="mb-1"><strong>Numéro:</strong> {{ $carnet->numero_carnet ?? 'CMU2024001' }}
                                    </p>
                                    <p class="mb-1"><strong>Date de création:</strong>
                                        {{ $carnet->date_creation?->format('d/m/Y') ?? '15 Janvier 2024' }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-1"><strong>Validité:</strong>
                                        {{ $carnet->date_expiration?->format('d/m/Y') ?? '31 Décembre 2024' }}</p>
                                    <p class="mb-1"><strong>Région:</strong> {{ $carnet->region ?? 'Dakar' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end">
                            @php
                                $status = $carnet->status ?? 'actif';
                                $statusLabel =
                                    $status === 'actif' ? 'Actif' : ($status === 'inactif' ? 'En attente' : 'Inconnu');
                                $statusClass =
                                    $status === 'actif'
                                        ? 'bg-success'
                                        : ($status === 'inactif'
                                            ? 'bg-warning'
                                            : 'bg-secondary');
                            @endphp
                            <span class="badge {{ $statusClass }} fs-6 px-3 py-2"
                                style="box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    @if ($status === 'actif')
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M5 12l5 5l10 -10" />
                                    @else
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M12 9v2m0 4v.01" />
                                        <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                                    @endif
                                </svg>
                                {{ $statusLabel }}
                            </span>
                            <div class="mt-2">
                                <small class="opacity-75">Dernière mise à jour: {{ now()->format('d M Y') }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations de l'adhérent principal -->
                {{-- <div class="card info-card mb-4">
                    <div class="card-header bg-white">
                        <h3 class="card-title mb-0">
                            <svg class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                            </svg>
                            Adhérent Principal
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center mb-3">
                                <div class="avatar avatar-xl mb-3"
                                    style="background-color: #2fb344; color: white; border: 3px solid white; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                    @if (isset($carnet->adherent) && $carnet->adherent->photoProfil)
                                        <img src="{{ asset('storage/' . $carnet->adherent->photoProfil) }}"
                                            alt="Photo de profil">
                                    @else
                                        <span class="fs-4">AM</span>
                                    @endif
                                </div>
                                <span class="badge bg-primary">Titulaire</span>
                            </div>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p><strong class="d-inline-block w-50">Nom complet:</strong> <span
                                                class="text-dark">{{ $carnet->adherent->user->nom_complet ?? 'Amadou MBAYE' }}</span>
                                        </p>
                                        <p><strong class="d-inline-block w-50">Date de naissance:</strong> <span
                                                class="text-dark">{{ $carnet->adherent->date_naissance?->format('d/m/Y') ?? '15 Mars 1980' }}</span>
                                        </p>
                                        <p><strong class="d-inline-block w-50">Lieu de naissance:</strong> <span
                                                class="text-dark">{{ $carnet->adherent->lieu_naissance ?? 'Dakar' }}</span>
                                        </p>
                                        <p><strong class="d-inline-block w-50">Profession:</strong> <span
                                                class="text-dark">{{ $carnet->adherent->profession ?? 'Commerçant' }}</span>
                                        </p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p><strong class="d-inline-block w-50">CNI:</strong> <span
                                                class="text-dark">{{ $carnet->adherent->numCni ?? '1234567890123' }}</span>
                                        </p>
                                        <p><strong class="d-inline-block w-50">Téléphone:</strong> <span
                                                class="text-dark">{{ $carnet->adherent->telephone ?? '+221 77 123 45 67' }}</span>
                                        </p>
                                        <p><strong class="d-inline-block w-50">Adresse:</strong> <span
                                                class="text-dark">{{ $carnet->adherent->adresse ?? 'Parcelles Assainies, Dakar' }}</span>
                                        </p>
                                        <p><strong class="d-inline-block w-50">Email:</strong> <span
                                                class="text-dark">{{ $carnet->adherent->user->email ?? 'amadou.mbaye@email.com' }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="card info-card mb-4 shadow-sm">
                    <div class="card-header bg-gradient-primary text-white">
                        <h3 class="card-title mb-0 d-flex align-items-center">
                            <svg class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                            </svg>
                            Adhérent Principal
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="row align-items-start">
                            <!-- Section Photo et Statut -->
                            <div class="col-lg-3 col-md-4 text-center mb-4">
                                <div class="position-relative d-inline-block">
                                    <div class="avatar avatar-2xl mb-3 position-relative"
                                        style="width: 120px; height: 120px; background: linear-gradient(135deg, #2fb344 0%, #1e7e34 100%); 
                               color: white; border: 4px solid white; box-shadow: 0 8px 25px rgba(47, 179, 68, 0.3);
                               border-radius: 50%; overflow: hidden;">
                                        @if (isset($carnet->adherent) && $carnet->adherent->photoProfil)
                                            <img src="{{ asset('storage/' . $carnet->adherent->photoProfil) }}"
                                                alt="Photo de profil" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <span
                                                class="d-flex align-items-center justify-content-center h-100 fs-1 fw-bold">
                                                @php
                                                    $nomComplet =
                                                        $carnet->adherent->user->nom_complet ?? 'Amadou MBAYE';
                                                    $initiales = '';
                                                    $mots = explode(' ', $nomComplet);
                                                    if (count($mots) >= 2) {
                                                        $initiales = strtoupper(
                                                            substr($mots[0], 0, 1) . substr($mots[1], 0, 1),
                                                        );
                                                    } else {
                                                        $initiales = strtoupper(substr($nomComplet, 0, 2));
                                                    }
                                                @endphp
                                                {{ $initiales }}
                                            </span>
                                        @endif
                                    </div>
                                    <!-- Badge de statut -->
                                    <div class="position-absolute" style="bottom: 15px; right: 10px;">
                                        <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">
                                            <svg class="icon icon-sm me-1" width="16" height="16"
                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M12 6l4 6l5 -4l-2 10h-14l-2 -10l5 4z" />
                                            </svg>
                                            Titulaire
                                        </span>
                                    </div>
                                </div>

                                <!-- Nom principal -->
                                <h4 class="fw-bold text-dark mb-1">
                                    {{ $carnet->adherent->user->nom_complet ?? 'Amadou MBAYE' }}
                                </h4>
                                <p class="text-muted mb-0 small">
                                    <svg class="icon icon-sm me-1" width="16" height="16" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M10 14a3.5 3.5 0 0 0 5 0l4 -4a8 8 0 1 0 -12 0l4 4" />
                                        <path d="M15 11a3 3 0 1 0 -6 0a3 3 0 0 0 6 0z" />
                                    </svg>
                                    {{ $carnet->adherent->lieu_naissance ?? 'Dakar' }}
                                </p>
                            </div>

                            <!-- Section Informations détaillées -->
                            <div class="col-lg-9 col-md-8">
                                <div class="row g-4">
                                    <!-- Informations personnelles -->
                                    <div class="col-md-6">
                                        <h5 class="text-primary mb-3 d-flex align-items-center">
                                            <svg class="icon me-2" width="20" height="20" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" fill="none">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                <path d="M12 12v.01" />
                                                <path d="M12 7v-3.5" />
                                                <path d="M12 20.5v-3.5" />
                                                <path d="M7 12h-3.5" />
                                                <path d="M20.5 12h-3.5" />
                                            </svg>
                                            Informations Personnelles
                                        </h5>

                                        <div class="info-item mb-3">
                                            <div class="d-flex align-items-center mb-1">
                                                <svg class="icon icon-sm text-muted me-2" width="16" height="16"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <rect x="4" y="5" width="16" height="16" rx="2" />
                                                    <line x1="16" y1="3" x2="16" y2="7" />
                                                    <line x1="8" y1="3" x2="8" y2="7" />
                                                    <line x1="4" y1="11" x2="20" y2="11" />
                                                </svg>
                                                <span class="text-muted small fw-medium">Date de naissance</span>
                                            </div>
                                            <span class="text-dark fw-medium">
                                                {{ $carnet->adherent->date_naissance?->format('d/m/Y') ?? '15 Mars 1980' }}
                                            </span>
                                        </div>

                                        <div class="info-item mb-3">
                                            <div class="d-flex align-items-center mb-1">
                                                <svg class="icon icon-sm text-muted me-2" width="16" height="16"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <rect x="2" y="3" width="20" height="14" rx="2" />
                                                    <line x1="8" y1="21" x2="16" y2="21" />
                                                    <line x1="12" y1="17" x2="12" y2="21" />
                                                </svg>
                                                <span class="text-muted small fw-medium">Profession</span>
                                            </div>
                                            <span class="text-dark fw-medium">
                                                {{ $carnet->adherent->profession ?? 'Commerçant' }}
                                            </span>
                                        </div>

                                        <div class="info-item mb-3">
                                            <div class="d-flex align-items-center mb-1">
                                                <svg class="icon icon-sm text-muted me-2" width="16" height="16"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <rect x="3" y="4" width="18" height="12" rx="1" />
                                                    <line x1="7" y1="8" x2="17" y2="8" />
                                                    <line x1="7" y1="12" x2="17" y2="12" />
                                                </svg>
                                                <span class="text-muted small fw-medium">Numéro CNI</span>
                                            </div>
                                            <span class="text-dark fw-medium font-monospace">
                                                {{ $carnet->adherent->numCni ?? '1234567890123' }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Informations de contact -->
                                    <div class="col-md-6">
                                        <h5 class="text-primary mb-3 d-flex align-items-center">
                                            <svg class="icon me-2" width="20" height="20" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" fill="none">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                                <path d="M3 7l9 6l9 -6" />
                                            </svg>
                                            Contact & Adresse
                                        </h5>

                                        <div class="info-item mb-3">
                                            <div class="d-flex align-items-center mb-1">
                                                <svg class="icon icon-sm text-muted me-2" width="16" height="16"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                                </svg>
                                                <span class="text-muted small fw-medium">Téléphone</span>
                                            </div>
                                            <a href="tel:{{ $carnet->adherent->telephone ?? '+221771234567' }}"
                                                class="text-dark fw-medium text-decoration-none">
                                                {{ $carnet->adherent->telephone ?? '+221 77 123 45 67' }}
                                            </a>
                                        </div>

                                        <div class="info-item mb-3">
                                            <div class="d-flex align-items-center mb-1">
                                                <svg class="icon icon-sm text-muted me-2" width="16" height="16"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <rect x="3" y="5" width="18" height="14" rx="2" />
                                                    <line x1="3" y1="7" x2="21" y2="7" />
                                                    <path d="M9 12l2 2l4 -4" />
                                                </svg>
                                                <span class="text-muted small fw-medium">Email</span>
                                            </div>
                                            <a href="mailto:{{ $carnet->adherent->user->email ?? 'amadou.mbaye@email.com' }}"
                                                class="text-dark fw-medium text-decoration-none">
                                                {{ $carnet->adherent->user->email ?? 'amadou.mbaye@email.com' }}
                                            </a>
                                        </div>

                                        <div class="info-item mb-3">
                                            <div class="d-flex align-items-center mb-1">
                                                <svg class="icon icon-sm text-muted me-2" width="16" height="16"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <circle cx="12" cy="11" r="3" />
                                                    <path
                                                        d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" />
                                                </svg>
                                                <span class="text-muted small fw-medium">Adresse</span>
                                            </div>
                                            <span class="text-dark fw-medium">
                                                {{ $carnet->adherent->adresse ?? 'Parcelles Assainies, Dakar' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation par onglets -->
                <ul class="nav nav-pills mb-4" id="carnetTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="beneficiaires-tab" data-bs-toggle="pill"
                            data-bs-target="#beneficiaires" type="button" role="tab">
                            <svg class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                            </svg>
                            Bénéficiaires ({{ $carnet->beneficiaires->count() ?? '4' }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="cotisations-tab" data-bs-toggle="pill"
                            data-bs-target="#cotisations" type="button" role="tab">
                            <svg class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12" />
                                <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4" />
                            </svg>
                            Cotisations
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="prestations-tab" data-bs-toggle="pill"
                            data-bs-target="#prestations" type="button" role="tab">
                            <svg class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                <path d="M9 9l1 0" />
                                <path d="M9 13l6 0" />
                                <path d="M9 17l6 0" />
                            </svg>
                            Prestations ({{ $carnet->documents->count() ?? '12' }})
                        </button>
                    </li>
                </ul>

                <!-- Contenu des onglets -->
                <div class="tab-content" id="carnetTabsContent">
                    <!-- Onglet Bénéficiaires -->
                    <div class="tab-pane fade show active" id="beneficiaires" role="tabpanel">
                        <div class="card info-card">
                            <div class="card-header bg-white">
                                <h3 class="card-title mb-0">Liste des Bénéficiaires</h3>
                                <div class="card-actions">
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modal-add-beneficiaire">
                                        <svg class="icon" width="16" height="16" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 5l0 14" />
                                            <path d="M5 12l14 0" />
                                        </svg>
                                        Ajouter
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>Nom & Prénom</th>
                                            <th>Date Entree</th>
                                            <th>Date de naissance</th>
                                            <th>Lieu de naissance</th>
                                            <th>Statut Cotisation</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($carnet->beneficiaires  as $index => $beneficiaire)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm me-3"
                                                            style="background-color: {{ ['#667eea', '#e91e63', '#4caf50', '#ff9800'][$index % 4] }}; color: white;">
                                                            @if ($beneficiaire->photoProfil)
                                                                <img src="{{ asset('storage/' . $beneficiaire->photoProfil) }}"
                                                                    alt="Photo profil">
                                                            @else
                                                                {{ strtoupper(substr($beneficiaire->user->nom_complet ?? 'B', 0, 1) . substr($beneficiaire->user->prenom ?? 'P', 0, 1)) }}
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold">
                                                                {{ $beneficiaire->user->nom_complet ?? 'Nom Bénéficiaire' }}
                                                            </div>
                                                            <small
                                                                class="text-muted fw-bold">{{ $beneficiaire->code_beneficiaire }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="fw-bold">
                                                    {{ $beneficiaire->date_entree->format('d/m/Y') }}
                                                </td>
                                                <td class="fw-bold">
                                                    {{ $beneficiaire->date_naissance?->format('d/m/Y') ?? '01/01/1990' }}
                                                </td>
                                                <td class="fw-bold">{{ $beneficiaire->lieu_naissance ?? '-' }}</td>
                                                <td>
                                                    @php
                                                        $status = $beneficiaire->statut_cotisation ?? 'actif';

                                                        switch ($status) {
                                                            case 'paye':
                                                                $statusBadge = 'bg-success';
                                                                $statusLabel = 'Payé';
                                                                break;
                                                            case 'expire':
                                                                $statusBadge = 'bg-danger';
                                                                $statusLabel = 'Expiré';
                                                                break;
                                                            default:
                                                                $statusBadge = 'bg-secondary';
                                                                $statusLabel = ucfirst($status); // Par exemple "Actif"
                                                                break;
                                                        }
                                                    @endphp
                                                    <span
                                                        class="badge {{ $statusBadge }} badge-status">{{ $statusLabel }}</span>
                                                </td>

                                                <td>
                                                    <a href="{{ route('carnet.info.beneficiaire', $beneficiaire->id) }}"
                                                        class="btn btn-sm btn-outline-primary">Voir</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-3">
                                                    Aucun Beneficiaires disponible.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Onglet Cotisations -->
                    <div class="tab-pane fade" id="cotisations" role="tabpanel">
                        <div class="card info-card">
                            <div class="card-header bg-white">
                                <h3 class="card-title mb-0">Historique des Cotisations</h3>
                                <div class="card-actions">
                                    <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modal-add-cotisation">
                                        <svg class="icon" width="16" height="16" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 5l0 14" />
                                            <path d="M5 12l14 0" />
                                        </svg>
                                        Nouvelle cotisation
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>Période</th>
                                            <th>Montant</th>
                                            <th>Date de paiement</th>
                                            <th>Mode de paiement</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($carnet->cotisations as $cotisation)
                                            <tr>
                                                <td><strong>{{ $cotisation->periodicite ?? 'Période' }}</strong></td>
                                                <td class="fw-bold"><span
                                                        class="fw-bold text-success">{{ number_format($cotisation->montant, 0) }}
                                                        FCFA</span></td>
                                                <td class="fw-bold">
                                                    {{ $cotisation->date_paiement?->format('d/m/Y') ?? '-' }}</td>
                                                <td class="fw-bold">
                                                    @if ($cotisation->mode_paiement)
                                                        @php
                                                            $modeBadge = 'bg-blue';
                                                            if ($cotisation->mode_paiement == 'Espèces') {
                                                                $modeBadge = 'bg-green';
                                                            } elseif ($cotisation->mode_paiement == 'Virement') {
                                                                $modeBadge = 'bg-purple';
                                                            }
                                                        @endphp
                                                        <span
                                                            class="badge {{ $modeBadge }}">{{ $cotisation->mode_paiement }}</span>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="fw-bold">
                                                    @php
                                                        $statut = $cotisation->statut ?? 'paye';
                                                        $statutBadge = $statut === 'paye' ? 'bg-success' : 'bg-danger';
                                                        $statutLabel = $statut === 'paye' ? 'Payé' : 'En attente';
                                                    @endphp
                                                    <span class="badge {{ $statutBadge }}">{{ $statutLabel }}</span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary">Reçu</button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-3">
                                                    Aucun Cotisation disponible.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer bg-light">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <strong>Total payé en 2024:</strong> <span class="text-success">75 000 FCFA</span>
                                    </div>
                                    <div class="col-sm-6 text-sm-end">
                                        <strong>Solde en attente:</strong> <span class="text-danger">25 000 FCFA</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Onglet Prestations -->
                    <div class="tab-pane fade" id="prestations" role="tabpanel">
                        <div class="card info-card">
                            <div class="card-header bg-white">
                                <h3 class="card-title mb-0">Historique des Prestations</h3>
                                <div class="card-actions">
                                    <div class="btn-group filter-buttons">
                                        <button class="btn btn-outline-primary btn-sm active" data-filter="all"
                                            id="filter-all">Tous</button>
                                        <button class="btn btn-outline-primary btn-sm" data-filter="pharmacy"
                                            id="filter-pharmacy">Pharmacie</button>
                                        <button class="btn btn-outline-primary btn-sm" data-filter="guarantee"
                                            id="filter-guarantee">Garantie</button>
                                        <button class="btn btn-outline-primary btn-sm" data-filter="certificate"
                                            id="filter-certificate">Attestation</button>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>Bénéficiaire</th>
                                            <th>Code Bénéficiaire</th>
                                            <th>Date Emission</th>
                                            <th>Établissement</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($carnet->documents  as $document)
                                            @php
                                                $typeDoc =
                                                    $document->typeDocument ??
                                                    \App\Enums\Prestations\TypeDocument::BON_DE_PHARMACIE->value;

                                                switch ($typeDoc) {
                                                    case \App\Enums\Prestations\TypeDocument::LETTRE_DE_GARANTIE->value:
                                                        $iconClass = 'prestation-guarantee';
                                                        $icon =
                                                            '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 12l2 2l4 -4"/><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/>';
                                                        $typeLabel = 'Lettre de Garantie';
                                                        break;

                                                    case \App\Enums\Prestations\TypeDocument::ATTESTATION_DE_SOINS
                                                        ->value:
                                                        $iconClass = 'prestation-certificate';
                                                        $icon =
                                                            '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 17h6"/><path d="M9 13h6"/>';
                                                        $typeLabel = 'Attestation de Soins';
                                                        break;

                                                    default:
                                                        $iconClass = 'prestation-pharmacy';
                                                        $icon =
                                                            '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21h18v-4a3 3 0 0 0 -3 -3h-12a3 3 0 0 0 -3 3v4z"/><path d="M5 21v-10a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v10"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/>';
                                                        $typeLabel = 'Bon de Pharmacie';
                                                        break;
                                                }
                                            @endphp

                                            <tr
                                                class="prestation-row {{ $typeDoc === 'BON_DE_PHARMACIE' ? 'filter-pharmacy' : ($typeDoc === 'LETTRE_DE_GARANTIE' ? 'filter-guarantee' : 'filter-certificate') }}">
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="prestation-icon {{ $iconClass }}">
                                                            <svg class="icon" width="16" height="16"
                                                                viewBox="0 0 24 24" stroke-width="2"
                                                                stroke="currentColor" fill="none">
                                                                {!! $icon !!}
                                                            </svg>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold">{{ $typeLabel }}</div>
                                                            <small
                                                                class="text-muted">#{{ $document->code ?? 'DOC-' . $document->id }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="fw-bold">
                                                    {{ $document->beneficiare->user->nom_complet ?? 'Nom Bénéficiaire' }}
                                                </td>
                                                <td class="fw-bold">{{ $document->code_beneficiaire }}</td>
                                                <td class="fw-bold">
                                                    {{ $document->date_emission?->format('d/m/Y') ?? '01/01/2024' }}</td>
                                                <td class="fw-bold">
                                                    {{ $document->structureSanitaire->nomStructure ?? 'Établissement' }}
                                                </td>

                                                <td>
                                                    @php
                                                        $statut = $document->is_actif;
                                                        $statutLabel = $statut ? 'Actif' : 'Expiré';
                                                        $statutBadge = $statut ? 'bg-success' : 'bg-danger';
                                                    @endphp
                                                    <span class="badge {{ $statutBadge }}">{{ $statutLabel }}</span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('gerant.prestation.pdf', $document->id) }}"
                                                        class="btn btn-sm btn-outline-primary">Voir</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-3">
                                                    Aucun document disponible.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tr class="empty-filter-message">
                                        <td colspan="7" class="text-center py-4">
                                            <div class="empty-state">
                                                <div class="empty-state-icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="icon icon-tabler icon-tabler-search" width="24"
                                                        height="24" viewBox="0 0 24 24" stroke-width="2"
                                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                        <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path>
                                                        <path d="M21 21l-6 -6"></path>
                                                    </svg>
                                                </div>
                                                <p class="empty-state-title">Aucune prestation trouvée</p>
                                                <p class="empty-state-subtitle">Aucune prestation ne correspond au filtre
                                                    sélectionné.</p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="card-footer bg-light">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <strong>Total prestations 2024:</strong> <span class="text-primary">81 300
                                            FCFA</span>
                                    </div>
                                    <div class="col-sm-6 text-sm-end">
                                        <strong>Plafond restant:</strong> <span class="text-success">168 700 FCFA</span>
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

        // Gestion des filtres pour les prestations
        document.addEventListener("DOMContentLoaded", function() {
            const filterButtons = document.querySelectorAll('.filter-buttons .btn');
            const prestationRows = document.querySelectorAll('.prestation-row');
            const emptyMessage = document.querySelector('.empty-filter-message');

            // Mettre à jour les compteurs de prestations dans les boutons de filtre
            function updateFilterCounts() {
                const counts = {
                    'all': prestationRows.length,
                    'pharmacy': document.querySelectorAll('.filter-pharmacy').length,
                    'guarantee': document.querySelectorAll('.filter-guarantee').length,
                    'certificate': document.querySelectorAll('.filter-certificate').length
                };

                filterButtons.forEach(button => {
                    const filter = button.getAttribute('data-filter');
                    const count = counts[filter] || 0;

                    // Supprimer le compteur existant s'il y en a un
                    const existingCount = button.querySelector('.filter-count');
                    if (existingCount) {
                        existingCount.remove();
                    }

                    // Ajouter le nouveau compteur (sauf pour "Tous")
                    if (filter !== 'all') {
                        const countSpan = document.createElement('span');
                        countSpan.className = 'filter-count';
                        countSpan.textContent = count;
                        button.appendChild(countSpan);
                    }
                });
            }

            // Filtrer les prestations
            function filterPrestations(filter) {
                let visibleCount = 0;

                prestationRows.forEach(row => {
                    if (filter === 'all' || row.classList.contains('filter-' + filter)) {
                        row.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        row.classList.add('hidden');
                    }
                });

                // Afficher le message si aucun résultat
                if (visibleCount === 0) {
                    emptyMessage.classList.add('visible');
                } else {
                    emptyMessage.classList.remove('visible');
                }

                // Mettre à jour l'état actif des boutons
                filterButtons.forEach(btn => {
                    if (btn.getAttribute('data-filter') === filter) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                });
            }

            // Ajouter les écouteurs d'événements aux boutons de filtre
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const filter = this.getAttribute('data-filter');
                    filterPrestations(filter);
                });
            });

            // Initialiser les compteurs
            updateFilterCounts();
        });
    </script>
@endsection
