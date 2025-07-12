<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="icon me-1">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    Gestion des Adhérents
                </div>
                <h2 class="page-title">
                    Comptes Adhérents Principaux<span class="badge bg-primary ms-2">{{ $stats['total'] ?? 0 }}</span>
                </h2>
                <div class="text-muted mt-1">
                    Gérez les comptes des adhérents principaux et leurs informations
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <!-- Bouton pour afficher/masquer les filtres -->
                    <button class="btn btn-success" wire:click="toggleFiltersPanel">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-1">
                            @if ($showFilters)
                                <!-- Icône pour masquer (chevron-up) -->
                                <polyline points="18 15 12 9 6 15"></polyline>
                            @else
                                <!-- Icône pour afficher (chevron-down) -->
                                <polyline points="6 9 12 15 18 9"></polyline>
                            @endif
                        </svg>
                        Filtres
                    </button>

                    <!-- Bouton principal de création -->
                    <a class="btn btn-primary" href="{{ route('gerant.adherants.create') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-1">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <line x1="19" y1="8" x2="19" y2="14"></line>
                            <line x1="22" y1="11" x2="16" y2="11"></line>
                        </svg>
                        Nouvel Adhérent
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bloc de filtres conditionnel -->
