<div class="row mb-4">
    <div class="col-12">
        <div class="card carnet-info-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <div class="avatar avatar-xl mb-3">
                            <img src="{{ asset('storage/' . $carnet->adherentPrincipal->photoProfil) }}"
                                alt="Photo profil" class="avatar-img rounded-circle">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h3 class="text-white mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="me-2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            Adhérent Principal
                        </h3>
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="text-white mb-1">
                                    {{ $carnet->adherentPrincipal->user->prenom }}
                                    {{ $carnet->adherentPrincipal->user->nom }}
                                </h4>
                                <p class="text-white-50 mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                        <path
                                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                        </path>
                                    </svg>
                                    {{ $carnet->adherentPrincipal->telephone }}
                                </p>
                                <p class="text-white-50 mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                        <path
                                            d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                        </path>
                                        <polyline points="22,6 12,13 2,6"></polyline>
                                    </svg>
                                    {{ $carnet->adherentPrincipal->user->email }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="text-white-50 mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2">
                                        </rect>
                                        <line x1="16" x2="16" y1="2" y2="6"></line>
                                        <line x1="8" x2="8" y1="2" y2="6"></line>
                                        <line x1="3" x2="21" y1="10" y2="10"></line>
                                    </svg>
                                    Adhésion: {{ $carnet->date_creation->format('d/m/Y') }}
                                </p>
                                <p class="text-white-50 mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12,6 12,12 16,14"></polyline>
                                    </svg>
                                    Expire: {{ $carnet->date_expiration->format('d/m/Y') }}
                                </p>
                                <p class="text-white-50 mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    {{ $carnet->adherentPrincipal->lieu_naissance }}, Sénégal
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="mb-3">
                            @php
                                $isActive = $carnet->date_expiration > now();
                                $isExpiringSoon = $carnet->date_expiration->diffInDays(now()) <= 30 && $isActive;
                            @endphp
                            <span
                                class="badge fs-3 px-3 py-2 {{ $isActive ? ($isExpiringSoon ? 'bg-warning' : 'bg-success') : 'bg-danger' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                    @if ($isActive)
                                        <polyline points="20,6 9,17 4,12"></polyline>
                                    @else
                                        <line x1="18" x2="6" y1="6" y2="18"></line>
                                        <line x1="6" x2="18" y1="6" y2="18"></line>
                                    @endif
                                </svg>
                                {{ $isActive ? ($isExpiringSoon ? 'Expire bientôt' : 'Actif') : 'Expiré' }}
                            </span>
                        </div>
                        <h4 class="text-white mb-1">{{ $carnet->numero_carnet }}</h4>
                        <p class="text-white-50 mb-0">Numéro de carnet</p>

                        @if ($isExpiringSoon)
                            <div class="mt-3">
                                <button class="btn btn-warning btn-sm" onclick="extendCarnet({{ $carnet->id }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12,6 12,12 16,14"></polyline>
                                    </svg>
                                    Prolonger
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
