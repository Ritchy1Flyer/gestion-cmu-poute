<div class="col-12">
    <div class="card">
        <div class="card-header">
            <div class="row w-full">
                <div class="col">
                    <h3 class="card-title mb-0">Bénéficiaires</h3>
                    <p class="text-secondary m-0">
                        {{ $beneficiaires->total() }} bénéficiaire(s) affiché(s)
                    </p>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-selectable card-table table-vcenter text-nowrap">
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
                        <th>
                            <button class="btn btn-sm btn-ghost" wire:click="sortBy('email')">
                                Email
                                @if ($sortColumn === 'email')
                                    @if ($sortDirection === 'asc')
                                        ↑
                                    @else
                                        ↓
                                    @endif
                                @endif
                            </button>
                        </th>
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
                        <th>Âge</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($beneficiaires as $adherent)
                        <tr>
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
                                    <strong>{{ $adherent->user->nom }}</strong>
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
                            <td>
                                <span class="badge bg-secondary">{{ $adherent->date_naissance->age }} ans</span>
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
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon me-1">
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

        <!-- Pagination -->
        @if ($beneficiaires->hasPages())
            <div class="card-footer">
                <div class="row g-2 justify-content-center justify-content-sm-between">
                    <div class="col-auto d-flex align-items-center">
                        <p class="m-0 text-secondary">
                            Affichage de <strong>{{ $beneficiaires->firstItem() ?? 0 }}</strong> à
                            <strong>{{ $beneficiaires->lastItem() ?? 0 }}</strong> sur
                            <strong>{{ $beneficiaires->total() }}</strong> entrées
                        </p>
                    </div>
                    <div class="col-auto">
                        {{ $beneficiaires->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
