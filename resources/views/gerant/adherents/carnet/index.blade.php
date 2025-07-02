@extends('layouts.default-dasbord')
@section('contenu')
    <div class="page-wrapper">

        <div class="page-header d-print-none" aria-label="Page header">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Gestion des Carnets </h2>

                        <div class="text-secondary mt-1">1-18 of 413 people</div>
                    </div>

                    <!-- Page title actions -->
                    <div class="col-auto ms-auto d-print-none">
                        <div class="d-flex">
                            <input type="search" class="form-control d-inline-block w-15 me-3"
                                placeholder="Rechercher un Carnet" />

                            <a href="#" class="btn btn-primary btn-3">
                                <!-- Download SVG icon from http://tabler.io/icons/icon/plus -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-2">
                                    <path d="M12 5l0 14" />
                                    <path d="M5 12l14 0" />
                                </svg>

                                New user
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- END PAGE HEADER -->

        <!-- BEGIN PAGE BODY -->
        <div class="page-body">
            <div class="container-xl">
                <div class="row row-cards">
                    {{-- carnet s --}}
                    @forelse ($carnets as $carnet)
                        <div class="col-md-6">
                            <div class="cmu-container">
                                <div class="card modern-card">
                                    <div class="card-header">
                                        <div>
                                            <div class="row align-items-center">
                                                <div class="col-auto">
                                                    <img src="{{ asset('storage/' . $carnet->adherentPrincipal->photoProfil) }}"
                                                        alt="Photo profil" class="avatar pulse-animation" />
                                                </div>
                                                <div class="col">
                                                    <div class="card-title">{{ $carnet->adherentPrincipal->user->nom }}
                                                        {{ $carnet->adherentPrincipal->user->prenom }}</div>
                                                    <div class="card-subtitle">Adhérent Principal</div>
                                                </div>
                                            </div>
                                            <img alt="logo" src="{{ asset('images/logo_cmu_poute.png') }}"
                                                class="cmu-logo pulse-animation" />
                                            <div class="row mt-3">
                                                <div class="col">
                                                    <span class="beneficiaire-count">
                                                        <svg width="16" height="16" viewBox="0 0 24 24"
                                                            fill="currentColor">
                                                            <path
                                                                d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A3.007 3.007 0 0 0 16.09 6H7.91c-1.18 0-2.27.69-2.87 1.37L2.5 16H5v6h2v-6h2v6h2v-6h2v6h3z" />
                                                        </svg>
                                                        4 bénéficiaires
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-actions mt-8 d-flex gap-2">
                                            <a href="#" class="modern-btn" onclick="afficherInfosPrincipal()">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="12" cy="7" r="4"></circle>
                                                </svg>
                                                Infos Principal
                                            </a>
                                            <a href="{{ route('carnet.show', $carnet->id) }}" class="modern-btn">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="9" cy="7" r="4"></circle>
                                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                                </svg>
                                                Bénéficiaires
                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="decorative-pattern"></div>
                                        <div class="floating-elements">
                                            <div class="floating-circle"></div>
                                            <div class="floating-circle"></div>
                                            <div class="floating-circle"></div>
                                        </div>
                                        <div class="chip-simulation">
                                            <div class="chip-lines"></div>
                                        </div>
                                        <div class="card-number">CMU POUTE •••• •••• 6789</div>
                                        <div class="validity-date">
                                            <div style="font-size: 0.7rem; opacity: 0.7">
                                                VALIDE JUSQU'AU
                                            </div>
                                            <div style="font-weight: 600">12/25</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-md-12">
                            <div class="d-flex justify-content-center align-items-center" style="height: 50vh;">
                                <div class="text-center text-muted">
                                    <h4>Aucun carnet existant</h4>
                                    <p>Ajoutez un carnet pour voir les informations ici.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
                <div class="d-flex mt-4">
                    <ul class="pagination ms-auto">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-1">
                                    <path d="M15 6l-6 6l6 6" />
                                </svg>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">4</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">5</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                    <path d="M9 6l6 6l-6 6" />
                                </svg>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>


        <!-- END PAGE BODY -->



        @include('layouts.composants.footer')
    </div>
@endsection

@section('scripts')
@endsection
