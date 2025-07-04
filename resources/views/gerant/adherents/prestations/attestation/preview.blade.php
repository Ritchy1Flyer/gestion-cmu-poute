@extends('layouts.default-dasbord')
@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">Aperçu</div>
                        <h2 class="page-title">Attestation de Soins - {{ $document->code_beneficiaire }}</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('attestations.print', $document->id) }}" class="btn btn-primary"
                                target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon me-1">
                                    <polyline points="6,9 6,2 18,2 18,9"></polyline>
                                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                    </path>
                                    <polyline points="6,14 18,14 18,22 6,22 6,14"></polyline>
                                </svg>
                                Imprimer
                            </a>
                            <a href="{{ route('attestations.generatePdf', $document->id) }}"
                                class="btn btn-outline-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon me-1">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-15a2 2 0 0 1 2-2h8"></path>
                                    <polyline points="17,6 22,6 22,10"></polyline>
                                    <polyline points="22,6 15,13"></polyline>
                                </svg>
                                PDF
                            </a>
                            <a href="{{ route('attestations.index') }}" class="btn btn-outline-secondary">
                                Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <!-- Aperçu de l'attestation -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Aperçu de l'Attestation</h3>
                        <div class="card-actions">
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('attestations.print', $document->id) }}"
                                            target="_blank">Ouvrir pour impression</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ route('attestations.print', $document->id) }}?auto_print=1"
                                            target="_blank">Imprimer directement</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ route('attestations.generatePdf', $document->id) }}">Télécharger
                                            PDF</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Iframe pour l'aperçu -->
                        <div class="ratio ratio-4x3" style="min-height: 600px;">
                            <iframe src="{{ route('attestations.print', $document->id) }}" class="border rounded"></iframe>
                        </div>
                    </div>
                </div>

                <!-- Informations du document -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations du Document</h3>
                            </div>
                            <div class="card-body">
                                <dl class="row">
                                    <dt class="col-5">Code Bénéficiaire:</dt>
                                    <dd class="col-7">{{ $document->code_beneficiaire }}</dd>

                                    <dt class="col-5">Date d'émission:</dt>
                                    <dd class="col-7">{{ $document->date_emission->format('d/m/Y à H:i') }}</dd>

                                    <dt class="col-5">Date d'expiration:</dt>
                                    <dd class="col-7">{{ $document->date_expiration->format('d/m/Y à H:i') }}</dd>

                                    <dt class="col-5">Statut:</dt>
                                    <dd class="col-7">
                                        @if ($document->date_expiration > now())
                                            <span class="badge bg-success">Valide</span>
                                        @else
                                            <span class="badge bg-danger">Expiré</span>
                                        @endif
                                    </dd>

                                    <dt class="col-5">Attestations:</dt>
                                    <dd class="col-7">{{ $document->attestations->count() }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Actions Rapides</h3>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('attestations.print', $document->id) }}" class="btn btn-primary"
                                        target="_blank">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                            <polyline points="6,9 6,2 18,2 18,9"></polyline>
                                            <path
                                                d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                            </path>
                                            <polyline points="6,14 18,14 18,22 6,22 6,14"></polyline>
                                        </svg>
                                        Imprimer l'Attestation
                                    </a>

                                    <button class="btn btn-outline-primary" onclick="sendByEmail()">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                            <path
                                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                            </path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                        Envoyer par Email
                                    </button>

                                    <button class="btn btn-outline-info" onclick="shareAttestation()">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                            <circle cx="18" cy="5" r="3"></circle>
                                            <circle cx="6" cy="12" r="3"></circle>
                                            <circle cx="18" cy="19" r="3"></circle>
                                            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                                            <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                                        </svg>
                                        Partager
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function sendByEmail() {
            // Implémentation de l'envoi par email
            alert('Fonctionnalité d\'envoi par email à implémenter');
        }

        function shareAttestation() {
            if (navigator.share) {
                navigator.share({
                    title: 'Attestation de Soins - {{ $document->code_beneficiaire }}',
                    text: 'Attestation de soins de la Mutuelle de Pout',
                    url: '{{ route('attestations.print', $document->id) }}'
                });
            } else {
                // Fallback: copier le lien
                navigator.clipboard.writeText('{{ route('attestations.print', $document->id) }}');
                alert('Lien copié dans le presse-papiers');
            }
        }
    </script>
@endsection
