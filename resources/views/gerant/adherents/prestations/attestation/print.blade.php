<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Attestation de Soins - {{ $document->code_beneficiaire }}</title>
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
        }

        .attestation-header {
            border-bottom: 3px solid #206bc4;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
        }

        .mutuelle-logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #206bc4;
        }

        .attestation-title {
            text-align: center;
            font-size: 1.8rem;
            font-weight: bold;
            color: #1e293b;
            margin: 2rem 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-section {
            background: #f8fafc;
            border-left: 4px solid #206bc4;
            padding: 1rem;
            margin: 1rem 0;
        }

        .info-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.25rem;
        }

        .info-value {
            color: #1f2937;
            font-size: 1.1rem;
        }

        .attestation-details {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 1.5rem;
            margin: 2rem 0;
        }

        .signature-section {
            margin-top: 3rem;
            display: flex;
            justify-content: space-between;
        }

        .signature-box {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            border-top: 1px solid #000;
            margin-top: 3rem;
            padding-top: 0.5rem;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 6rem;
            color: rgba(32, 107, 196, 0.1);
            font-weight: bold;
            z-index: -1;
            pointer-events: none;
        }

        .qr-code {
            width: 80px;
            height: 80px;
            border: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <div class="container-xl">
            <!-- Boutons d'action (masqués à l'impression) -->
            <div class="no-print mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="page-title">Attestation de Soins</h2>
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
                            Imprimer
                        </button>
                        <a href="{{ route('attestations.generatePdf', $document->id) }}"
                            class="btn btn-outline-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon me-1">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-15a2 2 0 0 1 2-2h8"></path>
                                <polyline points="17,6 22,6 22,10"></polyline>
                                <polyline points="22,6 15,13"></polyline>
                            </svg>
                            Télécharger PDF
                        </a>
                        <a href="{{ route('attestations.index') }}" class="btn btn-outline-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon me-1">
                                <polyline points="9,14 4,9 9,4"></polyline>
                                <path d="M20 20v-7a4 4 0 0 0-4-4H4"></path>
                            </svg>
                            Retour
                        </a>
                    </div>
                </div>
            </div>

            <!-- Attestation -->
            <div class="card">
                <div class="card-body position-relative">
                    <!-- Filigrane -->
                    <div class="watermark">MUTUELLE DE POUT</div>

                    <!-- En-tête -->
                    <div class="attestation-header">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <div class="mutuelle-logo">MUTUELLE DE POUT</div>
                                <div class="text-muted">Mutuelle de Santé</div>
                                <div class="text-muted small">
                                    Adresse : Pout, Sénégal<br>
                                    Téléphone : +221 XX XXX XX XX<br>
                                    Email : contact@mutuelledepout.sn
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="qr-code ms-auto">
                                    QR CODE<br>
                                    <small>{{ $document->code_beneficiaire }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Titre -->
                    <div class="attestation-title">
                        Attestation de Soins
                    </div>

                    <!-- Informations du bénéficiaire -->
                    <div class="info-section">
                        <h4 class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon me-2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            Informations du Bénéficiaire
                        </h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-label">Nom et Prénom</div>
                                <div class="info-value">
                                    {{ $document->adherent->user->nom ?? 'N/A' }}
                                    {{ $document->adherent->user->prenom ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-label">Code Bénéficiaire</div>
                                <div class="info-value">
                                    <span class="badge bg-primary fs-6">{{ $document->code_beneficiaire }}</span>
                                </div>
                            </div>
                            @if ($document->adherent->user->adresse ?? false)
                                <div class="col-12 mt-3">
                                    <div class="info-label">Adresse</div>
                                    <div class="info-value">{{ $document->adherent->user->adresse }}</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Détails de l'attestation -->
                    <div class="attestation-details">
                        <h4 class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon me-2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14,2 14,8 20,8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                            Détails de la Prestation
                        </h4>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-label">Date de Délivrance</div>
                                <div class="info-value">
                                    {{ \Carbon\Carbon::parse($document->date_emission)->format('d/m/Y à H:i') }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-label">Date de Prestation</div>
                                <div class="info-value">
                                    {{ $document->structureSanitaire ? \Carbon\Carbon::parse($document->structureSanitaire->date_soins)->format('d/m/Y') : 'N/A' }}
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="info-label">Nature de Prestation</div>
                                <div class="info-value">
                                    <span class="badge bg-info fs-6">
                                        {{ $document->attestations->first()->naturePrestation ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-label">Type de Structure</div>
                                <div class="info-value">
                                    {{ $document->structureSanitaire->typeStructure ?? 'N/A' }}
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="info-label">Nom de la Structure Sanitaire</div>
                                <div class="info-value">
                                    <strong>{{ $document->structureSanitaire->nomStructure ?? 'N/A' }}</strong>
                                </div>
                                @if ($document->structureSanitaire->adresse ?? false)
                                    <div class="text-muted small mt-1">
                                        {{ $document->structureSanitaire->adresse }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Répartition des coûts -->
                        <div class="mt-4">
                            <h5 class="mb-3">Répartition des Coûts</h5>
                            <div class="row">
                                @foreach ($document->attestations as $attestation)
                                    <div class="col-md-6">
                                        <div class="card bg-success-lt">
                                            <div class="card-body text-center">
                                                <div class="h3 text-success">{{ $attestation->partMs }}%</div>
                                                <div class="text-muted">Part Mutuelle de Santé</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-warning-lt">
                                            <div class="card-body text-center">
                                                <div class="h3 text-warning">{{ $attestation->partBeneficiaire }}%
                                                </div>
                                                <div class="text-muted">Part Bénéficiaire</div>
                                            </div>
                                        </div>
                                    </div>
                                @break

                                {{-- Afficher seulement la première attestation pour la répartition --}}
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Liste des attestations -->
                @if ($document->attestations->count() > 1)
                    <div class="mt-4">
                        <h5 class="mb-3">Détail des Attestations</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nature de Prestation</th>
                                        <th>Part MS</th>
                                        <th>Part Bénéficiaire</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($document->attestations as $attestation)
                                        <tr>
                                            <td>{{ $attestation->naturePrestation }}</td>
                                            <td><span class="badge bg-success">{{ $attestation->partMs }}%</span>
                                            </td>
                                            <td><span
                                                    class="badge bg-warning">{{ $attestation->partBeneficiaire }}%</span>
                                            </td>
                                            <td>{{ $attestation->created_at->format('d/m/Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Informations légales -->
                <div class="mt-4 p-3 bg-light rounded">
                    <h6 class="mb-2">Informations Importantes</h6>
                    <ul class="list-unstyled small text-muted mb-0">
                        <li>• Cette attestation est valable pour une durée de 24 heures à compter de sa délivrance.
                        </li>
                        <li>• Elle doit être présentée lors de la consultation ou des soins.</li>
                        <li>• Toute falsification de ce document est passible de sanctions.</li>
                        <li>• Pour toute réclamation, contactez la Mutuelle de Pout.</li>
                    </ul>
                </div>

                <!-- Signatures -->
                <div class="signature-section">
                    <div class="signature-box">
                        <div class="text-muted small">Le Bénéficiaire</div>
                        <div class="signature-line">
                            <small>Signature</small>
                        </div>
                    </div>
                    <div class="signature-box">
                        <div class="text-muted small">Mutuelle de Pout</div>
                        <div class="signature-line">
                            <small>Cachet et Signature</small>
                        </div>
                    </div>
                </div>

                <!-- Pied de page -->
                <div class="mt-4 pt-3 border-top text-center text-muted small">
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Document N°:</strong> {{ $document->id }}
                        </div>
                        <div class="col-md-4">
                            <strong>Généré le:</strong> {{ now()->format('d/m/Y à H:i') }}
                        </div>
                        <div class="col-md-4">
                            <strong>Statut:</strong>
                            @if ($document->date_expiration > now())
                                <span class="badge bg-success">Valide</span>
                            @else
                                <span class="badge bg-danger">Expiré</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('dist/js/tabler.min.js') }}"></script>
<script>
    // Auto-print si paramètre dans l'URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('auto_print') === '1') {
        window.onload = function() {
            setTimeout(() => {
                window.print();
            }, 500);
        };
    }
</script>
</body>

</html>
