@extends('layouts.default-dasbord')

@section('title', 'Profil du Bénéficiaire: ' . ($beneficiaire->user->nom ?? 'Bénéficiaire'))

@section('css')
    <style>
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .badge.bg-dark {
            background-color: #000;
            color: #fff;
        }

        .border {
            border: 1px solid rgba(0, 0, 0, 0.1) !important;
        }
    </style>


    <style>
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .table-responsive {
            padding: 1rem;
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: #212529;
        }

        .table th,
        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid #dee2e6;
        }

        .thead-light th {
            color: #495057;
            background-color: #f8f9fa;
            border-color: #e9ecef;
        }

        .badge {
            padding: 0.35em 0.65em;
            font-size: 0.75rem;
            font-weight: 500;
            line-height: 1;
            border-radius: 0.25rem;
        }

        .bg-success {
            background-color: #28a745 !important;
        }

        .bg-danger {
            background-color: #dc3545 !important;
        }
    </style>

    <style>
        .profile-card {
            max-width: 400px;
            margin: 2rem auto;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .profile-header {
            padding: 20px 24px 16px;
            border-bottom: 1px solid #e9ecef;
        }

        .profile-title {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .profile-icon {
            width: 18px;
            height: 18px;
            color: #6c757d;
        }

        .code-badge {
            background: #343a40;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .profile-body {
            padding: 24px;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #f8f9fa;
            border: 2px solid #dee2e6;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-name {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0 0 4px;
        }

        .profile-subtitle {
            font-size: 14px;
            color: #6c757d;
            margin: 0 0 24px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .info-icon {
            width: 16px;
            height: 16px;
            color: #6c757d;
            margin-right: 12px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 2px;
        }

        .info-value {
            color: #6c757d;
            font-size: 13px;
        }

        .status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            margin-top: 8px;
        }

        .status-label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
        }

        .status-badge {
            background: #343a40;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
    </style>
@endsection


@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none" aria-label="Page header">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <!-- Page pre-title -->
                        <div class="page-pretitle">Gestion des Bénéficiaires</div>
                        <h2 class="page-title">Profil du Bénéficiaire: {{ $beneficiaire->user->nom ?? 'Bénéficiaire' }}</h2>
                    </div>
                    <!-- Page title actions -->
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('carnet.show', $beneficiaire->carnet->id) }}"
                                class="btn btn-primary d-none d-sm-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-back-up">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M9 14l-4 -4l4 -4" />
                                    <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                                </svg>
                                Retour au Carnet
                            </a>
                            <a href="{{ route('carnet.show', $beneficiaire->carnet->id) }}"
                                class="btn btn-primary d-sm-none btn-icon" aria-label="Retour au Carnet">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-back-up">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M9 14l-4 -4l4 -4" />
                                    <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <div class="row row-cards">
                    <!-- Colonne de gauche: Profil du Bénéficiaire -->
                    <div class="col-md-4">
                        <div class="card" style="max-width: 24rem; margin: 0 auto;">
                            <div class="profile-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h3 class="profile-title">
                                        <svg class="profile-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        {{ $beneficiaire->user->profil }}
                                    </h3>
                                    <span class="code-badge">{{ $beneficiaire->code_beneficiaire }}</span>
                                </div>
                            </div>

                            <div class="profile-body">
                                <!-- Photo de profil -->
                                <div class="profile-avatar"></div>

                                <!-- Nom et informations de base -->
                                <div class="text-center">
                                    <h3 class="profile-name">{{ $beneficiaire->user->nom_complet }}</h3>
                                    <p class="profile-subtitle">{{ $beneficiaire->carnet->numero_carnet }}</p>
                                </div>

                                <!-- Informations détaillées -->
                                <div class="info-item">
                                    <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <div class="info-content">
                                        <div class="info-label">Email:</div>
                                        <div class="info-value">{{ $beneficiaire->user->email }}</div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    <div class="info-content">
                                        <div class="info-label">Téléphone:</div>
                                        <div class="info-value">{{ $beneficiaire->user->telephone }}</div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <div class="info-content">
                                        <div class="info-label">Date de Naissance:</div>
                                        <div class="info-value">{{ $beneficiaire->user->date_naissance }}</div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <div class="info-content">
                                        <div class="info-label">Lieu de Naissance:</div>
                                        <div class="info-value">{{ $beneficiaire->lieu_naissance }}</div>
                                    </div>
                                </div>

                                <!-- Statut de cotisation -->
                                <div class="status-row">
                                    <span class="status-label">Statut de Cotisation:</span>
                                    <span class="status-badge">{{ $beneficiaire->statut_cotisation }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Colonne de droite: Historique des Cotisations et Documents Associés -->
                    <div class="col-md-8">
                        {{-- Historique des Cotisations - Version Blade/Bootstrap/Tabler  --}}
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title d-flex align-items-center gap-2 mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2" />
                                        <path d="M12 3v3m0 12v3" />
                                    </svg>
                                    Historique des Cotisations
                                </h3>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th class="text-muted">Périodicité</th>
                                            <th class="text-muted">Montant</th>
                                            <th class="text-muted">Date Paiement</th>
                                            <th class="text-muted">Date Expiration</th>
                                            <th class="text-muted">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($beneficiaire->cotisations ?? [] as $cotisation)
                                            <tr>
                                                <td>{{ $cotisation->periodicite ?? 'Annuelle' }}</td>
                                                <td>{{ number_format($cotisation->montant ?? 1200, 2) }} XOF</td>
                                                <td>{{ $cotisation->date_paiement ? $cotisation->date_paiement->format('d/m/Y') : '12/06/2025' }}
                                                </td>
                                                <td>{{ $cotisation->date_expiration_calculee ? $cotisation->date_expiration_calculee->format('d/m/Y') : '12/06/2026' }}
                                                </td>
                                                <td>
                                                    @php
                                                        $cotisationStatus = $cotisation->statut ?? 'paye';
                                                        $cotisationBadgeClass =
                                                            $cotisationStatus === 'paye' ? 'bg-dark' : 'bg-danger';
                                                        $cotisationTexte =
                                                            $cotisationStatus === 'paye' ? 'Payé' : 'Impayé';
                                                    @endphp
                                                    <span
                                                        class="badge {{ $cotisationBadgeClass }}">{{ $cotisationTexte }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td>Annuelle</td>
                                                <td>1200.00 XOF</td>
                                                <td>12/06/2025</td>
                                                <td>12/06/2026</td>
                                                <td><span class="badge bg-dark">Payé</span></td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                @if ((!isset($beneficiaire->cotisations) || $beneficiaire->cotisations->isEmpty()) && !isset($defaultData))
                                    <div class="text-center py-4 text-muted">
                                        Aucune cotisation trouvée pour ce bénéficiaire.
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Documents Associés - Version Blade/Bootstrap/Tabler --}}
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title d-flex align-items-center gap-2 mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                        <path d="M9 9l1 0" />
                                        <path d="M9 13l6 0" />
                                        <path d="M9 17l6 0" />
                                    </svg>
                                    Documents Associés
                                </h3>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th class="text-muted">Type de Document</th>
                                            <th class="text-muted">Structure Sanitaire</th>
                                            <th class="text-muted">Date Émission</th>
                                            <th class="text-muted">Date Expiration</th>
                                            <th class="text-muted">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($beneficiaire->documents ?? [] as $document)
                                            <tr>
                                                <td>{{ $document->typeDocument ?? 'Bon de Pharmacie' }}</td>
                                                <td>{{ $document->structure_sanitaire ?? 'N/A' }}</td>
                                                <td>{{ $document->date_emission ? $document->date_emission->format('d/m/Y') : '05/01/2024' }}
                                                </td>
                                                <td>{{ $document->date_expiration ? $document->date_expiration->format('d/m/Y') : '05/07/2024' }}
                                                </td>
                                                <td>
                                                    @php
                                                        $documentStatus = $document->is_actif ?? true;
                                                        $documentBadgeClass = $documentStatus ? 'bg-dark' : 'bg-danger';
                                                        $documentTexte = $documentStatus ? 'Actif' : 'Inactif';
                                                    @endphp
                                                    <span
                                                        class="badge {{ $documentBadgeClass }}">{{ $documentTexte }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td>Bon de Pharmacie</td>
                                                <td>N/A</td>
                                                <td>05/01/2024</td>
                                                <td>05/07/2024</td>
                                                <td><span class="badge bg-dark">Actif</span></td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                @if ((!isset($beneficiaire->documents) || $beneficiaire->documents->isEmpty()) && !isset($defaultData))
                                    <div class="text-center py-4 text-muted">
                                        Aucun document trouvé pour ce bénéficiaire.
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
