@extends('layouts.default-dasbord')

@section('title', 'Formulaire des Prestations')

@section('css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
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
        /* .page-header {
                            background-color: var(--white);
                            border-bottom: 1px solid var(--border-light);
                            padding: 1.5rem 0;
                            margin-bottom: 2rem;
                        } */

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .page-title .icon {
            color: var(--primary);
        }

        .page-pretitle {
            color: var(--text-medium);
            text-transform: uppercase;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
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

        .btn-outline-success {
            color: var(--primary);
            border-color: var(--primary);
            background-color: transparent;
        }

        .btn-outline-success:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 2px 8px rgba(47, 179, 68, 0.25);
        }

        .btn-outline-danger {
            color: var(--danger);
            border-color: var(--danger);
            background-color: transparent;
        }

        .btn-outline-danger:hover {
            background-color: var(--danger);
            border-color: var(--danger);
            color: white;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.25);
            transform: scale(1.05);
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

        /* Formulaires */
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
            background-color: var(--white);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(47, 179, 68, 0.1);
            outline: none;
        }

        .form-control:hover,
        .form-select:hover {
            border-color: var(--primary);
        }

        .form-text {
            color: var(--text-medium);
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        /* Champs dynamiques */
        .dynamic-field-item {
            transition: all 0.3s ease;
            border: 2px solid transparent !important;
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--white) 0%, rgba(47, 179, 68, 0.02) 100%);
            position: relative;
            overflow: hidden;
        }

        .dynamic-field-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--primary-dark) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .dynamic-field-item:hover {
            border-color: var(--primary) !important;
            box-shadow: 0 8px 24px rgba(47, 179, 68, 0.15);
            transform: translateY(-2px);
        }

        .dynamic-field-item:hover::before {
            opacity: 1;
        }

        .dynamic-field-item .btn-outline-danger:hover {
            transform: scale(1.1);
        }

        /* Alertes */
        .alert {
            border: none;
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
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
            margin-right: 0.75rem;
            width: 24px;
            height: 24px;
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dynamic-field-item {
            animation: fadeIn 0.3s ease-out;
        }

        .dynamic-field-item.new-field {
            animation: slideIn 0.3s ease-out;
        }

        /* Sections de formulaire */
        .form-section {
            background: var(--white);
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--border-light);
            transition: all 0.3s ease;
        }

        .form-section:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
        }

        .form-section-title {
            color: var(--primary);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary-light);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-section-title .icon {
            color: var(--primary);
        }

        /* Groupes de champs */
        .field-group {
            background: var(--gray-50);
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid var(--border-light);
        }

        .field-group-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
            font-size: 0.9rem;
        }

        /* Boutons d'action */
        .action-buttons {
            display: flex;
            gap: 0.75rem;
            justify-content: flex-end;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-light);
            margin-top: 2rem;
        }

        .btn-add-field {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-add-field:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(47, 179, 68, 0.25);
        }

        .btn-remove-field {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            border: none;
            color: white;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-remove-field:hover {
            transform: scale(1.1) rotate(90deg);
            box-shadow: 0 4px 16px rgba(239, 68, 68, 0.25);
        }

        /* Indicateurs visuels */
        .required-field::after {
            content: '*';
            color: var(--danger);
            margin-left: 0.25rem;
        }

        .field-counter {
            background: var(--primary-light);
            color: var(--primary);
            padding: 0.25rem 0.5rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        /* États de validation */
        .is-valid {
            border-color: var(--success) !important;
            box-shadow: 0 0 0 3px rgba(47, 179, 68, 0.1) !important;
        }

        .is-invalid {
            border-color: var(--danger) !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
        }

        .valid-feedback {
            color: var(--success);
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        .invalid-feedback {
            color: var(--danger);
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-title {
                font-size: 1.5rem;
            }

            .card-body,
            .card-header {
                padding: 1rem;
            }

            .dynamic-field-item {
                padding: 1rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-add-field {
                width: 100%;
                justify-content: center;
            }
        }

        /* Améliorations d'accessibilité */
        .btn:focus {
            box-shadow: 0 0 0 3px rgba(47, 179, 68, 0.25);
            outline: none;
        }

        .form-control:focus {
            outline: none;
        }

        /* Loading states */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .spinner {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid var(--primary-light);
            border-radius: 50%;
            border-top-color: var(--primary);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Tooltips personnalisés */
        .tooltip-custom {
            position: relative;
            display: inline-block;
        }

        .tooltip-custom::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            background: var(--text-dark);
            color: white;
            padding: 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .tooltip-custom:hover::after {
            opacity: 1;
            visibility: visible;
        }

        /* Progress indicator */
        .form-progress {
            height: 4px;
            background: var(--gray-100);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .form-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary) 0%, var(--primary-dark) 100%);
            transition: width 0.3s ease;
        }
    </style>
@endsection

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            Gestion des Documents
                        </div>
                        <h2 class="page-title">
                            Formulaire des Prestations
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('gerant.prestation.index') }}" class="btn btn-outline-success">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                                    <path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                                    <line x1="3" y1="6" x2="3" y2="19" />
                                    <line x1="12" y1="6" x2="12" y2="19" />
                                    <line x1="21" y1="6" x2="21" y2="19" />
                                </svg>
                                Voir la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <!-- Messages de notification -->
                        @if (session()->has('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l5 5l10 -10" />
                                </svg>
                                <div>
                                    <strong>Succès !</strong> {{ session('success') }}
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session()->has('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <circle cx="12" cy="12" r="9" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                                <div>
                                    <strong>Erreur !</strong> {{ session('error') }}
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Indicateur de progression -->
                        <div class="form-progress">
                            <div class="form-progress-bar" style="width: 0%" id="formProgress"></div>
                        </div>

                        <!-- Formulaire dynamique -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M9 12l2 2l4 -4" />
                                        <path d="M21 12c-1 0 -3 -1 -3 -3s2 -3 3 -3s3 1 3 3s-2 3 -3 3" />
                                        <path d="M21 6l-2 -2l-2 2" />
                                        <path d="M3 19h18" />
                                    </svg>
                                    Création de Prestation

                                </h3>
                            </div>
                            <div class="card-body">
                                @livewire('document-form')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.composants.footer')
    </div>

    <script>
        document.addEventListener('livewire:load', function() {
            // Animation pour les nouveaux champs
            Livewire.hook('message.processed', (message, component) => {
                const newFields = document.querySelectorAll('.dynamic-field-item:last-child');
                newFields.forEach(field => {
                    field.classList.add('new-field');
                    field.style.animation = 'slideIn 0.3s ease-out';
                });

                // Mettre à jour le compteur de champs
                updateFieldCounter();

                // Mettre à jour la barre de progression
                updateFormProgress();
            });

            // Fonction pour mettre à jour le compteur de champs
            function updateFieldCounter() {
                const fieldCount = document.querySelectorAll('.dynamic-field-item').length;
                const counter = document.getElementById('fieldCounter');
                if (counter) {
                    counter.textContent = `${fieldCount} champ(s)`;
                }
            }

            // Fonction pour mettre à jour la barre de progression
            function updateFormProgress() {
                const totalFields = document.querySelectorAll('.form-control, .form-select').length;
                const filledFields = document.querySelectorAll(
                    '.form-control:not([value=""]), .form-select:not([value=""])').length;
                const progress = totalFields > 0 ? (filledFields / totalFields) * 100 : 0;

                const progressBar = document.getElementById('formProgress');
                if (progressBar) {
                    progressBar.style.width = `${progress}%`;
                }
            }

            // Écouter les changements dans les champs pour mettre à jour la progression
            document.addEventListener('input', updateFormProgress);
            document.addEventListener('change', updateFormProgress);

            // Animation au survol des boutons de suppression
            document.addEventListener('mouseenter', function(e) {
                if (e.target.classList.contains('btn-remove-field')) {
                    e.target.style.transform = 'scale(1.1) rotate(90deg)';
                }
            }, true);

            document.addEventListener('mouseleave', function(e) {
                if (e.target.classList.contains('btn-remove-field')) {
                    e.target.style.transform = 'scale(1) rotate(0deg)';
                }
            }, true);

            // Initialiser les compteurs
            updateFieldCounter();
            updateFormProgress();
        });

        // Validation en temps réel
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('form-control') || e.target.classList.contains('form-select')) {
                validateField(e.target);
            }
        });

        function validateField(field) {
            const value = field.value.trim();
            const isRequired = field.hasAttribute('required');

            // Supprimer les classes de validation existantes
            field.classList.remove('is-valid', 'is-invalid');

            if (isRequired && value === '') {
                field.classList.add('is-invalid');
            } else if (value !== '') {
                field.classList.add('is-valid');
            }
        }

        // Animation de chargement pour les soumissions
        document.addEventListener('submit', function(e) {
            const submitBtn = e.target.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<span class="spinner"></span> Traitement...';
                submitBtn.disabled = true;
            }
        });
    </script>
@endsection
