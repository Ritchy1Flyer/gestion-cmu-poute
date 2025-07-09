@extends('layouts.default-dasbord')
@section('contenu')
    @php
        use App\Enums\Profil;
    @endphp
    <div class="page-wrapper">
        @if (auth()->user()->hasProfil(Profil::Admin))
            @include('admin.dashboard')
        @endif

        @if (auth()->user()->hasProfil(Profil::Gerant))
        @endif


        @include('layouts.composants.footer')
    </div>
@endsection
