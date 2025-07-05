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
                    <span class="badge bg-primary ms-2" id="carnetCount">{{ $carnets->total() }}</span>
                </h2>
                <div class="text-secondary mt-1">
                    <span id="displayRange">{{ $carnets->firstItem() ?? 0 }}-{{ $carnets->lastItem() ?? 0 }}</span>
                    sur {{ $carnets->total() }} carnets
                </div>
            </div>

            <!-- Page title actions -->
            <div class="col-auto ms-auto d-print-none">
                <div class="d-flex gap-2">
                    <!-- Recherche rapide -->
                    <div class="input-group input-group-flat">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                        </span>
                        <input type="text" id="quickSearch" class="form-control"
                            placeholder="Rechercher un carnet..." autocomplete="off">
                        <span class="input-group-text">
                            <kbd>Ctrl+K</kbd>
                        </span>
                    </div>

                    <!-- Bouton filtres -->
                    <button class="btn btn-outline-primary" id="toggleFilters">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon">
                            <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46" />
                        </svg>
                        Filtres
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
