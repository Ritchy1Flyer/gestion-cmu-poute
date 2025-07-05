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
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown"
                    @if (empty($selectedIds)) disabled @endif>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon me-1">
                        <path d="M9 12l2 2 4-4"></path>
                        <path d="M21 12c.552 0 1-.448 1-1s-.448-1-1-1"></path>
                    </svg>
                    Actions en lot ({{ count($selectedIds) }})
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#" wire:click="bulkAction('activate')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22,4 12,14.01 9,11.01"></polyline>
                        </svg>
                        Activer la sélection
                    </a>
                    <a class="dropdown-item" href="#" wire:click="bulkAction('deactivate')">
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
                    <a class="dropdown-item text-danger" href="#" wire:click="bulkAction('delete')"
                        wire:confirm="Êtes-vous sûr de vouloir supprimer les adhérents sélectionnés ?">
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
                        <input class="form-check-input" type="checkbox" wire:model.live="selectAll"
                            wire:click="toggleSelectAll">
                    </th>
                    <th>
                        <button class="btn btn-sm btn-ghost" wire:click="sortBy('nom')">
                            Nom
                            @if ($sortColumn === 'nom')
                                @if ($sortDirection === 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </button>
                    </th>
                    <th>
                        <button class="btn btn-sm btn-ghost" wire:click="sortBy('prenom')">
                            Prénom
                            @if ($sortColumn === 'prenom')
                                @if ($sortDirection === 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </button>
                    </th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>
                        <button class="btn btn-sm btn-ghost" wire:click="sortBy('date_entree')">
                            Date d'inscription
                            @if ($sortColumn === 'date_entree')
                                @if ($sortDirection === 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </button>
                    </th>
                    <th>Statut</th>
                    <th class="w-1">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($adherents as $adherent)
                    <tr data-id="{{ $adherent->id }}" class="table-row">
                        <td>
                            <input class="form-check-input" type="checkbox" value="{{ $adherent->id }}"
                                wire:model.live="selectedIds">
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if ($adherent->photoProfil)
                                    <span class="avatar avatar-sm me-2"
                                        style="background-image: url('{{ Storage::url($adherent->photoProfil) }}')"></span>
                                @else
                                    <span
                                        class="avatar avatar-sm me-2">{{ substr($adherent->user->nom, 0, 1) }}{{ substr($adherent->user->prenom, 0, 1) }}</span>
                                @endif
                                <div>
                                    <strong>{{ $adherent->user->nom }}</strong>
                                    @if ($adherent->carnet)
                                        <div class="text-muted small">{{ $adherent->carnet->numero_carnet }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $adherent->user->prenom }}</td>
                        <td>
                            <a href="mailto:{{ $adherent->user->email }}"
                                class="text-reset">{{ $adherent->user->email }}</a>
                        </td>
                        <td>
                            <a href="tel:{{ $adherent->telephone }}"
                                class="text-reset">{{ $adherent->telephone }}</a>
                        </td>
                        <td>
                            <span class="text-muted">{{ $adherent->date_entree->format('d/m/Y') }}</span>
                            <div class="small text-muted">{{ $adherent->date_entree->diffForHumans() }}</div>
                        </td>
                        <td>
                            @php
                                $isActive = $adherent->user->email_verified_at !== null;
                                $isPending = $adherent->created_at > now()->subDays(7) && !$isActive;
                            @endphp

                            @if ($isActive)
                                <span class="badge bg-success">Actif</span>
                            @elseif($isPending)
                                <span class="badge bg-warning">En attente</span>
                            @else
                                <span class="badge bg-secondary">Inactif</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <button class="btn btn-sm btn-outline-primary"
                                    onclick="viewAdherent({{ $adherent->id }})" title="Voir les détails">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                                <button class="btn btn-sm btn-outline-warning"
                                    onclick="editAdherent({{ $adherent->id }})" title="Modifier">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                        data-bs-toggle="dropdown">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon">
                                            <circle cx="12" cy="12" r="1"></circle>
                                            <circle cx="12" cy="5" r="1"></circle>
                                            <circle cx="12" cy="19" r="1"></circle>
                                        </svg>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#"
                                            onclick="generateCard({{ $adherent->id }})">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon me-2">
                                                <rect x="1" y="4" width="22" height="16" rx="2"
                                                    ry="2"></rect>
                                                <line x1="1" y1="10" x2="23" y2="10">
                                                </line>
                                            </svg>
                                            Générer la carte
                                        </a>
                                        <a class="dropdown-item" href="#"
                                            onclick="sendCredentials({{ $adherent->id }})">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon me-2">
                                                <path
                                                    d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                                </path>
                                                <polyline points="22,6 12,13 2,6"></polyline>
                                            </svg>
                                            Envoyer identifiants
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item text-danger" href="#"
                                            onclick="deleteAdherent({{ $adherent->id }})">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon me-2">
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
                        <td colspan="8" class="text-center py-5">
                            <div class="empty">
                                <div class="empty-img">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="128" height="128"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                </div>
                                <p class="empty-title">Aucun adhérent trouvé</p>
                                <p class="empty-subtitle text-muted">
                                    Essayez d'ajuster vos filtres ou créez un nouvel adhérent.
                                </p>
                                <div class="empty-action">
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modal-create-adherent">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon me-1">
                                            <line x1="12" y1="5" x2="12" y2="19">
                                            </line>
                                            <line x1="5" y1="12" x2="19" y2="12">
                                            </line>
                                        </svg>
                                        Créer un adhérent
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination moderne -->
    @if ($adherents->hasPages())
        <div class="card-footer">
            <div class="row align-items-center">
                <div class="col">
                    <p class="m-0 text-secondary">
                        Affichage de <strong>{{ $adherents->firstItem() ?? 1 }}</strong> à
                        <strong>{{ $adherents->lastItem() ?? 0 }}</strong> sur
                        <strong>{{ $adherents->total() ?? 0 }}</strong> entrées
                    </p>
                </div>
                <div class="col-auto">
                    {{ $adherents->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
