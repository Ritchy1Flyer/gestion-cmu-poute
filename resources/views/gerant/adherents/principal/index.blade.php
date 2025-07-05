@extends('layouts.default-dasbord')

@section('contenu')
    <!-- Composant Livewire principal -->
    @livewire('adherent-principal-manager')


    <!-- Modals -->
    @include('gerant.adherents.principal.components.create-modal', [
        'typeCarnet' => \App\Enums\CarnetType::cases(),
    ])
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if ($errors->any())
                var modal = new bootstrap.Modal(document.getElementById('modal-create-adherent'));
                modal.show();
            @endif
        });
    </script>
    <script>
        // Scripts pour les notifications et interactions
        document.addEventListener('livewire:init', () => {
            Livewire.on('filters-reset', () => {
                if (typeof toastr !== 'undefined') {
                    toastr.info('Filtres réinitialisés');
                }
            });

            Livewire.on('filters-saved', (event) => {
                if (typeof toastr !== 'undefined') {
                    toastr.success(event.message);
                }
            });

            Livewire.on('show-alert', (event) => {
                if (typeof toastr !== 'undefined') {
                    toastr[event.type](event.message);
                }
            });
        });

        // Fonctions pour les actions individuelles
        function viewAdherent(id) {
            // Logique pour voir les détails
            console.log('Voir adhérent:', id);
        }

        function editAdherent(id) {
            // Logique pour modifier
            console.log('Modifier adhérent:', id);
        }

        function deleteAdherent(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet adhérent ?')) {
                // Logique pour supprimer
                console.log('Supprimer adhérent:', id);
            }
        }

        function generateCard(id) {
            // Logique pour générer la carte
            console.log('Générer carte pour:', id);
        }

        function sendCredentials(id) {
            // Logique pour envoyer les identifiants
            console.log('Envoyer identifiants pour:', id);
        }
    </script>



    {{-- @push('styles')
        <style>
            .btn-ghost {
                background: none;
                border: none;
                color: inherit;
                text-decoration: none;
            }

            .btn-ghost:hover {
                background-color: rgba(0, 0, 0, 0.05);
            }

            .position-relative .dropdown-menu.show {
                display: block;
            }
        </style>
    @endpush --}}

    @include('gerant.adherents.principal.components.scripts')
@endsection
