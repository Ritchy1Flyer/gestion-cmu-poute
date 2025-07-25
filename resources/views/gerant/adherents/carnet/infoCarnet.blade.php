@extends('layouts.default-dasbord')

@section('title', 'Détails du Carnet: ' . ($carnet->numero_carnet ?? 'CMU2024001'))

@section('css')
    <style>
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }

        .carnet-header {
            background: linear-gradient(135deg, #2fb344 0%, #1e7e34 100%);
            color: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .info-card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border-radius: 0.5rem;
        }

        .nav-pills .nav-link {
            border-radius: 0.375rem;
            margin-right: 0.5rem;
            color: #2fb344;
            border: 1px solid #e9ecef;
        }

        .nav-pills .nav-link:hover {
            background-color: rgba(47, 179, 68, 0.1);
            color: #2fb344;
        }

        .nav-pills .nav-link.active {
            background-color: #2fb344;
            color: white;
            border-color: #2fb344;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
            font-size: 0.875rem;
        }

        .badge-status {
            font-size: 0.75rem;
        }

        .prestation-icon {
            width: 2rem;
            height: 2rem;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.75rem;
        }

        .prestation-pharmacy {
            background-color: rgba(47, 179, 68, 0.1);
            color: #2fb344;
        }

        .prestation-guarantee {
            background-color: rgba(47, 179, 68, 0.15);
            color: #1e7e34;
        }

        .prestation-certificate {
            background-color: rgba(47, 179, 68, 0.2);
            color: #155724;
        }

        .btn-primary {
            background-color: #2fb344;
            border-color: #2fb344;
        }

        .btn-primary:hover {
            background-color: #1e7e34;
            border-color: #1e7e34;
        }

        .btn-outline-primary {
            color: #2fb344;
            border-color: #2fb344;
        }

        .btn-outline-primary:hover {
            background-color: #2fb344;
            border-color: #2fb344;
            color: white;
        }

        .badge.bg-primary {
            background-color: #2fb344 !important;
        }

        .text-primary {
            color: #2fb344 !important;
        }

        .card-header {
            border-bottom: 1px solid rgba(47, 179, 68, 0.1);
        }

        .card-title {
            color: #2fb344;
        }

        .avatar {
            background-color: #2fb344;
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
                            <span class="badge {{ $statusClass }} fs-6 px-3 py-2">{{ $statusLabel }}</span>
                            <div class="mt-2">
                                <small class="opacity-75">Dernière mise à jour: {{ now()->format('d M Y') }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations de l'adhérent principal -->
                <div class="card info-card mb-4">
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
                                <div class="avatar avatar-xl mb-3" style="background-color: #667eea; color: white;">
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
                                        <p><strong>Nom complet:</strong>
                                            {{ $carnet->adherent->user->nom_complet ?? 'Amadou MBAYE' }}</p>
                                        <p><strong>Date de naissance:</strong>
                                            {{ $carnet->adherent->date_naissance?->format('d/m/Y') ?? '15 Mars 1980' }}</p>
                                        <p><strong>Lieu de naissance:</strong>
                                            {{ $carnet->adherent->lieu_naissance ?? 'Dakar' }}</p>
                                        <p><strong>Profession:</strong> {{ $carnet->adherent->profession ?? 'Commerçant' }}
                                        </p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p><strong>CNI:</strong> {{ $carnet->adherent->numCni ?? '1234567890123' }}</p>
                                        <p><strong>Téléphone:</strong>
                                            {{ $carnet->adherent->telephone ?? '+221 77 123 45 67' }}</p>
                                        <p><strong>Adresse:</strong>
                                            {{ $carnet->adherent->adresse ?? 'Parcelles Assainies, Dakar' }}</p>
                                        <p><strong>Email:</strong>
                                            {{ $carnet->adherent->user->email ?? 'amadou.mbaye@email.com' }}</p>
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
                                            <th>Relation</th>
                                            <th>Date de naissance</th>
                                            <th>CNI</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $beneficiaires = $carnet->beneficiaires ?? [];
                                            $demoData = [
                                                [
                                                    'nom' => 'Amadou MBAYE',
                                                    'relation' => 'Titulaire',
                                                    'relationBadge' => 'bg-primary',
                                                    'dateNaissance' => '15/03/1980',
                                                    'cni' => '1234567890123',
                                                    'statut' => 'Actif',
                                                    'statutBadge' => 'bg-success',
                                                    'avatar' => 'AM',
                                                    'avatarColor' => '#667eea',
                                                ],
                                                [
                                                    'nom' => 'Fatou MBAYE',
                                                    'relation' => 'Épouse',
                                                    'relationBadge' => 'bg-info',
                                                    'dateNaissance' => '22/07/1985',
                                                    'cni' => '1234567890124',
                                                    'statut' => 'Actif',
                                                    'statutBadge' => 'bg-success',
                                                    'avatar' => 'FM',
                                                    'avatarColor' => '#e91e63',
                                                ],
                                                [
                                                    'nom' => 'Omar MBAYE',
                                                    'relation' => 'Enfant',
                                                    'relationBadge' => 'bg-warning',
                                                    'dateNaissance' => '10/12/2010',
                                                    'cni' => '-',
                                                    'statut' => 'Actif',
                                                    'statutBadge' => 'bg-success',
                                                    'avatar' => 'OM',
                                                    'avatarColor' => '#4caf50',
                                                ],
                                                [
                                                    'nom' => 'Aïcha MBAYE',
                                                    'relation' => 'Enfant',
                                                    'relationBadge' => 'bg-warning',
                                                    'dateNaissance' => '05/08/2015',
                                                    'cni' => '-',
                                                    'statut' => 'Actif',
                                                    'statutBadge' => 'bg-success',
                                                    'avatar' => 'AM',
                                                    'avatarColor' => '#ff9800',
                                                ],
                                            ];
                                        @endphp

                                        @forelse($beneficiaires as $index => $beneficiaire)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm me-3"
                                                            style="background-color: {{ ['#667eea', '#e91e63', '#4caf50', '#ff9800'][$index % 4] }}; color: white;">
                                                            @if ($beneficiaire->photoProfil)
                                                                <img src="{{ asset('storage/' . $beneficiaire->photoProfil) }}"
                                                                    alt="Photo profil">
                                                            @else
                                                                {{ strtoupper(substr($beneficiaire->user->nom ?? 'B', 0, 1) . substr($beneficiaire->user->prenom ?? 'P', 0, 1)) }}
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold">
                                                                {{ $beneficiaire->user->nom_complet ?? 'Nom Bénéficiaire' }}
                                                            </div>
                                                            <small
                                                                class="text-muted">{{ $beneficiaire->relation ?? 'Relation' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    @php
                                                        $relation = $beneficiaire->relation ?? 'Autre';
                                                        $badgeClass = 'bg-primary';
                                                        if ($relation == 'Épouse' || $relation == 'Époux') {
                                                            $badgeClass = 'bg-info';
                                                        } elseif ($relation == 'Enfant') {
                                                            $badgeClass = 'bg-warning';
                                                        }
                                                    @endphp
                                                    <span class="badge {{ $badgeClass }}">{{ $relation }}</span>
                                                </td>
                                                <td>{{ $beneficiaire->date_naissance?->format('d/m/Y') ?? '01/01/1990' }}
                                                </td>
                                                <td>{{ $beneficiaire->numCni ?? '-' }}</td>
                                                <td>
                                                    @php
                                                        $status = $beneficiaire->statut_cotisation ?? 'actif';
                                                        $statusBadge = $status === 'actif' ? 'bg-success' : 'bg-danger';
                                                        $statusLabel = $status === 'actif' ? 'Actif' : 'Inactif';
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
                                            @foreach ($demoData as $demo)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm me-3"
                                                                style="background-color: {{ $demo['avatarColor'] }}; color: white;">
                                                                {{ $demo['avatar'] }}</div>
                                                            <div>
                                                                <div class="fw-bold">{{ $demo['nom'] }}</div>
                                                                <small class="text-muted">{{ $demo['relation'] }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><span
                                                            class="badge {{ $demo['relationBadge'] }}">{{ $demo['relation'] }}</span>
                                                    </td>
                                                    <td>{{ $demo['dateNaissance'] }}</td>
                                                    <td>{{ $demo['cni'] }}</td>
                                                    <td><span
                                                            class="badge {{ $demo['statutBadge'] }} badge-status">{{ $demo['statut'] }}</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary">Voir</button>
                                                    </td>
                                                </tr>
                                            @endforeach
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
                                        @php
                                            $cotisations = $carnet->cotisations ?? [];
                                            $demoCotisations = [
                                                [
                                                    'periode' => 'Novembre 2024',
                                                    'montant' => '25 000 FCFA',
                                                    'datePaiement' => '01/11/2024',
                                                    'modePaiement' => 'Mobile Money',
                                                    'modeBadge' => 'bg-blue',
                                                    'statut' => 'Payé',
                                                    'statutBadge' => 'bg-success',
                                                ],
                                                [
                                                    'periode' => 'Octobre 2024',
                                                    'montant' => '25 000 FCFA',
                                                    'datePaiement' => '28/09/2024',
                                                    'modePaiement' => 'Espèces',
                                                    'modeBadge' => 'bg-green',
                                                    'statut' => 'Payé',
                                                    'statutBadge' => 'bg-success',
                                                ],
                                                [
                                                    'periode' => 'Septembre 2024',
                                                    'montant' => '25 000 FCFA',
                                                    'datePaiement' => '02/09/2024',
                                                    'modePaiement' => 'Virement',
                                                    'modeBadge' => 'bg-purple',
                                                    'statut' => 'Payé',
                                                    'statutBadge' => 'bg-success',
                                                ],
                                                [
                                                    'periode' => 'Décembre 2024',
                                                    'montant' => '25 000 FCFA',
                                                    'datePaiement' => '-',
                                                    'modePaiement' => '-',
                                                    'modeBadge' => '',
                                                    'statut' => 'En attente',
                                                    'statutBadge' => 'bg-danger',
                                                ],
                                            ];
                                        @endphp

                                        @forelse($cotisations as $cotisation)
                                            <tr>
                                                <td><strong>{{ $cotisation->periodicite ?? 'Période' }}</strong></td>
                                                <td><span
                                                        class="fw-bold text-success">{{ number_format($cotisation->montant, 0) }}
                                                        FCFA</span></td>
                                                <td>{{ $cotisation->date_paiement?->format('d/m/Y') ?? '-' }}</td>
                                                <td>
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
                                                <td>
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
                                            @foreach ($demoCotisations as $demo)
                                                <tr>
                                                    <td><strong>{{ $demo['periode'] }}</strong></td>
                                                    <td><span
                                                            class="fw-bold {{ $demo['statut'] === 'Payé' ? 'text-success' : 'text-danger' }}">{{ $demo['montant'] }}</span>
                                                    </td>
                                                    <td>{{ $demo['datePaiement'] }}</td>
                                                    <td>
                                                        @if ($demo['modePaiement'] !== '-')
                                                            <span
                                                                class="badge {{ $demo['modeBadge'] }}">{{ $demo['modePaiement'] }}</span>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td><span
                                                            class="badge {{ $demo['statutBadge'] }}">{{ $demo['statut'] }}</span>
                                                    </td>
                                                    <td>
                                                        @if ($demo['statut'] === 'Payé')
                                                            <button class="btn btn-sm btn-outline-primary">Reçu</button>
                                                        @else
                                                            <button class="btn btn-sm btn-primary">Payer</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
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
                                    <div class="btn-group">
                                        <button class="btn btn-outline-primary btn-sm">Tous</button>
                                        <button class="btn btn-outline-primary btn-sm">Pharmacie</button>
                                        <button class="btn btn-outline-primary btn-sm">Garantie</button>
                                        <button class="btn btn-outline-primary btn-sm">Attestation</button>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>Bénéficiaire</th>
                                            <th>Date</th>
                                            <th>Établissement</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $documents = $carnet->documents ?? [];
                                            $demoPrestations = [
                                                [
                                                    'type' => 'Bon de Pharmacie',
                                                    'code' => '#BP2024-001',
                                                    'iconClass' => 'prestation-pharmacy',
                                                    'icon' =>
                                                        '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21h18v-4a3 3 0 0 0 -3 -3h-12a3 3 0 0 0 -3 3v4z"/><path d="M5 21v-10a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v10"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/>',
                                                    'beneficiaire' => 'Fatou MBAYE',
                                                    'date' => '18/11/2024',
                                                    'etablissement' => 'Pharmacie du Plateau',
                                                    'montant' => '15 500 FCFA',
                                                    'statut' => 'Validé',
                                                    'statutBadge' => 'bg-success',
                                                ],
                                                [
                                                    'type' => 'Lettre de Garantie',
                                                    'code' => '#LG2024-015',
                                                    'iconClass' => 'prestation-guarantee',
                                                    'icon' =>
                                                        '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 12l2 2l4 -4"/><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/>',
                                                    'beneficiaire' => 'Omar MBAYE',
                                                    'date' => '15/11/2024',
                                                    'etablissement' => 'Hôpital Principal',
                                                    'montant' => '45 000 FCFA',
                                                    'statut' => 'En cours',
                                                    'statutBadge' => 'bg-warning',
                                                ],
                                                [
                                                    'type' => 'Attestation de Soins',
                                                    'code' => '#AS2024-032',
                                                    'iconClass' => 'prestation-certificate',
                                                    'icon' =>
                                                        '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 17h6"/><path d="M9 13h6"/>',
                                                    'beneficiaire' => 'Amadou MBAYE',
                                                    'date' => '10/11/2024',
                                                    'etablissement' => 'Centre de Santé Médina',
                                                    'montant' => '8 500 FCFA',
                                                    'statut' => 'Validé',
                                                    'statutBadge' => 'bg-success',
                                                ],
                                                [
                                                    'type' => 'Bon de Pharmacie',
                                                    'code' => '#BP2024-002',
                                                    'iconClass' => 'prestation-pharmacy',
                                                    'icon' =>
                                                        '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21h18v-4a3 3 0 0 0 -3 -3h-12a3 3 0 0 0 -3 3v4z"/><path d="M5 21v-10a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v10"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/>',
                                                    'beneficiaire' => 'Aïcha MBAYE',
                                                    'date' => '05/11/2024',
                                                    'etablissement' => 'Pharmacie Liberté',
                                                    'montant' => '12 300 FCFA',
                                                    'statut' => 'Validé',
                                                    'statutBadge' => 'bg-success',
                                                ],
                                            ];
                                        @endphp

                                        @forelse($documents as $document)
                                            @php
                                                $typeDoc = $document->typeDocument ?? 'BON_DE_PHARMACIE';
                                                $iconClass = 'prestation-pharmacy';
                                                $icon =
                                                    '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21h18v-4a3 3 0 0 0 -3 -3h-12a3 3 0 0 0 -3 3v4z"/><path d="M5 21v-10a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v10"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/>';
                                                $typeLabel = 'Bon de Pharmacie';

                                                if ($typeDoc === 'LETTRE_DE_GARANTIE') {
                                                    $iconClass = 'prestation-guarantee';
                                                    $icon =
                                                        '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 12l2 2l4 -4"/><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/>';
                                                    $typeLabel = 'Lettre de Garantie';
                                                } elseif ($typeDoc === 'ATTESTATION_DE_SOINS') {
                                                    $iconClass = 'prestation-certificate';
                                                    $icon =
                                                        '<path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 17h6"/><path d="M9 13h6"/>';
                                                    $typeLabel = 'Attestation de Soins';
                                                }
                                            @endphp
                                            <tr>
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
                                                <td>{{ $document->beneficiaire->user->nom_complet ?? 'Nom Bénéficiaire' }}
                                                </td>
                                                <td>{{ $document->date_emission?->format('d/m/Y') ?? '01/01/2024' }}</td>
                                                <td>{{ $document->etablissement ?? 'Établissement' }}</td>
                                                <td><span class="fw-bold">{{ number_format($document->montant ?? 0, 0) }}
                                                        FCFA</span></td>
                                                <td>
                                                    @php
                                                        $statut = $document->is_actif ?? true;
                                                        $statutLabel = $statut ? 'Validé' : 'En cours';
                                                        $statutBadge = $statut ? 'bg-success' : 'bg-warning';
                                                    @endphp
                                                    <span class="badge {{ $statutBadge }}">{{ $statutLabel }}</span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('gerant.prestation.pdf', $document->id) }}"
                                                        class="btn btn-sm btn-outline-primary">Voir</a>
                                                </td>
                                            </tr>
                                        @empty
                                            @foreach ($demoPrestations as $demo)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="prestation-icon {{ $demo['iconClass'] }}">
                                                                <svg class="icon" width="16" height="16"
                                                                    viewBox="0 0 24 24" stroke-width="2"
                                                                    stroke="currentColor" fill="none">
                                                                    {!! $demo['icon'] !!}
                                                                </svg>
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold">{{ $demo['type'] }}</div>
                                                                <small class="text-muted">{{ $demo['code'] }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>{{ $demo['beneficiaire'] }}</td>
                                                    <td>{{ $demo['date'] }}</td>
                                                    <td>{{ $demo['etablissement'] }}</td>
                                                    <td><span class="fw-bold">{{ $demo['montant'] }}</span></td>
                                                    <td><span
                                                            class="badge {{ $demo['statutBadge'] }}">{{ $demo['statut'] }}</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary">Voir</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endforelse
                                    </tbody>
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
    </script>
@endsection
