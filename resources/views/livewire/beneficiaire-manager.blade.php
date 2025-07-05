<div class="page-wrapper">
    @include('gerant.adherents.beneficiaires.components.livewire.header', [
        'beneficiaires' => $beneficiaires,
    ])
    <div class="page-body">
        <div class="container-xl">
            <!-- Statistiques -->
            @include('gerant.adherents.beneficiaires.components.livewire.stats-cards', ['stats' => $stats])

            <!-- Filtres -->
            @include('gerant.adherents.beneficiaires.components.livewire.filters', ['carnets' => $carnets])

            <!-- Tableau -->
            @include('gerant.adherents.beneficiaires.components.livewire.table', [
                'beneficiaires' => $beneficiaires,
            ])
        </div>
    </div>

    @include('layouts.composants.footer')
</div>
