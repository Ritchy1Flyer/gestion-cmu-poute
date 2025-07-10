@extends('layouts.default-dasbord')

@section('title', 'Importer des médicaments')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">Administration</div>
                        <h2 class="page-title">Importer des médicaments</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('admin.medications.index') }}" class="btn">Retour à la liste</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <!-- Messages d'erreur et de succès -->
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <circle cx="12" cy="12" r="9" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="alert-title">Erreur!</h4>
                                <div class="text-muted">{{ session('error') }}</div>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l5 5l10 -10" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="alert-title">Succès!</h4>
                                <div class="text-muted">{{ session('success') }}</div>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <div class="row row-cards">
                    <!-- Instructions -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <circle cx="12" cy="12" r="9" />
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>
                                    Instructions d'import
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="steps">
                                    <div class="step-item">
                                        <div class="h4">1. Préparez votre fichier CSV</div>
                                        <div class="text-muted">
                                            Votre fichier CSV doit contenir les colonnes suivantes dans cet ordre exact :
                                            <ul class="mt-2">
                                                <li><strong>nom_commercial</strong> - Nom commercial du médicament
                                                    (obligatoire)</li>
                                                <li><strong>dci_principe_actif</strong> - DCI / Principe actif (optionnel)
                                                </li>
                                                <li><strong>classe_therapeutique</strong> - Classe thérapeutique
                                                    (obligatoire)</li>
                                                <li><strong>sous_classe</strong> - Sous-classe (optionnel)</li>
                                                <li><strong>dosage</strong> - Dosage (optionnel)</li>
                                                <li><strong>forme_galenique</strong> - Forme galénique (obligatoire)</li>
                                                <li><strong>prix_maj</strong> - Prix MAJ (obligatoire, décimal)</li>
                                                <li><strong>tarif_ref_sen_csu</strong> - Tarif référence SEN-CSU (optionnel,
                                                    décimal)</li>
                                                <li><strong>taux_pec_sen_csu</strong> - Taux PEC SEN-CSU (optionnel,
                                                    décimal)</li>
                                                <li><strong>is_available</strong> - Disponibilité (1 ou 0)</li>
                                                <li><strong>requires_prescription</strong> - Prescription requise (1 ou 0)
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="step-item">
                                        <div class="h4">2. Téléchargez le modèle</div>
                                        <div class="text-muted">
                                            Utilisez notre modèle CSV pré-formaté pour éviter les erreurs.
                                            <div class="mt-2">
                                                <a href="{{ route('admin.medications.download-template') }}"
                                                    class="btn btn-outline-primary btn-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                        height="24" viewBox="0 0 24 24" stroke-width="2"
                                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                                        <polyline points="7,11 12,16 17,11" />
                                                        <line x1="12" y1="4" x2="12"
                                                            y2="16" />
                                                    </svg>
                                                    Télécharger le modèle CSV
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="step-item">
                                        <div class="h4">3. Sélectionnez votre fichier</div>
                                        <div class="text-muted">
                                            Choisissez votre fichier CSV complété et cliquez sur "Importer".
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Exemple de données -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                                        <line x1="9" y1="9" x2="15" y2="15" />
                                        <line x1="15" y1="9" x2="9" y2="15" />
                                    </svg>
                                    Exemple de données
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>nom_commercial</th>
                                                <th>dci_principe_actif</th>
                                                <th>classe_therapeutique</th>
                                                <th>sous_classe</th>
                                                <th>dosage</th>
                                                <th>forme_galenique</th>
                                                <th>prix_maj</th>
                                                <th>tarif_ref_sen_csu</th>
                                                <th>taux_pec_sen_csu</th>
                                                <th>is_available</th>
                                                <th>requires_prescription</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Paracétamol</td>
                                                <td>Acétaminophène</td>
                                                <td>Analgésiques</td>
                                                <td>Antipyrétique</td>
                                                <td>500mg</td>
                                                <td>Comprimé</td>
                                                <td>2.50</td>
                                                <td>2.20</td>
                                                <td>90</td>
                                                <td>1</td>
                                                <td>0</td>
                                            </tr>
                                            <tr>
                                                <td>Amoxicilline</td>
                                                <td>Amoxicilline</td>
                                                <td>Antibiotiques</td>
                                                <td>Pénicilline</td>
                                                <td>250mg</td>
                                                <td>Gélule</td>
                                                <td>8.75</td>
                                                <td>7.50</td>
                                                <td>85</td>
                                                <td>1</td>
                                                <td>1</td>
                                            </tr>
                                            <tr>
                                                <td>Ibuprofène</td>
                                                <td>Ibuprofène</td>
                                                <td>Anti-inflammatoires</td>
                                                <td>Anti-inflammatoire non stéroïdien</td>
                                                <td>400mg</td>
                                                <td>Comprimé</td>
                                                <td>3.20</td>
                                                <td>2.90</td>
                                                <td>80</td>
                                                <td>1</td>
                                                <td>0</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formulaire d'import -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                        <path d="M12 11v6" />
                                        <path d="M9 14l3 -3l3 3" />
                                    </svg>
                                    Importer le fichier
                                </h3>
                            </div>
                            <form action="{{ route('admin.medications.process-import') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label required">Fichier CSV</label>
                                        <input type="file" name="csv_file"
                                            class="form-control @error('csv_file') is-invalid @enderror" accept=".csv"
                                            required>
                                        @error('csv_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-hint">Formats acceptés : CSV uniquement</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="update_existing"
                                                value="1">
                                            <span class="form-check-label">Mettre à jour les médicaments existants</span>
                                        </label>
                                        <small class="form-hint">Si coché, les médicaments avec le même code seront mis à
                                            jour</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="skip_errors"
                                                value="1" checked>
                                            <span class="form-check-label">Ignorer les erreurs</span>
                                        </label>
                                        <small class="form-hint">Continue l'import même en cas d'erreurs sur certaines
                                            lignes</small>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 11v6" />
                                            <path d="M9 14l3 -3l3 3" />
                                        </svg>
                                        Importer les médicaments
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Aide -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <circle cx="12" cy="12" r="9" />
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>
                                    Conseils
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="text-muted">
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1 text-green"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M5 12l5 5l10 -10" />
                                            </svg>
                                            Utilisez UTF-8 comme encodage
                                        </li>
                                        <li class="mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1 text-green"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M5 12l5 5l10 -10" />
                                            </svg>
                                            Séparez les colonnes par des virgules
                                        </li>
                                        <li class="mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1 text-green"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M5 12l5 5l10 -10" />
                                            </svg>
                                            Incluez les en-têtes de colonnes
                                        </li>
                                        <li class="mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1 text-green"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M5 12l5 5l10 -10" />
                                            </svg>
                                            Vérifiez que toutes les lignes ont le même nombre de colonnes
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Résultats de l'import -->
                @if (session('import_results'))
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Résultats de l'import</h3>
                                </div>
                                <div class="card-body">
                                    @php $results = session('import_results'); @endphp
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="card card-sm bg-success-lt">
                                                <div class="card-body text-center">
                                                    <div class="h1 text-success">{{ $results['success'] }}</div>
                                                    <div class="text-muted">Importés avec succès</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card card-sm bg-info-lt">
                                                <div class="card-body text-center">
                                                    <div class="h1 text-info">{{ $results['skipped'] ?? 0 }}</div>
                                                    <div class="text-muted">Lignes ignorées</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card card-sm bg-danger-lt">
                                                <div class="card-body text-center">
                                                    <div class="h1 text-danger">{{ $results['errors'] }}</div>
                                                    <div class="text-muted">Erreurs</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card card-sm bg-secondary-lt">
                                                <div class="card-body text-center">
                                                    <div class="h1 text-secondary">{{ $results['total'] }}</div>
                                                    <div class="text-muted">Total traité</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if (!empty($results['error_details']))
                                        <div class="mt-3">
                                            <h4>Détails des erreurs</h4>
                                            <div class="table-responsive">
                                                <table class="table table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>Ligne</th>
                                                            <th>Erreur</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($results['error_details'] as $error)
                                                            <tr>
                                                                <td>{{ $error['line'] }}</td>
                                                                <td class="text-danger">{{ $error['message'] }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        @include('layouts.composants.footer')
    </div>
@endsection
