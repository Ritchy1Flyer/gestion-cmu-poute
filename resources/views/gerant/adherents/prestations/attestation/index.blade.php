@extends('layouts.default-dasbord')
@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none" aria-label="Page header">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">Vue Global</div>
                        <h2 class="page-title">Gestion des Attestations De Soins</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('attestations.export') }}"
                                class="btn btn-outline-success d-none d-sm-inline-block" id="exportBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon me-1">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7,10 12,15 17,10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                Export CSV
                            </a>
                            <a href="#" class="btn btn-outline-primary d-none d-sm-inline">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon me-1">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path
                                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1.51-1V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82 1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                                    </path>
                                </svg>
                                Paramètres
                            </a>
                            <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal"
                                data-bs-target="#modal-users">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-users-plus">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4c.96 0 1.84 .338 2.53 .901" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    <path d="M16 19h6" />
                                    <path d="M19 16v6" />
                                </svg>
                                Nouvelle Attestation
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <div class="container-fluid">
                    <!-- Statistiques Avancées -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h2 mb-0 text-primary" id="totalDocuments">
                                        {{ $stats['total_documents'] ?? count($documents) }}</div>
                                    <div class="text-muted">Documents Total</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h2 mb-0 text-success" id="documentsActifs">
                                        {{ $stats['documents_actifs'] ?? 0 }}</div>
                                    <div class="text-muted">Documents Actifs</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h2 mb-0 text-warning" id="documentsExpires">
                                        {{ $stats['documents_expires'] ?? 0 }}</div>
                                    <div class="text-muted">Documents Expirés</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h2 mb-0 text-info" id="documentsCeMois">
                                        {{ $stats['documents_ce_mois'] ?? 0 }}</div>
                                    <div class="text-muted">Ce Mois</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filtres Avancés -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon me-2">
                                    <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46 22,3"></polygon>
                                </svg>
                                Filtres de Recherche
                            </h3>
                            <div class="card-actions">
                                <button class="btn btn-sm btn-outline-secondary" onclick="resetFilters()">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon">
                                        <polyline points="1,4 1,10 7,10"></polyline>
                                        <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                                    </svg>
                                    Réinitialiser
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <form id="filterForm">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Recherche Générale</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="searchInput" name="search"
                                                placeholder="Nom, prénom, code...">
                                            <button class="btn btn-outline-secondary" type="button"
                                                onclick="clearSearch()">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon">
                                                    <line x1="18" y1="6" x2="6" y2="18">
                                                    </line>
                                                    <line x1="6" y1="6" x2="18" y2="18">
                                                    </line>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Type Document</label>
                                        <select class="form-select" id="typeFilter" name="type_document">
                                            <option value="">Tous les types</option>
                                            <option value="attestation">Attestation</option>
                                            <option value="facture">Facture</option>
                                            <option value="ordonnance">Ordonnance</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Nature Prestation</label>
                                        <select class="form-select" id="prestationFilter" name="nature_prestation">
                                            <option value="">Toutes</option>
                                            @foreach ($naturePrestations as $prestation)
                                                <option value="{{ $prestation->value }}">{{ $prestation->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Type Structure</label>
                                        <select class="form-select" id="structureFilter" name="type_structure">
                                            <option value="">Toutes</option>
                                            @foreach ($typeStructures as $structure)
                                                <option value="{{ $structure->value }}">{{ $structure->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Date Début</label>
                                        <input type="date" class="form-control" id="dateDebut" name="date_debut">
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">Date Fin</label>
                                        <input type="date" class="form-control" id="dateFin" name="date_fin">
                                    </div>
                                </div>
                                <div class="row g-3 mt-2">
                                    <div class="col-md-2">
                                        <label class="form-label">Statut</label>
                                        <select class="form-select" id="statutFilter" name="statut">
                                            <option value="">Tous</option>
                                            <option value="actif">Actif</option>
                                            <option value="expire">Expiré</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Éléments par page</label>
                                        <select class="form-select" id="perPageSelect" name="per_page">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                    <div class="col-md-8 d-flex align-items-end">
                                        <button type="button" class="btn btn-primary me-2" onclick="applyFilters()">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon me-1">
                                                <circle cx="11" cy="11" r="8"></circle>
                                                <path d="m21 21-4.35-4.35"></path>
                                            </svg>
                                            Filtrer
                                        </button>
                                        <button type="button" class="btn btn-outline-info" onclick="exportFiltered()">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon me-1">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="7,10 12,15 17,10"></polyline>
                                                <line x1="12" y1="15" x2="12" y2="3">
                                                </line>
                                            </svg>
                                            Export Filtré
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tableau Principal -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14,2 14,8 20,8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10,9 9,9 8,9"></polyline>
                                </svg>
                                Liste des Documents Médicaux
                            </h3>
                            <div class="card-actions">
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown">
                                        Actions en lot
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick="bulkPrint()">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon me-2">
                                                    <polyline points="6,9 6,2 18,2 18,9"></polyline>
                                                    <path
                                                        d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                                    </path>
                                                    <polyline points="6,14 18,14 18,22 6,22 6,14"></polyline>
                                                </svg>
                                                Imprimer sélection
                                            </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="bulkExport()">Exporter
                                                sélection</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="bulkDelete()">Supprimer
                                                sélection</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="#" onclick="selectAll()">Tout
                                                sélectionner</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table table-striped">
                                    <thead>
                                        <tr>
                                            <th width="40">
                                                <input type="checkbox" id="selectAllCheckbox"
                                                    onchange="toggleSelectAll()">
                                            </th>
                                            <th class="sortable" onclick="sortTable('nom')">
                                                Nom
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon sort-icon">
                                                    <path d="M8 9l4-4 4 4"></path>
                                                    <path d="M16 15l-4 4-4-4"></path>
                                                </svg>
                                            </th>
                                            <th class="sortable" onclick="sortTable('prenom')">
                                                Prénom
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon sort-icon">
                                                    <path d="M8 9l4-4 4 4"></path>
                                                    <path d="M16 15l-4 4-4-4"></path>
                                                </svg>
                                            </th>
                                            <th class="sortable" onclick="sortTable('code_beneficiaire')">
                                                Code Bénéficiaire
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon sort-icon">
                                                    <path d="M8 9l4-4 4 4"></path>
                                                    <path d="M16 15l-4 4-4-4"></path>
                                                </svg>
                                            </th>
                                            <th>Type Document</th>
                                            <th>Nature Prestation</th>
                                            <th class="sortable" onclick="sortTable('date_emission')">
                                                Date Émission
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon sort-icon">
                                                    <path d="M8 9l4-4 4 4"></path>
                                                    <path d="M16 15l-4 4-4-4"></path>
                                                </svg>
                                            </th>
                                            <th>Statut</th>
                                            <th>Attestations</th>
                                            <th width="120">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="documentsTableBody">
                                        @foreach ($documents as $index => $document)
                                            <tr data-index="{{ $index }}" data-id="{{ $document->id }}">
                                                <td>
                                                    <input type="checkbox" class="row-checkbox"
                                                        value="{{ $document->id }}">
                                                </td>
                                                <td><strong>{{ $document->adherent->user->nom ?? 'N/A' }}</strong></td>
                                                <td>{{ $document->adherent->user->prenom ?? '' }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-secondary">{{ $document->code_beneficiaire }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        {{ $document->typeDocument ?? 'Attestation' }}
                                                    </span>
                                                </td>
                                                <td>{{ $document->attestations->first()->naturePrestation ?? 'N/A' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($document->date_emission)->format('d/m/Y') }}
                                                </td>
                                                <td>
                                                    @if (\Carbon\Carbon::parse($document->date_expiration)->isFuture())
                                                        <span class="badge bg-success">Actif</span>
                                                    @else
                                                        <span class="badge bg-danger">Expiré</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($document->attestations->count() > 0)
                                                        <button class="btn btn-sm btn-outline-primary attestation-btn"
                                                            onclick="toggleAttestations({{ $index }})">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                height="16" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="icon">
                                                                <path
                                                                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z">
                                                                </path>
                                                                <polyline points="14,2 14,8 20,8"></polyline>
                                                                <line x1="16" y1="13" x2="8"
                                                                    y2="13"></line>
                                                                <line x1="16" y1="17" x2="8"
                                                                    y2="17"></line>
                                                            </svg>
                                                            {{ $document->attestations->count() }}
                                                        </button>
                                                        <div class="attestation-details mt-2"
                                                            id="attestations-{{ $index }}" style="display: none;">
                                                            @foreach ($document->attestations as $attestation)
                                                                <div class="card card-sm mb-2">
                                                                    <div class="card-body">
                                                                        <strong>{{ $attestation->naturePrestation }}</strong><br>
                                                                        <small class="text-muted">
                                                                            Part MS: {{ $attestation->partMs }} |
                                                                            Part Bénéficiaire:
                                                                            {{ $attestation->partBeneficiaire }}
                                                                        </small>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <span class="text-muted">Aucune attestation</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button class="btn btn-sm btn-outline-info"
                                                            onclick="viewDocument({{ $document->id }})"
                                                            title="Voir détails">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                height="16" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="icon">
                                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                                                </path>
                                                                <circle cx="12" cy="12" r="3"></circle>
                                                            </svg>
                                                        </button>

                                                        <!-- Nouveau bouton d'impression -->
                                                        <div class="btn-group" role="group">
                                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle"
                                                                data-bs-toggle="dropdown" title="Imprimer">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                    height="16" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="icon">
                                                                    <polyline points="6,9 6,2 18,2 18,9"></polyline>
                                                                    <path
                                                                        d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                                                    </path>
                                                                    <polyline points="6,14 18,14 18,22 6,22 6,14">
                                                                    </polyline>
                                                                </svg>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item"
                                                                        href="{{ route('attestations.preview', $document->id) }}">Aperçu</a>
                                                                </li>
                                                                <li><a class="dropdown-item"
                                                                        href="{{ route('attestations.print', $document->id) }}"
                                                                        target="_blank">Imprimer</a></li>
                                                                <li><a class="dropdown-item"
                                                                        href="{{ route('attestations.generatePdf', $document->id) }}">Télécharger
                                                                        PDF</a></li>
                                                            </ul>
                                                        </div>

                                                        <button class="btn btn-sm btn-outline-warning"
                                                            onclick="editStatus({{ $document->id }})"
                                                            title="Modifier statut">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                height="16" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="icon">
                                                                <path
                                                                    d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                                </path>
                                                                <path
                                                                    d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger"
                                                            onclick="deleteDocument({{ $document->id }})"
                                                            title="Supprimer">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                height="16" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="icon">
                                                                <polyline points="3,6 5,6 21,6"></polyline>
                                                                <path
                                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="card-footer d-flex align-items-center">
                                <p class="m-0 text-muted">
                                    Affichage de <span id="showing-start">1</span> à <span id="showing-end">10</span>
                                    sur <span id="total-items">{{ $documents->total() ?? count($documents) }}</span>
                                    entrées
                                </p>
                                <ul class="pagination m-0 ms-auto" id="pagination">
                                    @if (method_exists($documents, 'links'))
                                        {{ $documents->links() }}
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('layouts.composants.footer')
    </div>

    <!-- Modal Nouvelle Attestation -->
    <div class="modal modal-blur fade" id="modal-users" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nouvelle Attestation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('attestations.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Bénéficiaires</label>
                                    <select name="user_id" class="form-select">
                                        <option value="">--Choisir un Bénéficiaire--</option>
                                        @foreach ($adherents as $adherent)
                                            <option value="{{ $adherent->user_id }}">
                                                {{ $adherent->user->nom }} {{ $adherent->user->prenom }} -
                                                {{ $adherent->code_beneficiaire }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Nature de Prestations</label>
                                    <select name="naturePrestation" class="form-select">
                                        <option value="">--Choisir la Nature--</option>
                                        @foreach ($naturePrestations as $prestation)
                                            <option value="{{ $prestation->value }}">{{ $prestation->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('naturePrestation')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Type de Structure</label>
                                    <select name="typeStructure" class="form-select">
                                        <option value="">--Choisir Type de Structure--</option>
                                        @foreach ($typeStructures as $typeStructure)
                                            <option value="{{ $typeStructure->value }}">{{ $typeStructure->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('typeStructure')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Nom de la Structure</label>
                                    <input type="text" class="form-control" name="nomStructure"
                                        placeholder="Nom de la Structure" />
                                    @error('nomStructure')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Adresse de la Structure</label>
                                    <input type="text" class="form-control" name="adresse"
                                        placeholder="Adresse de la Structure" />
                                    @error('adresse')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                                    <polyline points="20,6 9,17 4,12"></polyline>
                                </svg>
                                Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Détails Document -->
    <div class="modal modal-blur fade" id="modal-details" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Détails du Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="document-details">
                    <!-- Contenu chargé dynamiquement -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Modifier Statut -->
    <div class="modal modal-blur fade" id="modal-status" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier le Statut</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="statusForm">
                        <div class="mb-3">
                            <label class="form-label">Date d'expiration</label>
                            <input type="datetime-local" class="form-control" id="dateExpiration">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="updateStatus()">Mettre à jour</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Variables globales
        let currentPage = 1;
        let currentSort = {
            column: 'date_emission',
            direction: 'desc'
        };
        let selectedDocuments = [];
        let currentDocumentId = null;

        // Initialisation
        document.addEventListener("DOMContentLoaded", function() {
            // Afficher le modal si erreurs de validation
            @if ($errors->any())
                var modal = new bootstrap.Modal(document.getElementById('modal-users'));
                modal.show();
            @endif

            // Recherche en temps réel
            document.getElementById("searchInput").addEventListener("input", function() {
                clearTimeout(this.searchTimeout);
                this.searchTimeout = setTimeout(applyFilters, 300);
            });

            // Changement des filtres
            ['typeFilter', 'prestationFilter', 'structureFilter', 'statutFilter'].forEach(id => {
                document.getElementById(id).addEventListener('change', applyFilters);
            });

            // Changement des dates
            ['dateDebut', 'dateFin'].forEach(id => {
                document.getElementById(id).addEventListener('change', applyFilters);
            });

            // Changement du nombre d'éléments par page
            document.getElementById('perPageSelect').addEventListener('change', applyFilters);
        });

        // Application des filtres via AJAX
        function applyFilters() {
            const formData = new FormData(document.getElementById('filterForm'));
            formData.append('sort_by', currentSort.column);
            formData.append('sort_direction', currentSort.direction);

            fetch('{{ route('attestations.filter') }}?' + new URLSearchParams(formData))
                .then(response => response.json())
                .then(data => {
                    updateTable(data.data);
                    updatePagination(data.pagination);
                    updateStats();
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showNotification('Erreur lors du filtrage', 'error');
                });
        }

        // Mise à jour du tableau
        function updateTable(documents) {
            const tbody = document.getElementById('documentsTableBody');
            tbody.innerHTML = '';

            documents.forEach((document, index) => {
                const row = createTableRow(document, index);
                tbody.appendChild(row);
            });
        }

        // Création d'une ligne de tableau
        function createTableRow(document, index) {
            const row = document.createElement('tr');
            row.setAttribute('data-index', index);
            row.setAttribute('data-id', document.id);

            const statusBadge = new Date(document.date_expiration) > new Date() ?
                '<span class="badge bg-success">Actif</span>' :
                '<span class="badge bg-danger">Expiré</span>';

            row.innerHTML = `
        <td><input type="checkbox" class="row-checkbox" value="${document.id}"></td>
        <td><strong>${document.adherent?.user?.nom || 'N/A'}</strong></td>
        <td>${document.adherent?.user?.prenom || ''}</td>
        <td><span class="badge bg-secondary">${document.code_beneficiaire}</span></td>
        <td><span class="badge bg-primary">${document.typeDocument || 'Attestation'}</span></td>
        <td>${document.attestations?.[0]?.naturePrestation || 'N/A'}</td>
        <td>${formatDate(document.date_emission)}</td>
        <td>${statusBadge}</td>
        <td>
            ${document.attestations?.length > 0 
                ? `<button class="btn btn-sm btn-outline-primary" onclick="toggleAttestations(${index})">${document.attestations.length}</button>`
                : '<span class="text-muted">Aucune</span>'
            }
        </td>
        <td>
            <div class="btn-group" role="group">
                <button class="btn btn-sm btn-outline-info" onclick="viewDocument(${document.id})" title="Voir détails">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </button>
                <button class="btn btn-sm btn-outline-warning" onclick="editStatus(${document.id})" title="Modifier statut">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteDocument(${document.id})" title="Supprimer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                        <polyline points="3,6 5,6 21,6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                </button>
            </div>
        </td>
    `;

            return row;
        }

        // Tri du tableau
        function sortTable(column) {
            if (currentSort.column === column) {
                currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort.column = column;
                currentSort.direction = 'asc';
            }

            // Mise à jour des icônes de tri
            document.querySelectorAll('.sort-icon').forEach(icon => {
                icon.style.opacity = '0.5';
            });

            applyFilters();
        }

        // Affichage/masquage des attestations
        function toggleAttestations(index) {
            const attestationsDiv = document.getElementById(`attestations-${index}`);
            if (attestationsDiv) {
                attestationsDiv.style.display = attestationsDiv.style.display === 'none' ? 'block' : 'none';
            }
        }

        // Voir les détails d'un document
        function viewDocument(id) {
            fetch(`{{ route('attestations.show', '') }}/${id}`)
                .then(response => response.json())
                .then(document => {
                    const detailsHtml = `
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informations Bénéficiaire</h6>
                        <p><strong>Nom:</strong> ${document.adherent?.user?.nom || 'N/A'}</p>
                        <p><strong>Prénom:</strong> ${document.adherent?.user?.prenom || 'N/A'}</p>
                        <p><strong>Code:</strong> ${document.code_beneficiaire}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Informations Document</h6>
                        <p><strong>Type:</strong> ${document.typeDocument || 'Attestation'}</p>
                        <p><strong>Date émission:</strong> ${formatDate(document.date_emission)}</p>
                        <p><strong>Date expiration:</strong> ${formatDate(document.date_expiration)}</p>
                    </div>
                </div>
                <hr>
                <h6>Attestations (${document.attestations?.length || 0})</h6>
                <div class="row">
                    ${document.attestations?.map(att => `
                                                <div class="col-md-6 mb-3">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <h6>${att.naturePrestation}</h6>
                                                            <p class="mb-1">Part MS: ${att.partMs}</p>
                                                            <p class="mb-0">Part Bénéficiaire: ${att.partBeneficiaire}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            `).join('') || '<p>Aucune attestation</p>'}
                </div>
            `;

                    document.getElementById('document-details').innerHTML = detailsHtml;
                    new bootstrap.Modal(document.getElementById('modal-details')).show();
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showNotification('Erreur lors du chargement des détails', 'error');
                });
        }

        // Modifier le statut
        function editStatus(id) {
            currentDocumentId = id;
            new bootstrap.Modal(document.getElementById('modal-status')).show();
        }

        // Mettre à jour le statut
        function updateStatus() {
            const dateExpiration = document.getElementById('dateExpiration').value;

            fetch(`{{ route('attestations.update.status', '') }}/${currentDocumentId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        date_expiration: dateExpiration
                    })
                })
                .then(response => response.json())
                .then(data => {
                    showNotification('Statut mis à jour avec succès', 'success');
                    bootstrap.Modal.getInstance(document.getElementById('modal-status')).hide();
                    applyFilters();
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showNotification('Erreur lors de la mise à jour', 'error');
                });
        }

        // Supprimer un document
        function deleteDocument(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
                fetch(`{{ route('attestations.destroy', '') }}/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        showNotification('Document supprimé avec succès', 'success');
                        applyFilters();
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        showNotification('Erreur lors de la suppression', 'error');
                    });
            }
        }

        // Export filtré
        function exportFiltered() {
            const formData = new FormData(document.getElementById('filterForm'));
            const params = new URLSearchParams(formData);
            window.open(`{{ route('attestations.export') }}?${params}`, '_blank');
        }

        // Réinitialiser les filtres
        function resetFilters() {
            document.getElementById('filterForm').reset();
            applyFilters();
        }

        // Effacer la recherche
        function clearSearch() {
            document.getElementById('searchInput').value = '';
            applyFilters();
        }

        // Sélection multiple
        function toggleSelectAll() {
            const selectAll = document.getElementById('selectAllCheckbox');
            const checkboxes = document.querySelectorAll('.row-checkbox');

            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });

            updateSelectedDocuments();
        }

        function updateSelectedDocuments() {
            selectedDocuments = Array.from(document.querySelectorAll('.row-checkbox:checked'))
                .map(checkbox => checkbox.value);
        }

        // Actions en lot
        function bulkExport() {
            if (selectedDocuments.length === 0) {
                showNotification('Veuillez sélectionner au moins un document', 'warning');
                return;
            }

            const params = new URLSearchParams();
            selectedDocuments.forEach(id => params.append('ids[]', id));
            window.open(`{{ route('attestations.export') }}?${params}`, '_blank');
        }

        function bulkDelete() {
            if (selectedDocuments.length === 0) {
                showNotification('Veuillez sélectionner au moins un document', 'warning');
                return;
            }

            if (confirm(`Êtes-vous sûr de vouloir supprimer ${selectedDocuments.length} document(s) ?`)) {
                Promise.all(selectedDocuments.map(id =>
                        fetch(`{{ route('attestations.destroy', '') }}/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                    'content')
                            }
                        })
                    ))
                    .then(() => {
                        showNotification('Documents supprimés avec succès', 'success');
                        applyFilters();
                        selectedDocuments = [];
                        document.getElementById('selectAllCheckbox').checked = false;
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        showNotification('Erreur lors de la suppression', 'error');
                    });
            }
        }

        // Utilitaires
        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('fr-FR');
        }

        function updateStats() {
            // Mise à jour des statistiques via AJAX si nécessaire
        }

        function updatePagination(pagination) {
            document.getElementById('showing-start').textContent = pagination.from || 0;
            document.getElementById('showing-end').textContent = pagination.to || 0;
            document.getElementById('total-items').textContent = pagination.total || 0;
        }

        function showNotification(message, type = 'info') {
            // Implémentation des notifications toast
            const toast = document.createElement('div');
            toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

            document.body.appendChild(toast);

            setTimeout(() => {
                toast.remove();
            }, 5000);
        }
    </script>

    <style>
        .sortable {
            cursor: pointer;
            user-select: none;
            transition: background-color 0.2s;
        }

        .sortable:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .sort-icon {
            opacity: 0.5;
            transition: opacity 0.2s;
        }

        .sort-icon.active {
            opacity: 1;
        }

        .attestation-details {
            max-width: 300px;
        }

        .attestation-btn {
            white-space: nowrap;
        }

        .btn-group .btn {
            border-radius: 0.25rem;
            margin-right: 2px;
        }

        .card-actions .dropdown-toggle::after {
            margin-left: 0.5rem;
        }

        @media (max-width: 768px) {
            .table-responsive {
                font-size: 0.875rem;
            }

            .attestation-details {
                max-width: 200px;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn-group .btn {
                margin-bottom: 2px;
                margin-right: 0;
            }
        }

        .alert {
            animation: slideInRight 0.3s ease-out;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
@endsection
