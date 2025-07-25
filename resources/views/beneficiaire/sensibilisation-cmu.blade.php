@extends('layouts.default-dasbord')

@section('title', 'Sensibilisation CMU - Fonctionnement et Prestations')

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

        /* Header héro */
        .hero-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="20" cy="80" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: white;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .hero-stats {
            display: flex;
            gap: 2rem;
            margin-top: 2rem;
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat-number {
            font-size: 2rem;
            font-weight: 700;
            display: block;
        }

        .hero-stat-label {
            font-size: 0.875rem;
            opacity: 0.8;
        }

        /* Cartes de section */
        .section-card {
            background: var(--white);
            border-radius: 0.75rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .section-card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .section-header {
            background: linear-gradient(135deg, var(--primary-light) 0%, rgba(47, 179, 68, 0.05) 100%);
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-light);
        }

        .section-title {
            color: var(--primary);
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title .icon {
            color: var(--primary);
            width: 2rem;
            height: 2rem;
        }

        .section-body {
            padding: 2rem;
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 2rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 0.75rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--primary), var(--primary-light));
        }

        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
            padding-left: 2rem;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -0.5rem;
            top: 0.5rem;
            width: 1rem;
            height: 1rem;
            background: var(--primary);
            border-radius: 50%;
            border: 3px solid var(--white);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .timeline-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .timeline-content {
            color: var(--text-medium);
        }

        /* Grille de prestations */
        .prestations-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .prestation-card {
            background: var(--white);
            border: 2px solid var(--border-light);
            border-radius: 0.75rem;
            padding: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .prestation-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--primary-dark) 100%);
        }

        .prestation-card:hover {
            border-color: var(--primary);
            box-shadow: 0 8px 24px rgba(47, 179, 68, 0.15);
            transform: translateY(-4px);
        }

        .prestation-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .prestation-icon {
            width: 3rem;
            height: 3rem;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
        }

        .prestation-title {
            font-weight: 600;
            color: var(--text-dark);
            margin: 0;
        }

        .prestation-coverage {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .coverage-item {
            flex: 1;
            text-align: center;
            padding: 0.75rem;
            border-radius: 0.5rem;
            background: var(--gray-50);
        }

        .coverage-percentage {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            display: block;
        }

        .coverage-label {
            font-size: 0.75rem;
            color: var(--text-medium);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Parcours de soins */
        .parcours-step {
            background: var(--white);
            border: 2px solid var(--border-light);
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin-bottom: 1rem;
            position: relative;
            transition: all 0.3s ease;
        }

        .parcours-step:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 16px rgba(47, 179, 68, 0.1);
        }

        .step-number {
            position: absolute;
            top: -0.75rem;
            left: 1.5rem;
            background: var(--primary);
            color: white;
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .step-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            padding-left: 1rem;
        }

        .step-content {
            color: var(--text-medium);
            padding-left: 1rem;
        }

        /* Alertes informatives */
        .info-alert {
            background: linear-gradient(135deg, var(--info) 0%, #2563eb 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            margin: 1.5rem 0;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .warning-alert {
            background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            margin: 1.5rem 0;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .success-alert {
            background: linear-gradient(135deg, var(--success) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            margin: 1.5rem 0;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .alert-icon {
            width: 1.5rem;
            height: 1.5rem;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        /* FAQ */
        .faq-item {
            background: var(--white);
            border: 1px solid var(--border-light);
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
            overflow: hidden;
        }

        .faq-question {
            padding: 1rem 1.5rem;
            background: var(--gray-50);
            border: none;
            width: 100%;
            text-align: left;
            font-weight: 600;
            color: var(--text-dark);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .faq-question:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .faq-answer {
            padding: 1.5rem;
            color: var(--text-medium);
            display: none;
        }

        .faq-answer.show {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        /* Contacts */
        .contact-card {
            background: var(--white);
            border: 2px solid var(--primary-light);
            border-radius: 0.75rem;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .contact-card:hover {
            border-color: var(--primary);
            box-shadow: 0 8px 24px rgba(47, 179, 68, 0.15);
            transform: translateY(-2px);
        }

        .contact-avatar {
            width: 4rem;
            height: 4rem;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0 auto 1rem;
        }

        .contact-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .contact-role {
            color: var(--text-medium);
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }

        .contact-phone {
            background: var(--primary-light);
            color: var(--primary);
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .contact-phone:hover {
            background: var(--primary);
            color: white;
            transform: scale(1.05);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-stats {
                flex-direction: column;
                gap: 1rem;
            }

            .prestations-grid {
                grid-template-columns: 1fr;
            }

            .section-body {
                padding: 1.5rem;
            }

            .timeline {
                padding-left: 1.5rem;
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

        .section-card {
            animation: fadeIn 0.5s ease-out;
        }

        /* Boutons d'action */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(47, 179, 68, 0.25);
            color: white;
        }

        .btn-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(47, 179, 68, 0.25);
        }

        /* Navigation rapide */
        .quick-nav {
            position: sticky;
            top: 1rem;
            background: var(--white);
            border-radius: 0.75rem;
            padding: 1rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .quick-nav-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 1rem;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .quick-nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .quick-nav-item {
            margin-bottom: 0.5rem;
        }

        .quick-nav-link {
            color: var(--text-medium);
            text-decoration: none;
            padding: 0.5rem;
            border-radius: 0.375rem;
            display: block;
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }

        .quick-nav-link:hover {
            background: var(--primary-light);
            color: var(--primary);
            transform: translateX(0.25rem);
        }
    </style>
@endsection

@section('contenu')
    <div class="page-wrapper">
        <!-- Section Héro -->
        <div class="hero-section">
            <div class="container-xl">
                <div class="hero-content">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h1 class="hero-title">
                                Couverture Maladie Universelle (CMU)
                            </h1>
                            <p class="hero-subtitle">
                                Découvrez comment fonctionne votre couverture santé et profitez pleinement de vos
                                prestations
                            </p>
                            <div class="d-flex gap-3 flex-wrap">
                                <a href="#adhesion" class="btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M12 6l0 12" />
                                        <path d="M6 12l6 0" />
                                    </svg>
                                    Comment adhérer
                                </a>
                                <a href="#prestations" class="btn-outline">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M9 12l2 2l4 -4" />
                                        <path d="M21 12c-1 0 -3 -1 -3 -3s2 -3 3 -3s3 1 3 3s-2 3 -3 3" />
                                    </svg>
                                    Mes prestations
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="hero-stats">
                                <div class="hero-stat">
                                    <span class="hero-stat-number">3 500</span>
                                    <span class="hero-stat-label">FCFA / an</span>
                                </div>
                                <div class="hero-stat">
                                    <span class="hero-stat-number">80%</span>
                                    <span class="hero-stat-label">Prise en charge</span>
                                </div>
                                <div class="hero-stat">
                                    <span class="hero-stat-number">18</span>
                                    <span class="hero-stat-label">Personnes max</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <div class="row">
                    <!-- Navigation rapide -->
                    <div class="col-lg-3">
                        <div class="quick-nav">
                            <div class="quick-nav-title">Navigation rapide</div>
                            <ul class="quick-nav-list">
                                <li class="quick-nav-item">
                                    <a href="#adhesion" class="quick-nav-link">Conditions d'adhésion</a>
                                </li>
                                <li class="quick-nav-item">
                                    <a href="#cotisation" class="quick-nav-link">Cotisations</a>
                                </li>
                                <li class="quick-nav-item">
                                    <a href="#prestations" class="quick-nav-link">Prestations offertes</a>
                                </li>
                                <li class="quick-nav-item">
                                    <a href="#parcours" class="quick-nav-link">Parcours de soins</a>
                                </li>
                                <li class="quick-nav-item">
                                    <a href="#contacts" class="quick-nav-link">Contacts utiles</a>
                                </li>
                                <li class="quick-nav-item">
                                    <a href="#faq" class="quick-nav-link">Questions fréquentes</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Contenu principal -->
                    <div class="col-lg-9">
                        <!-- Conditions d'adhésion -->
                        <div class="section-card" id="adhesion">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="32" height="32"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Conditions d'adhésion
                                </h2>
                            </div>
                            <div class="section-body">
                                <div class="info-alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 8h.01" />
                                        <path d="M11 12h1v4h1" />
                                    </svg>
                                    <div>
                                        <strong>Important :</strong> L'adhésion à la CMU est unique et ne se fait qu'une
                                        seule fois. Une période d'observation de 2 mois est requise avant de bénéficier des
                                        prestations.
                                    </div>
                                </div>

                                <div class="timeline">
                                    <div class="timeline-item">
                                        <div class="timeline-title">Composition du carnet</div>
                                        <div class="timeline-content">
                                            Minimum 3 personnes (y compris le porteur du carnet)<br>
                                            Maximum 18 personnes par carnet
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-title">Documents requis</div>
                                        <div class="timeline-content">
                                            • 2 photos par personne inscrite<br>
                                            • Informations de filiation complètes<br>
                                            • Numéro de téléphone du porteur<br>
                                            • Numéro de CNI du porteur
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-title">Période d'observation</div>
                                        <div class="timeline-content">
                                            2 mois d'attente avant de pouvoir bénéficier des prestations
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cotisations -->
                        <div class="section-card" id="cotisation">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-businessplan">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M16 6m-5 0a5 3 0 1 0 10 0a5 3 0 1 0 -10 0" />
                                        <path d="M11 6v4c0 1.657 2.239 3 5 3s5 -1.343 5 -3v-4" />
                                        <path d="M11 10v4c0 1.657 2.239 3 5 3s5 -1.343 5 -3v-4" />
                                        <path d="M11 14v4c0 1.657 2.239 3 5 3s5 -1.343 5 -3v-4" />
                                        <path d="M7 9h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5" />
                                        <path d="M5 15v1m0 -8v1" />
                                    </svg>
                                    Cotisations
                                </h2>
                            </div>
                            <div class="section-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="prestation-card">
                                            <div class="prestation-header">
                                                <div class="prestation-icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                        height="24" viewBox="0 0 24 24" stroke-width="2"
                                                        stroke="currentColor" fill="none">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M8 7a4 4 0 108 0a4 4 0 00-8 0" />
                                                        <path d="M6 21v-2a4 4 0 014-4h4a4 4 0 014 4v2" />
                                                    </svg>
                                                </div>
                                                <h3 class="prestation-title">Paiement semestriel</h3>
                                            </div>
                                            <div class="text-center">
                                                <div class="coverage-percentage" style="font-size: 2.5rem;">1 750</div>
                                                <div class="coverage-label">FCFA tous les 6 mois</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="prestation-card">
                                            <div class="prestation-header">
                                                <div class="prestation-icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                        height="24" viewBox="0 0 24 24" stroke-width="2"
                                                        stroke="currentColor" fill="none">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <circle cx="12" cy="12" r="9" />
                                                        <path d="M12 7v5l3 3" />
                                                    </svg>
                                                </div>
                                                <h3 class="prestation-title">Paiement annuel</h3>
                                            </div>
                                            <div class="text-center">
                                                <div class="coverage-percentage" style="font-size: 2.5rem;">3 500</div>
                                                <div class="coverage-label">FCFA par an</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="success-alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M5 12l5 5l10-10" />
                                    </svg>
                                    <div>
                                        <strong>Validité :</strong> La cotisation suit l'anniversaire de votre inscription.
                                        Pensez à renouveler votre cotisation avant l'échéance pour maintenir vos droits.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Prestations offertes -->
                        <div class="section-card" id="prestations">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="32" height="32"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M9 12l2 2l4-4" />
                                        <path d="M21 12c-1 0-3-1-3-3s2-3 3-3 3 1 3 3-2 3-3 3" />
                                    </svg>
                                    Prestations offertes
                                </h2>
                            </div>
                            <div class="section-body">
                                <h3 style="color: var(--primary); margin-bottom: 1.5rem;">1. Le Paquet de Base</h3>
                                <div class="prestations-grid">
                                    <div class="prestation-card">
                                        <div class="prestation-header">
                                            <div class="prestation-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M3 21h18v-4a3 3 0 00-3-3H6a3 3 0 00-3 3v4z" />
                                                    <path d="M5 21V11a2 2 0 012-2h10a2 2 0 012 2v10" />
                                                </svg>
                                            </div>
                                            <h3 class="prestation-title">Postes & Centres de santé</h3>
                                        </div>
                                        <p style="color: var(--text-medium); margin-bottom: 1rem;">
                                            Consultations et soins dans les structures de santé primaire
                                        </p>
                                        <div class="prestation-coverage">
                                            <div class="coverage-item">
                                                <span class="coverage-percentage">80%</span>
                                                <span class="coverage-label">Mutuelle</span>
                                            </div>
                                            <div class="coverage-item">
                                                <span class="coverage-percentage">20%</span>
                                                <span class="coverage-label">Bénéficiaire</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="prestation-card">
                                        <div class="prestation-header">
                                            <div class="prestation-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M4.5 12.5l8-8a4.94 4.94 0 017 7l-8 8a4.94 4.94 0 01-7-7" />
                                                </svg>
                                            </div>
                                            <h3 class="prestation-title">Pharmacies conventionnées</h3>
                                        </div>
                                        <p style="color: var(--text-medium); margin-bottom: 1rem;">
                                            Médicaments dans les pharmacies partenaires
                                        </p>
                                        <div class="prestation-coverage">
                                            <div class="coverage-item">
                                                <span class="coverage-percentage">50%</span>
                                                <span class="coverage-label">Mutuelle</span>
                                            </div>
                                            <div class="coverage-item">
                                                <span class="coverage-percentage">50%</span>
                                                <span class="coverage-label">Bénéficiaire</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h3 style="color: var(--primary); margin: 2rem 0 1.5rem;">2. Le Paquet Complémentaire</h3>
                                <div class="prestations-grid">
                                    <div class="prestation-card">
                                        <div class="prestation-header">
                                            <div class="prestation-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M12 6l0 12" />
                                                    <path d="M6 12l6 0" />
                                                </svg>
                                            </div>
                                            <h3 class="prestation-title">Consultations & Soins</h3>
                                        </div>
                                        <p style="color: var(--text-medium); margin-bottom: 1rem;">
                                            Dans les hôpitaux régionaux et départementaux
                                        </p>
                                        <div class="prestation-coverage">
                                            <div class="coverage-item">
                                                <span class="coverage-percentage">80%</span>
                                                <span class="coverage-label">Mutuelle</span>
                                            </div>
                                            <div class="coverage-item">
                                                <span class="coverage-percentage">20%</span>
                                                <span class="coverage-label">Bénéficiaire</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="prestation-card">
                                        <div class="prestation-header">
                                            <div class="prestation-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2z" />
                                                    <path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2" />
                                                </svg>
                                            </div>
                                            <h3 class="prestation-title">Hospitalisation</h3>
                                        </div>
                                        <p style="color: var(--text-medium); margin-bottom: 1rem;">
                                            Première semaine prise en charge intégralement
                                        </p>
                                        <div class="prestation-coverage">
                                            <div class="coverage-item">
                                                <span class="coverage-percentage">100%</span>
                                                <span class="coverage-label">1ère semaine</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="prestation-card">
                                        <div class="prestation-header">
                                            <div class="prestation-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9-9 9-9-1.8-9-9 1.8-9 9-9z" />
                                                    <path d="M8 12l2 2 4-4" />
                                                </svg>
                                            </div>
                                            <h3 class="prestation-title">Interventions chirurgicales</h3>
                                        </div>
                                        <p style="color: var(--text-medium); margin-bottom: 1rem;">
                                            Prise en charge complète des opérations
                                        </p>
                                        <div class="prestation-coverage">
                                            <div class="coverage-item">
                                                <span class="coverage-percentage">100%</span>
                                                <span class="coverage-label">Mutuelle</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="warning-alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M12 9v2m0 4v.01" />
                                        <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9-9 9-9-1.8-9-9 1.8-9 9-9z" />
                                    </svg>
                                    <div>
                                        <strong>Non couvert :</strong> Les prothèses dentaires, l'achat de lunettes (bien
                                        que les soins ophtalmologiques soient pris en charge).
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Parcours de soins -->
                        <div class="section-card" id="parcours">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="32" height="32"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M9 12l2 2l4-4" />
                                        <path d="M21 12c-1 0-3-1-3-3s2-3 3-3 3 1 3 3-2 3-3 3" />
                                    </svg>
                                    Parcours de soins
                                </h2>
                            </div>
                            <div class="section-body">
                                <p style="color: var(--text-medium); margin-bottom: 2rem;">
                                    Le parcours de soins respecte la pyramide sanitaire. Suivez ces étapes pour bénéficier
                                    de vos prestations :
                                </p>

                                <div class="parcours-step">
                                    <div class="step-number">1</div>
                                    <div class="step-title">Poste de santé / Centre de santé</div>
                                    <div class="step-content">
                                        • Demandez une <strong>attestation de soins</strong> auprès de la mutuelle<br>
                                        • Si le poste ne peut pas traiter, orientation vers un centre de santé<br>
                                        • Présentez vos références au gerant pour obtenir une <strong>lettre de
                                            garantie</strong><br>
                                        • Pour les médicaments : obtenez un <strong>bon de pharmacie</strong> si nécessaire
                                    </div>
                                </div>

                                <div class="parcours-step">
                                    <div class="step-number">2</div>
                                    <div class="step-title">Hôpital régional ou départemental</div>
                                    <div class="step-content">
                                        • Référence obligatoire d'un centre de santé<br>
                                        • Présentez-vous au gerant de l'hôpital avec :<br>
                                        &nbsp;&nbsp;- Votre carnet CMU<br>
                                        &nbsp;&nbsp;- Les références de transfert du médecin<br>
                                        • Obtenez votre <strong>lettre de garantie</strong><br>
                                        • Pour les médicaments : demandez un <strong>bon de pharmacie</strong> au point
                                        focal
                                    </div>
                                </div>

                                <div class="info-alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 8h.01" />
                                        <path d="M11 12h1v4h1" />
                                    </svg>
                                    <div>
                                        <strong>Important :</strong> Le bon de pharmacie n'est valide que dans les
                                        pharmacies conventionnées. Chaque structure dispose d'un point focal (représentant
                                        de la mutuelle) pour vous accompagner.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contacts utiles -->
                        <div class="section-card" id="contacts">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="32" height="32"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    Contacts utiles
                                </h2>
                            </div>
                            <div class="section-body">
                                <p style="color: var(--text-medium); margin-bottom: 2rem;">
                                    Les numéros de téléphone du gérant et du président figurent dans votre carnet CMU. Voici
                                    leurs rôles :
                                </p>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="contact-card">
                                            <div class="contact-avatar">G</div>
                                            <div class="contact-name">La Gérante</div>
                                            <div class="contact-role">Gestion quotidienne</div>
                                            <div
                                                style="color: var(--text-medium); font-size: 0.875rem; margin-bottom: 1rem;">
                                                • Délivre les attestations de soins<br>
                                                • Délivre les bons de pharmacie<br>
                                                • Gère les inscriptions
                                            </div>
                                            <div href="tel:+221771234568" class="contact-phone">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16"
                                                    height="16" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M5 4h4l2 5l-2.5 1.5a11 11 0 005 5l1.5-2.5l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2" />
                                                </svg>
                                                +221 77 649 65 22
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <div class="contact-card">
                                            <div class="contact-avatar">P</div>
                                            <div class="contact-name">Le Président</div>
                                            <div class="contact-role">Résolution de problèmes</div>
                                            <div
                                                style="color: var(--text-medium); font-size: 0.875rem; margin-bottom: 1rem;">
                                                • Intervient en cas de problème<br>
                                                • Communique les nouvelles décisions<br>
                                                • Liaison avec les instances
                                            </div>
                                            <div href="tel:+221771234568" class="contact-phone">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16"
                                                    height="16" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M5 4h4l2 5l-2.5 1.5a11 11 0 005 5l1.5-2.5l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2" />
                                                </svg>
                                                +221 77 649 65 22
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="success-alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M5 12l5 5l10-10" />
                                    </svg>
                                    <div>
                                        <strong>Bureau de la mutuelle :</strong> Composé d'un président, vice-président,
                                        secrétaire général et son adjoint, une gérante et un point focal départemental.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ -->
                        <div class="section-card" id="faq">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="32" height="32"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <circle cx="12" cy="12" r="9" />
                                        <line x1="9" y1="9" x2="9.01" y2="9" />
                                        <line x1="15" y1="9" x2="15.01" y2="9" />
                                        <path d="M8 13a4 4 0 108 0m0 0H8" />
                                    </svg>
                                    Questions fréquentes
                                </h2>
                            </div>
                            <div class="section-body">
                                <div class="faq-item">
                                    <button class="faq-question" onclick="toggleFaq(this)">
                                        Combien de temps dure la période d'observation ?
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20"
                                            height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none">
                                            <polyline points="6 9 12 15 18 9"></polyline>
                                        </svg>
                                    </button>
                                    <div class="faq-answer">
                                        La période d'observation est de 2 mois à partir de votre adhésion. Pendant cette
                                        période, vous ne pouvez pas encore bénéficier des prestations de la CMU.
                                    </div>
                                </div>

                                <div class="faq-item">
                                    <button class="faq-question" onclick="toggleFaq(this)">
                                        Puis-je adhérer plusieurs fois à la CMU ?
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20"
                                            height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none">
                                            <polyline points="6 9 12 15 18 9"></polyline>
                                        </svg>
                                    </button>
                                    <div class="faq-answer">
                                        Non, l'adhésion à la CMU est unique et ne se fait qu'une seule fois. Une fois
                                        adhérent, vous devez simplement renouveler vos cotisations pour maintenir vos
                                        droits.
                                    </div>
                                </div>

                                <div class="faq-item">
                                    <button class="faq-question" onclick="toggleFaq(this)">
                                        Que faire si ma pharmacie habituelle n'est pas conventionnée ?
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20"
                                            height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none">
                                            <polyline points="6 9 12 15 18 9"></polyline>
                                        </svg>
                                    </button>
                                    <div class="faq-answer">
                                        Le bon de pharmacie n'est valide que dans les pharmacies conventionnées. Vous
                                        devez
                                        vous rendre dans une pharmacie partenaire de la CMU pour bénéficier de la prise
                                        en
                                        charge.
                                    </div>
                                </div>

                                <div class="faq-item">
                                    <button class="faq-question" onclick="toggleFaq(this)">
                                        Puis-je aller directement à l'hôpital sans passer par un centre de santé ?
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20"
                                            height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none">
                                            <polyline points="6 9 12 15 18 9"></polyline>
                                        </svg>
                                    </button>
                                    <div class="faq-answer">
                                        Non, le parcours de soins doit être respecté. Vous devez d'abord consulter dans
                                        un
                                        poste ou centre de santé qui vous orientera vers l'hôpital si nécessaire avec
                                        une
                                        référence médicale.
                                    </div>
                                </div>

                                <div class="faq-item">
                                    <button class="faq-question" onclick="toggleFaq(this)">
                                        Que se passe-t-il si j'oublie de renouveler ma cotisation ?
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20"
                                            height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none">
                                            <polyline points="6 9 12 15 18 9"></polyline>
                                        </svg>
                                    </button>
                                    <div class="faq-answer">
                                        Si vous oubliez de renouveler votre cotisation avant l'échéance (anniversaire de
                                        votre inscription), vos droits aux prestations seront suspendus jusqu'au
                                        paiement de
                                        la cotisation.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.composants.footer')
    </div>

    <script>
        function toggleFaq(button) {
            const answer = button.nextElementSibling;
            const icon = button.querySelector('.icon');

            if (answer.classList.contains('show')) {
                answer.classList.remove('show');
                icon.style.transform = 'rotate(0deg)';
            } else {
                // Fermer toutes les autres FAQ
                document.querySelectorAll('.faq-answer.show').forEach(item => {
                    item.classList.remove('show');
                });
                document.querySelectorAll('.faq-question .icon').forEach(item => {
                    item.style.transform = 'rotate(0deg)';
                });

                // Ouvrir la FAQ cliquée
                answer.classList.add('show');
                icon.style.transform = 'rotate(180deg)';
            }
        }

        // Navigation fluide
        document.querySelectorAll('.quick-nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);

                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Mise en surbrillance de la section active
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('.section-card');
            const navLinks = document.querySelectorAll('.quick-nav-link');

            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollY >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
    </script>

    <style>
        .quick-nav-link.active {
            background: var(--primary-light);
            color: var(--primary);
            transform: translateX(0.25rem);
        }

        .faq-question .icon {
            transition: transform 0.3s ease;
        }
    </style>
@endsection
