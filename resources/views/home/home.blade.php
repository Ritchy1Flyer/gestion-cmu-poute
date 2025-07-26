<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>{{ config('app.name', 'CMU Numérique') }}</title>
    <!-- CSS files -->

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.3.2/dist/css/tabler.min.css" /> --}}
    <style>
        @import url('https://rsms.me/inter/inter.css');

        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
            --primary: #2fb344;
            --primary-light: rgba(47, 179, 68, 0.1);
            --primary-dark: #1e7e34;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }

        .hero-section {
            background: linear-gradient(135deg, rgba(47, 179, 68, 0.4) 0%, rgba(30, 126, 52, 0.4) 100%),
                url({{ asset('images/home/womwn.jpg') }}) center/cover;
            min-height: 100vh;
            position: relative;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 1rem;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(47, 179, 68, 0.15);
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .text-primary {
            color: var(--primary) !important;
        }

        .hero-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stats-section {
            background: linear-gradient(135deg, var(--primary-light) 0%, rgba(47, 179, 68, 0.05) 100%);
        }

        .stat-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
            border: none;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            display: block;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #6c757d;
            font-weight: 500;
        }

        .main-title {
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .subtitle {
            font-size: 1.8rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 1.5rem;
            display: block;
        }
    </style>
</head>

<body class="d-flex flex-column">
    <!-- Hero Section -->
    <div class="hero-section d-flex align-items-center">
        <div class="container" style="position: relative; z-index: 2;">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="mb-4">
                        <h1 class="display-4 text-white fw-bold main-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg me-3" width="48"
                                height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M9 12l2 2l4 -4" />
                                <path d="M21 12c-1 0 -3 -1 -3 -3s2 -3 3 -3s3 1 3 3s-2 3 -3 3" />
                                <path d="M21 6l-2 -2l-2 2" />
                                <path d="M3 19h18" />
                            </svg>
                            <br>
                            BIENVENUE SUR L'ESPACE
                            <br>
                            CMU NUMÉRIQUE DE POUT
                        </h1>
                        <h2 class="subtitle">
                            JAPPO SAKOU WEER
                            <br>
                            <small style="font-size: 0.8em; opacity: 0.8;">(Ensemble pour une meilleure santé)</small>
                        </h2>
                        <p class="lead text-white mb-4">
                            Plateforme de gestion de la Couverture Maladie Universelle.<br>
                            Gérez vos carnets, prestations et cotisations en toute simplicité.
                        </p>
                    </div>
                    <!-- Boutons d'action principaux -->
                    <div class="card hero-card card-lg shadow-lg">
                        <div class="card-body p-5">
                            <h3 class="card-title mb-4 text-primary text-center">Accédez à votre espace CMU</h3>
                            <div class="row mb-4">
                                <div class="col-12 d-flex justify-content-center">
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-login-2">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M9 8v-2a2 2 0 0 1 2 -2h7a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2" />
                                            <path d="M3 12h13l-3 -3" />
                                            <path d="M13 15l3 -3" />
                                        </svg>
                                        Se connecter
                                    </a>
                                </div>
                            </div>
                            <!-- Lien mot de passe oublié -->
                            <div class="text-center">
                                <a href="{{ route('password.request') }}" class="text-muted text-decoration-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <rect x="3" y="11" width="18" height="11" rx="2"
                                            ry="2" />
                                        <circle cx="12" cy="16" r="1" />
                                        <path d="M7 11v-4a5 5 0 0 1 10 0v4" />
                                    </svg>
                                    Mot de passe oublié ?
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Libs JS -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.3.2/dist/js/tabler.min.js"></script> --}}
    <script>
        // Smooth scrolling pour les liens d'ancrage
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>
