<!doctype html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />

    <title>CMU-PAGE|CONNEXION
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- BEGIN CUSTOM FONT -->
    <style>
        @import url('https://rsms.me/inter/inter.css');
    </style>
    <!-- END CUSTOM FONT -->
</head>


<body class=" d-flex flex-column bg-white">

    <div class="row g-0 flex-fill">
        <div class="col-12 col-lg-6 col-xl-4 border-top-wide border-primary d-flex flex-column justify-content-center">
            <div class="container container-tight my-5 px-lg-5">
                <div class="text-center mb-4">
                    <a href="." aria-label="Tabler" <a href="." aria-label="Tabler" {{-- logo cmu --}}
                        class="navbar-brand navbar-brand-autodark">
                        <img src="{{ asset('images/logo-cmu.png') }}" alt="logo-cmu" class="navbar-brand-image">
                    </a>
                </div>

                <h2 class="h3 text-center mb-3">
                    Connectez-vous à votre compte
                </h2>

                <form action="{{ route('login') }}" method="POST" id="loginForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Adresse Email</label>
                        <input type="email" name="email" class="form-control" placeholder="vous@email.com"
                            autocomplete="off" required>
                        @error('email')
                            <p>{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">
                            Mot de passe
                            <span class="form-label-description">
                                <a href="{{ route('password.request') }}">J'ai oublié mon mot de passe</a>
                            </span>
                        </label>
                        <div class="input-group input-group-flat">
                            <input type="password" name="password" class="form-control" placeholder="Votre mot de passe"
                                autocomplete="off" required>
                            @error('password')
                                {{ $message }}
                            @enderror
                            <span class="input-group-text">
                                <a href="#" class="link-secondary" title="Show password" data-bs-toggle="tooltip">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                        <path
                                            d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                    </svg>
                                </a>
                            </span>

                        </div>

                    </div>
                    {{-- <div class="mb-2">
                        <label class="form-check">
                            <input type="checkbox" class="form-check-input" />
                            <span class="form-check-label">Se souvenir de moi sur cet appareil</span>
                        </label>
                    </div> --}}

                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-12 col-lg-6 col-xl-8 d-none d-lg-block">
            <!-- Photo -->

            <div class="bg-cover h-100 min-vh-100"
                style="background-image: url('{{ asset('images/finances-us-dollars-and-bitcoins-currency-money-2.jpg') }}')">
            </div>



        </div>
    </div>

</body>

</html>
