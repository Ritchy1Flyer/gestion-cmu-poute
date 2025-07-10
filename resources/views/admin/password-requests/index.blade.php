@extends('layouts.default-dasbord')

@section('title', 'Gestion des Mot de passe oublié')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">
                            Demandes de réinitialisation de mot de passe
                        </h2>
                        <div class="text-muted mt-1">
                            {{ $requests->total() }} demandes au total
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

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M18 6l-12 12" />
                                    <path d="M6 6l12 12" />
                                </svg>
                            </div>
                            <div>{{ session('error') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <!-- Filtres -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="search" id="searchInput"
                                    placeholder="Rechercher par nom ou email..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <select class="form-select" name="status" id="statusFilter">
                                    <option value="">Tous les statuts</option>
                                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En
                                        attente</option>
                                    <option value="processed" {{ request('status') === 'processed' ? 'selected' : '' }}>
                                        Traités</option>
                                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                                        Rejetés</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100" id="resetFilters">Filtrer</button>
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
                                    <th>Utilisateur</th>
                                    <th>Email</th>
                                    <th>Statut</th>
                                    <th>Date de demande</th>
                                    <th>Traité le</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $request)
                                    <tr class="request-row"
                                        data-name="{{ strtolower($request->user->prenom . ' ' . $request->user->nom) }}"
                                        data-email="{{ strtolower($request->email) }}" data-status="{{ $request->status }}">
                                        <td>
                                            <div class="d-flex py-1 align-items-center">
                                                <span class="avatar me-2">
                                                    {{ strtoupper(substr($request->user->prenom, 0, 1) . substr($request->user->nom, 0, 1)) }}
                                                </span>
                                                <div class="flex-fill">
                                                    <div class="font-weight-medium">{{ $request->user->prenom }}
                                                        {{ $request->user->nom }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $request->email }}</td>
                                        <td>{!! $request->status_badge !!}</td>
                                        <td>{{ $request->requested_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if ($request->processed_at)
                                                {{ $request->processed_at->format('d/m/Y H:i') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-list flex-nowrap">
                                                <a href="{{ route('admin.password-requests.show', $request) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Voir
                                                </a>
                                                @if ($request->status === 'pending')
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                            data-bs-toggle="dropdown">
                                                            Actions
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <form
                                                                action="{{ route('admin.password-requests.process', $request) }}"
                                                                method="POST">
                                                                @csrf
                                                                <input type="hidden" name="action" value="process">
                                                                <button type="submit" class="dropdown-item text-success">
                                                                    Générer un nouveau mot de passe
                                                                </button>
                                                            </form>
                                                            <div class="dropdown-divider"></div>
                                                            <form
                                                                action="{{ route('admin.password-requests.process', $request) }}"
                                                                method="POST">
                                                                @csrf
                                                                <input type="hidden" name="action" value="reject">
                                                                <button type="submit" class="dropdown-item text-danger">
                                                                    Rejeter la demande
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="empty">
                                                <p class="empty-title">Aucune demande trouvée</p>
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

        @include('layouts.composants.footer')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const resetFilters = document.getElementById('resetFilters');
            const rows = document.querySelectorAll('.request-row');

            function filterTable() {
                const searchTerm = searchInput.value.toLowerCase();
                const selectedStatus = statusFilter ? statusFilter.value : '';

                rows.forEach(row => {
                    const name = row.dataset.name.toLowerCase();
                    const email = row.dataset.email.toLowerCase();
                    const status = row.dataset.status;

                    let showRow = true;

                    // Filtre de recherche
                    if (searchTerm && !name.includes(searchTerm) && !email.includes(searchTerm)) {
                        showRow = false;
                    }

                    // Filtre de statut
                    if (selectedStatus && status !== selectedStatus) {
                        showRow = false;
                    }

                    row.style.display = showRow ? '' : 'none';
                });
            }

            searchInput.addEventListener('input', filterTable);

            if (statusFilter) {
                statusFilter.addEventListener('change', filterTable);
            }

            if (resetFilters) {
                resetFilters.addEventListener('click', function() {
                    searchInput.value = '';
                    if (statusFilter) statusFilter.value = '';
                    filterTable();
                });
            }
        });
    </script>
@endsection
