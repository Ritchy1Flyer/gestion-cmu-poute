{{-- @extends('layouts.default-dasbord') --}}
@extends('layouts.default-dasbord')

@section('title', 'Tableau de Bord')


@section('contenu')
    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <!-- Page pre-title -->
                        <div class="page-pretitle">
                            Administration
                        </div>
                        <h2 class="page-title">
                            Tableau de Bord
                        </h2>
                    </div>
                    <!-- Page title actions -->
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('admin.users.create') }}" class="btn btn-primary d-none d-sm-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Nouvel utilisateur
                            </a>
                            <a href="{{ route('admin.users.create') }}" class="btn btn-primary d-sm-none btn-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page body -->
        <div class="page-body">
            <div class="container-xl">
                <div class="row row-deck row-cards">
                    <!-- Statistiques principales -->
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Utilisateurs totaux</div>
                                    <div class="ms-auto lh-1">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">Dernières 24h</a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item active" href="#">Dernières 24h</a>
                                                <a class="dropdown-item" href="#">Dernière semaine</a>
                                                <a class="dropdown-item" href="#">Dernier mois</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-0 me-2">{{ $stats['users']['total'] }}</div>
                                    <div class="me-auto">
                                        <span class="text-green d-inline-flex align-items-center lh-1">
                                            {{ $stats['users']['new_this_month'] }}%
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="22,7 13.5,15.5 8.5,10.5 2,17"></polyline>
                                                <polyline points="16,7 22,7 22,13"></polyline>
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Demandes en attente</div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-3 me-2 text-warning">{{ $stats['requests']['pending'] }}</div>
                                    <div class="me-auto">
                                        @if ($stats['requests']['pending'] > 0)
                                            <span class="badge bg-orange">Action requise</span>
                                        @else
                                            <span class="badge bg-green">À jour</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Total demandes</div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-3 me-2">{{ $stats['requests']['total'] }}</div>
                                    <div class="me-auto">
                                        <span class="text-green d-inline-flex align-items-center lh-1">
                                            +{{ $stats['requests']['today'] }}
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <polyline points="22,7 13.5,15.5 8.5,10.5 2,17"></polyline>
                                                <polyline points="16,7 22,7 22,13"></polyline>
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Total Medicaments</div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-3 me-2">
                                        {{ $stats['medicament']['total'] }}</div>
                                    <div class="me-auto">
                                        <span class="text-muted"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Graphique des Utilisateur -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex">
                                    <h3 class="card-title">Évolution des Utilisateurs</h3>
                                    <div class="ms-auto">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle text-muted" href="#"
                                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                @switch($period)
                                                    @case('30days')
                                                        30 derniers jours
                                                    @break

                                                    @case('3months')
                                                        3 derniers mois
                                                    @break

                                                    @default
                                                        7 derniers jours
                                                @endswitch
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item {{ $period == '7days' ? 'active' : '' }}"
                                                    href="{{ route('admin.dashboard', ['period' => '7days']) }}">7
                                                    derniers jours</a>
                                                <a class="dropdown-item {{ $period == '30days' ? 'active' : '' }}"
                                                    href="{{ route('admin.dashboard', ['period' => '30days']) }}">30
                                                    derniers jours</a>
                                                <a class="dropdown-item {{ $period == '3months' ? 'active' : '' }}"
                                                    href="{{ route('admin.dashboard', ['period' => '3months']) }}">3
                                                    derniers mois</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="chart-users-data" style="height: 240px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Demandes récentes -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Demandes récentes</h3>
                                <div class="card-actions">
                                    <a href="{{ route('admin.password-requests.index') }}"
                                        class="btn btn-outline-primary btn-sm">
                                        Voir tous
                                    </a>
                                </div>
                            </div>
                            <div class="card-body card-body-scrollable card-body-scrollable-shadow">
                                <div class="divide-y">
                                    @forelse($recentRequests as $request)
                                        <div>
                                            <div class="row">
                                                <div class="col-auto">
                                                    <span
                                                        class="avatar">{{ strtoupper(substr($request->user->nom, 0, 1) . substr($request->user->nom, 0, 1)) }}</span>
                                                </div>
                                                <div class="col">
                                                    <div class="text-truncate">
                                                        <strong>{{ $request->requested_at }}</strong>
                                                    </div>
                                                    <div class="text-muted">{{ $request->user->nom }}
                                                        {{ $request->user->prenom }} </div>
                                                </div>
                                                <div class="col-auto align-self-center">
                                                    <div
                                                        class="badge bg-{{ $request->status === 'approved' ? 'green' : ($request->status === 'rejected' ? 'red' : 'yellow') }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="empty">
                                            <div class="empty-img"><img src="/placeholder.svg?height=128&width=128"
                                                    height="128" alt=""></div>
                                            <p class="empty-title">Aucune demande récente</p>
                                            <p class="empty-subtitle text-muted">
                                                Les nouvelles demandes apparaîtront ici
                                            </p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Utilisateurs récents -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Nouveaux utilisateurs</h3>
                                <div class="card-actions">
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary btn-sm">
                                        Voir tous
                                    </a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>Nom</th>
                                            <th>Email</th>
                                            <th>Rôle</th>
                                            <th>Inscrit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentUsers as $user)
                                            <tr>
                                                <td>
                                                    <div class="d-flex py-1 align-items-center">
                                                        <span class="avatar me-2">
                                                            {{ strtoupper(substr($user->prenom, 0, 1) . substr($user->nom, 0, 1)) }}
                                                        </span>
                                                        <div class="flex-fill">
                                                            <div class="font-weight-medium">{{ $user->nom }}
                                                                {{ $user->nom }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-muted">{{ $user->email }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $user->role === 'admin' ? 'red' : 'blue' }}">{{ ucfirst($user->role) }}</span>
                                                </td>
                                                <td class="text-muted">{{ $user->created_at->diffForHumans() }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Aucun nouvel
                                                    utilisateur</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Actions rapides</h3>
                            </div>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="status-dot status-dot-animated bg-red d-block"></span>
                                        </div>
                                        <div class="col text-truncate">
                                            <a href="{{ route('admin.password-requests.index') }}"
                                                class="text-body d-block">Demandes en attente</a>
                                            <div class="d-block text-muted text-truncate mt-n1">
                                                demandes nécessitent votre
                                                attention
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <a href="#" class="list-group-item-actions">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted"
                                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <polyline points="9,6 15,12 9,18" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="status-dot d-block"></span>
                                        </div>
                                        <div class="col text-truncate">
                                            <a href="{{ route('admin.users.create') }}" class="text-body d-block">Créer
                                                un utilisateur</a>
                                            <div class="d-block text-muted text-truncate mt-n1">
                                                Ajouter un nouvel utilisateur au système
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <a href="{{ route('admin.users.create') }}" class="list-group-item-actions">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted"
                                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <polyline points="9,6 15,12 9,18" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="status-dot d-block"></span>
                                        </div>
                                        <div class="col text-truncate">
                                            <a href="{{ route('admin.medications.create') }}"
                                                class="text-body d-block">Créer
                                                un médicament</a>
                                            <div class="d-block text-muted text-truncate mt-n1">
                                                Ajouter un nouvel médicament
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <a href="{{ route('admin.users.create') }}" class="list-group-item-actions">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted"
                                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <polyline points="9,6 15,12 9,18" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="status-dot status-dot-animated bg-green d-block"></span>
                                        </div>
                                        <div class="col text-truncate">
                                            <a href="#" class="text-body d-block">Voir les
                                                rapports</a>
                                            <div class="d-block text-muted text-truncate mt-n1">
                                                Statistiques détaillées et analyses
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <a href="#" class="list-group-item-actions">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted"
                                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <polyline points="9,6 15,12 9,18" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>





    @push('scripts')
        {{-- <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script> --}}
        <script>
            window.chartData = @json($chartData);
        </script>
    @endpush
@endsection
