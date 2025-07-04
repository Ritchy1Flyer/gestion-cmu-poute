<div class="col-md-6 col-lg-4 carnet-card" data-carnet-id="{{ $carnet->id }}">
    <div class="card modern-carnet-card h-100">
        <!-- Header avec photo et infos -->
        <div class="card-header border-0 pb-0">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="avatar avatar-lg">
                        <img src="{{ asset('storage/' . $carnet->adherentPrincipal->photoProfil) }}" alt="Photo profil"
                            class="rounded-circle">
                    </div>
                </div>
                <div class="col">
                    <h3 class="card-title mb-1">
                        {{ $carnet->adherentPrincipal->user->nom }}
                        {{ $carnet->adherentPrincipal->user->prenom }}
                    </h3>
                    <div class="text-secondary">Adhérent Principal</div>
                    <div class="mt-1">
                        @php
                            $isExpired = $carnet->date_expiration < now();
                            $isExpiringSoon = $carnet->date_expiration < now()->addDays(30);
                        @endphp

                        @if ($isExpired)
                            <span class="badge bg-danger">Expiré</span>
                        @elseif($isExpiringSoon)
                            <span class="badge bg-warning">Expire bientôt</span>
                        @else
                            <span class="badge bg-success">Actif</span>
                        @endif
                    </div>
                </div>
                <div class="col-auto">
                    <div class="dropdown">
                        <button class="btn btn-ghost-secondary btn-icon" data-bs-toggle="dropdown">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon">
                                <circle cx="12" cy="12" r="1" />
                                <circle cx="12" cy="5" r="1" />
                                <circle cx="12" cy="19" r="1" />
                            </svg>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="{{ route('carnet.show', $carnet->id) }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                </svg>
                                Voir détails
                            </a>
                            <a class="dropdown-item" href="#" onclick="editCarnet({{ $carnet->id }})">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                    <path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4Z" />
                                </svg>
                                Modifier
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="#"
                                onclick="deleteCarnet({{ $carnet->id }})">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                </svg>
                                Supprimer
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Corps de la carte - Design CMU -->
        <div class="card-body position-relative overflow-hidden">
            <!-- Background gradient -->
            <div class="cmu-card-bg"></div>

            <!-- Logo CMU -->
            <div class="cmu-logo-container">
                <img src="{{ asset('images/logo_cmu_poute.png') }}" alt="CMU Logo" class="cmu-logo">
            </div>

            <!-- Numéro de carnet -->
            <div class="carnet-number">
                {{ $carnet->numero_carnet }}
            </div>

            <!-- Informations du carnet -->
            <div class="carnet-info">
                <div class="row">
                    <div class="col-6">
                        <div class="info-label">Créé le</div>
                        <div class="info-value">{{ $carnet->date_creation->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-6">
                        <div class="info-label">Expire le</div>
                        <div class="info-value">{{ $carnet->date_expiration->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>

            <!-- Nombre de bénéficiaires -->
            <div class="beneficiaires-count">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon me-1">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                {{ $carnet->adherents->count() }} bénéficiaire(s)
            </div>
        </div>

        <!-- Footer avec actions -->
        <div class="card-footer border-0 pt-0">
            <div class="row g-2">
                <div class="col">
                    <button class="btn btn-outline-primary w-100" onclick="showPrincipalInfo({{ $carnet->id }})">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-1">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        Infos Principal
                    </button>
                </div>
                <div class="col">
                    <a href="{{ route('carnet.show', $carnet->id) }}" class="btn btn-primary w-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-1">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        Bénéficiaires
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
