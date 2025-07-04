<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row w-100 align-items-center">
                    <div class="col">
                        <h3 class="card-title mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="me-2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            Bénéficiaires
                        </h3>
                        <p class="text-muted m-0">
                            <span id="beneficiairesCount">{{ $nombreAdherents }}</span> bénéficiaire(s) affiché(s)
                        </p>
                    </div>
                    <div class="col-auto">
                        <div class="d-flex gap-2">
                            <div class="search-container">
                                <div class="input-group input-group-flat">
                                    <span class="input-group-text">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <path d="m21 21-4.35-4.35"></path>
                                        </svg>
                                    </span>
                                    <input id="searchBeneficiaires" type="text" class="form-control"
                                        placeholder="Rechercher un bénéficiaire..." autocomplete="off">
                                    <span class="input-group-text">
                                        <kbd>Ctrl + K</kbd>
                                    </span>
                                </div>
                                <div id="searchSuggestions" class="search-suggestions" style="display: none;"></div>
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                        <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46 22,3"></polygon>
                                    </svg>
                                    Filtrer
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="#" onclick="filterBeneficiaires('all')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="me-2">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                        </svg>
                                        Tous les bénéficiaires
                                    </a>
                                    <a class="dropdown-item" href="#" onclick="filterBeneficiaires('active')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="me-2 text-success">
                                            <polyline points="20,6 9,17 4,12"></polyline>
                                        </svg>
                                        Actifs seulement
                                    </a>
                                    <a class="dropdown-item" href="#" onclick="filterBeneficiaires('inactive')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="me-2 text-danger">
                                            <line x1="18" x2="6" y1="6" y2="18">
                                            </line>
                                            <line x1="6" x2="18" y1="6" y2="18">
                                            </line>
                                        </svg>
                                        Inactifs seulement
                                    </a>
                                </div>
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7,10 12,15 17,10"></polyline>
                                        <line x1="12" x2="12" y1="15" y2="3"></line>
                                    </svg>
                                    Actions
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="#" onclick="exportBeneficiaires('pdf')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="me-2">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14,2 14,8 20,8"></polyline>
                                        </svg>
                                        Exporter PDF
                                    </a>
                                    <a class="dropdown-item" href="#" onclick="exportBeneficiaires('excel')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="me-2">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14,2 14,8 20,8"></polyline>
                                        </svg>
                                        Exporter Excel
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#" onclick="printBeneficiaires()">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="me-2">
                                            <polyline points="6,9 6,2 18,2 18,9"></polyline>
                                            <path
                                                d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                            </path>
                                            <rect width="12" height="8" x="6" y="14"></rect>
                                        </svg>
                                        Imprimer la liste
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <div id="loadingOverlay" class="loading-overlay" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                </div>

                <table class="table table-vcenter card-table" id="beneficiairesTable">
                    <thead>
                        <tr>
                            <th class="w-1">
                                <input class="form-check-input" type="checkbox" id="selectAll">
                            </th>
                            <th>
                                <button class="table-sort" data-sort="beneficiaire">
                                    Bénéficiaire
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="ms-1">
                                        <path d="M8 9l4-4 4 4"></path>
                                        <path d="M16 15l-4 4-4-4"></path>
                                    </svg>
                                </button>
                            </th>
                            <th>
                                <button class="table-sort" data-sort="code">
                                    Code Bénéficiaire
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="ms-1">
                                        <path d="M8 9l4-4 4 4"></path>
                                        <path d="M16 15l-4 4-4-4"></path>
                                    </svg>
                                </button>
                            </th>
                            <th>
                                <button class="table-sort" data-sort="naissance">
                                    Date de naissance
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="ms-1">
                                        <path d="M8 9l4-4 4 4"></path>
                                        <path d="M16 15l-4 4-4-4"></path>
                                    </svg>
                                </button>
                            </th>
                            <th>Lieu de Naissance</th>
                            <th>
                                <button class="table-sort" data-sort="status">
                                    Statut
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="ms-1">
                                        <path d="M8 9l4-4 4 4"></path>
                                        <path d="M16 15l-4 4-4-4"></path>
                                    </svg>
                                </button>
                            </th>
                            <th>
                                <button class="table-sort" data-sort="entree">
                                    Date d'entrée
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="ms-1">
                                        <path d="M8 9l4-4 4 4"></path>
                                        <path d="M16 15l-4 4-4-4"></path>
                                    </svg>
                                </button>
                            </th>
                            <th class="w-1">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="beneficiairesTableBody">
                        @forelse ($adherents as $adherent)
                            <tr class="fade-in" data-beneficiaire-id="{{ $adherent->id }}">
                                <td>
                                    <input class="form-check-input beneficiaire-checkbox" type="checkbox"
                                        value="{{ $adherent->id }}">
                                </td>
                                <td>
                                    <div class="d-flex py-1 align-items-center">
                                        <img class="beneficiaire-avatar me-3"
                                            src="{{ asset('storage/' . $adherent->photoProfil) }}" alt="Photo profil"
                                            onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $adherent->user->nom }}
                                                {{ $adherent->user->prenom }}</div>
                                            <div class="text-muted">{{ $adherent->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge badge-outline text-blue">{{ $adherent->code_beneficiaire }}</span>
                                </td>
                                <td class="text-muted">
                                    {{ \Carbon\Carbon::parse($adherent->date_naissance)->format('d/m/Y') }}</td>
                                <td class="text-muted">{{ $adherent->lieu_naissance }}</td>
                                <td>
                                    <span class="status-badge badge bg-success">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="me-1">
                                            <polyline points="20,6 9,17 4,12"></polyline>
                                        </svg>
                                        Actif
                                    </span>
                                </td>
                                <td class="text-muted">
                                    {{ \Carbon\Carbon::parse($adherent->date_entree)->format('d/m/Y') }}</td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <div class="dropdown">
                                            <button class="btn btn-sm dropdown-toggle align-text-top"
                                                data-bs-toggle="dropdown">
                                                Actions
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="#"
                                                    onclick="viewBeneficiaire({{ $adherent->id }})">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                        height="16" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" class="me-2">
                                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                        <circle cx="12" cy="12" r="3"></circle>
                                                    </svg>
                                                    Voir détails
                                                </a>
                                                <a class="dropdown-item text-primary" href="#"
                                                    onclick="editBeneficiaire({{ $adherent->id }})">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                        height="16" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" class="me-2">
                                                        <path
                                                            d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                        </path>
                                                        <path
                                                            d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z">
                                                        </path>
                                                    </svg>
                                                    Modifier
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item text-danger" href="#"
                                                    onclick="deleteBeneficiaire({{ $adherent->id }})">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                        height="16" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" class="me-2">
                                                        <polyline points="3,6 5,6 21,6"></polyline>
                                                        <path
                                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                        </path>
                                                    </svg>
                                                    Supprimer
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="empty">
                                        <div class="empty-img">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                            </svg>
                                        </div>
                                        <p class="empty-title">Aucun bénéficiaire trouvé</p>
                                        <p class="empty-subtitle text-muted">
                                            Ajoutez le premier bénéficiaire à ce carnet pour commencer.
                                        </p>
                                        <div class="empty-action">
                                            <button class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#modal-add-beneficiaire">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="me-1">
                                                    <line x1="12" x2="12" y1="5"
                                                        y2="19"></line>
                                                    <line x1="5" x2="19" y1="12"
                                                        y2="12"></line>
                                                </svg>
                                                Ajouter un bénéficiaire
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">
                    Affichage de <span id="displayFrom">1</span> à <span
                        id="displayTo">{{ $adherents->count() }}</span>
                    sur <span id="totalBeneficiaires">{{ $nombreAdherents }}</span> entrée(s)
                </p>
                <ul class="pagination m-0 ms-auto">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="15,18 9,12 15,6"></polyline>
                            </svg>
                            Précédent
                        </a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item disabled">
                        <a class="page-link" href="#">
                            Suivant
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9,18 15,12 9,6"></polyline>
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
