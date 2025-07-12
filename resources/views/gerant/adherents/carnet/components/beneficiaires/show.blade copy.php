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
                    <div class="card" style="max-width: 24rem; margin: 0 auto;">
                        <div class="card-header pb-2">
                            <div class="d-flex align-items-center justify-content-between">
                                <h3 class="card-title d-flex align-items-center gap-2 mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                    </svg>
                                    Profil du Beneficiaire
                                </h3>
                                <span class="badge bg-primary">
                                    Code: {{ $beneficiaire->code_beneficiaire ?? 'CODEBENEF1' }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            {{-- Photo de profil --}}
                            <div class="mb-4">
                                <div class="avatar avatar-xl mx-auto mb-3" style="width: 96px; height: 96px;">
                                    @if ($beneficiaire->photoProfil ?? false)
                                        <img src="{{ asset('storage/' . $beneficiaire->photoProfil) }}"
                                            alt="Photo de profil" class="avatar-img rounded-circle">
                                    @else
                                        <div class="avatar-img rounded-circle bg-light border border-2"
                                            style="width: 96px; height: 96px;"></div>
                                    @endif
                                </div>
                            </div>

                            {{-- Nom et informations de base --}}
                            <div class="mb-4">
                                <h3 class="mb-1 text-dark">
                                    {{ $beneficiaire->user->nom ?? 'BeneficiaireNom1' }}
                                    {{ $beneficiaire->user->prenom ?? 'BeneficiairePrenom1' }}
                                </h3>
                                <p class="text-muted mb-0">
                                    Bénéficiaire du carnet {{ $beneficiaire->carnet->numero_carnet ?? 'carnet-001' }}
                                </p>
                            </div>

                            {{-- Informations détaillées --}}
                            <div class="text-start">
                                <div class="d-flex align-items-start gap-3 mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted mt-1" width="20"
                                        height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                        <path d="M3 7l9 6l9 -6" />
                                    </svg>
                                    <div>
                                        <div class="small fw-medium">Email:</div>
                                        <div class="small text-muted">
                                            {{ $beneficiaire->user->email ?? 'benef1@example.com' }}</div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3 mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted mt-1" width="20"
                                        height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                    </svg>
                                    <div>
                                        <div class="small fw-medium">Téléphone:</div>
                                        <div class="small text-muted">{{ $beneficiaire->telephone ?? '0600000001' }}</div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3 mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted mt-1" width="20"
                                        height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                                        <path d="M16 3v4" />
                                        <path d="M8 3v4" />
                                        <path d="M4 11h16" />
                                        <path d="M11 15h1" />
                                        <path d="M12 15v3" />
                                    </svg>
                                    <div>
                                        <div class="small fw-medium">Date de Naissance:</div>
                                        <div class="small text-muted">
                                            {{ $beneficiaire->user->date_naissance ? $beneficiaire->user->date_naissance->format('d/m/Y') : '01/01/1990' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3 mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted mt-1" width="20"
                                        height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                        <path
                                            d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" />
                                    </svg>
                                    <div>
                                        <div class="small fw-medium">Lieu de Naissance:</div>
                                        <div class="small text-muted">{{ $beneficiaire->lieu_naissance ?? 'Ville1' }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Statut de cotisation --}}
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <span class="small fw-medium">Statut de Cotisation:</span>
                                @php
                                    $statutCotisation = $beneficiaire->statut_cotisation ?? 'paye';
                                    $badgeClass = $statutCotisation === 'paye' ? 'bg-success' : 'bg-danger';
                                    $statutTexte = $statutCotisation === 'paye' ? 'Payé' : 'Impayé';
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $statutTexte }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="profile-card">
                        <div class="profile-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <h3 class="profile-title">
                                    <svg class="profile-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Profil de l'Élève
                                </h3>
                                <span class="code-badge">Code: CODEBENEF1</span>
                            </div>
                        </div>

                        <div class="profile-body">
                            <!-- Photo de profil -->
                            <div class="profile-avatar"></div>

                            <!-- Nom et informations de base -->
                            <div class="text-center">
                                <h3 class="profile-name">BeneficiaireNom1 BeneficiairePrenom1</h3>
                                <p class="profile-subtitle">Bénéficiaire du carnet carnet-001</p>
                            </div>

                            <!-- Informations détaillées -->
                            <div class="info-item">
                                <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <div class="info-content">
                                    <div class="info-label">Email:</div>
                                    <div class="info-value">benef1@example.com</div>
                                </div>
                            </div>

                            <div class="info-item">
                                <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <div class="info-content">
                                    <div class="info-label">Téléphone:</div>
                                    <div class="info-value">0600000001</div>
                                </div>
                            </div>

                            <div class="info-item">
                                <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <div class="info-content">
                                    <div class="info-label">Date de Naissance:</div>
                                    <div class="info-value">01/01/1990</div>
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
                                    <div class="info-value">Ville1</div>
                                </div>
                            </div>

                            <!-- Statut de cotisation -->
                            <div class="status-row">
                                <span class="status-label">Statut de Cotisation:</span>
                                <span class="status-badge">Payé</span>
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
