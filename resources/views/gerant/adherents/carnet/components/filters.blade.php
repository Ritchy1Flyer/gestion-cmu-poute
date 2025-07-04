<div class="row mb-4" id="filtersPanel" style="display: none;">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Filtres avancés</h3>
                <div class="card-actions">
                    <button class="btn btn-sm btn-outline-secondary" onclick="resetFilters()">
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
                        <select class="form-select" id="filterStatus">
                            <option value="">Tous les statuts</option>
                            <option value="active">Actif</option>
                            <option value="expired">Expiré</option>
                            <option value="suspended">Suspendu</option>
                        </select>
                    </div>

                    <!-- Nombre de bénéficiaires -->
                    <div class="col-md-3">
                        <label class="form-label">Nombre de bénéficiaires</label>
                        <select class="form-select" id="filterBeneficiaires">
                            <option value="">Tous</option>
                            <option value="1-2">1-2 bénéficiaires</option>
                            <option value="3-5">3-5 bénéficiaires</option>
                            <option value="6+">6+ bénéficiaires</option>
                        </select>
                    </div>

                    <!-- Date de création -->
                    <div class="col-md-3">
                        <label class="form-label">Créé depuis</label>
                        <input type="date" class="form-control" id="filterDateFrom">
                    </div>

                    <!-- Date d'expiration -->
                    <div class="col-md-3">
                        <label class="form-label">Expire avant</label>
                        <input type="date" class="form-control" id="filterDateTo">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <button class="btn btn-primary" onclick="applyFilters()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon">
                                <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46" />
                            </svg>
                            Appliquer les filtres
                        </button>
                        <span class="ms-2 text-muted" id="filterCount"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
