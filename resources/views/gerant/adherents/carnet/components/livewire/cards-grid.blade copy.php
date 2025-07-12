{{-- <div class="row row-cards">
    @if (count($selectedIds) > 0)
        <div class="col-12 mb-3">
            <div class="alert alert-info d-flex align-items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon me-2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <div class="flex-grow-1">
                    <strong>{{ count($selectedIds) }}</strong> carnet(s) sélectionné(s)
                </div>
                <button class="btn btn-sm btn-outline-secondary" wire:click="$set('selectedIds', [])">
                    Désélectionner tout
                </button>
            </div>
        </div>
    @endif

    @forelse ($carnets as $carnet)
        <div class="col-md-6 col-lg-4">
            <div class="card {{ in_array($carnet->id, $selectedIds) ? 'border-primary' : '' }}">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <input class="form-check-input me-2" type="checkbox" value="{{ $carnet->id }}"
                            wire:model.live="selectedIds">
                        <h3 class="card-title flex-grow-1">{{ $carnet->numero_carnet }}</h3>
                    </div>
                </div>

                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        @if ($carnet->adherent->photoProfil)
                            <span class="avatar avatar-md me-3"
                                style="background-image: url('{{ Storage::url($carnet->adherent->photoProfil) }}')"></span>
                        @else
                            <span class="avatar avatar-md me-3">
                                {{ substr($carnet->adherent->user->nom, 0, 1) }}{{ substr($carnet->adherent->user->prenom, 0, 1) }}
                            </span>
                        @endif
                        <div>
                            <div class="font-weight-medium">
                                {{ $carnet->adherent->user->nom }}
                                {{ $carnet->adherent->user->prenom }}
                            </div>
                            <div class="text-muted small">Adhérent principal</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="text-muted small">Bénéficiaires</div>
                            <div class="h4 mb-0">{{ $carnet->adherents_count }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Statut</div>
                            <div>
                                @if ($carnet->date_expiration > now())
                                    @if ($carnet->date_expiration <= now()->addDays(30))
                                        <span class="badge bg-warning">Expire bientôt</span>
                                    @else
                                        <span class="badge bg-success">Actif</span>
                                    @endif
                                @else
                                    <span class="badge bg-danger">Expiré</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-muted small">
                                Créé le {{ $carnet->date_creation->format('d/m/Y') }}
                            </div>
                            <div class="text-muted small">
                                Expire le {{ $carnet->date_expiration->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('carnet.show', $carnet->id) }}" class="btn btn-sm btn-primary">
                                Voir
                            </a>
                        </div>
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
</div> --}}

{{-- resources/views/components/carnet-overview.blade.php --}}
{{-- resources/views/components/carnet-overview.blade.php --}}
<div class="card carnet-overview-card" style="width: 420px; min-height: 380px;">
    <div class="card-header border-0 pb-3">
        <div class="d-flex align-items-center justify-content-between w-100">
            <div class="d-flex align-items-center">
                <div class="carnet-icon me-2"></div>
                <h3 class="card-title mb-0" style="font-size: 18px; font-weight: 600;">Aperçu du Carnet</h3>
            </div>
            <span class="badge bg-success px-3 py-2" style="font-size: 13px;">Actif</span>
        </div>
    </div>

    <div class="card-body pt-3 pb-4">
        {{-- Numéro et Type de Carnet --}}
        <div class="row mb-4">
            <div class="col-6">
                <div class="carnet-info-label">Numéro de Carnet</div>
                <div class="carnet-info-value">{{ $numeroCarnet ?? 'CARNET-001-XYZ' }}</div>
            </div>
            <div class="col-6">
                <div class="carnet-info-label">Type de Carnet</div>
                <div class="carnet-info-value">{{ $typeCarnet ?? 'Familial' }}</div>
            </div>
        </div>

        {{-- Dates --}}
        <div class="row mb-4">
            <div class="col-6">
                <div class="d-flex align-items-center mb-2">
                    <svg class="carnet-date-icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <span class="carnet-date-label">Créé le:</span>
                </div>
                <div class="carnet-date-value">{{ $dateCreation ?? '01/01/2023' }}</div>
            </div>
            <div class="col-6">
                <div class="d-flex align-items-center mb-2">
                    <svg class="carnet-date-icon me-2" style="color: #10b981;" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22,4 12,14.01 9,11.01"></polyline>
                    </svg>
                    <span class="carnet-date-label">Expire le:</span>
                </div>
                <div class="carnet-date-value">{{ $dateExpiration ?? '31/12/2025' }}</div>
            </div>
        </div>

        {{-- Bénéficiaires --}}
        <div class="mb-4">
            <div class="d-flex align-items-center mb-3">
                <svg class="carnet-beneficiaires-icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <span class="carnet-beneficiaires-label">Bénéficiaires:</span>
                <span class="carnet-beneficiaires-count ms-auto">{{ $beneficiaires ?? 5 }} /
                    {{ $maxBeneficiaires ?? 18 }}</span>
            </div>
            <div class="carnet-progress-container">
                <div class="carnet-progress-bar"
                    style="width: {{ (($beneficiaires ?? 5) / ($maxBeneficiaires ?? 18)) * 100 }}%;"></div>
            </div>
        </div>

        {{-- Total Cotisations --}}
        <div class="carnet-cotisations-section">
            <div class="d-flex align-items-center">
                <svg class="carnet-cotisations-icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
                <span class="carnet-cotisations-label">Total Cotisations:</span>
            </div>
            <span class="carnet-cotisations-amount">{{ number_format($totalCotisations ?? 4800, 2) }} XOF</span>
        </div>
    </div>
</div>

<style>
    .carnet-overview-card {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }

    .carnet-icon {
        width: 24px;
        height: 24px;
        background-color: #374151;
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
        background-color: #374151;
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
        background-color: #374151;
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
        color: #111827;
    }
</style>
