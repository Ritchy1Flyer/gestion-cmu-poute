@extends('layouts.default-dasbord')

@section('title', 'Impression Lettre de Garantie')

@section('css')

@endsection

@section('contenu')

    <div class="page-wrapper">
        <!-- BEGIN PAGE HEADER -->

        <div class="page-header d-print-none" aria-label="Page header">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Lettre de Garantie</h2>
                    </div>

                    <!-- Page title actions -->
                    <div class="col-auto ms-auto d-print-none">
                        @if (auth()->user()->profil === \App\Enums\Profil::Gerant)
                            <button type="button" class="btn btn-primary" onclick="javascript:window.print();">
                                <!-- Download SVG icon from http://tabler.io/icons/icon/printer -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-1">
                                    <path
                                        d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" />
                                    <path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" />
                                    <path
                                        d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z" />
                                </svg>
                                imprimer
                            </button>
                            <a href="{{ route('gerant.prestation.index') }}" class="btn btn-outline-success">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                                    <path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                                    <line x1="3" y1="6" x2="3" y2="19" />
                                    <line x1="12" y1="6" x2="12" y2="19" />
                                    <line x1="21" y1="6" x2="21" y2="19" />
                                </svg>
                                Voir la liste
                            </a>
                        @else
                            <a href="{{ route('documents.index') }}" class="btn btn-outline-success">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                                    <path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                                    <line x1="3" y1="6" x2="3" y2="19" />
                                    <line x1="12" y1="6" x2="12" y2="19" />
                                    <line x1="21" y1="6" x2="21" y2="19" />
                                </svg>
                                Voir la liste
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- END PAGE HEADER -->

        <!-- BEGIN PAGE BODY -->
        <div class="page-body">
            <div class="container-xl">
                <div class="card card-lg">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <p class="h3">MUTUELLE DE SANTE</p>
                                <address>
                                    DEPARTEMENT DE tHIES<br />
                                    IMMEUBLE PA/AV L.S. SENGHOR<br />
                                    TEL:33 951 54 33 THIES <br />
                                    cmu@cmu.sn
                                </address>
                            </div>
                            <div class="col-6 text-end">
                                <p class="h3">{{ $document->user->nom_complet ?? 'N/A' }}</p>
                                <p class="h4">{{ $document->code_beneficiaire ?? 'N/A' }}</p>
                                <address class="h4">
                                    {{ $document->structureSanitaire->typeStructure }}<br />
                                    {{ $document->structureSanitaire->nomStructure }}<br />
                                    {{ $document->structureSanitaire->adresse }}<br />
                                    {{ $document->structureSanitaire->date_soins->format('d/m/Y') }}<br />
                                </address>
                            </div>

                            <div class="col-12 my-5">
                                <h1>Lettre de Garantie du {{ $document->date_emission->format('d/m/Y') }} au
                                    {{ $document->date_expiration->format('d/m/Y') }}</h1>
                            </div>
                        </div>

                        <table class="table table-transparent table-responsive">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 1%">1</th>
                                    <th>Acte de service garanti</th>
                                    <th class="text-center" style="width: 1%">montant</th>
                                    <th class="text-end" style="width: 1%">Part MS %</th>
                                    <th class="text-end" style="width: 1%">Part du Patient %</th>
                                    <th class="text-end" style="width: 1%">Date de Garantie</th>
                                </tr>
                            </thead>
                            @foreach ($document->lettre_garantie as $item)
                                <tr>
                                    <td class="text-center">1</td>
                                    <td>
                                        <p class="strong mb-1">{{ $item->acte_service_garantie }}</p>
                                        <div class="text-secondary"></div>
                                    </td>
                                    <td class="text-center">{{ $item->montant }}</td>
                                    <td class="text-end">{{ $item->partMs }}</td>
                                    <td class="text-end">{{ $item->partBeneficiaire }}</td>
                                    <td class="text-end">{{ $item->date_garantie->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </table>

                        <div>
                            <p class="h3">Part du mutuelle :{{ $document->total_part_ms_lettres }} FCFA</p>
                        </div>

                        <div>
                            <p class="h3">Part du beneficiaire :{{ $document->total_part_beneficiaire_lettres }} FCFA
                            </p>
                        </div>


                        <p class="text-secondary text-center mt-5">Avant qu’un bénéficiaire puisse obtenir une lettre de
                            garantie délivrée par la CMU, il est impératif qu’il présente sa carte CMU — qu’elle soit
                            physique ou virtuelle. Cette étape de vérification est cruciale pour authentifier l’identité du
                            bénéficiaire et valider son droit à la garantie, conformément aux normes de sécurité et de
                            contrôle mises en place.</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- END PAGE BODY -->

        <!--  BEGIN FOOTER  -->
        @include('layouts.composants.footer')
        <!--  END FOOTER  -->
    </div>

@endsection
