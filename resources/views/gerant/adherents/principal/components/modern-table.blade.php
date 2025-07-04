<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                <path d="M3 6h18"></path>
                <path d="M3 12h18"></path>
                <path d="M3 18h18"></path>
            </svg>
            Liste des Adhérents
        </h3>
        <div class="card-actions">
            <!-- Actions en lot -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon me-1">
                        <path d="M9 12l2 2 4-4"></path>
                        <path d="M21 12c.552 0 1-.448 1-1s-.448-1-1-1"></path>
                    </svg>
                    Actions en lot
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#" onclick="bulkAction('activate')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22,4 12,14.01 9,11.01"></polyline>
                        </svg>
                        Activer la sélection
                    </a>
                    <a class="dropdown-item" href="#" onclick="bulkAction('deactivate')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                        Désactiver la sélection
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="#" onclick="bulkAction('delete')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-2">
                            <polyline points="3,6 5,6 21,6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                            </path>
                        </svg>
                        Supprimer la sélection
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
            <thead>
                <tr>
                    <th class="w-1">
                        <input class="form-check-input" type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                    </th>
                    <th class="sortable" onclick="sortTable('nom')">
                        Nom
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon sort-icon">
                            <path d="M8 9l4-4 4 4"></path>
                            <path d="M16 15l-4 4-4-4"></path>
                        </svg>
                    </th>
                    <th class="sortable" onclick="sortTable('prenom')">
                        Prénom
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon sort-icon">
                            <path d="M8 9l4-4 4 4"></path>
                            <path d="M16 15l-4 4-4-4"></path>
                        </svg>
                    </th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th class="sortable" onclick="sortTable('date_entree')">
                        Date d'inscription
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon sort-icon">
                            <path d="M8 9l4-4 4 4"></path>
                            <path d="M16 15l-4 4-4-4"></path>
                        </svg>
                    </th>
                    <th>Statut</th>
                    <th class="w-1">Actions</th>
                </tr>
            </thead>
            <tbody id="adherentsTableBody">
                @include('gerant.adherents.principal.components.table-rows', ['adherents' => $adherents])
            </tbody>
        </table>
    </div>

    <!-- Pagination moderne -->
    <div class="card-footer">
        <div class="row align-items-center">
            <div class="col">
                <p class="m-0 text-secondary">
                    Affichage de <strong><span id="showingFrom">{{ $adherents->firstItem() ?? 1 }}</span></strong> à
                    <strong><span id="showingTo">{{ $adherents->lastItem() ?? 0 }}</span></strong> sur
                    <strong><span id="totalItems">{{ $adherents->total() ?? 0 }}</span></strong> entrées
                </p>
            </div>
            <div class="col-auto">
                <div id="paginationContainer">
                    @if (method_exists($adherents, 'links'))
                        {{ $adherents->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
