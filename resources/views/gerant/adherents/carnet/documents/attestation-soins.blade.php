<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attestation de Soins</title>
    <!-- Inclure les styles CSS de Tabler -->
    <link href="https://cdn.jsdelivr.net/npm/tabler@latest/dist/css/tabler.min.css" rel="stylesheet" />
</head>

<body>
    <div class="page">
        <div class="page-wrapper">
            <div class="page-body">
                <div class="container-xl">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <h2 class="card-title">Attestation de Soins</h2>
                                <p class="text-muted">Couverture Maladie Universelle - Pout</p>
                            </div>
                            <div class="mb-3">
                                <p><strong>Bénéficiaire :</strong> {{ $document->user->nom_complet ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-3">
                                <p><strong>Structure :</strong> {{ $document->nomStructure }}
                                    ({{ $document->typeStructure }})</p>
                            </div>
                            <div class="mb-3">
                                <p><strong>Date de soins :</strong> {{ $document->date_soins }}</p>
                            </div>
                            <div class="mb-3">
                                <p><strong>Natures des prestations :</strong></p>
                                <ul class="list-unstyled">
                                    @foreach ($document->attestations as $item)
                                        <li class="mb-1">{{ $item->naturePrestation }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <p class="mt-5">Fait à Pout, le {{ $document->date_emission }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Inclure les scripts JS de Tabler -->
    <script src="https://cdn.jsdelivr.net/npm/tabler@latest/dist/js/tabler.min.js"></script>
</body>

</html>
