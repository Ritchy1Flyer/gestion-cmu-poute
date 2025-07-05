<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                <path d="M3 6h18"></path>
                <path d="M3 12h18"></path>
                <path d="M3 18h18"></path>
            </svg>
            Liste des Bénéficiaires
        </h3>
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
                    <th>Date de Naissance</th>
                    <th>Lieu de Naissance</th>
                    <th>Code Bénéficiaire</th>
                    <th>Carnet</th>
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
                </tr>
            </thead>
            <tbody>
                @forelse ($beneficiaires as $adherent)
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

                        <td>{{ $adherent->date_naissance->format('d/m/Y') }}</td>
                        <td>{{ $adherent->lieu_naissance }}</td>
                        <td>
                            <code>{{ $adherent->code_beneficiaire }}</code>
                        </td>
                        <td>
                            @if ($adherent->carnet)
                                <span class="badge bg-blue">{{ $adherent->carnet->numero_carnet }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            <span class="text-muted">{{ $adherent->date_entree->format('d/m/Y') }}</span>
                            <div class="small text-muted">{{ $adherent->date_entree->diffForHumans() }}</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-5">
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
                                <p class="empty-title">Aucun bénéficiaire trouvé</p>
                                <p class="empty-subtitle text-muted">
                                    Essayez d'ajuster vos filtres de recherche.
                                </p>
                                <div class="empty-action">
                                    <button class="btn btn-primary" wire:click="resetAllFilters">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                            <path d="M3 3v5h5" />
                                        </svg>
                                        Réinitialiser les filtres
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
    @if ($beneficiaires->hasPages())
        <div class="card-footer">
            <div class="row align-items-center">
                <div class="col">
                    <p class="m-0 text-secondary">
                        Affichage de <strong>{{ $beneficiaires->firstItem() ?? 1 }}</strong> à
                        <strong>{{ $beneficiaires->lastItem() ?? 0 }}</strong> sur
                        <strong>{{ $beneficiaires->total() ?? 0 }}</strong> entrées
                    </p>
                </div>
                <div class="col-auto">
                    {{ $beneficiaires->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
