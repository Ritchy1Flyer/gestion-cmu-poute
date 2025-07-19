<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bon de Pharmacie</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="d-flex flex-column">
    <div class="page page-center">
        <div class="container-xl">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header text-center">
                    <div>
                        <h2 class="card-title mb-1">Bon de Pharmacie</h2>
                        <p class="text-muted mb-0">Couverture Maladie Universelle - Pout</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <strong>Bénéficiaire :</strong>
                            <div>{{ $document->user->nom_complet ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-6">
                            <strong>Structure :</strong>
                            <div>{{ $document->nomStructure }} ({{ $document->typeStructure }})</div>
                        </div>
                        <div class="col-md-4">
                            <strong>Date de soins :</strong>
                            <div>{{ $document->date_soins }}</div>
                        </div>
                        <div class="col-md-4">
                            <strong>Date d’émission :</strong>
                            <div>{{ $document->date_emission }}</div>
                        </div>
                        <div class="col-md-4">
                            <strong>Date d’expiration :</strong>
                            <div>{{ $document->date_expiration }}</div>
                        </div>
                    </div>

                    <hr class="my-4" />

                    <div class="table-responsive">
                        <table class="table table-bordered table-vcenter">
                            <thead class="table-light">
                                <tr>
                                    <th>Médicament</th>
                                    <th>Unité</th>
                                    <th>Montant (FCFA)</th>
                                    <th>Taux (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($document->bonPharmacies as $ligne)
                                    <tr>
                                        <td>{{ $ligne->medicament }}</td>
                                        <td>{{ $ligne->unite }}</td>
                                        <td>{{ number_format($ligne->montant, 0, ',', ' ') }}</td>
                                        <td>{{ $ligne->taux }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 text-end">
                        <button class="btn btn-primary" onclick="window.print()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M17 17v4h-10v-4" />
                                <path d="M5 17h14v-6a2 2 0 0 0 -2 -2h-10a2 2 0 0 0 -2 2v6" />
                                <path d="M7 7h10v-4h-10z" />
                            </svg>
                            Imprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>


</body>

</html>
