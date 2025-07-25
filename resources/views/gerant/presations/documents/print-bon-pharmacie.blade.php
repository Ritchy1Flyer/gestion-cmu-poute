@extends('layouts.default-dasbord')

@section('title', 'Impression Bon de Pharmacie')

@section('css')
    <style>
        .signature-section {
            border-top: 1px solid #e2e8f0;
            padding-top: 2rem;
            margin-top: 3rem;
        }

        .signature-box {
            border: 1px dashed #9ca3af;
            border-radius: 6px;
            padding: 2rem;
            text-align: center;
            background: #fafafa;
            min-height: 100px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .signature-title {
            font-weight: 600;
            color: #374151;
            margin-bottom: 1rem;
        }

        .signature-placeholder {
            color: #9ca3af;
            font-size: 0.875rem;
        }

        .president-signature {
            background: #f0f9ff;
            border-color: #0ea5e9;
        }

        .president-info {
            color: #0369a1;
            font-weight: 600;
        }
    </style>
@endsection

@section('contenu')

    <div class="page-wrapper">
        <!-- BEGIN PAGE HEADER -->

        <div class="page-header d-print-none" aria-label="Page header">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Bon de Pharmacie</h2>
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
                                <p class="h3">{{ $document->code_beneficiaire ?? 'N/A' }}</p>
                                <address class="h3">
                                    {{ $document->structureSanitaire->typeStructure }}<br />
                                    {{ $document->structureSanitaire->nomStructure }}<br />
                                    {{ $document->structureSanitaire->adresse }}<br />
                                    {{ $document->structureSanitaire->date_soins->format('d/m/Y') }}<br />
                                </address>
                            </div>

                            <div class="col-12 my-5">
                                <h1>BON PHARMACIE DU {{ $document->date_emission->format('d/m/Y') }} au
                                    {{ $document->date_expiration->format('d/m/Y') }}</h1>
                            </div>
                        </div>

                        <table class="table table-transparent table-responsive">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 1%"></th>
                                    <th>Médicaments</th>
                                    <th class="text-center" style="width: 1%">Unité</th>
                                    <th class="text-end" style="width: 1%">Montant</th>
                                </tr>
                            </thead>
                            @foreach ($document->bonPharmacies as $ligne)
                                <tr>
                                    <td class="text-center">{{ $ligne->count() }}</td>
                                    <td>
                                        <p class="strong mb-1">{{ $ligne->medicament }}</p>
                                        <div class="text-secondary"></div>
                                    </td>
                                    <td class="text-center">{{ $ligne->unite }}</td>
                                    <td class="text-end">{{ $ligne->montant }}</td>
                                </tr>
                            @endforeach
                        </table>

                        <div>
                            <p class="h3">Part du mutuelle : {{ $document->part_mutuelle }} FCFA</p>
                        </div>

                        <div>
                            <p class="h3">Part du beneficiaire : {{ $document->part_mutuelle }} FCFA</p>
                        </div>

                        <div class="signature-section">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="signature-title">Signature du Bénéficiaire</div>
                                    <div class="signature-box">
                                        <div class="signature-placeholder">
                                            Signature et date
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="signature-title">Signature du Président CMU</div>
                                    <div class="signature-box president-signature">
                                        <div class="president-info">Dr. [Nom du Président]</div>
                                        <div class="signature-placeholder">Président de la CMU</div>
                                        <div class="signature-placeholder">{{ now()->format('d/m/Y') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="text-secondary text-center mt-5">Norme de sécurité : Présentation de la carte CMU

                            Avant qu’un bénéficiaire puisse profiter des médicaments prescrits via un bon de pharmacie
                            délivré par la CMU, il est impératif qu’il présente sa carte CMU — qu’elle soit physique ou
                            virtuelle. Cette étape permet de vérifier l’identité du bénéficiaire et de garantir
                            l’éligibilité à la prestation, conformément aux règles de sécurité et de contrôle mises en
                            place.</p>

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
