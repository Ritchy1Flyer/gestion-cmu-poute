@extends('layouts.default-dasbord')

@section('title', 'Tableau de Bord Gérant')

@section('contenu')
    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">Gestion Mutuelle</div>
                        <h2 class="page-title">Tableau de Bord Gérant</h2>
                    </div>
                    <!-- Page title actions -->
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('gerant.pharmacy-requests.index') }}"
                                class="btn btn-primary d-none d-sm-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M4.5 12.5l8 8a4.94 4.94 0 0 0 7 -7l-8 -8a4.94 4.94 0 0 0 -7 7" />
                                    <path d="M8.5 8.5l7 7" />
                                </svg>
                                Demandes Pharmacie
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
                                    <div class="subheader">Total Adhérents</div>
                                    <div class="ms-auto lh-1">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle text-muted" href="#"
                                                data-bs-toggle="dropdown">Ce mois</a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item active" href="#">Ce mois</a>
                                                <a class="dropdown-item" href="#">Cette semaine</a>
                                                <a class="dropdown-item" href="#">Aujourd'hui</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-0 me-2">{{ $stats['adherents']['total'] ?? 1247 }}</div>
                                    <div class="me-auto">
                                        <span class="text-green d-inline-flex align-items-center lh-1">
                                            +{{ $stats['adherents']['new_this_month'] ?? 12 }}%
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
                                    <div class="subheader">Bénéficiaires</div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-3 me-2">{{ $stats['beneficiaires']['total'] ?? 3891 }}</div>
                                    <div class="me-auto">
                                        <span class="text-green d-inline-flex align-items-center lh-1">
                                            +{{ $stats['beneficiaires']['new_this_month'] ?? 8 }}%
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
                                    <div class="subheader">Carnets Actifs</div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-3 me-2">{{ $stats['carnets']['actifs'] ?? 1156 }}</div>
                                    <div class="me-auto">
                                        <span class="badge bg-green">92% du total</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="subheader">Demandes Pharmacie</div>
                                </div>
                                <div class="d-flex align-items-baseline">
                                    <div class="h1 mb-3 me-2 text-warning">{{ $stats['demandes']['pending'] ?? 23 }}</div>
                                    <div class="me-auto">
                                        @if (($stats['demandes']['pending'] ?? 23) > 0)
                                            <span class="badge bg-orange">Action requise</span>
                                        @else
                                            <span class="badge bg-green">À jour</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Graphique des revenus -->
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex">
                                    <h3 class="card-title">Évolution des Cotisations</h3>
                                    <div class="ms-auto">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle text-muted" href="#"
                                                data-bs-toggle="dropdown">6 derniers mois</a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item active" href="#">6 derniers mois</a>
                                                <a class="dropdown-item" href="#">3 derniers mois</a>
                                                <a class="dropdown-item" href="#">Ce mois</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="chart-cotisations" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Demandes de pharmacie en attente -->
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Demandes de Pharmacie en Attente</h3>
                                <div class="card-actions">
                                    <a href="{{ route('gerant.pharmacy-requests.index') }}"
                                        class="btn btn-outline-primary btn-sm">
                                        Voir toutes
                                    </a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>N° Demande</th>
                                            <th>Bénéficiaire</th>
                                            <th>Médecin</th>
                                            <th>Montant</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($demandesPharmacie ?? [] as $demande)
                                            <tr>
                                                <td>
                                                    <span class="text-muted">{{ $demande->request_number }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex py-1 align-items-center">
                                                        <span class="avatar me-2">
                                                            {{ strtoupper(substr($demande->beneficiaire->user->prenom, 0, 1) . substr($demande->beneficiaire->user->nom, 0, 1)) }}
                                                        </span>
                                                        <div class="flex-fill">
                                                            <div class="font-weight-medium">
                                                                {{ $demande->beneficiaire->user->nom }}
                                                                {{ $demande->beneficiaire->user->prenom }}</div>
                                                            <div class="text-muted">
                                                                {{ $demande->beneficiaire->code_beneficiaire }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-muted">{{ $demande->doctor_name }}</td>
                                                <td>
                                                    <span
                                                        class="text-green">{{ number_format($demande->estimated_amount, 0, ',', ' ') }}
                                                        FCFA</span>
                                                </td>
                                                <td class="text-muted">{{ $demande->created_at->format('d/m/Y') }}</td>
                                                <td>
                                                    <div class="btn-list flex-nowrap">
                                                        <a href="{{ route('gerant.pharmacy-requests.show', $demande->id) }}"
                                                            class="btn btn-white btn-sm">
                                                            Voir
                                                        </a>
                                                        <div class="dropdown">
                                                            <button
                                                                class="btn btn-white btn-sm dropdown-toggle align-text-top"
                                                                data-bs-toggle="dropdown">
                                                                Actions
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="#"
                                                                    onclick="approveRequest({{ $demande->id }})">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="icon dropdown-item-icon" width="24"
                                                                        height="24" viewBox="0 0 24 24"
                                                                        stroke-width="2" stroke="currentColor"
                                                                        fill="none" stroke-linecap="round"
                                                                        stroke-linejoin="round">
                                                                        <path stroke="none" d="M0 0h24v24H0z"
                                                                            fill="none" />
                                                                        <path d="M5 12l5 5l10 -10" />
                                                                    </svg>
                                                                    Approuver
                                                                </a>
                                                                <a class="dropdown-item" href="#"
                                                                    onclick="rejectRequest({{ $demande->id }})">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="icon dropdown-item-icon" width="24"
                                                                        height="24" viewBox="0 0 24 24"
                                                                        stroke-width="2" stroke="currentColor"
                                                                        fill="none" stroke-linecap="round"
                                                                        stroke-linejoin="round">
                                                                        <path stroke="none" d="M0 0h24v24H0z"
                                                                            fill="none" />
                                                                        <path d="M18 6l-12 12" />
                                                                        <path d="M6 6l12 12" />
                                                                    </svg>
                                                                    Rejeter
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">
                                                    <div class="empty">
                                                        <div class="empty-img">
                                                            <img src="/placeholder.svg?height=128&width=128"
                                                                height="128" alt="">
                                                        </div>
                                                        <p class="empty-title">Aucune demande en attente</p>
                                                        <p class="empty-subtitle text-muted">Toutes les demandes ont été
                                                            traitées</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script>
            // Graphique des cotisations
            document.addEventListener("DOMContentLoaded", function() {
                // Données par défaut si pas de données du serveur
                var cotisationsData = {!! json_encode(
                    $chartData['cotisations'] ?? [
                        ['mois' => 'Jan', 'montant' => 180000],
                        ['mois' => 'Fév', 'montant' => 220000],
                        ['mois' => 'Mar', 'montant' => 195000],
                        ['mois' => 'Avr', 'montant' => 240000],
                        ['mois' => 'Mai', 'montant' => 210000],
                        ['mois' => 'Jun', 'montant' => 260000],
                    ],
                ) !!};

                // Configuration du graphique
                var options = {
                    chart: {
                        type: 'area',
                        height: 300,
                        toolbar: {
                            show: false
                        },
                        zoom: {
                            enabled: false
                        }
                    },
                    series: [{
                        name: 'Cotisations (FCFA)',
                        data: cotisationsData.map(function(item) {
                            return item.montant;
                        })
                    }],
                    xaxis: {
                        categories: cotisationsData.map(function(item) {
                            return item.mois;
                        }),
                        labels: {
                            style: {
                                colors: '#6c757d'
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            formatter: function(value) {
                                return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                            },
                            style: {
                                colors: '#6c757d'
                            }
                        }
                    },
                    colors: ['#2fb344'],
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.7,
                            opacityTo: 0.3,
                            stops: [0, 100]
                        }
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 2
                    },
                    grid: {
                        borderColor: '#e9ecef',
                        strokeDashArray: 4
                    },
                    tooltip: {
                        y: {
                            formatter: function(value) {
                                return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                            }
                        }
                    },
                    dataLabels: {
                        enabled: false
                    }
                };

                // Rendu du graphique
                var chart = new ApexCharts(document.querySelector("#chart-cotisations"), options);
                chart.render();
            });

            // Fonctions pour les actions rapides sur les demandes
            function approveRequest(id) {
                if (confirm('Êtes-vous sûr de vouloir approuver cette demande ?')) {
                    fetch('/gerant/pharmacy-requests/' + id + '/approve-all', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            }
                        })
                        .then(function(response) {
                            return response.json();
                        })
                        .then(function(data) {
                            if (data.success) {
                                alert('Demande approuvée avec succès');
                                location.reload();
                            } else {
                                alert('Erreur: ' + (data.message || 'Une erreur est survenue'));
                            }
                        })
                        .catch(function(error) {
                            console.error('Erreur:', error);
                            alert('Une erreur est survenue lors de l\'approbation');
                        });
                }
            }

            function rejectRequest(id) {
                if (confirm('Êtes-vous sûr de vouloir rejeter cette demande ?')) {
                    fetch('/gerant/pharmacy-requests/' + id + '/reject-all', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            }
                        })
                        .then(function(response) {
                            return response.json();
                        })
                        .then(function(data) {
                            if (data.success) {
                                alert('Demande rejetée avec succès');
                                location.reload();
                            } else {
                                alert('Erreur: ' + (data.message || 'Une erreur est survenue'));
                            }
                        })
                        .catch(function(error) {
                            console.error('Erreur:', error);
                            alert('Une erreur est survenue lors du rejet');
                        });
                }
            }
        </script>
    @endpush
@endsection
