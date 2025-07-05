@extends('layouts.default-dasbord')

@section('contenu')
    <!-- Composant Livewire principal -->
    @livewire('carnet-manager')
@endsection

@section('scripts')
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

        // Raccourci clavier pour la recherche
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'k') {
                e.preventDefault();
                document.querySelector('input[wire\\:model\\.live\\.debounce\\.300ms="quickSearch"]').focus();
            }
        });

        // Fonctions pour les actions individuelles
        function generateCard(id) {
            console.log('Générer carte pour carnet:', id);
            // Logique pour générer la carte
        }

        function deleteCarnet(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce carnet ?')) {
                console.log('Supprimer carnet:', id);
                // Logique pour supprimer
            }
        }
    </script>

    @push('styles')
        <style>
            .position-relative .dropdown-menu.show {
                display: block;
            }

            .card.border-primary {
                border-color: var(--tblr-primary) !important;
                box-shadow: 0 0 0 0.125rem rgba(var(--tblr-primary-rgb), 0.25);
            }

            .empty-img svg {
                opacity: 0.3;
            }
        </style>
    @endpush
@endsection
