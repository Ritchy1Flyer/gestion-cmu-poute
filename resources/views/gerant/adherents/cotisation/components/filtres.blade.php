{{-- Filtres avancés --}}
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
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                                <path d="M3 3v5h5"></path>
                            </svg>
                            Réinitialiser
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    {{-- Première ligne de filtres --}}
                    <div class="row g-3">
                        {{-- Barre de recherche déplacée ici --}}
                        <div class="col-md-4">
                            <label class="form-label">Recherche globale</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <path d="M21 21l-4.35-4.35"></path>
                                    </svg>
                                </span>
                                <input type="text" class="form-control" placeholder="Nom, prénom, email, code..."
                                    wire:model.live.debounce.300ms="search">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Carnet</label>
                            <select class="form-select" wire:model.live="filterCarnet">
                                <option value="">Tous les carnets</option>
                                @foreach ($carnets as $carnet)
                                    <option value="{{ $carnet->id }}">
                                        {{ $carnet->numero_carnet }} - {{ $carnet->adherentPrincipal->user->nom }}
                                        {{ $carnet->adherentPrincipal->user->prenom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Périodicité</label>
                            <select class="form-select" wire:model.live="filterPeriodicite">
                                <option value="">Toutes les périodicités</option>
                                @foreach ($periodicites as $periodicite)
                                    <option value="{{ $periodicite->value }}">{{ $periodicite->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Deuxième ligne de filtres --}}
                    <div class="row g-3 mt-2">
                        <div class="col-md-3">
                            <label class="form-label">Statut</label>
                            <select class="form-select" wire:model.live="filterStatut">
                                <option value="">Tous les statuts</option>
                                <option value="paye">Payé</option>
                                <option value="expire">Expiré</option>
                                <option value="aucune">Aucune cotisation</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Date de paiement (depuis)</label>
                            <input type="date" class="form-control" wire:model.live="filterDateFrom">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Date de paiement (jusqu'à)</label>
                            <input type="date" class="form-control" wire:model.live="filterDateTo">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Éléments par page</label>
                            <select class="form-select" wire:model.live="perPage">
                                <option value="15">15</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>

                    {{-- Informations et indicateur de chargement --}}
                    <div class="row mt-3">
                        <div class="col-12 d-flex align-items-center justify-content-between">
                            <span class="text-muted">
                                <strong>{{ $adherents->total() }}</strong> adhérent(s) trouvé(s)
                                @if ($selectedIds && count($selectedIds) > 0)
                                    - <strong>{{ count($selectedIds) }}</strong> sélectionné(s)
                                @endif
                            </span>
                            <div wire:loading class="d-flex align-items-center">
                                <div class="spinner-border spinner-border-sm me-2" role="status">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                                <span class="text-muted">Chargement...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
