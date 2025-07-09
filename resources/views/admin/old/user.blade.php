{{-- @extends('layouts.default-dasbord') --}}
@extends('layouts.default-dasbord')

@section('contenu')
    <div class="page-wrapper">

        {{-- BEGIN PAGE HEADER --}}
        <div class="page-header d-print-none" aria-label="Page header">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <!-- Page pre-title -->
                        <div class="page-pretitle">
                            Vue Global
                        </div>
                        <h2 class="page-title">
                            Gestion des Utilisateurs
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
                                Creer un utilisateur
                            </a>
                            <a href="#" class="btn btn-primary btn-6 d-sm-none btn-icon" data-bs-toggle="modal"
                                data-bs-target="#modal-users" aria-label="Creer un utilisateur">
                                <-- Download SVG icon from http://tabler.io/icons/icon/plus -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon icon-2">
                                        <path d="M12 5l0 14" />
                                        <path d="M5 12l14 0" />
                                    </svg>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        {{-- END PAGE HEADER --}}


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
                                            <span id="userCount">{{ isset($users) ? $users->count() : 0 }}</span>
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
                                            <th class="w-1">
                                                <input class="form-check-input m-0 align-middle" type="checkbox"
                                                    aria-label="Select all">
                                            </th>
                                            <th class="w-10">Nom</th>
                                            <th class="w-10">Prénom</th>
                                            <th class="w-10">Email</th>
                                            <th class="w-10">Profil</th>
                                            <th class="w-10">Date d'inscription</th>
                                            <th class="w-10">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="usersTableBody">
                                        @include('admin.table', ['users' => $users ?? []])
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


        {{-- < BEGIN PAGE MODALS formulaire d'enregistrement --}}
        <div class="modal modal-blur fade" id="modal-users" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Nouvel(le) utilisateur(rice)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('users.store') }}" method="POST">
                            {{-- name username --}}
                            @csrf
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="input-icon mb-3">
                                        <span class="input-icon-addon">
                                            <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-1">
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
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-1">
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

                            {{-- mail and profil --}}
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="input-icon mb-3">
                                        <span class="input-icon-addon">
                                            <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-mail">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                                <path d="M3 7l9 6l9 -6" />
                                            </svg>
                                        </span>
                                        <input type="text" name="email" value="{{ old('email') }}"
                                            class="form-control" placeholder="Email" />
                                    </div>
                                    @error('email')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <select name="profil" class="form-select">
                                            @foreach ($allowedProfils as $profil)
                                                <option value="{{ $profil->value }}">{{ $profil->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            {{-- end mail and profil --}}
                            {{-- password --}}
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="input-icon mb-3">
                                        <span class="input-icon-addon">
                                            <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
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
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-lock">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                                                <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                                                <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                                            </svg>
                                        </span>
                                        <input type="password" name="password_confirmation" class="form-control"
                                            placeholder="Mot de passe" />
                                    </div>
                                </div>
                            </div>
                            {{-- end password --}}

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-5 ms-auto">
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
                            Enregistrer
                        </button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- <!-- END PAGE MODALS  formulaire d'enregistrement--> --}}

        {{-- form updatte --}}
        <div class="modal modal-blur fade" id="modal-edit-user" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Modifier un(e) utilisateur(rice)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="edit-user-form" action="" method="POST">
                            @csrf
                            @method('PUT') {{-- méthode HTTP PATCH ou PUT --}}
                            <input type="hidden" name="id" id="edit-user-id">
                            {{-- nom --}}
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="input-icon mb-3">
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-user">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            </svg> </span>
                                        <input type="text" class="form-control" placeholder="Nom" name="nom"
                                            id="edit-nom" />
                                    </div>
                                    @error('nom')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-icon mb-3">
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-user">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            </svg>
                                        </span>
                                        <input type="text" name="prenom" class="form-control" placeholder="Prénom"
                                            id="edit-prenom" />
                                    </div>
                                    @error('prenom')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- email et profil --}}
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="input-icon mb-3">
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-mail">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                                <path d="M3 7l9 6l9 -6" />
                                            </svg>
                                        </span>
                                        <input type="text" name="email" class="form-control" placeholder="Email"
                                            id="edit-email" />
                                    </div>
                                    @error('email')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <select name="profil" class="form-select" id="edit-profil">
                                            @foreach ($allowedProfils as $profil)
                                                <option value="{{ $profil->value }}">{{ $profil->name }} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- mot de passe (facultatif en mise à jour) --}}
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="input-icon mb-3">
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-lock-password">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2z" />
                                                <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                                                <path d="M15 16h.01" />
                                                <path d="M12.01 16h.01" />
                                                <path d="M9.02 16h.01" />
                                            </svg>
                                        </span>
                                        <input type="password" name="password" class="form-control"
                                            placeholder="Nouveau mot de passe (laisser vide si inchangé)" />
                                    </div>
                                    @error('password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-icon mb-3">
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-lock-password">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2z" />
                                                <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                                                <path d="M15 16h.01" />
                                                <path d="M12.01 16h.01" />
                                                <path d="M9.02 16h.01" />
                                            </svg>
                                        </span>
                                        <input type="password" name="password_confirmation" class="form-control"
                                            placeholder="Confirmer le mot de passe" />
                                    </div>
                                </div>
                            </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-5 ms-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-replace-user">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M21 11v-3c0 -.53 -.211 -1.039 -.586 -1.414c-.375 -.375 -.884 -.586 -1.414 -.586h-6m0 0l3 3m-3 -3l3 -3" />
                                <path
                                    d="M3 13.013v3c0 .53 .211 1.039 .586 1.414c.375 .375 .884 .586 1.414 .586h6m0 0l-3 -3m3 3l-3 3" />
                                <path
                                    d="M16 16.502c0 .53 .211 1.039 .586 1.414c.375 .375 .884 .586 1.414 .586c.53 0 1.039 -.211 1.414 -.586c.375 -.375 .586 -.884 .586 -1.414c0 -.53 -.211 -1.039 -.586 -1.414c-.375 -.375 -.884 -.586 -1.414 -.586c-.53 0 -1.039 .211 -1.414 .586c-.375 .375 -.586 .884 -.586 1.414z" />
                                <path
                                    d="M4 4.502c0 .53 .211 1.039 .586 1.414c.375 .375 .884 .586 1.414 .586c.53 0 1.039 -.211 1.414 -.586c.375 -.375 .586 -.884 .586 -1.414c0 -.53 -.211 -1.039 -.586 -1.414c-.375 -.375 -.884 -.586 -1.414 -.586c-.53 0 -1.039 .211 -1.414 .586c-.375 .375 -.586 .884 -.586 1.414z" />
                                <path
                                    d="M21 21.499c0 -.53 -.211 -1.039 -.586 -1.414c-.375 -.375 -.884 -.586 -1.414 -.586h-2c-.53 0 -1.039 .211 -1.414 .586c-.375 .375 -.586 .884 -.586 1.414" />
                                <path
                                    d="M9 9.499c0 -.53 -.211 -1.039 -.586 -1.414c-.375 -.375 -.884 -.586 -1.414 -.586h-2c-.53 0 -1.039 .211 -1.414 .586c-.375 .375 -.586 .884 -.586 1.414" />
                            </svg>
                            Mettre à jour
                        </button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- end form updatte --}}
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

        {{-- Scripte pour le formulaire de mis a jour --}}
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Quand on clique sur "Modifier"
                document.querySelectorAll(".edit-user-btn").forEach(button => {
                    button.addEventListener("click", function(e) {
                        e.preventDefault();
                        const userId = this.dataset.id;

                        // Requête AJAX pour obtenir les infos
                        fetch(`/users/${userId}/edit`)
                            .then(response => response.json())
                            .then(data => {
                                // Remplir les champs du formulaire
                                document.getElementById("edit-user-id").value = data.id;
                                document.getElementById("edit-nom").value = data.nom;
                                document.getElementById("edit-prenom").value = data.prenom;
                                document.getElementById("edit-email").value = data.email;
                                document.getElementById("edit-profil").value = data.profil;

                                // IMPORTANT : Définir l'action du formulaire
                                const form = document.getElementById("edit-user-form");
                                form.action = "{{ route('users.update', ['user' => ':userId']) }}"
                                    .replace(':userId', userId);

                                // Tu peux ajouter d'autres champs ici
                            })
                            .catch(error => console.error("Erreur:", error));
                    });
                });
            });
        </script>
        {{-- Fin Scripte pour le formulaire de mis a jour --}}

        {{-- Script pour la recherche a temps reeel --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const searchInput = document.getElementById('searchInput');
                const usersTableBody = document.getElementById('usersTableBody');
                const loadingSpinner = document.getElementById('loadingSpinner');
                const userCount = document.getElementById('userCount');
                const totalCount = document.getElementById('totalCount');
                const displayCount = document.getElementById('displayCount');
                let searchTimeout;

                // Vérifier que le token CSRF existe
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    console.error(
                        'Token CSRF manquant. Ajoutez <meta name="csrf-token" content="{{ csrf_token() }}"> dans votre <head>'
                    );
                    return;
                }

                // Debug: afficher le token récupéré
                const tokenValue = csrfToken.getAttribute('content');
                console.log('Token CSRF récupéré:', tokenValue);

                if (!tokenValue || tokenValue === 'ie=edge') {
                    console.error('Token CSRF invalide récupéré:', tokenValue);
                    alert('Erreur de configuration du token CSRF. Vérifiez votre balise meta.');
                    return;
                }

                function performSearch() {
                    const query = searchInput.value.trim();

                    // Afficher le loading
                    if (loadingSpinner) {
                        loadingSpinner.style.display = 'block';
                    }

                    // Préparer les données avec debugging
                    const formData = new FormData();
                    formData.append('query', query);
                    formData.append('_token', tokenValue);

                    console.log('Envoi de la requête de recherche:', {
                        query: query,
                        token: tokenValue.substring(0, 10) + '...'
                    });

                    // Faire la requête AJAX
                    fetch('/admin/users/search', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => {
                            console.log('Statut de la réponse:', response.status);

                            if (response.status === 419) {
                                throw new Error('Token CSRF invalide ou expiré. Rechargez la page.');
                            }

                            if (response.status === 500) {
                                throw new Error('Erreur serveur interne. Vérifiez les logs Laravel.');
                            }

                            if (!response.ok) {
                                throw new Error(`Erreur HTTP: ${response.status} ${response.statusText}`);
                            }

                            // Vérifier le type de contenu
                            const contentType = response.headers.get('content-type');
                            if (!contentType || !contentType.includes('application/json')) {
                                throw new Error('Réponse non-JSON reçue du serveur');
                            }

                            return response.json();
                        })
                        .then(data => {
                            console.log('Données reçues:', data);

                            if (data.success) {
                                // Mettre à jour le contenu du tableau
                                usersTableBody.innerHTML = data.html;

                                // Mettre à jour les compteurs
                                if (userCount) userCount.textContent = data.count;
                                if (totalCount) totalCount.textContent = data.count;
                                if (displayCount) displayCount.textContent = data.count;

                                console.log('Recherche réussie:', data.count, 'résultats');
                            } else {
                                console.error('Erreur dans la réponse du serveur:', data.message ||
                                    'Erreur inconnue');
                                usersTableBody.innerHTML =
                                    `<tr><td colspan="7" class="text-center text-danger">Erreur: ${data.message || 'Erreur lors de la recherche'}</td></tr>`;
                            }
                        })
                        .catch(error => {
                            console.error('Erreur complète:', error);

                            let errorMessage = 'Erreur de connexion';
                            if (error.message.includes('CSRF')) {
                                errorMessage = 'Session expirée. Rechargez la page.';
                            } else if (error.message.includes('500')) {
                                errorMessage = 'Erreur serveur. Contactez l\'administrateur.';
                            }

                            usersTableBody.innerHTML =
                                `<tr><td colspan="7" class="text-center text-danger">${errorMessage}</td></tr>`;
                        })
                        .finally(() => {
                            // Cacher le loading
                            if (loadingSpinner) {
                                loadingSpinner.style.display = 'none';
                            }
                        });
                }

                // Événement de saisie avec debounce (attendre 500ms après la dernière frappe)
                if (searchInput) {
                    searchInput.addEventListener('input', function() {
                        clearTimeout(searchTimeout);
                        searchTimeout = setTimeout(performSearch, 500);
                    });
                } else {
                    console.error('Élément searchInput non trouvé');
                }

                // Raccourci clavier Ctrl+K pour focus sur la recherche
                document.addEventListener('keydown', function(e) {
                    if (e.ctrlKey && e.key === 'k') {
                        e.preventDefault();
                        if (searchInput) {
                            searchInput.focus();
                        }
                    }
                });

                console.log('Script de recherche initialisé avec debugging amélioré');
            });
        </script>
        {{-- fin Script pour la recherche a temps reeel --}}
    @endsection
