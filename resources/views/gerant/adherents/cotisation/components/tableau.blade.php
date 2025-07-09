{{-- Tableau principal --}}
<div class="card">
    <div class="card-header">
        <div class="row w-100">
            <div class="col">
                <h3 class="card-title mb-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="icon me-2">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                    Liste des Bénéficiaire et leurs Cotisations
                </h3>
            </div>
            <div class="col-auto">
                {{-- Actions en lot --}}
                @if ($selectedIds && count($selectedIds) > 0)
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-primary dropdown-toggle"
                            data-bs-toggle="dropdown">
                            Actions ({{ count($selectedIds) }})
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="#" wire:click="exportSelected">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7,10 12,15 17,10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                    Exporter sélection
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="#" wire:click="deleteSelected"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ces cotisations ?')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                        <polyline points="3,6 5,6 21,6"></polyline>
                                        <path
                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                        </path>
                                    </svg>
                                    Supprimer sélection
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif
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
                            BÉNÉFICIAIRE
                            @if ($sortColumn === 'nom')
                                @if ($sortDirection === 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </button>
                    </th>
                    <th>CODE BÉNÉFICIAIRE</th>
                    <th>CARNET</th>
                    <th>COTISATIONS</th>
                    <th>STATUT GLOBAL</th>
                    <th class="w-1">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($adherents as $adherent)
                    @php
                        $cotisationsCount = $adherent->cotisations->count();
                        $lastCotisation = $adherent->cotisations->first();
                        $totalMontant = $adherent->cotisations->sum('montant');
                        $hasExpiredCotisations =
                            $adherent->cotisations
                                ->filter(function ($cotisation) {
                                    return $cotisation->statut === 'expiré';
                                })
                                ->count() > 0;
                        $isExpanded = in_array($adherent->id, $expandedRows ?? []);
                        $rowsToSpan = $isExpanded ? $cotisationsCount + 1 : 1;
                    @endphp

                    {{-- Ligne principale de l'adhérent --}}
                    <tr>
                        <td @if ($rowsToSpan > 1) rowspan="{{ $rowsToSpan }}" @endif>
                            <input class="form-check-input" type="checkbox" value="{{ $adherent->id }}"
                                wire:model.live="selectedIds">
                        </td>
                        <td @if ($rowsToSpan > 1) rowspan="{{ $rowsToSpan }}" @endif>
                            <div class="d-flex align-items-center">
                                <span class="avatar avatar-sm me-2 bg-secondary text-white">
                                    {{ strtoupper(substr($adherent->user->nom, 0, 1) . substr($adherent->user->prenom, 0, 1)) }}
                                </span>
                                <div>
                                    <div class="fw-bold">{{ $adherent->user->nom }} {{ $adherent->user->prenom }}</div>
                                    <div class="text-muted small">{{ $adherent->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td @if ($rowsToSpan > 1) rowspan="{{ $rowsToSpan }}" @endif>
                            <div>
                                <div class="fw-bold">{{ $adherent->code_beneficiaire }}</div>
                                <div class="text-muted small">02 01</div>
                            </div>
                        </td>
                        <td @if ($rowsToSpan > 1) rowspan="{{ $rowsToSpan }}" @endif>
                            @if ($adherent->carnet)
                                <span class="badge bg-primary">#{{ $adherent->carnet->numero_carnet }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td @if ($rowsToSpan > 1) rowspan="{{ $rowsToSpan }}" @endif>
                            @if ($cotisationsCount > 0)
                                <div>
                                    <div class="fw-bold">{{ $cotisationsCount }} cotisation(s)</div>
                                    <div class="fw-bold text-success">{{ number_format($totalMontant, 0, ',', ' ') }} F
                                    </div>
                                </div>
                            @else
                                <div class="text-muted">
                                    Aucune<br>cotisation
                                </div>
                            @endif
                        </td>
                        <td @if ($rowsToSpan > 1) rowspan="{{ $rowsToSpan }}" @endif>
                            @if ($cotisationsCount === 0)
                                <span class="badge bg-secondary">Aucune</span>
                            @elseif($hasExpiredCotisations)
                                <span class="badge bg-warning">Partiellement expiré</span>
                            @elseif($lastCotisation && $lastCotisation->statut === 'payé')
                                <span class="badge bg-success">À jour</span>
                            @else
                                <span class="badge bg-danger">Expiré</span>
                            @endif
                        </td>
                        <td @if ($rowsToSpan > 1) rowspan="{{ $rowsToSpan }}" @endif>
                            @if ($cotisationsCount > 0)
                                <button type="button" class="btn btn-sm btn-outline-success"
                                    wire:click="toggleCotisationsView({{ $adherent->id }})">
                                    @if ($isExpanded)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <polyline points="18,15 12,9 6,15"></polyline>
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon">
                                            <polyline points="6,9 12,15 18,9"></polyline>
                                        </svg>
                                    @endif
                                </button>
                            @else
                                <button type="button" class="btn btn-sm btn-outline-success" disabled>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon">
                                        <polyline points="6,9 12,15 18,9"></polyline>
                                    </svg>
                                </button>
                            @endif
                        </td>
                    </tr>

                    {{-- Lignes des cotisations détaillées (affichées si expandées) --}}
                    @if ($isExpanded && $cotisationsCount > 0)
                        @foreach ($adherent->cotisations as $cotisation)
                            @php
                                $expirationDate = match (strtolower($cotisation->periodicite)) {
                                    'annuelle' => $cotisation->date_paiement->copy()->addYear(),
                                    'semestrielle' => $cotisation->date_paiement->copy()->addMonths(6),
                                    default => $cotisation->date_paiement->copy()->addMonths(6),
                                };
                                $isExpired = $expirationDate->isPast();
                                $daysUntilExpiration = now()->diffInDays($expirationDate, false);
                            @endphp
                            <tr class="bg-light">
                                <td colspan="4" class="ps-5">
                                    <div class="d-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon me-2 text-success">
                                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                        </svg>
                                        <div>
                                            <div class="fw-bold">{{ $cotisation->periodicite }}</div>
                                            <div class="small text-muted">
                                                {{ $cotisation->date_paiement->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-end">
                                        <div class="fw-bold">{{ number_format($cotisation->montant, 0, ',', ' ') }}
                                        </div>
                                        <div class="fw-bold">F</div>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <div class="small text-muted">
                                            {{ $cotisation->date_paiement->format('d/m/Y') }}</div>
                                        <div class="small text-muted">
                                            {{ $cotisation->date_paiement->diffForHumans() }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $cotisation->typePaiement ?? 'Gérant' }}</span>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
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
                                <p class="empty-subtitle text-muted">Essayez d'ajuster vos filtres de recherche.</p>
                                <div class="empty-action">
                                    <button class="btn btn-primary" wire:click="resetAllFilters">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon me-1">
                                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                                            <path d="M3 3v5h5"></path>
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

    {{-- Pagination --}}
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

{{-- CSS personnalisé pour correspondre exactement à l'image --}}
<style>
    /* Style pour les avatars avec initiales */
    .avatar {
        width: 2rem;
        height: 2rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.75rem;
        border-radius: 0.375rem;
    }

    /* Style pour les lignes expandées */
    .bg-light {
        background-color: #f8f9fa !important;
    }

    /* Améliorer l'espacement des lignes de cotisations */
    .table tbody tr.bg-light td {
        border-top: 1px solid #dee2e6;
        padding: 0.75rem 0.5rem;
    }

    /* Style pour les badges */
    .badge {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.25rem 0.5rem;
    }

    /* Style pour les boutons d'action */
    .btn-outline-success {
        border-color: #198754;
        color: #198754;
    }

    .btn-outline-success:hover {
        background-color: #198754;
        border-color: #198754;
        color: white;
    }

    /* Améliorer l'affichage des montants */
    .text-success {
        color: #198754 !important;
    }

    /* Style pour les en-têtes de colonnes */
    .table thead th {
        font-weight: 600;
        font-size: 0.875rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.025em;
        border-bottom: 2px solid #dee2e6;
    }

    /* Améliorer l'espacement général */
    .table td {
        vertical-align: middle;
        padding: 1rem 0.75rem;
    }

    /* Style pour les codes bénéficiaires */
    .fw-bold {
        font-weight: 600 !important;
    }

    /* Style pour les informations secondaires */
    .text-muted.small {
        font-size: 0.875rem;
        color: #6c757d !important;
    }
</style>
