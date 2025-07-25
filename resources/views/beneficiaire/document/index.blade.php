@extends('layouts.default-dasbord')

@section('title', 'Mes Documents')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            <a href="{{ route('accueil.beneficiaire') }}">Tableau de bord</a>
                        </div>
                        <h2 class="page-title">Mes Documents</h2>
                        <div class="text-muted mt-1">Gérez vos documents médicaux</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <!-- Statistiques -->
                <div class="row row-deck row-cards mb-4">
                    <div class="col-sm-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Total documents</div>
                                </div>
                                <div class="h1 mb-3">{{ $stats['total'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-primary" style="width: 100%" role="progressbar">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Documents actifs</div>
                                </div>
                                <div class="h1 mb-3 text-success">{{ $stats['actifs'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-success"
                                                style="width: {{ $stats['total'] > 0 ? round(($stats['actifs'] / $stats['total']) * 100, 1) : 0 }}%"
                                                role="progressbar"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Documents expirés</div>
                                </div>
                                <div class="h1 mb-3 text-danger">{{ $stats['expires'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-danger"
                                                style="width: {{ $stats['total'] > 0 ? round(($stats['expires'] / $stats['total']) * 100, 1) : 0 }}%"
                                                role="progressbar"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Liste des documents -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Liste de vos documents</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Type de document</th>
                                    <th>Structure sanitaire</th>
                                    <th>Date d'émission</th>
                                    <th>Date d'expiration</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($documents as $document)
                                    <tr>
                                        <td>
                                            <div class="d-flex py-1 align-items-center">
                                                <span class="avatar me-2 bg-secondary-lt">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                        height="24" viewBox="0 0 24 24" stroke-width="2"
                                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                        <path
                                                            d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                    </svg>
                                                </span>
                                                <div class="flex-fill ">
                                                    <div class="font-weight-medium fw-bold">{{ $document->typeDocument }}
                                                    </div>
                                                    @if ($document->niveauPrestation)
                                                        <div class="text-muted fw-bold">{{ $document->niveauPrestation }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($document->structureSanitaire)
                                                <div class="fw-bold">{{ $document->structureSanitaire->nomStructure }}</div>
                                                <div class="text-muted fw-bold">{{ $document->structureSanitaire->adresse }}
                                                </div>
                                                <div class="text-primary small fw-bold">
                                                    {{ $document->structureSanitaire->typeStructure ?? 'Type non spécifié' }}
                                                </div>
                                            @else
                                                <span class="text-muted">Non spécifiée</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class=" fw-bold">{{ $document->date_emission->format('d/m/Y') }}</div>
                                            <div class="text-muted fw-bold">{{ $document->date_emission->format('H:i') }}
                                            </div>
                                        </td>
                                        <td>
                                            @if ($document->date_expiration)
                                                <div
                                                    class="{{ $document->date_expiration->isPast() ? 'text-danger' : '' }} fw-bold">
                                                    {{ $document->date_expiration->format('d/m/Y') }}
                                                </div>
                                                <div class="text-muted fw-bold">
                                                    {{ $document->date_expiration->format('H:i') }}
                                                </div>
                                            @else
                                                <span class="text-muted fw-bold">Pas d'expiration</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($document->is_actif)
                                                <span class="badge bg-success">Actif</span>
                                            @else
                                                <span class="badge bg-danger">Expiré</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-list flex-nowrap">
                                                <a href="{{ route('documents.show', $document->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm"
                                                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                        <path
                                                            d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                    </svg>
                                                    Voir
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="empty">
                                                <div class="empty-img">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="icon icon-lg text-muted" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                        <path
                                                            d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                    </svg>
                                                </div>
                                                <p class="empty-title">Aucun document trouvé</p>
                                                <p class="empty-subtitle text-muted">
                                                    Vous n'avez pas encore de documents enregistrés.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($documents->hasPages())
                        <div class="card-footer">
                            {{ $documents->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
