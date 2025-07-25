<div class="page-wrapper">
    <!-- Header avec filtres -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-chart-line me-2"
                            width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <line x1="4" y1="19" x2="20" y2="19" />
                            <polyline points="4,15 8,9 12,11 16,6 20,10" />
                        </svg>
                        Rapports de la Mutuelle
                    </h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <!-- Bouton Import -->
                        {{-- <div class="dropdown">
                            <button class="btn btn-info dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                    <polyline points="7,11 12,16 17,11" />
                                    <line x1="12" y1="4" x2="12" y2="16" />
                                </svg>
                                Import
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                        data-bs-target="#importModal">Importer des données</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#"
                                        wire:click="downloadTemplate('adherents')">Télécharger template adhérents</a>
                                </li>
                                <li><a class="dropdown-item" href="#"
                                        wire:click="downloadTemplate('beneficiaires')">Télécharger template
                                        bénéficiaires</a></li>
                            </ul>
                        </div> --}}

                        <button wire:click="exportPDF" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                            </svg>
                            Export PDF
                        </button>
                        <button wire:click="exportExcel" class="btn btn-success">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                            </svg>
                            Export Excel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages de notification -->
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24"
                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M5 12l5 5l10 -10" />
            </svg>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24"
                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <circle cx="12" cy="12" r="9" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Modal d'import -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true"
        wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Importer des données</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="importData">
                        <div class="mb-3">
                            <label for="importType" class="form-label">Type de données à importer</label>
                            <select wire:model="importType" class="form-select" id="importType">
                                <option value="adherents">Adhérents</option>
                                <option value="beneficiaires">Bénéficiaires</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="importFile" class="form-label">Fichier Excel/CSV</label>
                            <input wire:model="importFile" type="file" class="form-control" id="importFile"
                                accept=".xlsx,.xls,.csv">
                            @error('importFile')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <circle cx="12" cy="12" r="9" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            <strong>Important :</strong> Assurez-vous que votre fichier respecte le format du template.
                            Vous pouvez télécharger le template approprié depuis le menu déroulant "Import".
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" wire:click="importData" class="btn btn-primary">
                        <span wire:loading wire:target="importData" class="spinner-border spinner-border-sm me-2"
                            role="status"></span>
                        Importer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Reste du contenu existant... -->
    <!-- Filtres -->
    <div class="page-body">
        <div class="container-xl">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Filtres de rapport</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Période prédéfinie</label>
                            <select wire:model.live="periodePredefinie" class="form-select">
                                <option value="">Personnalisée</option>
                                <option value="aujourd_hui">Aujourd'hui</option>
                                <option value="cette_semaine">Cette semaine</option>
                                <option value="ce_mois">Ce mois</option>
                                <option value="ce_trimestre">Ce trimestre</option>
                                <option value="cette_annee">Cette année</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date de début</label>
                            <input wire:model.live="dateDebut" type="date" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date de fin</label>
                            <input wire:model.live="dateFin" type="date" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Type de rapport</label>
                            <select wire:model.live="typeRapport" class="form-select">
                                <option value="general">Général</option>
                                <option value="adherents">Adhérents</option>
                                <option value="beneficiaires">Bénéficiaires</option>
                                <option value="prestations">Prestations</option>
                                <option value="cotisations">Cotisations</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Le reste du contenu reste identique... -->
            <!-- Statistiques principales -->
            <div class="row row-deck row-cards mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="subheader">Adhérents</div>
                            </div>
                            <div class="h1 mb-3">{{ number_format($totalAdherents) }}</div>
                            <div class="d-flex mb-2">
                                <div class="flex-fill">
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-primary" style="width: 100%" role="progressbar">
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-2">
                                    <small class="text-muted">100%</small>
                                </div>
                            </div>
                            <div class="text-muted">Nouveaux adhérents sur la période</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="subheader">Bénéficiaires</div>
                            </div>
                            <div class="h1 mb-3">{{ number_format($totalBeneficiaires) }}</div>
                            <div class="d-flex mb-2">
                                <div class="flex-fill">
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-success" style="width: 100%" role="progressbar">
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-2">
                                    <small class="text-muted">100%</small>
                                </div>
                            </div>
                            <div class="text-muted">Nouveaux bénéficiaires sur la période</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="subheader">Prestations</div>
                            </div>
                            <div class="h1 mb-3">{{ number_format($totalPrestations) }}</div>
                            <div class="d-flex mb-2">
                                <div class="flex-fill">
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-info" style="width: 100%" role="progressbar">
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-2">
                                    <small class="text-muted">100%</small>
                                </div>
                            </div>
                            <div class="text-muted">Total prestations effectuées</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="subheader">Montant total</div>
                            </div>
                            <div class="h1 mb-3">{{ number_format($montantTotalPrestations, 0, ',', ' ') }} FCFA</div>
                            <div class="d-flex mb-2">
                                <div class="flex-fill">
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-warning" style="width: 100%" role="progressbar">
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-2">
                                    <small class="text-muted">100%</small>
                                </div>
                            </div>
                            <div class="text-muted">Montant total des prestations</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphiques et tableaux -->
            <div class="row">
                <!-- Évolution des adhérents -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Évolution des adhérents</h3>
                        </div>
                        <div class="card-body">
                            <div id="chart-adherents" style="height: 300px;"></div>
                        </div>
                    </div>
                </div>

                <!-- Évolution des bénéficiaires -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Évolution des bénéficiaires</h3>
                        </div>
                        <div class="card-body">
                            <div id="chart-beneficiaires" style="height: 300px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <!-- Prestations par type -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Prestations par type</h3>
                            <div class="card-actions">
                                <small class="text-muted">
                                    Total: {{ collect($prestationsParType)->sum('count') }} prestations
                                </small>
                            </div>
                        </div>
                        <div class="card-body">
                            @if (collect($prestationsParType)->sum('count') > 0)
                                <div id="chart-prestations" style="height: 300px;"></div>

                                <!-- Tableau récapitulatif -->
                                <div class="mt-3">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Type</th>
                                                    <th class="text-end">Nombre</th>
                                                    <th class="text-end">Pourcentage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $total = collect($prestationsParType)->sum('count'); @endphp
                                                @foreach ($prestationsParType as $prestation)
                                                    <tr>
                                                        <td>
                                                            <span class="badge"
                                                                style="background-color: {{ $prestation['color'] }}; color: white;">
                                                                {{ $prestation['type'] }}
                                                            </span>
                                                        </td>
                                                        <td class="text-end">{{ $prestation['count'] }}</td>
                                                        <td class="text-end">
                                                            {{ $total > 0 ? number_format(($prestation['count'] / $total) * 100, 1) : 0 }}%
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @else
                                <div class="text-center text-muted py-5">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="icon icon-tabler icon-tabler-chart-pie mb-3" width="48"
                                        height="48" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M10 3.2a9 9 0 1 0 10.8 10.8a1 1 0 0 0 -1 -1h-6.8a2 2 0 0 1 -2 -2v-7a.9 .9 .9 0 0 0 -1 -.8" />
                                        <path d="M15 3.5a9 9 0 0 1 5.5 5.5h-4.5a1 1 0 0 1 -1 -1v-4.5" />
                                    </svg>
                                    <p>Aucune prestation trouvée pour cette période</p>
                                    <small class="text-muted">Essayez de modifier les filtres de date</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Statistiques des cotisations -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Statistiques des cotisations</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="text-center">
                                        <div class="h1 text-success">
                                            {{ number_format($cotisationsStats['cotisations_valides'] ?? 0) }}</div>
                                        <div class="text-muted">Cotisations valides</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center">
                                        <div class="h1 text-danger">
                                            {{ number_format($cotisationsStats['cotisations_expirees'] ?? 0) }}</div>
                                        <div class="text-muted">Cotisations expirées</div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-12">
                                    <div class="text-center">
                                        <div class="h2 text-primary">
                                            {{ number_format($cotisationsStats['total_montant'] ?? 0, 0, ',', ' ') }}
                                            FCFA</div>
                                        <div class="text-muted">Montant total des cotisations</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top structures sanitaires -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Top 10 des structures sanitaires</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>Rang</th>
                                            <th>Nom de la structure</th>
                                            <th>Type</th>
                                            <th>Nombre de documents</th>
                                            <th>Pourcentage</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($topStructures as $index => $structure)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $structure->nomStructure }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-blue-lt">{{ $structure->typeStructure }}</span>
                                                </td>
                                                <td>{{ $structure->nombre_documents }}</td>
                                                <td>
                                                    @php
                                                        $total = collect($topStructures)->sum('nombre_documents');
                                                        $percentage =
                                                            $total > 0
                                                                ? ($structure->nombre_documents / $total) * 100
                                                                : 0;
                                                    @endphp
                                                    <div class="d-flex align-items-center">
                                                        <span
                                                            class="me-2">{{ number_format($percentage, 1) }}%</span>
                                                        <div class="progress" style="width: 100px;">
                                                            <div class="progress-bar"
                                                                style="width: {{ $percentage }}%"></div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script>
            document.addEventListener('livewire:navigated', function() {
                initCharts();
            });

            document.addEventListener('DOMContentLoaded', function() {
                initCharts();
            });

            function initCharts() {
                // Graphique évolution adhérents
                const adherentsData = @json($evolutionAdherents);
                if (adherentsData.length > 0) {
                    const adherentsChart = new ApexCharts(document.querySelector("#chart-adherents"), {
                        chart: {
                            type: 'line',
                            height: 300,
                            toolbar: {
                                show: false
                            }
                        },
                        series: [{
                            name: 'Adhérents',
                            data: adherentsData.map(item => item.count)
                        }],
                        xaxis: {
                            categories: adherentsData.map(item => item.date)
                        },
                        colors: ['#206bc4'],
                        stroke: {
                            curve: 'smooth',
                            width: 3
                        }
                    });
                    adherentsChart.render();
                }

                // Graphique évolution bénéficiaires
                const beneficiairesData = @json($evolutionBeneficiaires);
                if (beneficiairesData.length > 0) {
                    const beneficiairesChart = new ApexCharts(document.querySelector("#chart-beneficiaires"), {
                        chart: {
                            type: 'line',
                            height: 300,
                            toolbar: {
                                show: false
                            }
                        },
                        series: [{
                            name: 'Bénéficiaires',
                            data: beneficiairesData.map(item => item.count)
                        }],
                        xaxis: {
                            categories: beneficiairesData.map(item => item.date)
                        },
                        colors: ['#10b981'],
                        stroke: {
                            curve: 'smooth',
                            width: 3
                        }
                    });
                    beneficiairesChart.render();
                }

                // Graphique prestations par type
                const prestationsData = @json($prestationsParType);
                console.log('Prestations data:', prestationsData);

                if (prestationsData.length > 0) {
                    const prestationsContainer = document.querySelector("#chart-prestations");
                    if (prestationsContainer) {
                        prestationsContainer.innerHTML = '';

                        const prestationsChart = new ApexCharts(prestationsContainer, {
                            chart: {
                                type: 'donut',
                                height: 300,
                                animations: {
                                    enabled: true,
                                    easing: 'easeinout',
                                    speed: 800
                                }
                            },
                            series: prestationsData.map(item => parseInt(item.count)),
                            labels: prestationsData.map(item => item.type),
                            colors: prestationsData.map(item => item.color),
                            legend: {
                                position: 'bottom',
                                fontSize: '14px',
                                markers: {
                                    width: 12,
                                    height: 12
                                }
                            },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        size: '60%',
                                        labels: {
                                            show: true,
                                            total: {
                                                show: true,
                                                label: 'Total',
                                                fontSize: '16px',
                                                fontWeight: 600,
                                                color: '#373d3f',
                                                formatter: function(w) {
                                                    return w.globals.seriesTotals.reduce((a, b) => {
                                                        return a + b;
                                                    }, 0);
                                                }
                                            },
                                            value: {
                                                show: true,
                                                fontSize: '24px',
                                                fontWeight: 600,
                                                color: '#373d3f'
                                            }
                                        }
                                    }
                                }
                            },
                            dataLabels: {
                                enabled: true,
                                formatter: function(val, opts) {
                                    return Math.round(val) + '%';
                                },
                                style: {
                                    fontSize: '12px',
                                    fontWeight: 'bold'
                                }
                            },
                            tooltip: {
                                y: {
                                    formatter: function(val) {
                                        return val + ' prestations';
                                    }
                                }
                            },
                            responsive: [{
                                breakpoint: 480,
                                options: {
                                    chart: {
                                        height: 250
                                    },
                                    legend: {
                                        position: 'bottom'
                                    }
                                }
                            }]
                        });

                        prestationsChart.render();
                    }
                } else {
                    const prestationsContainer = document.querySelector("#chart-prestations");
                    if (prestationsContainer) {
                        prestationsContainer.innerHTML =
                            '<div class="text-center text-muted py-5"><p>Aucune prestation trouvée pour cette période</p></div>';
                    }
                }
            }
        </script>
    @endpush --}}

    <script>
        window.evolutionAdherents = @json($evolutionAdherents);
        window.evolutionBeneficiaires = @json($evolutionBeneficiaires);
        window.prestationsParType = @json($prestationsParType);
    </script>

</div>
