@if ($showFilters)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card livewire-dropdown-fix">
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
                        <!-- Filtre par carnet avec fix -->
                        <div class="col-md-4">
                            <label class="form-label">Carnet</label>
                            <div class="dropdown livewire-dropdown-fix">
                                <select class="form-select" wire:model.live="filterCarnet" data-bs-auto-close="outside">
                                    <option value="">Tous les carnets</option>
                                    @foreach ($carnets as $carnet)
                                        <option value="{{ $carnet->id }}">
                                            {{ $carnet->numero_carnet }} - {{ $carnet->adherentPrincipal->user->nom }}
                                            {{ $carnet->adherentPrincipal->user->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Date d'inscription -->
                        <div class="col-md-2">
                            <label class="form-label">Inscrit depuis</label>
                            <input type="date" class="form-control" wire:model.live="filterDateFrom">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Inscrit avant</label>
                            <input type="date" class="form-control" wire:model.live="filterDateTo">
                        </div>

                        <!-- Âge -->
                        <div class="col-md-2">
                            <label class="form-label">Âge minimum</label>
                            <input type="number" class="form-control" wire:model.live.debounce.500ms="filterAgeMin"
                                placeholder="18" min="0" max="120">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Âge maximum</label>
                            <input type="number" class="form-control" wire:model.live.debounce.500ms="filterAgeMax"
                                placeholder="65" min="0" max="120">
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <!-- Lieu de naissance -->
                        <div class="col-md-4">
                            <label class="form-label">Lieu de naissance</label>
                            <input type="text" class="form-control"
                                wire:model.live.debounce.500ms="filterLieuNaissance" placeholder="Filtrer par lieu...">
                        </div>

                        <!-- Éléments par page -->
                        <div class="col-md-2">
                            <label class="form-label">Éléments par page</label>
                            <select class="form-select" wire:model.live="perPage">
                                <option value="15">15</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>

                        <div class="col-md-6 d-flex align-items-end">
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
                                {{ $beneficiaires->total() }} bénéficiaire(s) trouvé(s)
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
