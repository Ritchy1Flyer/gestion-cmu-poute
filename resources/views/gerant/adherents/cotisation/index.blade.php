@extends('layouts.default-dasbord')

@section('contenu')
    {{-- composant liveWire  --}}
    @livewire('cotisation-manager')
    {{-- Modal nouvelle cotisation --}}
    @include('gerant.adherents.cotisation.components.modal-cotisation')
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if ($errors->any())
                var modal = new bootstrap.Modal(document.getElementById('modal-cotisation'));
                modal.show();
            @endif
        });
    </script>
@endsection
