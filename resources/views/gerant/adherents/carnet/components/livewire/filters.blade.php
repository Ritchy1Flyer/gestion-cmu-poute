@if ($showFilters)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Filtres avancés</h3>
                    <div class="card-actions">
                        <button class="btn btn-sm btn-outline-secondary" wire:click="resetAllFilters">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                            </svg>
                            Réinitialiser
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Statut du carnet -->
                        <div class="col-md-3">
                            <label class="form-label">Statut</label>
                            <select class="form-select" wire:model.live="filterStatus">
                                <option value="">Tous les statuts</option>
                                <option value="active">Actif</option>
                                <option value="expired">Expiré</option>
                                <option value="expiring_soon">Expire bientôt</option>
                                <option value="suspended">Suspendu</option>
                            </select>
                        </div>

                        <!-- Nombre de bénéficiaires -->
                        <div class="col-md-3">
                            <label class="form-label">Nombre de bénéficiaires</label>
                            <select class="form-select" wire:model.live="filterBeneficiaires">
                                <option value="">Tous</option>
                                <option value="1-2">1-2 bénéficiaires</option>
                                <option value="3-5">3-5 bénéficiaires</option>
                                <option value="6+">6+ bénéficiaires</option>
                            </select>
                        </div>

                        <!-- Date de création -->
                        <div class="col-md-3">
                            <label class="form-label">Créé depuis</label>
                            <input type="date" class="form-control" wire:model.live="filterDateFrom">
                        </div>

                        <!-- Date d'expiration -->
                        <div class="col-md-3">
                            <label class="form-label">Expire avant</label>
                            <input type="date" class="form-control" wire:model.live="filterDateTo">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <button class="btn btn-outline-info me-2" wire:click="saveCurrentFilters">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                    <polyline points="17,21 17,13 7,13 7,21"></polyline>
                                    <polyline points="7,3 7,8 15,8"></polyline>
                                </svg>
                                Sauvegarder les filtres
                            </button>

                            <span class="text-muted">
                                {{ $carnets->total() }} carnet(s) trouvé(s)
                                @if ($filterStatus || $filterBeneficiaires || $filterDateFrom || $filterDateTo)
                                    avec les filtres appliqués
                                @endif
                            </span>

                            <!-- Indicateur de chargement -->
                            <div wire:loading class="spinner-border spinner-border-sm ms-2" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
