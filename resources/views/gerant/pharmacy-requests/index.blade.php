@extends('layouts.default-dasbord')
@section('title', 'Gestion des Demandes de Bon Pharmacie')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Gestion des Demandes de Pharmacie</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <button type="button" class="btn btn-primary" onclick="refreshStats()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                                    <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                                </svg>
                                Actualiser
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <!-- Statistiques -->
                <div class="row row-deck row-cards mb-3">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">En attente</div>
                                    <div class="ms-auto lh-1">
                                        @if ($stats['pending'] > 0)
                                            <span class="badge bg-success">{{ $stats['pending'] }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="h1 mb-3">{{ $stats['pending'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-success" style="width: 100%" role="progressbar">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Approuvées</div>
                                </div>
                                <div class="h1 mb-3">{{ $stats['approved'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-success" style="width: 100%" role="progressbar">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Rejetées</div>
                                </div>
                                <div class="h1 mb-3">{{ $stats['rejected'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-success" style="width: 100%" role="progressbar">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Partielles</div>
                                </div>
                                <div class="h1 mb-3">{{ $stats['partial'] }}</div>
                                <div class="d-flex mb-2">
                                    <div class="flex-fill">
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-sucess" style="width: 100%" role="progressbar">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtres et recherche -->
                <div class="card mb-3">
                    <div class="card-body">
                        <form method="GET" action="{{ route('gerant.pharmacy-requests.index') }}">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="input-icon">
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <circle cx="10" cy="10" r="7" />
                                                <path d="m21 21-6-6" />
                                            </svg>
                                        </span>
                                        <input type="text" name="search" class="form-control"
                                            placeholder="Rechercher..." value="{{ request('search') }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <select name="status" class="form-select">
                                        <option value="">Tous les statuts</option>
                                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En
                                            attente</option>
                                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                                            Approuvées</option>
                                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                                            Rejetées</option>
                                        <option value="partial" {{ request('status') === 'partial' ? 'selected' : '' }}>
                                            Partielles</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary">Filtrer</button>
                                </div>
                                <div class="col-md-3 text-end">
                                    <a href="{{ route('gerant.pharmacy-requests.index') }}"
                                        class="btn btn-secondary">Réinitialiser</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Liste des demandes -->
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Numéro</th>
                                    <th>Bénéficiaire</th>
                                    <th>Date</th>
                                    <th>Médicaments</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th class="w-1">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $request)
                                    <tr>
                                        <td><strong>{{ $request->request_number }}</strong></td>
                                        <td>
                                            <div class="d-flex py-1 align-items-center">
                                                <span
                                                    class="avatar me-2">{{ substr($request->beneficiaire->user->nom_complet, 0, 2) }}</span>
                                                <div class="flex-fill">
                                                    <div class="font-weight-medium">
                                                        {{ $request->beneficiaire->user->nom_complet }}</div>
                                                    <div class="text-muted">{{ $request->beneficiaire->user->email }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>{{ $request->created_at->format('d/m/Y') }}</div>
                                            <div class="text-muted">{{ $request->created_at->format('H:i') }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $request->lignesDemandes->count() }}
                                                médicament(s)</span>
                                        </td>
                                        <td>
                                            <strong>{{ number_format($request->estimated_amount, 0, ',', ' ') }}
                                                FCFA</strong>
                                        </td>
                                        <td>
                                            @switch($request->status->value)
                                                @case('pending')
                                                    <span class="badge bg-warning">En attente</span>
                                                @break

                                                @case('approved')
                                                    <span class="badge bg-success">Approuvée</span>
                                                @break

                                                @case('rejected')
                                                    <span class="badge bg-danger">Rejetée</span>
                                                @break

                                                @case('partial')
                                                    <span class="badge bg-info">Partielle</span>
                                                @break
                                            @endswitch
                                        </td>
                                        <td>
                                            <div class="btn-list flex-nowrap">
                                                <a href="{{ route('gerant.pharmacy-requests.show', $request->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    Voir
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <div class="empty">
                                                    <div class="empty-icon">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                            height="24" viewBox="0 0 24 24" stroke-width="2"
                                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <circle cx="12" cy="12" r="9" />
                                                            <path d="m9 12 2 2 4-4" />
                                                        </svg>
                                                    </div>
                                                    <p class="empty-title">Aucune demande trouvée</p>
                                                    <p class="empty-subtitle text-muted">Aucune demande ne correspond à vos
                                                        critères de recherche.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if ($requests->hasPages())
                            <div class="card-footer d-flex align-items-center">
                                {{ $requests->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <script>
            function refreshStats() {
                location.reload();
            }

            // Auto-refresh toutes les 30 secondes pour les notifications
            setInterval(function() {
                fetch('{{ route('gerant.pharmacy-requests.notifications') }}')
                    .then(response => response.json())
                    .then(data => {
                        // Mettre à jour le badge de notification dans la sidebar
                        updateNotificationBadge(data.pending_requests);
                    })
                    .catch(error => console.error('Error:', error));
            }, 30000);

            function updateNotificationBadge(count) {
                const badge = document.querySelector('.pharmacy-notification-badge');
                if (badge) {
                    if (count > 0) {
                        badge.textContent = count;
                        badge.style.display = 'inline';
                    } else {
                        badge.style.display = 'none';
                    }
                }
            }
        </script>
    @endsection
