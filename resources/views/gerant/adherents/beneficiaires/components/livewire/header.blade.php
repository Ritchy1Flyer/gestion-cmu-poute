<div class="page-header d-print-none" aria-label="Page header">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Vue Globale</div>
                <h2 class="page-title">
                    Gestion des comptes bénéficiaires
                    <span class="badge bg-primary ms-2">{{ $beneficiaires->total() }}</span>
                </h2>
                <div class="text-secondary mt-1">
                    <span>{{ $beneficiaires->firstItem() ?? 0 }}-{{ $beneficiaires->lastItem() ?? 0 }}</span>
                    sur {{ $beneficiaires->total() }} bénéficiaires
                </div>
            </div>

            <!-- Page title actions -->
            <div class="col-auto ms-auto d-print-none">
                <div class="d-flex gap-2">
                    <!-- Recherche rapide avec fix -->
                    <div class="input-group input-group-flat position-relative livewire-dropdown-fix">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                        </span>
                        <input type="text" class="form-control" wire:model.live.debounce.300ms="globalSearch"
                            placeholder="Rechercher un bénéficiaire..." autocomplete="off">
                        <span class="input-group-text">
                            <kbd>Ctrl+K</kbd>
                        </span>

                        <!-- Suggestions de recherche avec fix -->
                        @if ($showSuggestions && count($suggestions) > 0)
                            <div class="dropdown-menu show"
                                style="position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; max-height: 250px; overflow-y: auto;">
                                @foreach ($suggestions as $suggestion)
                                    <button class="dropdown-item"
                                        wire:click="selectSuggestion({{ json_encode($suggestion) }})" type="button">
                                        <strong>{{ $suggestion['name'] }}</strong><br>
                                        <small class="text-muted">{{ $suggestion['code'] }} -
                                            {{ $suggestion['carnet'] }}</small>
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
                        @if ($filterCarnet || $filterDateFrom || $filterDateTo || $filterAgeMin || $filterAgeMax || $filterLieuNaissance)
                            <span
                                class="badge bg-red ms-1">{{ collect([$filterCarnet, $filterDateFrom, $filterDateTo, $filterAgeMin, $filterAgeMax, $filterLieuNaissance])->filter()->count() }}</span>
                        @endif
                    </button>

                    <!-- Export avec fix -->
                    <div class="dropdown livewire-dropdown-fix">
                        <button class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown"
                            data-bs-auto-close="outside">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon me-1">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7,10 12,15 17,10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            Export
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="#" wire:click="exportData('excel')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                </svg>
                                Export Excel
                            </a>
                            <a class="dropdown-item" href="#" wire:click="exportData('csv')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14,2 14,8 20,8"></polyline>
                                </svg>
                                Export CSV
                            </a>
                            <a class="dropdown-item" href="#" wire:click="exportData('pdf')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14,2 14,8 20,8"></polyline>
                                </svg>
                                Export PDF
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" wire:click="printList">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                    <polyline points="6,9 6,2 18,2 18,9"></polyline>
                                    <path
                                        d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                    </path>
                                    <rect x="6" y="14" width="12" height="8"></rect>
                                </svg>
                                Imprimer la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
