<div class="row row-deck row-cards mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Total Bénéficiaires</div>
                    <div class="ms-auto lh-1">
                        <span class="text-green d-inline-flex align-items-center lh-1">
                            {{ $stats['growth'] > 0 ? '+' : '' }}{{ $stats['growth'] }}%
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon ms-1">
                                @if ($stats['growth'] >= 0)
                                    <path d="M3 17l6 -6l4 4l8 -8" />
                                    <path d="M14 7l7 0l0 7" />
                                @else
                                    <path d="M3 7l6 6l4 -4l8 8" />
                                    <path d="M14 17l7 0l0 -7" />
                                @endif
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="h1 mb-3">{{ number_format($stats['total']) }}</div>
                <div class="d-flex mb-2">
                    <div>Évolution mensuelle</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Ce mois</div>
                </div>
                <div class="d-flex align-items-baseline">
                    <div class="h1 mb-0 me-2">{{ number_format($stats['this_month']) }}</div>
                    <div class="me-auto">
                        <span class="text-blue d-inline-flex align-items-center lh-1">
                            nouveaux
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
                    <div class="subheader">Âge moyen</div>
                </div>
                <div class="d-flex align-items-baseline">
                    <div class="h1 mb-3 me-2">{{ $stats['avg_age'] }}</div>
                    <div class="me-auto">
                        <span class="text-muted">ans</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Moyenne par carnet</div>
                </div>
                <div class="d-flex align-items-baseline">
                    <div class="h1 mb-3 me-2">{{ $stats['avg_per_carnet'] }}</div>
                    <div class="me-auto">
                        <span class="text-muted">bénéficiaires</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
