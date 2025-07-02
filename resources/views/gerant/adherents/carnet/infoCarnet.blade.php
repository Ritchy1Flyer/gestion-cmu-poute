@extends('layouts.default-dasbord')
@section('contenu')
    <div class="page-wrapper">
        <!-- BEGIN PAGE BODY -->
        <div class="page-body">
            <!-- Navbar -->
            <div class="page-wrapper">
                <!-- Page header -->
                <div class="page-header d-print-none">
                    <div class="container-xl">
                        <div class="row g-2 align-items-center">
                            <div class="col">
                                <div class="page-pretitle">
                                    Gestion des carnets
                                </div>
                                <h2 class="page-title">
                                    Détails du Carnet {{ $carnet->numero_carnet }}
                                </h2>
                            </div>
                            <div class="col-auto ms-auto d-print-none">
                                <div class="btn-list">
                                    <a href="#" class="btn btn-primary btn-5 d-none d-sm-inline-block"
                                        data-bs-toggle="modal" data-bs-target="#modal-users">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-users-plus">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4c.96 0 1.84 .338 2.53 .901" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            <path d="M16 19h6" />
                                            <path d="M19 16v6" />
                                        </svg>
                                        Ajouter bénéficiaire
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Page body -->
                <div class="page-body">
                    <div class="container-xl">
                        <!-- Informations du carnet -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card info-card">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <h3 class="card-title text-white mb-3">
                                                    <i class="ti ti-user-circle me-2"></i>
                                                    Adhérent Principal
                                                </h3>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h4 class="text-white mb-1">
                                                            {{ $carnet->adherentPrincipal->user->prenom }}
                                                            {{ $carnet->adherentPrincipal->user->nom }}</h4>
                                                        <p class="text-white mb-0">
                                                            <i class="ti ti-phone me-1"></i>
                                                            {{ $carnet->adherentPrincipal->telephone }}
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="text-white mb-1">
                                                            <i class="ti ti-calendar me-1"></i>
                                                            Date d'adhésion: {{ $carnet->date_creation }}
                                                        </p>
                                                        <p class="text-white mb-0">
                                                            <i class="ti ti-map-pin me-1"></i>
                                                            {{ $carnet->adherentPrincipal->lieu_naissance }}, Sénégal
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-end">
                                                <span
                                                    class="badge mb-2 status-badge text-white 
                                                    {{ $carnet->status === 'actif' ? 'bg-success' : 'bg-danger' }}">
                                                    <i
                                                        class="ti {{ $carnet->status === 'actif' ? 'ti-check' : 'ti-x' }} me-1"></i>
                                                    {{ ucfirst($carnet->status) }}
                                                </span>

                                                <h5 class="text-white mb-0">Carnet {{ $carnet->numero_carnet }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Statistiques -->
                        <div class="row mb-4">
                            <div class="col-sm-6 col-lg-3">
                                <div class="card stat-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="subheader">Total Bénéficiaires</div>
                                            <div class="ms-auto lh-1">
                                                <div class="dropdown">
                                                    <a class="dropdown-toggle text-muted" href="#"
                                                        data-bs-toggle="dropdown">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-baseline">
                                            <div class="h1 mb-0 me-2">{{ $nombreAdherents }}</div>
                                            <div class="me-auto">
                                                <span class="text-green d-inline-flex align-items-center lh-1">
                                                    <i class="ti ti-arrow-up-right me-1"></i>
                                                    2
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="card stat-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="subheader">Bénéficiaires Actifs</div>
                                        </div>
                                        <div class="d-flex align-items-baseline">
                                            <div class="h1 mb-0 me-2">4</div>
                                            <div class="me-auto">
                                                <span class="text-yellow d-inline-flex align-items-center lh-1">
                                                    <i class="ti ti-minus me-1"></i>
                                                    0
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="card stat-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="subheader">Bénéficiaires Inactifs</div>
                                        </div>
                                        <div class="d-flex align-items-baseline">
                                            <div class="h1 mb-0 me-2">1</div>
                                            <div class="me-auto">
                                                <span class="text-red d-inline-flex align-items-center lh-1">
                                                    <i class="ti ti-arrow-down-right me-1"></i>
                                                    1
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="card stat-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="subheader">Dernière Activité</div>
                                        </div>
                                        <div class="d-flex align-items-baseline">
                                            <div class="h3 mb-0 me-2">Aujourd'hui</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Liste des bénéficiaires -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row w-full">
                                            <div class="col">
                                                <h3 class="card-title mb-0">Utilisateurs</h3>
                                                <p class="text-secondary m-0">
                                                    <span id="userCount"></span>
                                                    {{ $nombreAdherents }} Beneficiaires affichés
                                                </p>
                                            </div>
                                            <div class="col-md-auto col-sm-12">
                                                <div class="ms-auto d-flex flex-wrap btn-list">
                                                    <div class="input-group input-group-flat w-auto">
                                                        <span class="input-group-text">
                                                            <!-- Icône de recherche -->
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="icon icon-1">
                                                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                                                <path d="M21 21l-6 -6" />
                                                            </svg>
                                                        </span>
                                                        @csrf
                                                        <input id="searchInput" type="text" class="form-control"
                                                            placeholder="Rechercher..." autocomplete="off" />
                                                        <span class="input-group-text">
                                                            <kbd>ctrl + K</kbd>
                                                        </span>
                                                    </div>

                                                    <!-- Indicateur de chargement -->
                                                    <div id="loadingSpinner" class="btn btn-outline-primary"
                                                        style="display: none;">
                                                        <div class="spinner-border spinner-border-sm" role="status">
                                                            <span class="visually-hidden">Chargement...</span>
                                                        </div>
                                                    </div>

                                                    <a href="#" class="btn btn-icon" aria-label="Options">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" class="icon icon-1">
                                                            <path d="M5 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                            <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                            <path d="M19 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                        </svg>
                                                    </a>

                                                    <div class="dropdown">
                                                        <a href="#" class="btn dropdown-toggle"
                                                            data-bs-toggle="dropdown">Download</a>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="#">Action</a>
                                                            <a class="dropdown-item" href="#">Another action</a>
                                                            <a class="dropdown-item" href="#">Third action</a>
                                                        </div>
                                                    </div>

                                                    <a href="#" class="btn btn-0">Button</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-vcenter card-table">
                                            <thead>
                                                <tr>
                                                    <th>Bénéficiaire</th>
                                                    <th>Code Beneficiaires</th>
                                                    <th>Date de naissance</th>
                                                    <th>Lieu de Naissance</th>
                                                    <th>Statut</th>
                                                    <th>Date d' entree</th>
                                                    <th class="w-1">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($adherents as $adherent)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex py-1 align-items-center">
                                                                <img class="avatar me-2"
                                                                    alt="photo profil"src="{{ asset('storage/' . $adherent->photoProfil) }}" />
                                                                <div class="flex-fill">
                                                                    <div class="font-weight-bolder fs-4">
                                                                        {{ $adherent->user->nom }}
                                                                        {{ $adherent->user->prenom }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            {{ $adherent->code_beneficiaire }}
                                                        </td>
                                                        <td class="font-weight-bolder fs-4">
                                                            {{ $adherent->date_naissance }}
                                                        </td>
                                                        <td class="font-weight-bolder fs-4">
                                                            {{ $adherent->lieu_naissance }}
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-success">Actif</span>
                                                        </td>
                                                        <td class="font-weight-bolder fs-4">
                                                            {{ $adherent->date_entree }}
                                                        </td>
                                                        <td>
                                                            <div class="btn-list flex-nowrap">
                                                                <div class="dropdown">
                                                                    <button class="btn dropdown-toggle align-text-top"
                                                                        data-bs-toggle="dropdown">Actions</button>
                                                                    <div class="dropdown-menu dropdown-menu-end">
                                                                        <a class="dropdown-item edit-user-btn text-success"
                                                                            href="#" data-bs-toggle="modal"
                                                                            data-bs-target="#modal-edit-user"
                                                                            data-id="">
                                                                            Modifier
                                                                        </a>
                                                                        <form action="" method="POST"
                                                                            id="deleteForm">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="button"
                                                                                class="dropdown-item text-danger">Supprimer</button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center py-4">Aucun Bénéficiaires
                                                            trouvé</td>
                                                    </tr>
                                                @endforelse

                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="card-footer d-flex align-items-center">
                                        <p class="m-0 text-muted">Affichage de <span>1</span> à <span>5</span> sur
                                            <span>5</span> entrées
                                        </p>
                                        <ul class="pagination m-0 ms-auto">
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" tabindex="-1">
                                                    <i class="ti ti-chevron-left"></i>
                                                    Précédent
                                                </a>
                                            </li>
                                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#">
                                                    Suivant
                                                    <i class="ti ti-chevron-right"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END PAGE BODY -->
        @include('layouts.composants.footer')
    </div>

    <div class="modal modal-blur fade" id="modal-users" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nouvel(le) adhèrent(e)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('beneficiaires.store') }}" method="POST" enctype="multipart/form-data">
                        {{-- name username --}}
                        @csrf
                        <input type="hidden" name="carnet_id" value="{{ $carnet->id }}">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        </svg>
                                    </span>
                                    <input type="text" name="nom" value="{{ old('nom') }}"
                                        class="form-control" placeholder="Nom" />
                                </div>
                                @error('nom')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-lg-6">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        </svg>
                                    </span>
                                    <input type="text" name="prenom" value="{{ old('prenom') }}"
                                        class="form-control" placeholder="Prénom" />
                                </div>
                                @error('prenom')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        {{-- end name username --}}

                        {{-- date d'entre et date de naissance --}}
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Date de Naissance</label>
                                    <input type="date" name="date_naissance" class="form-control"
                                        data-mask="00/00/0000" data-mask-visible="true" placeholder="00/00/0000"
                                        autocomplete="off" value="{{ old('date_naissance') }}" />
                                </div>
                                @error('date_naissance')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Lieu de Naissance</label>
                                    <input type="text" name="lieu_naissance" class="form-control"
                                        data-mask="00/00/0000" data-mask-visible="true" placeholder="Lieu de Naissance "
                                        value="{{ old('lieu_naissance') }}" autocomplete="off" />
                                </div>
                                @error('lieu_naissance')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        {{-- date d'entre et date de naissance --}}

                        {{-- mail and carnettype --}}
                        <div class="row">
                            <div class="col-lg-8">
                                <div class=" mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="text" name="email" value="{{ old('email') }}"
                                        class="form-control" placeholder="Email" />
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <div class="form-label"> Importer Votre Photo </div>
                                    <input type="file" name="photoProfil" class="form-control"
                                        value="{{ old('photoProfil') }}" />
                                </div>
                                @error('photoProfil')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        {{-- end mail and carnettype --}}

                        {{-- password --}}
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-lock">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                                            <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                                            <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                                        </svg>
                                    </span>

                                    <input type="password" name="password" class="form-control"
                                        placeholder="Mot de passe" />
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-lg-6">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-lock">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                                            <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                                            <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                                        </svg>
                                    </span>
                                    <input type="password" name="password_confirmation" class="form-control"
                                        placeholder=" Confirmer Mot de passe" />
                                </div>
                            </div>
                        </div>
                        {{-- end password --}}

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-5 ms-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-users-plus">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4c.96 0 1.84 .338 2.53 .901" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            <path d="M16 19h6" />
                            <path d="M19 16v6" />
                        </svg>
                        Enregistrer
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{-- Scripte pour afficher le formulaire d'ajout utilisateur apres une erreur de validation --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if ($errors->any())
                var modal = new bootstrap.Modal(document.getElementById('modal-users'));
                modal.show();
            @endif
        });
    </script>
    {{-- Scripte pour afficher le formulaire d'ajout utilisateur apres une erreur de validation --}}
@endsection
