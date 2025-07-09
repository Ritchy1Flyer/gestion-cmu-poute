{{-- @extends('layouts.default-dasbord') --}}
@extends('layouts.default-dasbord')
@section('contenu')
    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Mon profil</h2>
                        <div class="text-muted mt-1">Gérez vos informations personnelles</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page body -->
        <div class="page-body">
            <div class="container-xl">

                <!-- Success Alert -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible mb-4" role="alert">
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

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 9v2m0 4h.01" />
                                    <path d="M12 19a7 7 0 1 0 0 -14a7 7 0 0 0 0 14z" />
                                </svg>
                            </div>
                            <div>{{ session('error') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif


                <!-- Main content grid -->
                <div class="row row-deck row-cards g-4">

                    <!-- Left column - Forms -->
                    <div class="col-lg-8">
                        <div class="row row-cards g-4">

                            <!-- Informations personnelles -->
                            <div class="col-12">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <circle cx="12" cy="7" r="4" />
                                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            </svg>
                                            Informations personnelles
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('profile.update') }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label required">Nom :</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="20" height="20" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                    <circle cx="12" cy="7" r="4" />
                                                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                                </svg>
                                                            </span>
                                                            <input type="text"
                                                                class="form-control @error('nom') is-invalid @enderror"
                                                                name="nom" value="{{ old('nom', $user->nom) }}"
                                                                placeholder="Votre nom complet" required>
                                                        </div>
                                                        @error('nom')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label required">Prenom</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="20" height="20" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <rect x="3" y="5" width="18" height="14"
                                                                        rx="2" />
                                                                    <polyline points="3,7 12,13 21,7" />
                                                                </svg>
                                                            </span>
                                                            <input type="text"
                                                                class="form-control @error('prenom') is-invalid @enderror"
                                                                name="prenom" value="{{ old('prenom', $user->prenom) }}"
                                                                placeholder="votre@email.com" required>
                                                        </div>
                                                        @error('prenom')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label required">Email</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="20" height="20" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <rect x="3" y="5" width="18" height="14"
                                                                        rx="2" />
                                                                    <polyline points="3,7 12,13 21,7" />
                                                                </svg>
                                                            </span>
                                                            <input type="email"
                                                                class="form-control @error('email') is-invalid @enderror"
                                                                name="email" value="{{ old('email', $user->email) }}"
                                                                placeholder="votre@email.com" required>
                                                        </div>
                                                        @error('email')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Téléphone</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="20" height="20" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <path
                                                                        d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                                                </svg>
                                                            </span>
                                                            <input type="tel"
                                                                class="form-control @error('telephone') is-invalid @enderror"
                                                                name="telephone"
                                                                value="{{ old('telephone', $user->telephone) }}"
                                                                placeholder="+33 1 23 45 67 89">
                                                        </div>
                                                        @error('telephone')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                            </div>


                                            <div class="row g-3">


                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Date de naissance</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="20" height="20" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <rect x="4" y="5" width="16" height="16"
                                                                        rx="2" />
                                                                    <line x1="16" y1="3" x2="16"
                                                                        y2="7" />
                                                                    <line x1="8" y1="3" x2="8"
                                                                        y2="7" />
                                                                    <line x1="4" y1="11" x2="20"
                                                                        y2="11" />
                                                                </svg>
                                                            </span>
                                                            <input type="date"
                                                                class="form-control @error('date_naissance') is-invalid @enderror"
                                                                name="date_naissance"
                                                                value="{{ old('date_naissance', optional($user->date_naissance)->format('Y-m-d')) }}">
                                                        </div>
                                                        @error('date_naissance')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Adresse</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="20" height="20" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <circle cx="12" cy="11" r="3" />
                                                            <path
                                                                d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" />
                                                        </svg>
                                                    </span>
                                                    <textarea class="form-control @error('adresse') is-invalid @enderror" name="adresse" rows="3"
                                                        placeholder="Votre adresse complète">{{ old('adresse', $user->adresse) }}</textarea>
                                                </div>
                                                @error('adresse')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-footer">
                                                <button type="submit" class="btn btn-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1"
                                                        width="20" height="20" viewBox="0 0 24 24"
                                                        stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M5 12l5 5l10 -10" />
                                                    </svg>
                                                    Sauvegarder
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Changer mot de passe -->
                            <div class="col-12">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <rect x="3" y="11" width="18" height="11" rx="2"
                                                    ry="2" />
                                                <circle cx="12" cy="16" r="1" />
                                                <path d="M7 11v-4a5 5 0 0 1 10 0v4" />
                                            </svg>
                                            Changer le mot de passe
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('profile.password') }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <div class="mb-3">
                                                <label class="form-label required">Mot de passe actuel</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="20" height="20" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <circle cx="12" cy="12" r="2" />
                                                            <path
                                                                d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                                                        </svg>
                                                    </span>
                                                    <input type="password"
                                                        class="form-control @error('current_password') is-invalid @enderror"
                                                        name="current_password" placeholder="Votre mot de passe actuel"
                                                        required>
                                                </div>
                                                @error('current_password')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label required">Nouveau mot de passe</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="20" height="20" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <rect x="3" y="11" width="18" height="11"
                                                                        rx="2" ry="2" />
                                                                    <circle cx="12" cy="16" r="1" />
                                                                    <path d="M7 11v-4a5 5 0 0 1 10 0v4" />
                                                                </svg>
                                                            </span>
                                                            <input type="password"
                                                                class="form-control @error('password') is-invalid @enderror"
                                                                name="password" placeholder="Nouveau mot de passe"
                                                                required>
                                                        </div>
                                                        @error('password')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label required">Confirmer le mot de
                                                            passe</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="20" height="20" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <path d="M5 12l5 5l10 -10" />
                                                                </svg>
                                                            </span>
                                                            <input type="password" class="form-control"
                                                                name="password_confirmation"
                                                                placeholder="Confirmer le mot de passe" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-footer">
                                                <button type="submit" class="btn btn-warning">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1"
                                                        width="20" height="20" viewBox="0 0 24 24"
                                                        stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <rect x="3" y="11" width="18" height="11" rx="2"
                                                            ry="2" />
                                                        <circle cx="12" cy="16" r="1" />
                                                        <path d="M7 11v-4a5 5 0 0 1 10 0v4" />
                                                    </svg>
                                                    Changer le mot de passe
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right column - Account info -->
                    <div class="col-lg-4">
                        <div class="row row-cards g-4">

                            <!-- Informations du compte -->
                            <div class="col-12">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            Informations du compte
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="datagrid">
                                            <div class="datagrid-item">
                                                <div class="datagrid-title">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted"
                                                        width="20" height="20" viewBox="0 0 24 24"
                                                        stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <rect x="4" y="5" width="16" height="16" rx="2" />
                                                        <line x1="16" y1="3" x2="16"
                                                            y2="7" />
                                                        <line x1="8" y1="3" x2="8"
                                                            y2="7" />
                                                        <line x1="4" y1="11" x2="20"
                                                            y2="11" />
                                                    </svg>
                                                    Membre depuis
                                                </div>
                                                <div class="datagrid-content">
                                                    <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                                                    <div class="text-muted small">{{ $user->created_at->diffForHumans() }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="datagrid-item">
                                                <div class="datagrid-title">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted"
                                                        width="20" height="20" viewBox="0 0 24 24"
                                                        stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <circle cx="12" cy="12" r="9" />
                                                        <polyline points="12,7 12,12 15,15" />
                                                    </svg>
                                                    Dernière connexion
                                                </div>
                                                <div class="datagrid-content">
                                                    <strong>{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Jamais' }}</strong>
                                                    @if ($user->last_login_at)
                                                        <div class="text-muted small">
                                                            {{ $user->last_login_at->diffForHumans() }}</div>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="datagrid-item">
                                                <div class="datagrid-title">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted"
                                                        width="20" height="20" viewBox="0 0 24 24"
                                                        stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path
                                                            d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                                    </svg>
                                                    Statut du compte
                                                </div>
                                                <div class="datagrid-content">
                                                    @if ($user->email_verified_at)
                                                        <span class="badge bg-success">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1"
                                                                width="16" height="16" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M5 12l5 5l10 -10" />
                                                            </svg>
                                                            Vérifié
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1"
                                                                width="16" height="16" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M12 9v2m0 4v.01" />
                                                                <path
                                                                    d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" />
                                                            </svg>
                                                            Non vérifié
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Résumé du profil -->
                            <div class="col-12">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <circle cx="12" cy="7" r="4" />
                                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            </svg>
                                            Résumé du profil
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-3 bg-primary-lt">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="20" height="20" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <rect x="3" y="5" width="18" height="14"
                                                                rx="2" />
                                                            <polyline points="3,7 12,13 21,7" />
                                                        </svg>
                                                    </div>
                                                    <div class="flex-fill">
                                                        <div class="font-weight-medium">{{ $user->email }}</div>
                                                        <div class="text-muted small">Adresse email</div>
                                                    </div>
                                                </div>
                                            </div>

                                            @if ($user->telephone)
                                                <div class="col-12">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm me-3 bg-success-lt">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="20" height="20" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path
                                                                    d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                                            </svg>
                                                        </div>
                                                        <div class="flex-fill">
                                                            <div class="font-weight-medium">{{ $user->telephone }}</div>
                                                            <div class="text-muted small">Téléphone</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            @if ($user->address)
                                                <div class="col-12">
                                                    <div class="d-flex align-items-start">
                                                        <div class="avatar avatar-sm me-3 bg-warning-lt">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="20" height="20" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <circle cx="12" cy="11" r="3" />
                                                                <path
                                                                    d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" />
                                                            </svg>
                                                        </div>
                                                        <div class="flex-fill">
                                                            <div class="font-weight-medium">{{ $user->adresse }}</div>
                                                            <div class="text-muted small">Adresse</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('layouts.composants.footer')
    </div>
@endsection
