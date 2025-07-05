@extends('layouts.default-dasbord')

@section('contenu')
    <div class="page-wrapper">
        <!-- Header moderne avec statistiques -->
        @include('gerant.adherents.principal.components.header', ['stats' => $stats ?? []])

        <div class="page-body">
            <div class="container-xl">
                <!-- Statistiques Cards -->
                @include('gerant.adherents.principal.components.stats-cards', ['stats' => $stats ?? []])

                <!-- Filtres et recherche avancés -->
                @include('gerant.adherents.principal.components.advanced-filters')

                <!-- Tableau moderne -->
                @include('gerant.adherents.principal.components.modern-table', ['adherents' => $adherents])
            </div>
        </div>

        @include('layouts.composants.footer')
    </div>

    <!-- Modals -->
    @include('gerant.adherents.principal.components.create-modal', ['typeCarnet' => $typeCarnet])
    {{-- @include('gerant.adherents.principal.components.edit-modal')
    @include('gerant.adherents.principal.components.view-modal') --}}
@endsection

@section('scripts')
    @include('gerant.adherents.principal.components.scripts')
@endsection
