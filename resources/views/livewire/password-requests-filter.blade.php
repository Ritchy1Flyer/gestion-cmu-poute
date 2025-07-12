<div class="page-wrapper">
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">Demandes de réinitialisation de mot de passe</h2>
                </div>
            </div>
        </div>
    </div>


    <div class="page-body">
        <div class="container-xl">
            <!-- Messages d'alerte globaux (pour les actions non-Livewire) -->
            @if (session('success') && !session()->has('livewire'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    <div class="d-flex">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M5 12l5 5l10 -10" />
                            </svg>
                        </div>
                        <div>{{ session('success') }}</div>
                    </div>
                    <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                </div>
            @endif

            @if (session('error') && !session()->has('livewire'))
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <div class="d-flex">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M18 6l-12 12" />
                                <path d="M6 6l12 12" />
                            </svg>
                        </div>
                        <div>{{ session('error') }}</div>
                    </div>
                    <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                </div>
            @endif

            <!-- Composant Livewire -->
            <!-- Filtres -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" wire:model.live.debounce.300ms="search" class="form-control"
                                placeholder="Rechercher par nom ou email...">
                        </div>
                        <div class="col-md-4">
                            <select wire:model.live="statusFilter" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="pending">En attente</option>
                                <option value="processed">Traités</option>
                                <option value="rejected">Rejetés</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" wire:click="resetFilters" class="btn btn-outline-secondary w-100">
                                Réinitialiser
                            </button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Liste des demandes (structure conservée) -->
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Email</th>
                                <th>Statut</th>
                                <th>Date de demande</th>
                                <th>Traité le</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requests as $request)
                                <tr class="request-row" wire:key="request-{{ $request->id }}"
                                    data-name="{{ strtolower($request->user->prenom . ' ' . $request->user->nom) }}"
                                    data-email="{{ strtolower($request->email) }}" data-status="{{ $request->status }}">
                                    <td>
                                        <div class="d-flex py-1 align-items-center">
                                            <span class="avatar me-2">
                                                {{ strtoupper(substr($request->user->prenom, 0, 1) . substr($request->user->nom, 0, 1)) }}
                                            </span>
                                            <div class="flex-fill">
                                                <div class="font-weight-medium">
                                                    {{ $request->user->prenom }} {{ $request->user->nom }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $request->email }}</td>
                                    <td>{!! $request->status_badge !!}</td>
                                    <td>{{ $request->requested_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if ($request->processed_at)
                                            {{ $request->processed_at->format('d/m/Y H:i') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-list flex-nowrap">
                                            <a href="{{ route('admin.password-requests.show', $request) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                Voir
                                            </a>
                                            @if ($request->status === 'pending')
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        Actions
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <button type="button"
                                                            wire:click="processRequest({{ $request->id }}, 'process')"
                                                            class="dropdown-item text-success"
                                                            wire:loading.attr="disabled"
                                                            wire:target="processRequest({{ $request->id }}, 'process')">
                                                            <span wire:loading.remove
                                                                wire:target="processRequest({{ $request->id }}, 'process')">
                                                                Générer un nouveau mot de passe
                                                            </span>
                                                            <span wire:loading
                                                                wire:target="processRequest({{ $request->id }}, 'process')">
                                                                <span class="spinner-border spinner-border-sm me-1"
                                                                    role="status"></span>
                                                                Traitement...
                                                            </span>
                                                        </button>
                                                        <div class="dropdown-divider"></div>
                                                        <button type="button"
                                                            wire:click="processRequest({{ $request->id }}, 'reject')"
                                                            class="dropdown-item text-danger"
                                                            wire:loading.attr="disabled"
                                                            wire:target="processRequest({{ $request->id }}, 'reject')">
                                                            <span wire:loading.remove
                                                                wire:target="processRequest({{ $request->id }}, 'reject')">
                                                                Rejeter la demande
                                                            </span>
                                                            <span wire:loading
                                                                wire:target="processRequest({{ $request->id }}, 'reject')">
                                                                <span class="spinner-border spinner-border-sm me-1"
                                                                    role="status"></span>
                                                                Rejet...
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="empty">
                                            <p class="empty-title">Aucune demande trouvée</p>
                                            @if ($search || $statusFilter)
                                                <p class="empty-subtitle text-muted">
                                                    Aucune demande ne correspond à vos critères de recherche.
                                                </p>
                                                <div class="empty-action">
                                                    <button wire:click="resetFilters" class="btn btn-outline-primary">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                                                            <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                                                        </svg>
                                                        Réinitialiser les filtres
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($requests->hasPages())
                    <div class="card-footer">
                        {{ $requests->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('layouts.composants.footer')
</div>
