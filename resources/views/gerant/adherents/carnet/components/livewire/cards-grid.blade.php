<div class="row g-4">
    @forelse ($carnets as $carnet)
        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
            <div class="card carnet-overview-card" style="width: 100%; min-height: 380px;">
                <div class="card-header border-0 pb-3">
                    <div class="d-flex align-items-center justify-content-between w-100">
                        <div class="d-flex align-items-center">
                            <div class="carnet-icon me-2"></div>
                            <h3 class="card-title mb-0" style="font-size: 18px; font-weight: 600;">
                                {{ $carnet->adherent->user->nom_complet }}
                            </h3>
                        </div>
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
                </div>

                <div class="card-body pt-3 pb-4">
                    {{-- Numéro et Type de Carnet --}}
                    <div class="row mb-4">
                        <div class="col-6">
                            <div class="carnet-info-label">Numéro de Carnet</div>
                            <div class="carnet-info-value">{{ $carnet->numero_carnet ?? 'CARNET-001-XYZ' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="carnet-info-label">Type de Carnet</div>
                            <div class="carnet-info-value">{{ $carnet->type_carnet ?? 'Familial' }}</div>
                        </div>
                    </div>

                    {{-- Dates --}}
                    <div class="row mb-4">
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-2">
                                <svg class="carnet-date-icon me-2" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <span class="carnet-date-label">Créé le:</span>
                            </div>
                            <div class="carnet-date-value">
                                {{ $carnet->date_creation->format('d/m/Y') ?? '01/01/2023' }}
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-2">
                                <svg class="carnet-date-icon me-2" style="color: #10b981;"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22,4 12,14.01 9,11.01"></polyline>
                                </svg>
                                <span class="carnet-date-label">Expire le:</span>
                            </div>
                            <div class="carnet-date-value">
                                {{ $carnet->date_expiration->format('d/m/Y') ?? '31/12/2025' }}</div>
                        </div>
                    </div>

                    {{-- Bénéficiaires --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <svg class="carnet-beneficiaires-icon me-2" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            <a href="{{ route('carnet.show', $carnet->id) }}"><span
                                    class="carnet-beneficiaires-label">Bénéficiaires:</span></a>
                            <span class="carnet-beneficiaires-count ms-auto">{{ $carnet->nombre_beneficiaires ?? 5 }}
                                /
                                {{ 18 }}</span>
                        </div>
                        <div class="carnet-progress-container">
                            <div class="carnet-progress-bar"
                                style="width: {{ (($carnet->nombre_beneficiaires ?? 5) / 18) * 100 }}%;"></div>
                        </div>
                    </div>

                    {{-- Total Cotisations --}}
                    <div class="carnet-cotisations-section">
                        <div class="d-flex align-items-center">
                            <svg class="carnet-cotisations-icon me-2" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <span class="carnet-cotisations-label">Total Cotisations:</span>
                        </div>
                        <span
                            class="carnet-cotisations-amount">{{ number_format($carnet->montant_total_cotisations ?? 4800, 2) }}
                            XOF</span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="empty">
                <div class="empty-img">
                    <svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round"
                        stroke-linejoin="round" class="icon">
                        <rect width="20" height="14" x="2" y="5" rx="2" />
                        <line x1="2" x2="22" y1="10" y2="10" />
                    </svg>
                </div>
                <p class="empty-title">Aucun carnet trouvé</p>
                <p class="empty-subtitle text-secondary">
                    Il n'y a actuellement aucun carnet correspondant à vos critères de recherche.
                </p>
                <div class="empty-action">
                    <button class="btn btn-primary" wire:click="resetAllFilters">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-1">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                            <path d="M3 3v5h5" />
                        </svg>
                        Réinitialiser les filtres
                    </button>
                </div>
            </div>
        </div>
    @endforelse
</div>

<style>
    .carnet-overview-card {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        height: 100%;
    }

    .carnet-icon {
        width: 24px;
        height: 24px;
        background-color: #2fb344;
        border-radius: 4px;
        position: relative;
        display: inline-block;
    }

    .carnet-icon::after {
        content: '';
        position: absolute;
        top: 4px;
        left: 4px;
        width: 16px;
        height: 12px;
        background-color: white;
        border-radius: 2px;
    }

    .carnet-icon::before {
        content: '';
        position: absolute;
        top: 7px;
        left: 7px;
        width: 10px;
        height: 6px;
        background-color: #2fb344;
        border-radius: 1px;
        z-index: 1;
    }

    .carnet-info-label {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 4px;
        line-height: 1.3;
    }

    .carnet-info-value {
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        line-height: 1.3;
    }

    .carnet-date-icon {
        width: 16px;
        height: 16px;
        color: #6b7280;
    }

    .carnet-date-label {
        font-size: 13px;
        color: #6b7280;
    }

    .carnet-date-value {
        font-size: 14px;
        font-weight: 500;
        color: #374151;
        line-height: 1.3;
    }

    .carnet-beneficiaires-icon {
        width: 16px;
        height: 16px;
        color: #6b7280;
    }

    .carnet-beneficiaires-label {
        font-size: 13px;
        color: #6b7280;
    }

    .carnet-beneficiaires-count {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
    }

    .carnet-progress-container {
        height: 8px;
        background-color: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
    }

    .carnet-progress-bar {
        height: 100%;
        background-color: #2fb344;
        border-radius: 4px;
        transition: width 0.3s ease;
    }

    .carnet-cotisations-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 16px;
        border-top: 1px solid #e5e7eb;
    }

    .carnet-cotisations-icon {
        width: 16px;
        height: 16px;
        color: #6b7280;
    }

    .carnet-cotisations-label {
        font-size: 13px;
        color: #6b7280;
    }

    .carnet-cotisations-amount {
        font-size: 16px;
        font-weight: 700;
        color: #2fb344;
    }
</style>
