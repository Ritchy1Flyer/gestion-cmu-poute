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
    </div>

    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
            <thead>
                <tr>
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
                            <div class="d-flex align-items-center">
                                <span
                                    class="avatar avatar-sm me-2">{{ substr($adherent->user->nom, 0, 1) }}{{ substr($adherent->user->prenom, 0, 1) }}</span>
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
                            <a href="tel:{{ $adherent->telephone }}" class="text-reset">{{ $adherent->telephone }}</a>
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
                                {{-- <a class="btn btn-sm btn-outline-primary"
                                    href="{{ route('gerant.adherants.show', $adherent->id) }}"
                                    onclick="viewAdherent({{ $adherent->id }})" title="Voir les détails">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </a> --}}
                                <a class="btn btn-sm btn-outline-warning"href="{{ route('gerant.adherants.edit', $adherent->id) }}"
                                    title="Modifier">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </a>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                        data-bs-toggle="dropdown">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <circle cx="12" cy="12" r="1"></circle>
                                            <circle cx="12" cy="5" r="1"></circle>
                                            <circle cx="12" cy="19" r="1"></circle>
                                        </svg>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item text-danger"
                                            href="{{ route('gerant.adherants.destroy', $adherent->id) }}">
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
    @if ($adherents->hasPages())
        <div class="card-footer">
            {{ $adherents->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    @endif

</div>
