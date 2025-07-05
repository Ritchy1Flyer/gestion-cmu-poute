<div class="row row-cards">
    @if (count($selectedIds) > 0)
        <div class="col-12 mb-3">
            <div class="alert alert-info d-flex align-items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon me-2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <div class="flex-grow-1">
                    <strong>{{ count($selectedIds) }}</strong> carnet(s) sélectionné(s)
                </div>
                <button class="btn btn-sm btn-outline-secondary" wire:click="$set('selectedIds', [])">
                    Désélectionner tout
                </button>
            </div>
        </div>
    @endif

    @forelse ($carnets as $carnet)
        <div class="col-md-6 col-lg-4">
            <div class="card {{ in_array($carnet->id, $selectedIds) ? 'border-primary' : '' }}">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <input class="form-check-input me-2" type="checkbox" value="{{ $carnet->id }}"
                            wire:model.live="selectedIds">
                        <h3 class="card-title flex-grow-1">{{ $carnet->numero_carnet }}</h3>
                    </div>
                </div>

                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        @if ($carnet->adherentPrincipal->photoProfil)
                            <span class="avatar avatar-md me-3"
                                style="background-image: url('{{ Storage::url($carnet->adherentPrincipal->photoProfil) }}')"></span>
                        @else
                            <span class="avatar avatar-md me-3">
                                {{ substr($carnet->adherentPrincipal->user->nom, 0, 1) }}{{ substr($carnet->adherentPrincipal->user->prenom, 0, 1) }}
                            </span>
                        @endif
                        <div>
                            <div class="font-weight-medium">
                                {{ $carnet->adherentPrincipal->user->nom }}
                                {{ $carnet->adherentPrincipal->user->prenom }}
                            </div>
                            <div class="text-muted small">Adhérent principal</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="text-muted small">Bénéficiaires</div>
                            <div class="h4 mb-0">{{ $carnet->adherents_count }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Statut</div>
                            <div>
                                @if ($carnet->date_expiration > now())
                                    @if ($carnet->date_expiration <= now()->addDays(30))
                                        <span class="badge bg-warning">Expire bientôt</span>
                                    @else
                                        <span class="badge bg-success">Actif</span>
                                    @endif
                                @else
                                    <span class="badge bg-danger">Expiré</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-muted small">
                                Créé le {{ $carnet->date_creation->format('d/m/Y') }}
                            </div>
                            <div class="text-muted small">
                                Expire le {{ $carnet->date_expiration->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('carnet.show', $carnet->id) }}" class="btn btn-sm btn-primary">
                                Voir
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="empty">
                <div class="empty-img">
                    <svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round"
                        stroke-linejoin="round" class="icon">
                        <rect width="20" height="14" x="2" y="5" rx="2" />
                        <line x1="2" x2="22" y1="10" y2="10" />
                    </svg>
                </div>
                <p class="empty-title">Aucun carnet trouvé</p>
                <p class="empty-subtitle text-secondary">
                    Il n'y a actuellement aucun carnet correspondant à vos critères de recherche.
                </p>
                <div class="empty-action">
                    <button class="btn btn-primary" wire:click="resetAllFilters">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-1">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                            <path d="M3 3v5h5" />
                        </svg>
                        Réinitialiser les filtres
                    </button>
                </div>
            </div>
        </div>
    @endforelse
</div>
