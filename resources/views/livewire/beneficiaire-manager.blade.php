<div class="page-wrapper">
    @include('gerant.adherents.beneficiaires.components.livewire.header', [
        'beneficiaires' => $beneficiaires,
    ])
    <div class="page-body">
        <div class="container-xl">
            <!-- Statistiques -->
            @include('gerant.adherents.beneficiaires.components.livewire.stat-cards', ['stats' => $stats])

            <!-- Filtres -->
            @include('gerant.adherents.beneficiaires.components.livewire.filters', ['carnets' => $carnets])

            <!-- Tableau -->
            @include('gerant.adherents.beneficiaires.components.livewire.tables', [
                'beneficiaires' => $beneficiaires,
            ])
        </div>
    </div>

    @include('layouts.composants.footer')
</div>
