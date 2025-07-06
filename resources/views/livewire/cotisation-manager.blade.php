<div class="page-wrapper">
    @include('gerant.adherents.cotisation.components.header');

    <div class="page-body">
        <div class="container-xl">
            @include('gerant.adherents.cotisation.components.statistiques')

            @include('gerant.adherents.cotisation.components.filtres')

            @include('gerant.adherents.cotisation.components.tableau')

        </div>
    </div>

    @include('layouts.composants.footer')
</div>
