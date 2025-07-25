@extends('layouts.default-dasbord')

@section('title', 'Gestion des Prestations')

@section('css')

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- <style>
        /* Variables de couleurs */
        :root {
            --primary: #2fb344;
            --primary-light: rgba(47, 179, 68, 0.1);
            --primary-dark: #1e7e34;
            --text-dark: #344054;
            --text-medium: #667085;
            --text-light: #98a2b3;
            --border-light: #e9ecef;
            --success: #2fb344;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
        }

        /* Styles généraux */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            background-color: var(--gray-50);
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 600;
            color: var(--text-dark);
            letter-spacing: -0.01em;
        }

        /* Header de page */
        .page-header {
            background-color: var(--white);
            border-bottom: 1px solid var(--border-light);
            padding: 1.5rem 0;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .page-title .icon {
            color: var(--primary);
        }

        .page-subtitle {
            color: var(--text-medium);
            font-size: 1rem;
            margin-bottom: 0;
        }

        /* Boutons */
        .btn {
            font-weight: 500;
            padding: 0.625rem 1.25rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            box-shadow: 0 4px 12px rgba(47, 179, 68, 0.25);
            transform: translateY(-1px);
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
            background-color: transparent;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 2px 8px rgba(47, 179, 68, 0.25);
        }

        .btn-outline-secondary {
            color: var(--text-medium);
            border-color: var(--border-light);
        }

        .btn-outline-secondary:hover {
            background-color: var(--gray-100);
            border-color: var(--text-medium);
            color: var(--text-dark);
        }

        /* Cartes */
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            background-color: var(--white);
            margin-bottom: 1.5rem;
        }

        .card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            border-bottom: 1px solid var(--border-light);
            padding: 1.5rem;
            background-color: var(--white);
            border-radius: 0.75rem 0.75rem 0 0;
        }

        .card-title {
            color: var(--primary);
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-footer {
            background-color: var(--gray-50);
            border-top: 1px solid var(--border-light);
            padding: 1rem 1.5rem;
            border-radius: 0 0 0.75rem 0.75rem;
        }

        /* Statistiques */
        .stats-card {
            background: linear-gradient(135deg, var(--white) 0%, var(--gray-50) 100%);
            border-left: 4px solid var(--primary);
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        .stats-number {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .stats-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-medium);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
        }

        .stats-description {
            color: var(--text-medium);
            font-size: 0.875rem;
        }

        .progress {
            height: 6px;
            border-radius: 3px;
            background-color: var(--gray-100);
            margin-bottom: 0.75rem;
        }

        .progress-bar {
            border-radius: 3px;
        }

        .bg-primary {
            background-color: var(--primary) !important;
        }

        .bg-success {
            background-color: var(--success) !important;
        }

        .bg-danger {
            background-color: var(--danger) !important;
        }

        .bg-info {
            background-color: var(--info) !important;
        }

        /* Alertes */
        .alert {
            border: none;
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background-color: rgba(47, 179, 68, 0.1);
            color: var(--success);
            border-left: 4px solid var(--success);
        }

        .alert-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        .alert-icon {
            flex-shrink: 0;
        }

        /* Filtres */
        .filters-card {
            background: linear-gradient(135deg, var(--white) 0%, rgba(47, 179, 68, 0.02) 100%);
            border: 1px solid rgba(47, 179, 68, 0.1);
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border-light);
            border-radius: 0.5rem;
            padding: 0.625rem 0.875rem;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(47, 179, 68, 0.1);
        }

        .input-group-text {
            background-color: var(--gray-50);
            border: 1px solid var(--border-light);
            color: var(--text-medium);
        }

        /* Suggestions de recherche */
        .dropdown-menu {
            border: 1px solid var(--border-light);
            border-radius: 0.5rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            padding: 0.5rem 0;
        }

        .dropdown-item {
            padding: 0.75rem 1rem;
            border: none;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        /* Badges */
        .badge {
            font-weight: 500;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .bg-primary-lt {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        .bg-green-lt {
            background-color: rgba(34, 197, 94, 0.1);
            color: #16a34a;
        }

        .bg-yellow-lt {
            background-color: rgba(245, 158, 11, 0.1);
            color: #d97706;
        }

        .bg-purple-lt {
            background-color: rgba(147, 51, 234, 0.1);
            color: #9333ea;
        }

        .bg-red-lt {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        /* Tableaux */
        .table {
            margin-bottom: 0;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--text-medium);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 1.5rem;
            border-bottom: 2px solid var(--border-light);
            background-color: var(--gray-50);
        }

        .table td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-light);
            font-size: 0.875rem;
        }

        .table tr:hover {
            background-color: rgba(47, 179, 68, 0.02);
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        /* Avatar */
        .avatar {
            border-radius: 50%;
            border: 2px solid var(--white);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* États vides */
        .empty {
            padding: 3rem 2rem;
            text-align: center;
        }

        .empty-icon {
            width: 4rem;
            height: 4rem;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--primary-light);
            color: var(--primary);
            border-radius: 50%;
        }

        .empty-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .empty-subtitle {
            color: var(--text-medium);
            margin-bottom: 1.5rem;
        }

        /* Pagination */
        .pagination {
            gap: 0.25rem;
        }

        .page-link {
            border: 1px solid var(--border-light);
            color: var(--text-medium);
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            transition: all 0.2s ease;
        }

        .page-link:hover {
            background-color: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary);
        }

        .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-title {
                font-size: 1.5rem;
            }

            .stats-number {
                font-size: 1.75rem;
            }

            .card-header,
            .card-body {
                padding: 1rem;
            }

            .table th,
            .table td {
                padding: 0.75rem;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            animation: fadeIn 0.3s ease-out;
        }

        /* Améliorations spécifiques */
        .font-weight-medium {
            font-weight: 500;
        }

        .text-nowrap {
            white-space: nowrap;
        }

        .flex-nowrap {
            flex-wrap: nowrap;
        }

        .btn-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .subheader {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-medium);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Effets de focus améliorés */
        .btn:focus {
            box-shadow: 0 0 0 3px rgba(47, 179, 68, 0.25);
        }

        .form-control:focus {
            outline: none;
        }

        /* Dropdown amélioré */
        .dropdown-toggle::after {
            margin-left: 0.5rem;
        }

        .dropdown-menu {
            margin-top: 0.25rem;
        }

        .dropdown-item-icon {
            width: 1rem;
            height: 1rem;
            margin-right: 0.5rem;
            color: var(--text-medium);
        }

        .dropdown-divider {
            margin: 0.5rem 0;
            border-color: var(--border-light);
        }

        .text-danger {
            color: var(--danger) !important;
        }

        /* Améliorations pour l'impression */
        @media print {
            .d-print-none {
                display: none !important;
            }

            .card {
                border: 1px solid var(--border-light) !important;
                box-shadow: none !important;
                break-inside: avoid;
            }

            .page-header {
                border-bottom: 2px solid var(--border-light);
            }
        }
    </style> --}}

@endsection

@section('contenu')


    @livewire('documents-list')

@endsection
