  <div class="sticky-top">
      <header class="navbar navbar-expand-md sticky-top d-print-none">
          <div class="container-xl">
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
                  aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
              </button>
              <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                  <img src="{{ asset('images/logo-cmu.png') }}" width="110" height="32" alt="logo cmu">
                  {{-- {{ config('app.name', 'Laravel') }} --}}

              </h1>
              <div class="navbar-nav flex-row order-md-last">
                  <div class="nav-item dropdown">
                      <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown"
                          aria-label="Open user menu">
                          <span class="avatar avatar-sm bg-primary text-white">
                              {{ strtoupper(substr(auth()->user()->prenom, 0, 1) . substr(auth()->user()->nom, 0, 1)) }}
                          </span>
                          <div class="d-none d-xl-block ps-2">
                              <div>{{ auth()->user()->nom }} {{ auth()->user()->prenom }}</div>
                              <div class="mt-1 small text-secondary">{{ auth()->user()->profil }}</div>
                          </div>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                          <a href="{{ route('profile.show') }}" class="dropdown-item">Profil</a>
                          <form method="POST" action="{{ route('logout') }}">
                              @csrf
                              <button href="#" class="dropdown-item">Se deconnecter</button>
                          </form>
                      </div>
                  </div>
              </div>
          </div>
      </header>

      <header class="navbar-expand-md ">
          <div class="collapse navbar-collapse" id="navbar-menu">
              <div class="navbar">
                  <div class="container-xl">
                      <ul class="navbar-nav">
                          <li class="nav-item">
                              <a class="nav-link" href="{{ route('accueil.beneficiaire') }}">
                                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                          viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"
                                          class="icon icon-tabler icons-tabler-outline icon-tabler-home">
                                          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                          <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                                          <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                                          <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                                      </svg>
                                  </span>
                                  <span class="nav-link-title">Accueil</span>
                              </a>
                          </li>
                          <li class="nav-item dropdown">
                              <a class="nav-link dropdown-toggle" href="#navbar-help" data-bs-toggle="dropdown"
                                  data-bs-auto-close="outside" role="button" aria-expanded="false">
                                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                          viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"
                                          class="icon icon-tabler icons-tabler-outline icon-tabler-first-aid-kit">
                                          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                          <path d="M8 8v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2" />
                                          <path
                                              d="M4 8m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                          <path d="M10 14h4" />
                                          <path d="M12 12v4" />
                                      </svg>
                                  </span>
                                  <span class="nav-link-title">Pharmacie</span>
                              </a>
                              <div class="dropdown-menu">
                                  <a class="dropdown-item" href="{{ route('pharmacy-requests-users.index') }}">
                                      Mes demandes
                                  </a>
                                  <a class="dropdown-item" href="{{ route('pharmacy-requests-users.create') }}">
                                      Nouvelle demande
                                  </a>
                              </div>
                          </li>
                      </ul>
                  </div>
              </div>
          </div>
      </header>
  </div>
