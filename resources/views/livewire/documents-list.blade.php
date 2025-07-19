<div class="page-wrapper">
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">Gestion des documents médicaux</h2>
                    <div class="text-muted mt-1">Gérez tous les prestations bénéficiaires </div>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="{{ route('gerant.prestation.create') }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-files">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M15 3v4a1 1 0 0 0 1 1h4" />
                                <path d="M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2z" />
                                <path d="M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2" />
                            </svg>
                            Nouveau Documents
                        </a>
                        <button class="btn btn-success" wire:click="toggleFilters">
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
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="page-body">
        <div class="container-xl">
            @if ($showFilters)
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon me-2">
                                <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46 22,3"></polygon>
                            </svg>
                            Filtres et Recherche
                        </h3>
                        <div class="card-actions">
                            <button class="btn btn-sm btn-outline-secondary" wire:click="resetAllFilters">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                                    <polyline points="1,4 1,10 7,10"></polyline>
                                    <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                                </svg>
                                Réinitialiser
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Recherche principale -->
                            <div class="col-md-4">
                                <label class="form-label">Recherche Globale</label>
                                <div class="input-group position-relative">
                                    <span class="input-group-text">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <path d="m21 21-4.35-4.35"></path>
                                        </svg>
                                    </span>
                                    <input type="text" class="form-control"
                                        wire:model.live.debounce.300ms="globalSearch"
                                        placeholder="Nom, prénom, email, téléphone..." autocomplete="off">
                                    @if ($globalSearch)
                                        <button class="btn btn-outline-secondary" type="button"
                                            wire:click="clearSearch">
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
                                    @endif
                                    <!-- Suggestions de recherche -->
                                    @if ($showSuggestions && count($suggestions) > 0)
                                        <div class="dropdown-menu show position-absolute w-100"
                                            style="top: 100%; z-index: 1000;">
                                            @foreach ($suggestions as $suggestion)
                                                <button class="dropdown-item"
                                                    wire:click="selectSuggestion({{ json_encode($suggestion) }})">
                                                    <strong>{{ $suggestion['name'] }}</strong><br>
                                                    <small class="text-muted">{{ $suggestion['email'] }} -
                                                        {{ $suggestion['telephone'] }}</small>
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <!-- Filtre par type de document -->
                            <div class="col-md-2">
                                <label class="form-label">Type de Document</label>
                                <select class="form-select" wire:model.live="typeDocumentFilter">
                                    <option value="">Tous</option>
                                    <option value="Lettre de Garantie">Lettre de Garantie</option>
                                    <option value="Bon de Pharmacie">Bon de Pharmacie</option>
                                    <option value="Attestation">Attestation</option>
                                </select>
                            </div>
                            <!-- Filtre par statut -->
                            <div class="col-md-2">
                                <label class="form-label">Statut</label>
                                <select class="form-select" wire:model.live="statusFilter">
                                    <option value="">Tous</option>
                                    <option value="active">Actif</option>
                                    <option value="expired">Expiré</option>
                                    <option value="pending">En attente</option>
                                    <option value="cancelled">Annulé</option>
                                </select>
                            </div>
                            <!-- Filtre par type de structure -->
                            <div class="col-md-2">
                                <label class="form-label">Type de Structure</label>
                                <select class="form-select" wire:model.live="structureTypeFilter">
                                    <option value="">Tous</option>
                                    <option value="Hôpital">Hôpital</option>
                                    <option value="Clinique">Clinique</option>
                                    <option value="Pharmacie">Pharmacie</option>
                                </select>
                            </div>
                            <!-- Filtre par période -->
                            <div class="col-md-2">
                                <label class="form-label">Date d'émission</label>
                                <input type="date" class="form-control" wire:model.live="dateEmissionFrom"
                                    placeholder="Du">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Au</label>
                                <input type="date" class="form-control" wire:model.live="dateEmissionTo"
                                    placeholder="Au">
                            </div>
                            <!-- Filtre par montant -->
                            <div class="col-md-2">
                                <label class="form-label">Montant Min</label>
                                <input type="number" class="form-control" wire:model.live="montantMin"
                                    placeholder="Montant Min">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Montant Max</label>
                                <input type="number" class="form-control" wire:model.live="montantMax"
                                    placeholder="Montant Max">
                            </div>
                            <!-- Filtre par créateur -->
                            <div class="col-md-2">
                                <label class="form-label">Créé par</label>
                                <select class="form-select" wire:model.live="createdByFilter">
                                    <option value="">Tous</option>
                                    @foreach ($this->users as $user)
                                        <option value="{{ $user->id }}">{{ $user->nom }} {{ $user->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-files">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M15 3v4a1 1 0 0 0 1 1h4" />
                                    <path d="M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2z" />
                                    <path d="M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2" />
                                </svg>
                                Liste des Documents
                            </h3>
                        </div>

                        <div class="table-responsive">
                            <table class="table card-table table-vcenter text-nowrap datatable">
                                <thead>
                                    <tr>
                                        <th>Code Bénéficiaire</th>
                                        <th>Bénéficiaire</th>
                                        <th>Type Document</th>
                                        <th>Structure</th>
                                        <th>Date Émission</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($documents as $document)
                                        <tr>
                                            <td>
                                                <span
                                                    class="badge bg-blue-lt">{{ $document->code_beneficiaire }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex py-1 align-items-center">
                                                    <span class="avatar me-2"
                                                        style="background-image: url(https://ui-avatars.com/api/?name={{ urlencode($document->user->nom ?? 'N/A') }}&background=206bc4&color=fff)"></span>
                                                    <div class="flex-fill">
                                                        <div class="font-weight-medium">
                                                            {{ $document->user->nom ?? 'N/A' }}
                                                            {{ $document->user->prenom ?? '' }}</div>
                                                        <div class="text-muted">Carnet: {{ $document->carnet_id }}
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
                                                        {{ ucfirst(str_replace('_', ' ', $document->structureSanitaire->typeStructure ?? '')) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                {{ $document->date_emission ? \Carbon\Carbon::parse($document->date_emission)->format('d/m/Y') : 'N/A' }}
                                            </td>
                                            <td>
                                                @if ($document->date_expiration && \Carbon\Carbon::parse($document->date_expiration)->isPast())
                                                    <span class="badge bg-red-lt">Expiré</span>
                                                @else
                                                    <span class="badge bg-green-lt">Actif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-list flex-nowrap">
                                                    <a href="{{ route('gerant.prestation.pdf', $document->id) }}"
                                                        class="btn btn-white btn-sm">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                            <path
                                                                d="M21 12c-2.4 3.6 -6 6 -9 6c-3 0 -6.6 -2.4 -9 -6c2.4 -3.6 6 -6 9 -6c3 0 6.6 2.4 9 6" />
                                                        </svg>
                                                        Voir
                                                    </a>
                                                    <a href="#" class="btn btn-white btn-sm"
                                                        wire:click="editDocument({{ $document->id }})">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path
                                                                d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                            <path
                                                                d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                            <path d="M16 5l3 3" />
                                                        </svg>
                                                        Modifier
                                                    </a>
                                                    <div class="dropdown">
                                                        <button
                                                            class="btn btn-white btn-sm dropdown-toggle align-text-top"
                                                            data-bs-toggle="dropdown">
                                                            Actions
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end">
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
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4">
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
                                                        <p class="empty-subtitle text-muted">
                                                            Commencez par créer votre premier document ou modifiez vos
                                                            critères de
                                                            recherche.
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
                        </div>

                        {{-- Modal de détails du document  --}}
                        @if ($showModal)
                            <div class="modal modal-blur fade show" style="display: block;" tabindex="-1"
                                role="dialog" aria-modal="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Détails du Document</h5>
                                            <button type="button" class="btn-close" wire:click="closeModal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            @if ($selectedDocument)
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6>Informations Bénéficiaire</h6>
                                                        <table class="table table-sm">
                                                            <tr>
                                                                <td><strong>Code:</strong></td>
                                                                <td>{{ $selectedDocument->code_beneficiaire }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Nom:</strong></td>
                                                                <td>{{ $selectedDocument->user->nom ?? 'N/A' }}
                                                                    {{ $selectedDocument->user->prenom ?? '' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Carnet:</strong></td>
                                                                <td>{{ $selectedDocument->carnet_id }}</td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6>Informations Document</h6>
                                                        <table class="table table-sm">
                                                            <tr>
                                                                <td><strong>Type:</strong></td>
                                                                <td>{{ ucfirst(str_replace('_', ' ', $selectedDocument->typeDocument)) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Date émission:</strong></td>
                                                                <td>{{ $selectedDocument->date_emission ? \Carbon\Carbon::parse($selectedDocument->date_emission)->format('d/m/Y') : 'N/A' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Date expiration:</strong></td>
                                                                <td>{{ $selectedDocument->date_expiration ? \Carbon\Carbon::parse($selectedDocument->date_expiration)->format('d/m/Y') : 'N/A' }}
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>

                                                <hr>

                                                <h6>Structure Sanitaire</h6>
                                                <table class="table table-sm">
                                                    <tr>
                                                        <td><strong>Nom:</strong></td>
                                                        <td>{{ $selectedDocument->structureSanitaire->nomStructure ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Type:</strong></td>
                                                        <td>{{ ucfirst(str_replace('_', ' ', $selectedDocument->structureSanitaire->typeStructure ?? '')) }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Adresse:</strong></td>
                                                        <td>{{ $selectedDocument->structureSanitaire->adresse ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                </table>

                                                <hr>

                                                <!-- Détails spécifiques selon le type -->
                                                @switch($selectedDocument->typeDocument)
                                                    @case('bon_pharmacie')
                                                        <h6>Médicaments</h6>
                                                        @if ($selectedDocument->bonPharmacies->count() > 0)
                                                            <div class="table-responsive">
                                                                <table class="table table-sm">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Médicament</th>
                                                                            <th>Unité</th>
                                                                            <th>Montant</th>
                                                                            <th>Taux</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($selectedDocument->bonPharmacies as $bon)
                                                                            <tr>
                                                                                <td>{{ $bon->medicament }}</td>
                                                                                <td>{{ $bon->unite }}</td>
                                                                                <td>{{ number_format($bon->montant, 2) }} €</td>
                                                                                <td>{{ $bon->taux }}%</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        @else
                                                            <p class="text-muted">Aucun médicament enregistré</p>
                                                        @endif
                                                    @break

                                                    @case('attestation')
                                                        <h6>Prestations</h6>
                                                        @if ($selectedDocument->attestations->count() > 0)
                                                            <div class="table-responsive">
                                                                <table class="table table-sm">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Nature Prestation</th>
                                                                            <th>Montant</th>
                                                                            <th>Part MS</th>
                                                                            <th>Part Bénéficiaire</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($selectedDocument->attestations as $attestation)
                                                                            <tr>
                                                                                <td>{{ $attestation->naturePrestation }}</td>
                                                                                <td>{{ number_format($attestation->montants, 2) }}
                                                                                    €</td>
                                                                                <td>{{ number_format($attestation->partMs, 2) }} €
                                                                                </td>
                                                                                <td>{{ number_format($attestation->partBeneficiaire, 2) }}
                                                                                    €</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        @else
                                                            <p class="text-muted">Aucune prestation enregistrée</p>
                                                        @endif
                                                    @break

                                                    @case('lettre_garantie')
                                                        <h6>Services Garantis</h6>
                                                        @if ($selectedDocument->lettre_garantie->count() > 0)
                                                            <div class="table-responsive">
                                                                <table class="table table-sm">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Acte/Service</th>
                                                                            <th>Date Garantie</th>
                                                                            <th>Montant</th>
                                                                            <th>Part MS</th>
                                                                            <th>Part Bénéficiaire</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($selectedDocument->lettre_garantie as $lettre)
                                                                            <tr>
                                                                                <td>{{ $lettre->acte_service_garantie }}</td>
                                                                                <td>{{ $lettre->date_garantie ? \Carbon\Carbon::parse($lettre->date_garantie)->format('d/m/Y') : 'N/A' }}
                                                                                </td>
                                                                                <td>{{ number_format($lettre->montants, 2) }} €
                                                                                </td>
                                                                                <td>{{ number_format($lettre->partMs, 2) }} €</td>
                                                                                <td>{{ number_format($lettre->partBeneficiaire, 2) }}
                                                                                    €</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        @else
                                                            <p class="text-muted">Aucun service garanti enregistré</p>
                                                        @endif
                                                    @break
                                                @endswitch
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                wire:click="closeModal">Fermer</button>
                                            <button type="button" class="btn btn-primary"
                                                wire:click="downloadPdf({{ $selectedDocument->id ?? 0 }})">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                                    <polyline points="7,11 12,16 17,11" />
                                                    <line x1="12" y1="4" x2="12" y2="16" />
                                                </svg>
                                                Télécharger PDF
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-backdrop fade show"></div>
                        @endif
                        @if (session()->has('success'))
                            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l5 5l10 -10" />
                                </svg>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session()->has('error'))
                            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <circle cx="12" cy="12" r="9" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
