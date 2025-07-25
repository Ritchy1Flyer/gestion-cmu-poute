<div class="page-wrapper">
    <!-- Header avec actions -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-files" width="24"
                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M15 3v4a1 1 0 0 0 1 1h4" />
                            <path d="M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2z" />
                            <path d="M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2" />
                        </svg>
                        Gestion des Documents Médicaux
                    </h2>
                    <div class="page-subtitle">
                        <div class="row">
                            <div class="col-auto">
                                Gérez toutes les prestations des bénéficiaires
                            </div>
                            @if ($this->hasActiveFilters)
                                <div class="col-auto">
                                    <span class="badge bg-primary">{{ $this->activeFiltersCount }} filtre(s)
                                        actif(s)</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <button class="btn btn-outline-primary" wire:click="toggleFilters">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46 22,3"></polygon>
                            </svg>
                            Filtres
                            @if ($showFilters)
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="16" height="16"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="18 15 12 9 6 15"></polyline>
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="16" height="16"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            @endif
                        </button>
                        <a href="{{ route('gerant.prestation.create') }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 5l0 14" />
                                <path d="M5 12l14 0" />
                            </svg>
                            Nouveau Document
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages de notification -->
    <div class="page-body">
        <div class="container-xl">
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M5 12l5 5l10 -10" />
                    </svg>
                    <div>
                        <strong>Succès !</strong> {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <circle cx="12" cy="12" r="9" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <div>
                        <strong>Erreur !</strong> {{ session('error') }}
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Statistiques principales -->
            <div class="row row-deck row-cards mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="subheader">Total Documents</div>
                            <div class="stats-number">{{ number_format($statsData['total_documents'] ?? 0) }}</div>
                            <div class="d-flex mb-2">
                                <div class="flex-fill">
                                    <div class="progress">
                                        <div class="progress-bar bg-primary" style="width: 100%" role="progressbar">
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-2">
                                    <small class="text-muted">100%</small>
                                </div>
                            </div>
                            <div class="stats-description">Documents dans le système</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="subheader">Documents Actifs</div>
                            <div class="stats-number">{{ number_format($statsData['documents_actifs'] ?? 0) }}</div>
                            <div class="d-flex mb-2">
                                <div class="flex-fill">
                                    <div class="progress">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ $statsData['total_documents'] > 0 ? ($statsData['documents_actifs'] / $statsData['total_documents']) * 100 : 0 }}%"
                                            role="progressbar"></div>
                                    </div>
                                </div>
                                <div class="ms-2">
                                    <small
                                        class="text-muted">{{ $statsData['total_documents'] > 0 ? number_format(($statsData['documents_actifs'] / $statsData['total_documents']) * 100, 1) : 0 }}%</small>
                                </div>
                            </div>
                            <div class="stats-description">Documents valides</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="subheader">Documents Expirés</div>
                            <div class="stats-number">{{ number_format($statsData['documents_expires'] ?? 0) }}</div>
                            <div class="d-flex mb-2">
                                <div class="flex-fill">
                                    <div class="progress">
                                        <div class="progress-bar bg-danger"
                                            style="width: {{ $statsData['total_documents'] > 0 ? ($statsData['documents_expires'] / $statsData['total_documents']) * 100 : 0 }}%"
                                            role="progressbar"></div>
                                    </div>
                                </div>
                                <div class="ms-2">
                                    <small
                                        class="text-muted">{{ $statsData['total_documents'] > 0 ? number_format(($statsData['documents_expires'] / $statsData['total_documents']) * 100, 1) : 0 }}%</small>
                                </div>
                            </div>
                            <div class="stats-description">Documents expirés</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="subheader">Ce Mois</div>
                            <div class="stats-number">
                                {{ number_format($statsData['documents_ce_mois'] ?? 0) }}
                                @if (isset($statsData['documents_mois_dernier']) && $statsData['documents_mois_dernier'] > 0)
                                    @php
                                        $evolution =
                                            (($statsData['documents_ce_mois'] - $statsData['documents_mois_dernier']) /
                                                $statsData['documents_mois_dernier']) *
                                            100;
                                    @endphp
                                    <small class="text-{{ $evolution >= 0 ? 'success' : 'danger' }}">
                                        {{ $evolution >= 0 ? '+' : '' }}{{ number_format($evolution, 1) }}%
                                    </small>
                                @endif
                            </div>
                            <div class="d-flex mb-2">
                                <div class="flex-fill">
                                    <div class="progress">
                                        <div class="progress-bar bg-info" style="width: 100%" role="progressbar">
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-2">
                                    <small class="text-muted">100%</small>
                                </div>
                            </div>
                            <div class="stats-description">Nouveaux documents</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres -->
            @if ($showFilters)
                <div class="card filters-card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46 22,3"></polygon>
                            </svg>
                            Filtres et Recherche
                        </h3>
                        <div class="card-actions">
                            <div class="btn-list">
                                <button class="btn btn-sm btn-outline-primary" wire:click="filterToday">
                                    Aujourd'hui
                                </button>
                                <button class="btn btn-sm btn-outline-primary" wire:click="filterThisWeek">
                                    Cette semaine
                                </button>
                                <button class="btn btn-sm btn-outline-primary" wire:click="filterThisMonth">
                                    Ce mois
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" wire:click="resetAllFilters">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16"
                                        height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="1,4 1,10 7,10"></polyline>
                                        <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                                    </svg>
                                    Réinitialiser
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Recherche principale -->
                            <div class="col-md-4">
                                <label class="form-label">Recherche Globale</label>
                                <div class="input-group position-relative">
                                    <span class="input-group-text">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <path d="m21 21-4.35-4.35"></path>
                                        </svg>
                                    </span>
                                    <input type="text" class="form-control"
                                        wire:model.live.debounce.300ms="globalSearch"
                                        placeholder="Nom, prénom, email, code..." autocomplete="off">
                                    @if ($globalSearch)
                                        <button class="btn btn-outline-secondary" type="button"
                                            wire:click="clearSearch">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16"
                                                height="16" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <line x1="18" y1="6" x2="6" y2="18">
                                                </line>
                                                <line x1="6" y1="6" x2="18" y2="18">
                                                </line>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                                <!-- Suggestions de recherche -->
                                @if ($showSuggestions && count($suggestions) > 0)
                                    <div class="dropdown-menu show position-absolute w-100"
                                        style="top: 100%; z-index: 1000;">
                                        @foreach ($suggestions as $suggestion)
                                            <button class="dropdown-item"
                                                wire:click="selectSuggestion({{ json_encode($suggestion) }})">
                                                <div>
                                                    <strong>{{ $suggestion['name'] }}</strong>
                                                    <small class="text-muted d-block">{{ $suggestion['code'] }} -
                                                        {{ $suggestion['structure'] }}</small>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Filtre par type de document -->
                            <div class="col-md-2">
                                <label class="form-label">Type de Document</label>
                                <select class="form-select" wire:model.live="typeDocumentFilter">
                                    <option value="">Tous</option>
                                    <option value="lettre_garantie">Lettre de Garantie</option>
                                    <option value="bon_pharmacie">Bon de Pharmacie</option>
                                    <option value="attestation">Attestation</option>
                                </select>
                            </div>

                            <!-- Filtre par statut -->
                            <div class="col-md-2">
                                <label class="form-label">Statut</label>
                                <select class="form-select" wire:model.live="statusFilter">
                                    <option value="">Tous</option>
                                    <option value="active">Actif</option>
                                    <option value="expired">Expiré</option>
                                </select>
                            </div>

                            <!-- Filtre par type de structure -->
                            <div class="col-md-2">
                                <label class="form-label">Type de Structure</label>
                                <select class="form-select" wire:model.live="structureTypeFilter">
                                    <option value="">Tous</option>
                                    <option value="hopital">Hôpital</option>
                                    <option value="clinique">Clinique</option>
                                    <option value="pharmacie">Pharmacie</option>
                                    <option value="laboratoire">Laboratoire</option>
                                </select>
                            </div>

                            <!-- Filtre par période -->
                            <div class="col-md-2">
                                <label class="form-label">Date d'émission (Du)</label>
                                <input type="date" class="form-control" wire:model.live="dateEmissionFrom">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Au</label>
                                <input type="date" class="form-control" wire:model.live="dateEmissionTo">
                            </div>

                            <!-- Filtre par montant -->
                            <div class="col-md-3">
                                <label class="form-label">Montant Min (FCFA)</label>
                                <input type="number" class="form-control"
                                    wire:model.live.debounce.500ms="montantMin" placeholder="0">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Montant Max (FCFA)</label>
                                <input type="number" class="form-control"
                                    wire:model.live.debounce.500ms="montantMax" placeholder="999999">
                            </div>

                            <!-- Filtre par créateur -->
                            {{-- <div class="col-md-3">
                                <label class="form-label">Créé par</label>
                                <select class="form-select" wire:model.live="createdByFilter">
                                    <option value="">Tous</option>
                                    @foreach ($this->users as $user)
                                        <option value="{{ $user->id }}">{{ $user->nom }} {{ $user->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div> --}}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Liste des documents -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M15 3v4a1 1 0 0 0 1 1h4" />
                                    <path d="M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2z" />
                                    <path d="M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2" />
                                </svg>
                                Liste des Documents
                            </h3>
                            <div class="card-actions">
                                <div class="d-flex">
                                    <span class="me-3">
                                        <strong>{{ $documents->total() }}</strong> document(s) trouvé(s)
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Code Bénéficiaire</th>
                                        <th>Bénéficiaire</th>
                                        <th>Type Document</th>
                                        <th>Structure</th>
                                        <th>Date Émission</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th class="w-1">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($documents as $document)
                                        <tr>
                                            <td>
                                                <span
                                                    class="badge bg-primary-lt">{{ $document->code_beneficiaire }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex py-1 align-items-center">
                                                    <span class="avatar me-2"
                                                        style="background-image: url(https://ui-avatars.com/api/?name={{ urlencode($document->user->nom_complet ?? 'N/A') }}&background=2fb344&color=fff)"></span>
                                                    <div class="flex-fill">
                                                        <div class="font-weight-medium">
                                                            {{ $document->user->nom ?? 'N/A' }}
                                                            {{ $document->user->prenom ?? '' }}</div>
                                                        <div class="text-muted">
                                                            <small>Carnet: {{ $document->carnet_id }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @switch($document->typeDocument)
                                                    @case('bon_pharmacie')
                                                        <span class="badge bg-green-lt">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1"
                                                                width="16" height="16" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" />
                                                                <path d="M12 12l8 -4.5" />
                                                                <path d="M12 12l0 9" />
                                                                <path d="M12 12l-8 -4.5" />
                                                            </svg>
                                                            Bon Pharmacie
                                                        </span>
                                                    @break

                                                    @case('attestation')
                                                        <span class="badge bg-yellow-lt">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1"
                                                                width="16" height="16" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M15 12h5l-1.5 -1.5" />
                                                                <path d="M13 9.5l-2 -2l-2 2" />
                                                                <path d="M4 21v-13a3 3 0 0 1 3 -3h10a3 3 0 0 1 3 3v6" />
                                                                <path d="M21 15l-1.5 1.5" />
                                                                <path d="M16 20l4 -4" />
                                                            </svg>
                                                            Attestation
                                                        </span>
                                                    @break

                                                    @case('lettre_garantie')
                                                        <span class="badge bg-purple-lt">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1"
                                                                width="16" height="16" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M9 12l2 2l4 -4" />
                                                                <path d="M21 12c-1 0 -3 -1 -3 -3s2 -3 3 -3s3 1 3 3s-2 3 -3 3" />
                                                                <path d="M21 6l-2 -2l-2 2" />
                                                                <path d="M3 19h18" />
                                                            </svg>
                                                            Lettre Garantie
                                                        </span>
                                                    @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <div>
                                                    <div class="font-weight-medium">
                                                        {{ $document->structureSanitaire->nomStructure ?? 'N/A' }}
                                                    </div>
                                                    <div class="text-muted">
                                                        <small>{{ ucfirst(str_replace('_', ' ', $document->structureSanitaire->typeStructure ?? '')) }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-muted">
                                                    {{ $document->date_emission ? \Carbon\Carbon::parse($document->date_emission)->format('d/m/Y') : 'N/A' }}
                                                </div>
                                            </td>
                                            <td>
                                                @if (isset($document->montant))
                                                    <div class="font-weight-medium">
                                                        {{ number_format($document->montant, 0, ',', ' ') }} FCFA</div>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($document->date_expiration && \Carbon\Carbon::parse($document->date_expiration)->isPast())
                                                    <span class="badge bg-red-lt">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1"
                                                            width="16" height="16" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <circle cx="12" cy="12" r="10" />
                                                            <line x1="15" y1="9" x2="9"
                                                                y2="15" />
                                                            <line x1="9" y1="9" x2="15"
                                                                y2="15" />
                                                        </svg>
                                                        Expiré
                                                    </span>
                                                @else
                                                    <span class="badge bg-green-lt">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1"
                                                            width="16" height="16" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M5 12l5 5l10 -10" />
                                                        </svg>
                                                        Actif
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-list flex-nowrap">
                                                    <a href="{{ route('gerant.prestation.pdf', $document->id) }}"
                                                        class="btn btn-white btn-sm" title="Voir le document">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                            <path
                                                                d="M21 12c-2.4 3.6 -6 6 -9 6c-3 0 -6.6 -2.4 -9 -6c2.4 -3.6 6 -6 9 -6c3 0 6.6 2.4 9 6" />
                                                        </svg>
                                                    </a>
                                                    <div class="dropdown">
                                                        <button
                                                            class="btn btn-white btn-sm dropdown-toggle align-text-top"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                            Actions
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <a class="dropdown-item"
                                                                href="{{ route('gerant.prestation.edit', $document->id) }}"
                                                                wire:click="editDocument({{ $document->id }})">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="icon dropdown-item-icon" width="24"
                                                                    height="24" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor"
                                                                    fill="none" stroke-linecap="round"
                                                                    stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <path
                                                                        d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                    <path
                                                                        d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                    <path d="M16 5l3 3" />
                                                                </svg>
                                                                Modifier
                                                            </a>
                                                            {{-- <a class="dropdown-item"
                                                                href="{{ route('gerant.prestation.pdf', $document->id) }}"
                                                                target="_blank">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="icon dropdown-item-icon" width="24"
                                                                    height="24" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor"
                                                                    fill="none" stroke-linecap="round"
                                                                    stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                                    <path
                                                                        d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                                </svg>
                                                                Télécharger PDF
                                                            </a> --}}
                                                            {{-- <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item text-danger" href="#"
                                                                wire:click="confirmDelete({{ $document->id }})"
                                                                wire:confirm="Êtes-vous sûr de vouloir supprimer ce document ?">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="icon dropdown-item-icon" width="24"
                                                                    height="24" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor"
                                                                    fill="none" stroke-linecap="round"
                                                                    stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <line x1="4" y1="7"
                                                                        x2="20" y2="7" />
                                                                    <line x1="10" y1="11"
                                                                        x2="10" y2="17" />
                                                                    <line x1="14" y1="11"
                                                                        x2="14" y2="17" />
                                                                    <path
                                                                        d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                    <path
                                                                        d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                </svg>
                                                                Supprimer
                                                            </a> --}}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center py-4">
                                                    <div class="empty">
                                                        <div class="empty-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                                <path
                                                                    d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                            </svg>
                                                        </div>
                                                        <p class="empty-title">Aucun document trouvé</p>
                                                        <p class="empty-subtitle">
                                                            Commencez par créer votre premier document ou modifiez vos
                                                            critères de recherche.
                                                        </p>
                                                        <div class="empty-action">
                                                            <a href="{{ route('gerant.prestation.create') }}"
                                                                class="btn btn-primary">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="24" height="24" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <line x1="12" y1="5" x2="12"
                                                                        y2="19" />
                                                                    <line x1="5" y1="12" x2="19"
                                                                        y2="12" />
                                                                </svg>
                                                                Créer un document
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            @if ($documents->hasPages())
                                <div class="card-footer d-flex align-items-center">
                                    <p class="m-0 text-muted">
                                        Affichage de <span>{{ $documents->firstItem() ?? 0 }}</span> à
                                        <span>{{ $documents->lastItem() ?? 0 }}</span>
                                        sur <span>{{ $documents->total() }}</span> entrées
                                    </p>
                                    <ul class="pagination m-0 ms-auto">
                                        {{ $documents->links() }}
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
