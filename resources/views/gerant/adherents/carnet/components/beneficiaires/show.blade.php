@extends('layouts.default-dasbord')

@section('title', 'Profil du Bénéficiaire: ' . ($beneficiaire->user->nom ?? 'Bénéficiaire'))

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
            --white: #ffffff;
        }

        /* Styles généraux */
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
        h6 {
            font-weight: 600;
            color: var(--text-dark);
            letter-spacing: -0.01em;
        }

        .page-pretitle {
            color: var(--text-medium);
            text-transform: uppercase;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        /* Cartes et conteneurs */
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 1.5rem;
            background-color: var(--white);
        }

        .card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            border-bottom: 1px solid var(--border-light);
            padding: 1.25rem 1.5rem;
            background-color: var(--white);
        }

        .card-title {
            color: var(--primary);
            font-size: 1.1rem;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-title .icon {
            color: var(--primary);
        }

        /* Tableaux */
        .table {
            margin-bottom: 0;
            width: 100%;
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
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .table-vcenter td {
            vertical-align: middle;
        }

        .table-responsive {
            padding: 0;
        }

        /* Badges et statuts */
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            border-radius: 0.375rem;
            font-size: 0.75rem;
        }

        .bg-dark {
            background-color: var(--primary) !important;
            color: white;
        }

        .bg-danger {
            background-color: var(--danger) !important;
        }

        /* Boutons */
        .btn {
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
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

        /* Profil du bénéficiaire */
        .profile-card {
            max-width: 100%;
            margin: 0 auto;
            border-radius: 0.75rem;
            background: var(--white);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .profile-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .profile-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .profile-icon {
            width: 1.25rem;
            height: 1.25rem;
            color: var(--primary);
        }

        .code-badge {
            background: var(--primary);
            color: white;
            padding: 0.35rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 500;
            box-shadow: 0 2px 4px rgba(47, 179, 68, 0.2);
        }

        .profile-body {
            padding: 1.5rem;
        }

        .profile-avatar {
            width: 10rem;
            height: 10rem;
            border-radius: 50%;
            background: var(--primary-light);
            border: 3px solid var(--white);
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 2rem;
            font-weight: 600;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .profile-avatar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(47, 179, 68, 0.2) 0%, rgba(47, 179, 68, 0.1) 100%);
        }

        .profile-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 0.25rem;
            text-align: center;
        }

        .profile-subtitle {
            font-size: 0.95rem;
            color: var(--primary);
            margin: 0 0 1.5rem;
            text-align: center;
            font-weight: 500;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.25rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid var(--border-light);
        }

        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .info-icon {
            width: 1.25rem;
            height: 1.25rem;
            color: var(--primary);
            margin-right: 1rem;
            margin-top: 0.25rem;
            flex-shrink: 0;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
            font-size: 0.9rem;
        }

        .info-value {
            color: var(--text-medium);
            font-size: 0.95rem;
        }

        .status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1.25rem;
            border-top: 1px solid var(--border-light);
            margin-top: 1.25rem;
        }

        .status-label {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .status-badge {
            background: var(--primary);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.8rem;
            font-weight: 500;
            box-shadow: 0 2px 4px rgba(47, 179, 68, 0.2);
            text-transform: capitalize;
        }

        /* Message vide */
        .empty-state {
            padding: 2rem;
            text-align: center;
        }

        .empty-state-icon {
            width: 3rem;
            height: 3rem;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--primary-light);
            color: var(--primary);
            border-radius: 50%;
        }

        .empty-state-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .empty-state-subtitle {
            color: var(--text-medium);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .profile-card {
                margin-bottom: 1.5rem;
            }

            .table th,
            .table td {
                padding: 0.75rem;
            }

            .profile-avatar {
                width: 5rem;
                height: 5rem;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            animation: fadeIn 0.3s ease-out;
        }

        /* Effets de survol */
        tr:hover {
            background-color: rgba(47, 179, 68, 0.02);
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
                        <div class="card profile-card">
                            <div class="profile-header">
                                <div class="profile-title">
                                    <svg class="profile-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    {{ $beneficiaire->user->profil ?? 'Bénéficiaire' }}
                                </div>
                                <span class="code-badge">{{ $beneficiaire->code_beneficiaire ?? 'BEN-001' }}</span>
                            </div>
                            <div class="profile-body">
                                <!-- Photo de profil -->
                                <div class="profile-avatar">
                                    @php
                                        $initials = 'BN';
                                        $photo = $beneficiaire->photoProfil ?? null;

                                        if (isset($beneficiaire->user->nom_complet)) {
                                            $nameParts = explode(' ', $beneficiaire->user->nom_complet);
                                            if (count($nameParts) >= 2) {
                                                $initials = strtoupper(
                                                    substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1),
                                                );
                                            } else {
                                                $initials = strtoupper(substr($beneficiaire->user->nom_complet, 0, 2));
                                            }
                                        }
                                    @endphp

                                    @if ($photo)
                                        <img src="{{ asset('storage/' . $photo) }}" alt="Photo de profil">
                                    @else
                                        <div class="avatar bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px;">
                                            {{ $initials }}
                                        </div>
                                    @endif

                                </div>

                                <!-- Nom et informations de base -->
                                <div class="text-center">
                                    <h3 class="profile-name">{{ $beneficiaire->user->nom_complet ?? 'Nom du Bénéficiaire' }}
                                    </h3>
                                    <p class="profile-subtitle">{{ $beneficiaire->carnet->numero_carnet ?? 'CMU2024001' }}
                                    </p>
                                </div>

                                <!-- Informations détaillées -->
                                <div class="info-item">
                                    <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <div class="info-content">
                                        <div class="info-label">Email:</div>
                                        <div class="info-value">{{ $beneficiaire->user->email ?? 'email@example.com' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    <div class="info-content">
                                        <div class="info-label">Téléphone:</div>
                                        <div class="info-value">{{ $beneficiaire->user->telephone ?? '+221 77 123 45 67' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <div class="info-content">
                                        <div class="info-label">Date de Naissance:</div>
                                        <div class="info-value">{{ $beneficiaire->user->date_naissance ?? '01/01/1990' }}
                                        </div>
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
                                        <div class="info-value">{{ $beneficiaire->lieu_naissance ?? 'Dakar' }}</div>
                                    </div>
                                </div>

                                <!-- Statut de cotisation -->
                                <div class="status-row">
                                    <span class="status-label">Statut de Cotisation:</span>
                                    <span class="status-badge">{{ $beneficiaire->statut_cotisation ?? 'Actif' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Colonne de droite: Historique des Cotisations et Documents Associés -->
                    <div class="col-md-8">
                        {{-- Historique des Cotisations - Version Blade/Bootstrap/Tabler  --}}
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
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
                                            <th>Périodicité</th>
                                            <th>Montant</th>
                                            <th>Date Paiement</th>
                                            <th>Date Expiration</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($beneficiaire->cotisations ?? [] as $cotisation)
                                            <tr>
                                                <td class="fw-bold">{{ $cotisation->periodicite ?? 'Annuelle' }}</td>
                                                <td class="fw-bold">{{ number_format($cotisation->montant ?? 1200, 2) }}
                                                    XOF</td>
                                                <td class="fw-bold">
                                                    {{ $cotisation->date_paiement ? $cotisation->date_paiement->format('d/m/Y') : '12/06/2025' }}
                                                </td>
                                                <td class="fw-bold">
                                                    {{ $cotisation->date_expiration_calculee ? $cotisation->date_expiration_calculee->format('d/m/Y') : '12/06/2026' }}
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
                                                <td colspan="7" class="text-center text-muted py-3">
                                                    Aucun Cotisation disponible.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                @if ((!isset($beneficiaire->cotisations) || $beneficiaire->cotisations->isEmpty()) && !isset($defaultData))
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path
                                                    d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2">
                                                </path>
                                                <path d="M12 3v3m0 12v3"></path>
                                            </svg>
                                        </div>
                                        <p class="empty-state-title">Aucune cotisation trouvée</p>
                                        <p class="empty-state-subtitle">Aucune cotisation n'a été enregistrée pour ce
                                            bénéficiaire.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Documents Associés - Version Blade/Bootstrap/Tabler --}}
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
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
                                            <th>Type de Document</th>
                                            <th>Structure Sanitaire</th>
                                            <th>Date Émission</th>
                                            <th>Date Expiration</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($beneficiaire->documents ?? [] as $document)
                                            <tr>
                                                <td class="fw-bold">{{ $document->typeDocument ?? 'Bon de Pharmacie' }}
                                                </td>
                                                <td class="fw-bold">{{ $document->structure_sanitaire ?? 'N/A' }}</td>
                                                <td class="fw-bold">
                                                    {{ $document->date_emission ? $document->date_emission->format('d/m/Y') : '05/01/2024' }}
                                                </td>
                                                <td class="fw-bold">
                                                    {{ $document->date_expiration ? $document->date_expiration->format('d/m/Y') : '05/07/2024' }}
                                                </td>
                                                <td class="fw-bold">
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
                                                <td colspan="7" class="text-center text-muted py-3">
                                                    Aucun Documents disponible.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                @if ((!isset($beneficiaire->documents) || $beneficiaire->documents->isEmpty()) && !isset($defaultData))
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
                                                <path
                                                    d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z">
                                                </path>
                                                <path d="M9 9l1 0"></path>
                                                <path d="M9 13l6 0"></path>
                                                <path d="M9 17l6 0"></path>
                                            </svg>
                                        </div>
                                        <p class="empty-state-title">Aucun document trouvé</p>
                                        <p class="empty-state-subtitle">Aucun document n'a été associé à ce bénéficiaire.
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
