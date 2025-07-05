<div class="page-wrapper">
    <!-- Header avec statistiques -->
    @include('gerant.adherents.principal.components.livewire.header', ['stats' => $stats])

    <div class="page-body">
        <div class="container-xl">
            <!-- Statistiques Cards -->
            @include('gerant.adherents.principal.components.livewire.stats-cards', ['stats' => $stats])

            <!-- Filtres -->
            @include('gerant.adherents.principal.components.livewire.filters', [
                'typeCarnet' => $typeCarnet,
            ])

            <!-- Tableau -->
            @include('gerant.adherents.principal.components.livewire.table', ['adherents' => $adherents])
        </div>
    </div>

    @include('layouts.composants.footer')
</div>
