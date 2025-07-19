<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lettre de Garantie</title>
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
                                <h2 class="card-title">Lettre de Garantie</h2>
                                <p class="text-muted">Couverture Maladie Universelle - Pout</p>
                            </div>
                            <div class="mb-3">
                                <p><strong>Bénéficiaire :</strong> {{ $document->user->nom_complet ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-3">
                                <p><strong>Structure :</strong> {{ $document->structureSanitaire->nomStructure }}
                                    ({{ $document->structureSanitaire->typeStructure }})</p>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Acte de service garanti</th>
                                            <th>Date de garantie</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($document->lettre_garantie as $item)
                                            <tr>
                                                <td>{{ $item->acte_service_garatie }}</td>
                                                <td>{{ $item->date_garantie }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <p class="mt-5">Document émis le {{ $document->date_emission }} – expire le
                                {{ $document->date_expiration }}</p>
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
