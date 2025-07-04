@extends('layouts.default-dasbord') @section('contenu')
    <div class="page-wrapper">
        @include('gerant.adherents.carnet.components.header')

        <!-- BEGIN PAGE BODY -->
        <div class="page-body">
            <div class="container-xl">
                @include('gerant.adherents.carnet.components.filters')
                @include('gerant.adherents.carnet.components.cards-grid')
                @include('gerant.adherents.carnet.components.pagination')
            </div>
        </div>
        <!-- END PAGE BODY -->

        @include('layouts.composants.footer')
        @include('gerant.adherents.carnet.components.modals')
    </div>
    @endsection @section('scripts')
    @include('gerant.adherents.carnet.components.scripts')
@endsection
