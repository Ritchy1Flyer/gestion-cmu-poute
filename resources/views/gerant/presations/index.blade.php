@extends('layouts.default-dasbord')

@section('title', 'Gestion des Prestations')

@section('css')
    <style>
        /* Variables CSS pour la cohérence des couleurs */
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --danger-gradient: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
            --shadow-light: 0 2px 10px rgba(0, 0, 0, 0.08);
            --shadow-medium: 0 4px 20px rgba(0, 0, 0, 0.12);
            --shadow-heavy: 0 8px 30px rgba(0, 0, 0, 0.15);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Container principal */
        .documents-list-container {
            padding: 1.5rem;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Carte moderne */
        .modern-card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-medium);
            overflow: hidden;
            background: white;
            transition: var(--transition);
        }

        .modern-card:hover {
            box-shadow: var(--shadow-heavy);
            transform: translateY(-2px);
        }

        /* Header avec gradient */
        .gradient-header {
            background: var(--primary-gradient);
            border: none;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .gradient-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .icon-wrapper {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        /* Boutons modernes */
        .btn-modern {
            border-radius: 8px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: var(--transition);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        .btn-primary.btn-modern {
            background: var(--primary-gradient);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-primary.btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        /* Section des filtres */
        .filters-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .input-group-modern .input-group-text {
            background: white;
            border: 1px solid #e9ecef;
            color: #6c757d;
        }

        .form-control-modern,
        .form-select-modern {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            transition: var(--transition);
            background: white;
        }

        .form-control-modern:focus,
        .form-select-modern:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
            transform: translateY(-1px);
        }

        /* Table moderne */
        .table-modern {
            margin-bottom: 0;
        }

        .table-modern .table-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: none;
            font-weight: 700;
            color: #495057;
            padding: 1rem;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .table-modern .table-row {
            border: none;
            transition: var(--transition);
        }

        .table-modern .table-row:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            transform: scale(1.01);
            box-shadow: var(--shadow-light);
        }

        .table-modern td {
            padding: 1rem;
            border: none;
            vertical-align: middle;
        }

        /* Avatar moderne */
        .avatar-modern {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: var(--shadow-light);
            background-size: cover;
            background-position: center;
        }

        /* Badges modernes */
        .badge-modern {
            padding: 0.5rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .badge-primary {
            background: var(--primary-gradient);
            color: white;
        }

        .badge-success {
            background: var(--success-gradient);
            color: white;
        }

        .badge-warning {
            background: var(--warning-gradient);
            color: white;
        }

        .badge-info {
            background: var(--info-gradient);
            color: white;
        }

        .badge-danger {
            background: var(--danger-gradient);
            color: white;
        }

        /* Boutons d'action */
        .btn-group-modern {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .btn-view {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-edit {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }

        .btn-more {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .btn-action:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: var(--shadow-medium);
        }

        /* Dropdown moderne */
        .dropdown-menu-modern {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-heavy);
            padding: 0.5rem;
            background: white;
        }

        .dropdown-menu-modern .dropdown-item {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .dropdown-menu-modern .dropdown-item:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            transform: translateX(4px);
        }

        .dropdown-item-icon {
            opacity: 0.7;
        }

        /* État vide */
        .empty-state {
            padding: 3rem 2rem;
            text-align: center;
        }

        .empty-state-icon {
            color: #6c757d;
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }

        .empty-state-title {
            color: #495057;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .empty-state-subtitle {
            color: #6c757d;
            margin-bottom: 2rem;
        }

        /* Footer moderne */
        .modern-footer {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
        }

        .pagination-modern .pagination {
            margin: 0;
        }

        .pagination-modern .page-link {
            border: none;
            border-radius: 8px;
            margin: 0 2px;
            color: #667eea;
            font-weight: 600;
            transition: var(--transition);
        }

        .pagination-modern .page-link:hover {
            background: var(--primary-gradient);
            color: white;
            transform: translateY(-2px);
        }

        .pagination-modern .page-item.active .page-link {
            background: var(--primary-gradient);
            border: none;
            box-shadow: var(--shadow-light);
        }

        /* Modal moderne */
        .modal-modern .modal-content {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-heavy);
            overflow: hidden;
        }

        .modal-modern .modal-body {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        }

        /* Sections d'information */
        .info-section {
            margin-bottom: 2rem;
        }

        .section-title {
            color: #495057;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e9ecef;
        }

        .info-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--shadow-light);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 0.875rem;
        }

        .info-value {
            font-weight: 600;
            color: #495057;
        }

        /* Alertes modernes */
        .alert-modern {
            border: none;
            border-radius: var(--border-radius);
            padding: 1rem 1.5rem;
            box-shadow: var(--shadow-light);
        }

        .alert-success.alert-modern {
            background: linear-gradient(135deg, rgba(17, 153, 142, 0.1) 0%, rgba(56, 239, 125, 0.1) 100%);
            color: #0f5132;
            border-left: 4px solid #11998e;
        }

        .alert-danger.alert-modern {
            background: linear-gradient(135deg, rgba(255, 65, 108, 0.1) 0%, rgba(255, 75, 43, 0.1) 100%);
            color: #842029;
            border-left: 4px solid #ff416c;
        }

        /* Animations */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modern-card {
            animation: slideInUp 0.6s ease-out;
        }

        .table-row {
            animation: fadeIn 0.4s ease-out;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .documents-list-container {
                padding: 1rem;
            }

            .gradient-header {
                padding: 1rem;
            }

            .gradient-header .d-flex {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .btn-group-modern {
                flex-wrap: wrap;
                justify-content: center;
            }

            .filters-section .row {
                gap: 1rem;
            }

            .table-responsive {
                font-size: 0.875rem;
            }
        }

        /* Effets de survol pour les cartes */
        .info-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
            transition: var(--transition);
        }

        /* Amélioration des transitions */
        * {
            transition: var(--transition);
        }

        /* Scrollbar personnalisée */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6b4c93 100%);
        }
    </style>
@endsection

@section('contenu')


    @livewire('documents-list')

@endsection
