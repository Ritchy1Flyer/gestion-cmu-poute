<!doctype html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />

    <title>Se Connecter</title>

    <!-- BEGIN CUSTOM FONT -->
    <style>
        @import url('https://rsms.me/inter/inter.css');
    </style>
    <!-- END CUSTOM FONT -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body>
        <div class="page page-center">
            <div class="container container-tight py-4">
                <div class="text-center mb-4">
                    {{-- logo cmu --}}
                 <a href="." aria-label="Tabler" class="navbar-brand navbar-brand-autodark">
                    <img src="{{asset('images/logo-cmu.png')}}" alt="logo-cmu" class="navbar-brand-image">
                    </a>
                </div>

                <div class="card card-md">
                    <div class="card-body">
                        <h2 class="h2 text-center mb-4">Connectez-vous à votre compte</h2>

                        <form action="{{route('login')}}" method="POST" id="loginForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Adresse Email</label>
                                <input type="email" name="email" class="form-control" placeholder="vous@email.com" autocomplete="off" required>
                                @error('email')
                                     <p>{{$message}}</p>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label class="form-label">
                                   Mot de passe
                                    <span class="form-label-description">
                                        <a href="#">J'ai oublié mon mot de passe</a>
                                    </span>
                                </label>
                                <div class="input-group input-group-flat">
                                    <input type="password" name="password" class="form-control" placeholder="Votre mot de passe" autocomplete="off" required>
                                    @error('password')
                                        {{$message}}
                                    @enderror
                                    <span class="input-group-text">
                                        <a href="#" class="link-secondary" title="Show password" data-bs-toggle="tooltip" >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="icon icon-1" >
                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                <path
                                                    d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                            </svg>
                                        </a>
                                    </span>

                                </div>

                            </div>
                            <div class="mb-2">
                                <label class="form-check">
                                    <input type="checkbox" class="form-check-input" />
                                    <span class="form-check-label">Se souvenir de moi sur cet appareil</span>
                                </label>
                            </div>

                            <div class="form-footer">
                                <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                            </div>
                        </form>
                    </div>                   
                </div>
            </div>
        </div>

        <div class="settings">
            <a href="#" class="btn btn-floating btn-icon btn-primary" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasSettings" aria-controls="offcanvasSettings" aria-label="Theme Builder">
                <!-- Download SVG icon from http://tabler.io/icons/icon/brush -->
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-1">
                    <path d="M3 21v-4a4 4 0 1 1 4 4h-4" />
                    <path d="M21 3a16 16 0 0 0 -12.8 10.2" />
                    <path d="M21 3a16 16 0 0 1 -10.2 12.8" />
                    <path d="M10.6 9a9 9 0 0 1 4.4 4.4" />
                </svg>
            </a>

            <form class="offcanvas offcanvas-start offcanvas-narrow" tabindex="-1" id="offcanvasSettings">
                <div class="offcanvas-header">
                    <h2 class="offcanvas-title">Générateur de thème</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column">
                    <div>
                        <div class="mb-4">
                            <label class="form-label">Mode de couleur</label>
                            <p class="form-hint">Choisissez le mode de couleur pour votre application.</p>

                            <label class="form-check">
                                <div class="form-selectgroup-item">
                                    <input type="radio" name="theme" value="light" class="form-check-input" checked />
                                    <div class="form-check-label">Clair</div>
                                </div>
                            </label>

                            <label class="form-check">
                                <div class="form-selectgroup-item">
                                    <input type="radio" name="theme" value="dark" class="form-check-input" />
                                    <div class="form-check-label">Sombre</div>
                                </div>
                            </label>

                        </div>

                        <div class="mb-4">
                            <label class="form-label">Schéma de couleurs</label>
                            <p class="form-hint"> Le mode de couleur parfait pour votre application.</p>

                            <div class="row g-2">

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="blue"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-blue"></span>
                                    </label>
                                </div>

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="azure"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-azure"></span>
                                    </label>
                                </div>

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="indigo"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-indigo"></span>
                                    </label>
                                </div>

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="purple"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-purple"></span>
                                    </label>
                                </div>

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="pink"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-pink"></span>
                                    </label>
                                </div>

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="red"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-red"></span>
                                    </label>
                                </div>

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="orange"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-orange"></span>
                                    </label>
                                </div>

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="yellow"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-yellow"></span>
                                    </label>
                                </div>

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="lime"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-lime"></span>
                                    </label>
                                </div>

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="green"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-green"></span>
                                    </label>
                                </div>

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="teal"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-teal"></span>
                                    </label>
                                </div>

                                <div class="col-auto">
                                    <label class="form-colorinput">
                                        <input name="theme-primary" type="radio" value="cyan"
                                            class="form-colorinput-input" />
                                        <span class="form-colorinput-color bg-cyan"></span>
                                    </label>
                                </div>

                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Famille de polices</label>
                            <p class="form-hint">Choisissez la famille de polices qui convient à votre application.</p>

                            <div>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-font" value="sans-serif" class="form-check-input"
                                            checked />
                                        <div class="form-check-label">Sans-serif</div>
                                    </div>
                                </label>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-font" value="serif" class="form-check-input" />
                                        <div class="form-check-label">Serif</div>
                                    </div>
                                </label>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-font" value="monospace" class="form-check-input" />
                                        <div class="form-check-label">Monospace</div>
                                    </div>
                                </label>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-font" value="comic" class="form-check-input" />
                                        <div class="form-check-label">Comic</div>
                                    </div>
                                </label>

                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Theme de base</label>
                            <p class="form-hint">Choisissez la nuance de gris pour votre application.</p>

                            <div>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-base" value="slate" class="form-check-input" />
                                        <div class="form-check-label">Slate</div>
                                    </div>
                                </label>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-base" value="gray" class="form-check-input"
                                            checked />
                                        <div class="form-check-label">Gris</div>
                                    </div>
                                </label>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-base" value="zinc" class="form-check-input" />
                                        <div class="form-check-label">Zinc</div>
                                    </div>
                                </label>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-base" value="neutral" class="form-check-input" />
                                        <div class="form-check-label">Neutral</div>
                                    </div>
                                </label>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-base" value="stone" class="form-check-input" />
                                        <div class="form-check-label">Stone</div>
                                    </div>
                                </label>

                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Rayon des coins</label>
                            <p class="form-hint">
                                Choisissez le facteur du rayon de bordure pour votre application.
                            </p>

                            <div>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-radius" value="0" class="form-check-input" />
                                        <div class="form-check-label">0</div>
                                    </div>
                                </label>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-radius" value="0.5" class="form-check-input" />
                                        <div class="form-check-label">0.5</div>
                                    </div>
                                </label>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-radius" value="1" class="form-check-input"
                                            checked />
                                        <div class="form-check-label">1</div>
                                    </div>
                                </label>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-radius" value="1.5" class="form-check-input" />
                                        <div class="form-check-label">1.5</div>
                                    </div>
                                </label>

                                <label class="form-check">
                                    <div class="form-selectgroup-item">
                                        <input type="radio" name="theme-radius" value="2" class="form-check-input" />
                                        <div class="form-check-label">2</div>
                                    </div>
                                </label>

                            </div>
                        </div>
                    </div>

                    <div class="mt-auto space-y">
                        <button type="button" class="btn w-100" id="reset-changes">
                            <!-- Download SVG icon from http://tabler.io/icons/icon/rotate -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-1">
                                <path d="M19.95 11a8 8 0 1 0 -.5 4m.5 5v-5h-5" />
                            </svg>
                            Réinitialiser les modifications
                        </button>
                        <a href="#" class="btn btn-primary w-100" data-bs-dismiss="offcanvas">
                            <!-- Download SVG icon from http://tabler.io/icons/icon/settings -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-1">
                                <path
                                    d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                                <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                            </svg>
                            Enregistrer les paramètres
                        </a>
                    </div>

                </div>
            </form>
        </div>


        <!-- BEGIN PAGE SCRIPTS -->
        <script>
            function togglePasswordVisibility() {
                var passwordInput = document.getElementById('password');
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                } else {
                    passwordInput.type = 'password';
                }
            }
        </script>
        
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var themeConfig = {
                    theme: "light",
                    "theme-base": "gray",
                    "theme-font": "sans-serif",
                    "theme-primary": "blue",
                    "theme-radius": "1",
                }

                var url = new URL(window.location)
                var form = document.getElementById("offcanvasSettings")
                var resetButton = document.getElementById("reset-changes")

                var checkItems = function () {
                    for (var key in themeConfig) {
                        var value = window.localStorage["tabler-" + key] || themeConfig[key]

                        if (!!value) {
                            var radios = form.querySelectorAll(`[name="${key}"]`)

                            if (!!radios) {
                                radios.forEach((radio) => {
                                    radio.checked = radio.value === value
                                })
                            }
                        }
                    }
                }

                form.addEventListener("change", function (event) {
                    var target = event.target,
                        name = target.name,
                        value = target.value

                    for (var key in themeConfig) {
                        if (name === key) {
                            document.documentElement.setAttribute("data-bs-" + key, value)
                            window.localStorage.setItem("tabler-" + key, value)
                            url.searchParams.set(key, value)
                        }
                    }

                    window.history.pushState({}, "", url)
                })

                resetButton.addEventListener("click", function () {
                    for (var key in themeConfig) {
                        var value = themeConfig[key]
                        document.documentElement.removeAttribute("data-bs-" + key)
                        window.localStorage.removeItem("tabler-" + key)
                        url.searchParams.delete(key)
                    }

                    checkItems()

                    window.history.pushState({}, "", url)
                })

                checkItems()
            })
        </script>
        <!-- END PAGE SCRIPTS -->
    </body>

</html>