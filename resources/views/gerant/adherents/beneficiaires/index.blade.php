@extends('layouts.default-dasbord')

@section('contenu')
    <!-- Composant Livewire principal -->
    @livewire('beneficiaire-manager')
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

            Livewire.on('print-list', () => {
                window.print();
            });
        });

        // Raccourci clavier pour la recherche
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'k') {
                e.preventDefault();
                document.querySelector('input[wire\\:model\\.live\\.debounce\\.300ms="globalSearch"]').focus();
            }
        });
    </script>

    @push('styles')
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

            @media print {

                .page-header,
                .card-header .card-actions,
                .btn,
                .pagination {
                    display: none !important;
                }

                .card {
                    border: none !important;
                    box-shadow: none !important;
                }
            }
        </style>
    @endpush
@endsection
