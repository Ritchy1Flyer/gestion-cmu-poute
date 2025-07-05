<div class="page-header d-print-none" aria-label="Page header">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="icon me-1">
                        <rect width="20" height="14" x="2" y="5" rx="2" />
                        <line x1="2" x2="22" y1="10" y2="10" />
                    </svg>
                    Gestion des Carnets
                </div>
                <h2 class="page-title">
                    Carnets CMU
                    <span class="badge bg-primary ms-2">{{ $carnets->total() }}</span>
                </h2>
                <div class="text-secondary mt-1">
                    <span>{{ $carnets->firstItem() ?? 0 }}-{{ $carnets->lastItem() ?? 0 }}</span>
                    sur {{ $carnets->total() }} carnets
                </div>
            </div>

            <!-- Page title actions -->
            <div class="col-auto ms-auto d-print-none">
                <div class="d-flex gap-2">
                    <!-- Recherche rapide -->
                    <div class="input-group input-group-flat position-relative">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                        </span>
                        <input type="text" class="form-control" wire:model.live.debounce.300ms="quickSearch"
                            placeholder="Rechercher un carnet..." autocomplete="off">
                        <span class="input-group-text">
                            <kbd>Ctrl+K</kbd>
                        </span>

                        <!-- Suggestions de recherche -->
                        @if ($showSuggestions && count($suggestions) > 0)
                            <div class="dropdown-menu show position-absolute w-100" style="top: 100%; z-index: 1000;">
                                @foreach ($suggestions as $suggestion)
                                    <button class="dropdown-item"
                                        wire:click="selectSuggestion({{ json_encode($suggestion) }})">
                                        <strong>{{ $suggestion['text'] }}</strong><br>
                                        <small class="text-muted">{{ $suggestion['numero'] }}</small>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Bouton filtres -->
                    <button class="btn btn-outline-primary" wire:click="toggleFiltersPanel">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon">
                            <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46" />
                        </svg>
                        Filtres
                        @if ($filterStatus || $filterBeneficiaires || $filterDateFrom || $filterDateTo)
                            <span
                                class="badge bg-red ms-1">{{ collect([$filterStatus, $filterBeneficiaires, $filterDateFrom, $filterDateTo])->filter()->count() }}</span>
                        @endif
                    </button>

                    <!-- Actions en lot -->
                    @if (count($selectedIds) > 0)
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                                    <path d="M9 12l2 2 4-4"></path>
                                </svg>
                                Actions ({{ count($selectedIds) }})
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#" wire:click="bulkAction('extend')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                        <path d="M8 2v4"></path>
                                        <path d="M16 2v4"></path>
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2">
                                        </rect>
                                        <path d="M3 10h18"></path>
                                    </svg>
                                    Prolonger de 12 mois
                                </a>
                                <a class="dropdown-item" href="#" wire:click="bulkAction('export')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7,10 12,15 17,10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                    Exporter la sélection
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="#" wire:click="bulkAction('delete')"
                                    wire:confirm="Êtes-vous sûr de vouloir supprimer les carnets sélectionnés ?">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                        <polyline points="3,6 5,6 21,6"></polyline>
                                        <path
                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                        </path>
                                    </svg>
                                    Supprimer la sélection
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
