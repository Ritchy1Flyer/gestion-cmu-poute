<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46 22,3"></polygon>
            </svg>
            Filtres et Recherche
        </h3>
        <div class="card-actions">
            <button class="btn btn-sm btn-outline-secondary" wire:click="resetAllFilters">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon me-1">
                    <polyline points="1,4 1,10 7,10"></polyline>
                    <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                </svg>
                Réinitialiser
            </button>
        </div>
    </div>

    <div class="card-body">
        <div class="row g-3">
            <!-- Recherche principale -->
            <div class="col-md-4">
                <label class="form-label">Recherche Globale</label>
                <div class="input-group position-relative">
                    <span class="input-group-text">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </span>
                    <input type="text" class="form-control" wire:model.live.debounce.300ms="globalSearch"
                        placeholder="Nom, prénom, email, téléphone..." autocomplete="off">
                    @if ($globalSearch)
                        <button class="btn btn-outline-secondary" type="button" wire:click="clearSearch">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    @endif

                    <!-- Suggestions de recherche -->
                    @if ($showSuggestions && count($suggestions) > 0)
                        <div class="dropdown-menu show position-absolute w-100" style="top: 100%; z-index: 1000;">
                            @foreach ($suggestions as $suggestion)
                                <button class="dropdown-item"
                                    wire:click="selectSuggestion({{ json_encode($suggestion) }})">
                                    <strong>{{ $suggestion['name'] }}</strong><br>
                                    <small class="text-muted">{{ $suggestion['email'] }} -
                                        {{ $suggestion['telephone'] }}</small>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Filtre par statut -->
            <div class="col-md-2">
                <label class="form-label">Statut</label>
                <select class="form-select" wire:model.live="statusFilter">
                    <option value="">Tous</option>
                    <option value="active">Actif</option>
                    <option value="inactive">Inactif</option>
                    <option value="pending">En attente</option>
                    <option value="suspended">Suspendu</option>
                </select>
            </div>

            <!-- Filtre par type de carnet -->
            <div class="col-md-2">
                <label class="form-label">Type de Carnet</label>
                <select class="form-select" wire:model.live="carnetTypeFilter">
                    <option value="">Tous</option>
                    @foreach ($typeCarnet as $type)
                        <option value="{{ $type->value }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filtre par période -->
            <div class="col-md-2">
                <label class="form-label">Date d'inscription</label>
                <input type="date" class="form-control" wire:model.live="dateFrom" placeholder="Du">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <input type="date" class="form-control" wire:model.live="dateTo" placeholder="Au">
            </div>
        </div>

        <div class="row g-3 mt-2">
            <!-- Filtre par âge -->
            <div class="col-md-2">
                <label class="form-label">Âge minimum</label>
                <input type="number" class="form-control" wire:model.live.debounce.500ms="ageMin" placeholder="18"
                    min="0" max="120">
            </div>
            <div class="col-md-2">
                <label class="form-label">Âge maximum</label>
                <input type="number" class="form-control" wire:model.live.debounce.500ms="ageMax" placeholder="65"
                    min="0" max="120">
            </div>

            <!-- Nombre d'éléments par page -->
            <div class="col-md-2">
                <label class="form-label">Éléments par page</label>
                <select class="form-select" wire:model.live="perPage">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="col-md-6 d-flex align-items-end">
                <button type="button" class="btn btn-outline-info me-2" wire:click="saveCurrentFilters">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon me-1">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17,21 17,13 7,13 7,21"></polyline>
                        <polyline points="7,3 7,8 15,8"></polyline>
                    </svg>
                    Sauvegarder
                </button>

                <!-- Indicateur de chargement -->
                <div wire:loading class="spinner-border spinner-border-sm ms-2" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
            </div>
        </div>
    </div>
</div>
