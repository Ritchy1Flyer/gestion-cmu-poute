@extends('layouts.default-dasbord')

@section('title', 'Rapports de la Mutuelle')

@section('css')
    <style>
        .progress {
            height: 8px;
        }

        .card-body .h1 {
            font-size: 2.5rem;
            font-weight: 600;
        }

        .subheader {
            font-size: 0.875rem;
            font-weight: 500;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .table th {
            font-weight: 600;
            color: #495057;
            border-top: none;
        }

        .badge {
            font-size: 0.75rem;
        }

        @media print {
            .d-print-none {
                display: none !important;
            }

            .card {
                border: 1px solid #dee2e6 !important;
                box-shadow: none !important;
            }
        }
    </style>
@endsection

@section('contenu')

    @livewire('reports-manager')


@endsection
