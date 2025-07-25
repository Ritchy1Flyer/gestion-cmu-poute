@extends('layouts.default-dasbord')

@section('title', 'Mes Bons de Pharmacies')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Mes demandes de pharmacie</h2>
                        <div class="text-muted mt-1">Suivez l'état de vos demandes de bons de pharmacie</div>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('pharmacy-requests-users.create') }}"
                                class="btn btn-primary d-none d-sm-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Nouvelle demande
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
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
                            <div>{{ session('success') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <!-- Statistiques rapides -->
                <div class="row row-deck row-cards mb-3">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Total demandes</div>
                                </div>
                                <div class="h1 mb-3">{{ $requests->total() }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">En attente</div>
                                </div>
                                <div class="h1 mb-3">{{ $requests->where('status', 'pending')->count() }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Approuvées</div>
                                </div>
                                <div class="h1 mb-3">{{ $requests->where('status', 'approved')->count() }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Rejetées</div>
                                </div>
                                <div class="h1 mb-3">{{ $requests->where('status', 'rejected')->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row row-deck row-cards">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Liste de vos demandes</h3>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>N° Demande</th>
                                            <th>Date de création</th>
                                            <th>Médicaments</th>
                                            <th>Montant estimé</th>
                                            <th>Statut</th>
                                            <th>Date de validation</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($requests as $request)
                                            <tr>
                                                <td>
                                                    <strong>{{ $request->request_number }}</strong>
                                                </td>
                                                <td>
                                                    <div>{{ $request->created_at->format('d/m/Y') }}</div>
                                                    <div class="text-muted">{{ $request->created_at->format('H:i') }}</div>
                                                </td>
                                                <td>
                                                    <span class="badge ">{{ $request->lignesDemandes->count() }}
                                                        médicament(s)</span>
                                                </td>
                                                <td>
                                                    @if ($request->estimated_amount)
                                                        <span
                                                            class="text-success">{{ number_format($request->estimated_amount, 0, ',', ' ') }}
                                                            FCFA</span>
                                                    @else
                                                        <span class="text-muted">Non spécifié</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    {!! $request->status_badge !!}
                                                </td>
                                                <td>
                                                    @if ($request->processed_at)
                                                        <div>{{ $request->processed_at->format('d/m/Y') }}</div>
                                                        <div class="text-muted">{{ $request->processed_at->format('H:i') }}
                                                        </div>
                                                    @else
                                                        <span class="text-muted">En attente</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-list flex-nowrap">
                                                        <a href="{{ route('pharmacy-requests-users.show', $request) }}"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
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
                                                <td colspan="7" class="text-center py-4">
                                                    <div class="empty">
                                                        <div class="empty-img">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="icon icon-lg text-muted" width="24"
                                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                                stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <circle cx="9" cy="21" r="1" />
                                                                <circle cx="20" cy="21" r="1" />
                                                                <path
                                                                    d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2 -1.61l1.6 -8.39h-15" />
                                                            </svg>
                                                        </div>
                                                        <p class="empty-title">Aucune demande trouvée</p>
                                                        <p class="empty-subtitle text-muted">
                                                            Vous n'avez pas encore fait de demande de bon de pharmacie.
                                                        </p>
                                                        <div class="empty-action">
                                                            <a href="{{ route('pharmacy-requests-users.create') }}"
                                                                class="btn btn-primary">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="24" height="24" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <line x1="12" y1="5" x2="12"
                                                                        y2="19" />
                                                                    <line x1="5" y1="12" x2="19"
                                                                        y2="12" />
                                                                </svg>
                                                                Créer ma première demande
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($requests->hasPages())
                                <div class="card-footer">
                                    {{ $requests->appends(request()->query())->links('pagination::bootstrap-4') }}
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
