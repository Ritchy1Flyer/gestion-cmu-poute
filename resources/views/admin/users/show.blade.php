{{-- @extends('layouts.default-dasbord') --}}
@extends('layouts.default-dasbord')

@section('title', 'Vue Utilisateur')


@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            Utilisateur
                        </div>
                        <h2 class="page-title">{{ $user->prenom }} {{ $user->nom }} </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                    <path d="M16 5l3 3" />
                                </svg>
                                Modifier
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                                Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                @if (session('success'))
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

                <div class="row row-deck row-cards">
                    <!-- Informations personnelles -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations personnelles</h3>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Nom :</strong></div>
                                    <div class="col-sm-9">{{ $user->nom }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Prenom :</strong></div>
                                    <div class="col-sm-9">{{ $user->prenom }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Email :</strong></div>
                                    <div class="col-sm-9">{{ $user->email }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Téléphone :</strong></div>
                                    <div class="col-sm-9">{{ $user->telephone ?? 'Non renseigné' }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Adresse :</strong></div>
                                    <div class="col-sm-9">{{ $user->adresse ?? 'Non renseignée' }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Date de naissance :</strong></div>
                                    <div class="col-sm-9">
                                        {{ $user->date_naissance ? $user->date_naissance->format('d/m/Y') : 'Non renseignée' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations du compte -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations du compte</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Rôle</label>
                                    <div>
                                        <span class="badge bg-{{ $user->profil->value === 'admin' ? 'red' : 'blue' }}">
                                            {{ ucfirst($user->profil->value) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Statut</label>
                                    <div>
                                        @if ($user->email_verified_at)
                                            <span class="badge bg-success">Vérifié</span>
                                        @else
                                            <span class="badge bg-warning">Non vérifié</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Inscription</label>
                                    <div>{{ $user->created_at->format('d/m/Y à H:i') }}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Dernière connexion</label>
                                    <div>
                                        {{ $user->last_login_at ? $user->last_login_at->format('d/m/Y à H:i') : 'Jamais' }}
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
