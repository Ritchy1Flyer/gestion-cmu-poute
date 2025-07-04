@extends('layouts.default-dasbord')
@section('contenu')
    <div class="page-wrapper">

        <div class="page-header d-print-none" aria-label="Page header">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <!-- Page pre-title -->
                        <div class="page-pretitle">
                            Vue Global
                        </div>
                        <h2 class="page-title">
                            Gestion des Cotisations
                        </h2>
                    </div>
                    <!-- Page title actions -->
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <span class="d-none d-sm-inline">
                                <a href="#" class="btn btn-1">
                                    New view
                                </a>
                            </span>
                            <a href="#" class="btn btn-primary btn-5 d-none d-sm-inline-block" data-bs-toggle="modal"
                                data-bs-target="#modal-users">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-users-plus">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4c.96 0 1.84 .338 2.53 .901" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    <path d="M16 19h6" />
                                    <path d="M19 16v6" />
                                </svg>
                                Enregister Une Cotisation
                            </a>
                            <a href="#" class="btn btn-primary btn-6 d-sm-none btn-icon" data-bs-toggle="modal"
                                data-bs-target="#modal-users" aria-label="Creer un utilisateur">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-2">
                                    <path d="M12 5l0 14" />
                                    <path d="M5 12l14 0" />
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- BEGIN PAGE BODY --}}
        <div class="page-body">
            <div class="container-xl">
                <div class="row row-deck row-cards">

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Sales</div>
                                    <div class="ms-auto lh-1">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle text-secondary" id="sales-dropdown" href="#"
                                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                aria-label="Select time range for sales data">Last 7 days</a>
                                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="sales-dropdown">
                                                <a class="dropdown-item active" href="#" aria-current="true">Last 7
                                                    days</a>
                                                <a class="dropdown-item" href="#">Last 30 days</a>
                                                <a class="dropdown-item" href="#">Last 3 months</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="h1 mb-3">75%</div>
                                <div class="d-flex mb-2">
                                    <div>Conversion rate</div>
                                    <div class="ms-auto">
                                        <span class="text-green d-inline-flex align-items-center lh-1">
                                            7%
                                            {{-- <!-- Download SVG icon from http://tabler.io/icons/icon/trending-up -->
                                            --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="icon ms-1 icon-2">
                                                <path d="M3 17l6 -6l4 4l8 -8" />
                                                <path d="M14 7l7 0l0 7" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                                <div class="progress progress-sm">

                                    <div class="progress-bar bg-primary" style="width: 75%" role="progressbar"
                                        aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" aria-label="75% Complete">

                                        <span class="visually-hidden">75% Complete</span>

                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Revenue</div>
                                    <div class="ms-auto lh-1">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle text-secondary" id="revenue-dropdown"
                                                href="#" data-bs-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false" aria-label="Select time range for revenue">Last 7
                                                days</a>
                                            <div class="dropdown-menu dropdown-menu-end"
                                                aria-labelledby="revenue-dropdown">
                                                <a class="dropdown-item active" href="#" aria-current="true">Last 7
                                                    days</a>
                                                <a class="dropdown-item" href="#">Last 30 days</a>
                                                <a class="dropdown-item" href="#">Last 3 months</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-0 me-2">$4,300</div>
                                    <div class="me-auto">
                                        <span class="text-green d-inline-flex align-items-center lh-1">
                                            8%
                                            {{-- <!-- Download SVG icon from http://tabler.io/icons/icon/trending-up -->
                                            --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon ms-1 icon-2">
                                                <path d="M3 17l6 -6l4 4l8 -8" />
                                                <path d="M14 7l7 0l0 7" />
                                            </svg>
                                        </span>

                                    </div>
                                </div>
                            </div>
                            <div id="chart-revenue-bg" class="position-relative  rounded-bottom chart-sm"></div>
                        </div>

                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">New clients</div>
                                    <div class="ms-auto lh-1">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle text-secondary" id="new-clients-dropdown"
                                                href="#" data-bs-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false" aria-label="Select time range for new clients">Last
                                                7 days</a>
                                            <div class="dropdown-menu dropdown-menu-end"
                                                aria-labelledby="new-clients-dropdown">
                                                <a class="dropdown-item active" href="#" aria-current="true">Last 7
                                                    days</a>
                                                <a class="dropdown-item" href="#">Last 30 days</a>
                                                <a class="dropdown-item" href="#">Last 3 months</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-3 me-2">6,782</div>
                                    <div class="me-auto">
                                        <span class="text-yellow d-inline-flex align-items-center lh-1">
                                            {{-- 0% <!-- Download SVG icon from http://tabler.io/icons/icon/minus --> --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon ms-1 icon-2">
                                                <path d="M5 12l14 0" />
                                            </svg>
                                        </span>

                                    </div>
                                </div>

                                <div id="chart-new-clients" class="position-relative  chart-sm"></div>
                            </div>
                        </div>

                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Active subscriptions</div>
                                    <div class="ms-auto lh-1">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle text-secondary" id="active-users-dropdown"
                                                href="#" data-bs-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false" aria-label="Select time range for active users">Last
                                                7 days</a>
                                            <div class="dropdown-menu dropdown-menu-end"
                                                aria-labelledby="active-users-dropdown">
                                                <a class="dropdown-item active" href="#" aria-current="true">Last 7
                                                    days</a>
                                                <a class="dropdown-item" href="#">Last 30 days</a>
                                                <a class="dropdown-item" href="#">Last 3 months</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-3 me-2">2,986</div>
                                    <div class="me-auto">

                                        <span class="text-green d-inline-flex align-items-center lh-1">
                                            4%
                                            {{-- <!-- Download SVG icon from http://tabler.io/icons/icon/trending-up -->
                                            --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon ms-1 icon-2">
                                                <path d="M3 17l6 -6l4 4l8 -8" />
                                                <path d="M14 7l7 0l0 7" />
                                            </svg>
                                        </span>

                                    </div>
                                </div>

                                <div id="chart-active-users" class="position-relative  chart-sm"></div>
                            </div>
                        </div>

                    </div>
                    {{-- debut tableau --}}
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row w-full">
                                    <div class="col">
                                        <h3 class="card-title mb-0">Utilisateurs</h3>
                                        <p class="text-secondary m-0">
                                            <span id="userCount"></span>
                                            utilisateur(s) affiché(s), hors Adhérents et Élèves.
                                        </p>
                                    </div>
                                    <div class="col-md-auto col-sm-12">
                                        <div class="ms-auto d-flex flex-wrap btn-list">
                                            <div class="input-group input-group-flat w-auto">
                                                <span class="input-group-text">
                                                    <!-- Icône de recherche -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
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
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-1">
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
                                <table
                                    class="table table table-striped table-selectable card-table table-vcenter text-nowrap datatable">
                                    <thead>
                                        <tr>
                                            <th class="w-10">Nom</th>
                                            <th class="w-10">Prénom</th>
                                            <th class="w-10">code Beneficiaire</th>
                                            <th class="w-10">periodicite</th>
                                            <th class="w-10">Montant</th>
                                            <th class="w-10">Type Paiement</th>
                                            <th class="w-10">Date de Cotisation</th>
                                            <th class="w-10">Status</th>
                                            <th class="w-1"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="usersTableBody">
                                        @include('gerant.adherents.cotisation.table', [
                                            'adherents' => $adherents ?? [],
                                        ])
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-footer">
                                <div class="row g-2 justify-content-center justify-content-sm-between">
                                    <div class="col-auto d-flex align-items-center">
                                        <p class="m-0 text-secondary">
                                            Affichage de <strong>1 à <span id="displayCount">8</span></strong> sur
                                            <strong><span id="totalCount">16</span> entrées</strong>
                                        </p>
                                    </div>
                                    <div class="col-auto">
                                        <ul class="pagination m-0 ms-auto">
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="icon icon-1">
                                                        <path d="M15 6l-6 6l6 6" />
                                                    </svg>
                                                </a>
                                            </li>
                                            <li class="page-item"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item active"><a class="page-link" href="#">3</a></li>
                                            <li class="page-item"><a class="page-link" href="#">4</a></li>
                                            <li class="page-item"><a class="page-link" href="#">5</a></li>
                                            <li class="page-item">
                                                <a class="page-link" href="#">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="icon icon-1">
                                                        <path d="M9 6l6 6l-6 6" />
                                                    </svg>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Fin tableau --}}

                </div>
            </div>
        </div>
        {{-- END PAGE BODY --}}

        @include('layouts.composants.footer')
        {{-- Formulaire de d'enregistrement de paiement --}}
    </div>
    <div class="modal modal-blur fade" id="modal-users" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nouvelle Cotisation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('cotisation.store') }}" method="POST">
                        {{-- name username --}}
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Bénéficiaires</label>
                                    <select name="user_id" class="form-select">
                                        <option value="">--Choisir un Bénéficiaire--</option>
                                        @foreach ($adherents as $adherent)
                                            <option value="{{ $adherent->user_id }}">{{ $adherent->user->nom }}
                                                {{ $adherent->user->prenom }}
                                                {{ $adherent->code_beneficiaire }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('user_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Périodicité</label>
                                    <select name="periodicite" class="form-select">
                                        <option value="">--Choisir la périodicité--</option>
                                        @foreach ($peridicites as $peridicite)
                                            <option value="{{ $peridicite->value }}">{{ $peridicite->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('periodicite')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-lg-6">
                                <div class=" mb-3">
                                    <label class="form-label">Montant</label>
                                    <input type="text" name="montant" value="{{ old('email') }}"
                                        class="form-control" placeholder="1750-3500" />
                                </div>
                                @error('montant')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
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
    {{-- fin de d'enregistrement de paiement --}}

    {{-- Modal infos Cotisation --}}
    <div class="modal modal-blur fade" id="modal-infos" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Informations Bénéficiaire</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Loader pendant le chargement -->
                    <div class="text-center" id="loading-spinner">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>

                    <!-- Contenu qui sera chargé dynamiquement -->
                    <div id="adherent-content" style="display: none;">
                        <h4 class="mb-3" id="adherent-title">
                            Cotisations de <span id="adherent-nom-prenom"></span>
                        </h4>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Périodicité</th>
                                    <th>Montant</th>
                                    <th>Date paiement</th>
                                    <th>Date expiration</th>
                                    <th>Type</th>

                                </tr>
                            </thead>
                            <tbody id="cotisations-tbody">
                                <!-- Les cotisations seront ajoutées ici -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Message d'erreur -->
                    <div id="error-message" style="display: none;">
                        <div class="alert alert-danger">Erreur lors du chargement des données.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Fin Modal infos Cotisation --}}
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if ($errors->any())
                var modal = new bootstrap.Modal(document.getElementById('modal-users'));
                modal.show();
            @endif
        });
    </script>
    <script>
        function loadAdherentInfo(adherentId) {
            // Réinitialiser l'affichage
            document.getElementById('loading-spinner').style.display = 'block';
            document.getElementById('adherent-content').style.display = 'none';
            document.getElementById('error-message').style.display = 'none';
            // Requête AJAX
            fetch(`/cotisations/${adherentId}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remplir le nom dans le titre
                        const nomComplet = `${data.adherent.user.nom || ''} ${data.adherent.user.prenom || ''}`.trim();
                        document.getElementById('adherent-nom-prenom').textContent = nomComplet || 'Nom non disponible';

                        // Remplir le tableau des cotisations
                        const tbody = document.getElementById('cotisations-tbody');
                        tbody.innerHTML = '';

                        if (data.adherent.cotisations && data.adherent.cotisations.length > 0) {
                            data.adherent.cotisations.forEach(cotisation => {
                                const row = document.createElement('tr');

                                // Formatage de la date
                                let dateFormatee = 'N/A';
                                if (cotisation.date_paiement) {
                                    const date = new Date(cotisation.date_paiement);
                                    dateFormatee = date.toLocaleDateString('fr-FR');
                                }

                                let dateExpiration = 'N/A';
                                if (cotisation.date_expirationt) {
                                    const date = new Date(cotisation.date_expirationt);
                                    dateExpiration = date.toLocaleDateString('fr-FR');
                                }



                                // Formatage du montant
                                const montantFormate = cotisation.montant ?
                                    new Intl.NumberFormat('fr-FR').format(cotisation.montant) + ' F' : 'N/A';

                                // Badge pour le statut
                                // const badgeClass = cotisation.statut === 'payé' ? 'bg-success' : 'bg-danger';
                                // const statutCapitalize = cotisation.statut ?
                                //     cotisation.statut.charAt(0).toUpperCase() + cotisation.statut.slice(1) :
                                //     'N/A';

                                row.innerHTML = `
                        <td>${cotisation.periodicite || 'N/A'}</td>
                        <td>${montantFormate}</td>
                        <td>${dateFormatee}</td>
                        <td>${dateExpiration}</td>
                        <td>${cotisation.typePaiement || 'N/A'}</td>
                    `;
                                tbody.appendChild(row);
                            });
                        } else {
                            // Aucune cotisation
                            const row = document.createElement('tr');
                            row.innerHTML = '<td colspan="5" class="text-center">Aucune cotisation</td>';
                            tbody.appendChild(row);
                        }

                        // Afficher le contenu et cacher le loader
                        document.getElementById('loading-spinner').style.display = 'none';
                        document.getElementById('adherent-content').style.display = 'block';
                    }
                })
                .catch(error => {
                    //console.error('Erreur:', error);
                    document.getElementById('loading-spinner').style.display = 'none';
                    document.getElementById('error-message').style.display = 'block';
                });
        }
    </script>
@endsection
