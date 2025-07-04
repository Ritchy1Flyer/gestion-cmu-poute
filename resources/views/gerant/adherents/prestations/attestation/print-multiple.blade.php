<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Attestations de Soins - Impression Multiple</title>
    <link href="{{ asset('dist/css/tabler.min.css') }}" rel="stylesheet" />
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            .page-wrapper {
                margin: 0;
                padding: 0;
            }

            .container-xl {
                max-width: none;
            }

            body {
                background: white !important;
            }

            .card {
                border: 1px solid #ddd !important;
                box-shadow: none !important;
            }

            .attestation-page {
                page-break-after: always;
            }

            .attestation-page:last-child {
                page-break-after: auto;
            }
        }

        .attestation-page {
            min-height: 100vh;
            padding: 2rem 0;
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <div class="container-xl">
            <!-- Boutons d'action -->
            <div class="no-print mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="page-title">Impression Multiple - {{ $documents->count() }} Attestations</h2>
                    <div class="btn-list">
                        <button onclick="window.print()" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon me-1">
                                <polyline points="6,9 6,2 18,2 18,9"></polyline>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                </path>
                                <polyline points="6,14 18,14 18,22 6,22 6,14"></polyline>
                            </svg>
                            Imprimer Tout
                        </button>
                        <a href="{{ route('attestations.index') }}" class="btn btn-outline-secondary">Retour</a>
                    </div>
                </div>
            </div>

            <!-- Attestations -->
            @foreach ($documents as $document)
                <div class="attestation-page">
                    @include('gerant.adherents.prestations.attestation.single-print', [
                        'document' => $document,
                    ])
                </div>
            @endforeach
        </div>
    </div>

    <script src="{{ asset('dist/js/tabler.min.js') }}"></script>
</body>

</html>
