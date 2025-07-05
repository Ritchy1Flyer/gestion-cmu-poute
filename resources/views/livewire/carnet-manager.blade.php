{{-- <div>
    <!-- Header -->


    <!-- Filtres -->

</div> --}}


<div class="page-wrapper">
    @include('gerant.adherents.carnet.components.livewire.header', ['carnets' => $carnets])
    <div class="page-body">
        <div class="container-xl">
            <!-- Composant Livewire principal -->
            @include('gerant.adherents.carnet.components.livewire.filters')

            <!-- Grille des carnets -->
            @include('gerant.adherents.carnet.components.livewire.cards-grid', ['carnets' => $carnets])

            <!-- Pagination -->
            @include('gerant.adherents.carnet.components.livewire.pagination', ['carnets' => $carnets])
        </div>
    </div>

    @include('layouts.composants.footer')
</div>
