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
                            Gestion des comptes adhèrents(es)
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
                                Créer un compte adhèrent(e) Principal.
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
                                            <th class="w-10">Email</th>
                                            <th class="w-10">Telephone</th>
                                            <th class="w-10">Date d'inscription</th>
                                            <th class="w-10">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="usersTableBody">
                                        @include('gerant.adherents.principal.table', [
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
    </div>

    {{-- < BEGIN PAGE MODALS formulaire d'enregistrement --}}
    <div class="modal modal-blur fade" id="modal-users" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nouvel(le) adhèrent(e)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('adherants.store') }}" method="POST" enctype="multipart/form-data">
                        {{-- name username --}}
                        @csrf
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


                        {{-- Photo Profil et telephone --}}
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Telephone</label>
                                    <input type="tel" name="telephone" id="telephone" inputmode="numeric"
                                        class="form-control" data-mask-visible="true" value="{{ old('telephone') }}"
                                        placeholder="+221 77 345 89 07" autocomplete="off" />
                                </div>
                                @error('telephone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-lg-6">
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
                        {{-- Photo Profil et telephone --}}

                        <div class="row">
                            <div class="col-lg-12">
                                <div class=" mb-3">
                                    <label class="form-label">Numéro CNI</label>
                                    <input type="text" name="numCni" value="{{ old('numCni') }}"
                                        class="form-control" placeholder="Numéro CNI" />
                                </div>
                                @error('numCni')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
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
                                    <label class="form-label">Type de Carnet</label>
                                    <select name="type_carnet" class="form-select">
                                        <option value="">--Selectionner le Type de Carnet---</option>
                                        @foreach ($typeCarnet as $type)
                                            <option value="{{ $type->value }}"
                                                {{ old('type_carnet') == $type->value ? 'selected' : '' }}>
                                                {{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('type_carnet')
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
    {{-- <!-- END PAGE MODALS  formulaire d'enregistrement--> --}}
@endsection

@section('scripts')
    <script>
        const phoneInput = document.getElementById('telephone');

        // Fonction pour formater le numéro avec le masque
        function formatPhoneNumber(value) {
            // Supprimer tous les caractères non-numériques sauf le + au début
            const cleaned = value.replace(/[^\d+]/g, '');

            // Si commence par +221, formater selon le pattern sénégalais
            if (cleaned.startsWith('+221')) {
                const numbers = cleaned.substring(4); // Enlever +221
                let formatted = '+221';

                if (numbers.length > 0) {
                    formatted += ' ' + numbers.substring(0, 2);
                }
                if (numbers.length > 2) {
                    formatted += ' ' + numbers.substring(2, 5);
                }
                if (numbers.length > 5) {
                    formatted += ' ' + numbers.substring(5, 7);
                }
                if (numbers.length > 7) {
                    formatted += ' ' + numbers.substring(7, 9);
                }

                return formatted;
            }

            // Sinon, formater les chiffres uniquement
            let formatted = '';
            for (let i = 0; i < cleaned.length && i < 13; i++) {
                if (i === 0 && cleaned[i] === '+') {
                    formatted += '+';
                } else if (/\d/.test(cleaned[i])) {
                    formatted += cleaned[i];
                }
            }

            return formatted;
        }

        // Empêcher la saisie de lettres
        phoneInput.addEventListener('keydown', function(e) {
            // Autoriser les touches spéciales
            const allowedKeys = [
                'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
                'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown',
                'Home', 'End'
            ];

            // Autoriser Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
            if (e.ctrlKey || e.metaKey) {
                return;
            }

            // Si c'est une touche spéciale autorisée
            if (allowedKeys.includes(e.key)) {
                return;
            }

            // Autoriser + seulement au début
            if (e.key === '+' && this.selectionStart === 0) {
                return;
            }

            // Autoriser seulement les chiffres
            if (!/^\d$/.test(e.key)) {
                e.preventDefault();
            }
        });

        // Formater pendant la saisie
        phoneInput.addEventListener('input', function(e) {
            const cursorPosition = this.selectionStart;
            const oldValue = e.target.value;
            const newValue = formatPhoneNumber(oldValue);

            this.value = newValue;

            // Ajuster la position du curseur
            let newCursorPosition = cursorPosition;
            if (newValue.length !== oldValue.length) {
                newCursorPosition = newValue.length;
            }

            this.setSelectionRange(newCursorPosition, newCursorPosition);
        });

        // Empêcher le collage de texte non-numérique
        phoneInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const paste = (e.clipboardData || window.clipboardData).getData('text');
            const cleanedPaste = formatPhoneNumber(paste);
            this.value = cleanedPaste;
        });

        // Fonction de validation
        function validatePhone() {
            const phone = phoneInput.value;
            const resultDiv = document.getElementById('result');

            // Pattern pour +221 XX XXX XX XX
            const pattern = /^\+221 \d{2} \d{3} \d{2} \d{2}$/;

            if (pattern.test(phone)) {
                resultDiv.innerHTML = '<div class="alert alert-success">✓ Numéro valide: ' + phone + '</div>';
            } else {
                resultDiv.innerHTML =
                    '<div class="alert alert-danger">✗ Format invalide. Utilisez: +221 XX XXX XX XX</div>';
            }
        }
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if ($errors->any())
                var modal = new bootstrap.Modal(document.getElementById('modal-users'));
                modal.show();
            @endif
        });
    </script>
@endsection
