@extends('layouts.default-dasbord')

@section('title', 'Créer un Adhérent')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Créer un nouvel adhérent</h2>
                        <div class="text-muted mt-1">Ajouter un adhérent au système</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <circle cx="12" cy="12" r="9" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="alert-title">Erreurs de validation :</h4>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l5 5l10 -10" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="alert-title">Succès !</h4>
                                <div class="text-muted">{{ session('success') }}</div>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <circle cx="12" cy="12" r="9" />
                                    <line x1="15" y1="9" x2="9" y2="15" />
                                    <line x1="9" y1="9" x2="15" y2="15" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="alert-title">Erreur !</h4>
                                <div class="text-muted">{{ session('error') }}</div>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <div class="row row-deck row-cards">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations de l'adhérent</h3>
                            </div>
                            <div class="card-body">
                                <!-- Informations importantes -->
                                <div class="alert alert-success mb-4">
                                    <div class="d-flex">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <circle cx="12" cy="12" r="9" />
                                                <line x1="12" y1="8" x2="12.01" y2="8" />
                                                <polyline points="11,12 12,12 12,16 13,16" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="alert-title">Informations importantes</h4>
                                            <div class="text-muted">
                                                <ul class="mb-0">
                                                    <li>Un numéro de carnet sera automatiquement généré</li>
                                                    <li>Un code bénéficiaire unique sera attribué</li>
                                                    <li>L'adhérent recevra ses identifiants par email s'il en dispose une
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <form action="{{ route('gerant.adherants.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <!-- Première ligne : Nom et Prénom -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">
                                                    <span class="text-danger">*</span> Nom
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <circle cx="12" cy="7" r="4" />
                                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                        </svg>
                                                    </span>
                                                    <input type="text"
                                                        class="form-control @error('nom') is-invalid @enderror"
                                                        name="nom" value="{{ old('nom') }}"
                                                        placeholder="Entrez le nom" maxlength="255" required>
                                                </div>
                                                @error('nom')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">
                                                    <span class="text-danger">*</span> Prénom
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <circle cx="12" cy="7" r="4" />
                                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                        </svg>
                                                    </span>
                                                    <input type="text"
                                                        class="form-control @error('prenom') is-invalid @enderror"
                                                        name="prenom" value="{{ old('prenom') }}"
                                                        placeholder="Entrez le prénom" maxlength="255" required>
                                                </div>
                                                @error('prenom')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Deuxième ligne : Email et Téléphone -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    <span class="text-danger">*</span> Email
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <rect x="3" y="5" width="18" height="14"
                                                                rx="2" />
                                                            <polyline points="3,7 12,13 21,7" />
                                                        </svg>
                                                    </span>
                                                    <input type="email"
                                                        class="form-control @error('email') is-invalid @enderror"
                                                        name="email" value="{{ old('email') }}"
                                                        placeholder="exemple@email.com">
                                                </div>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">
                                                    <span class="text-danger">*</span> Téléphone
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path
                                                                d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                                        </svg>
                                                    </span>
                                                    <input type="tel"
                                                        class="form-control @error('telephone') is-invalid @enderror"
                                                        name="telephone" value="{{ old('telephone') }}"
                                                        placeholder="+221 XX XXX XX XX" maxlength="20" required>
                                                </div>
                                                @error('telephone')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Troisième ligne : Date de naissance et Lieu de naissance -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">
                                                    <span class="text-danger">*</span> Date de naissance
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <rect x="4" y="5" width="16" height="16"
                                                                rx="2" />
                                                            <line x1="16" y1="3" x2="16"
                                                                y2="7" />
                                                            <line x1="8" y1="3" x2="8"
                                                                y2="7" />
                                                            <line x1="4" y1="11" x2="20"
                                                                y2="11" />
                                                        </svg>
                                                    </span>
                                                    <input type="date"
                                                        class="form-control @error('date_naissance') is-invalid @enderror"
                                                        name="date_naissance" value="{{ old('date_naissance') }}"
                                                        max="{{ now()->subYears(21)->format('Y-m-d') }}" required>
                                                </div>
                                                <small class="form-hint text-muted">L'adhérent doit avoir au moins 21
                                                    ans</small>
                                                @error('date_naissance')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">
                                                    <span class="text-danger">*</span> Lieu de naissance
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <circle cx="12" cy="11" r="3" />
                                                            <path
                                                                d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" />
                                                        </svg>
                                                    </span>
                                                    <input type="text"
                                                        class="form-control @error('lieu_naissance') is-invalid @enderror"
                                                        name="lieu_naissance" value="{{ old('lieu_naissance') }}"
                                                        placeholder="Ville de naissance" maxlength="30" required>
                                                </div>
                                                @error('lieu_naissance')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Quatrième ligne : Numéro CNI et Type de carnet -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">
                                                    <span class="text-danger">*</span> Numéro CNI
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <rect x="3" y="4" width="18" height="16"
                                                                rx="3" />
                                                            <circle cx="9" cy="10" r="2" />
                                                            <path d="M15 8l2 0" />
                                                            <path d="M15 12l2 0" />
                                                            <path d="M7 16l10 0" />
                                                        </svg>
                                                    </span>
                                                    <input type="text"
                                                        class="form-control @error('numCni') is-invalid @enderror"
                                                        name="numCni" value="{{ old('numCni') }}"
                                                        placeholder="1234567890123" maxlength="13" required>
                                                </div>
                                                <small class="form-hint text-muted">13 caractères maximum</small>
                                                @error('numCni')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">
                                                    <span class="text-danger">*</span> Type de carnet
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <rect x="3" y="5" width="18" height="14"
                                                                rx="3" />
                                                            <circle cx="12" cy="12" r="2" />
                                                            <path d="M12 10v4h4" />
                                                        </svg>
                                                    </span>
                                                    <select class="form-select @error('type_carnet') is-invalid @enderror"
                                                        name="type_carnet" required>
                                                        <option value="">Sélectionner un type de carnet</option>
                                                        @foreach ($typeCarnet as $type)
                                                            <option value="{{ $type->value }}"
                                                                {{ old('type_carnet') == $type->value ? 'selected' : '' }}>
                                                                {{ $type->value }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('type_carnet')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Adresse -->
                                    <div class="mb-3">
                                        <label class="form-label required">
                                            <span class="text-danger">*</span> Adresse
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M3 21l18 0" />
                                                    <path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16" />
                                                    <path d="M9 9l0 .01" />
                                                    <path d="M15 9l0 .01" />
                                                    <path d="M9 12l0 .01" />
                                                    <path d="M15 12l0 .01" />
                                                    <path d="M9 15l0 .01" />
                                                    <path d="M15 15l0 .01" />
                                                </svg>
                                            </span>
                                            <textarea class="form-control @error('adresse') is-invalid @enderror" name="adresse" rows="3"
                                                placeholder="Adresse complète de résidence" maxlength="100" required>{{ old('adresse') }}</textarea>
                                        </div>
                                        <small class="form-hint text-muted">Maximum 100 caractères</small>
                                        @error('adresse')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Photo de profil -->
                                    <div class="mb-3">
                                        <label class="form-label">Photo de profil</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <circle cx="12" cy="12" r="3" />
                                                    <path
                                                        d="M12 1a4 4 0 0 1 4 4a4 4 0 0 1 -4 4a4 4 0 0 1 -4 -4a4 4 0 0 1 4 -4" />
                                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                </svg>
                                            </span>
                                            <input type="file"
                                                class="form-control @error('photoProfil') is-invalid @enderror"
                                                name="photoProfil" accept="image/jpeg,image/png,image/jpg">
                                        </div>
                                        <small class="form-hint text-muted">Formats acceptés: JPEG, PNG, JPG. Taille
                                            maximum: 4 MB</small>
                                        @error('photoProfil')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Note informative -->
                                    <div class="alert alert-success">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <circle cx="12" cy="12" r="9" />
                                            <line x1="12" y1="8" x2="12.01" y2="8" />
                                            <polyline points="11,12 12,12 12,16 13,16" />
                                        </svg>
                                        <strong>Note :</strong> Un mot de passe temporaire sera généré automatiquement et
                                        envoyé par email à l'adhérent.
                                    </div>

                                    <div class="form-footer">
                                        <button type="submit" class="btn btn-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="5" y1="12" x2="19" y2="12" />
                                            </svg>
                                            Créer l'adhérent
                                        </button>
                                        <a href="{{ route('gerant.adherants.index') }}" class="btn btn-success ms-2">
                                            Annuler
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.composants.footer')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Validation côté client pour la date de naissance (21 ans)
            const dateInput = document.querySelector('input[name="date_naissance"]');
            if (dateInput) {
                dateInput.addEventListener('change', function() {
                    const selectedDate = new Date(this.value);
                    const today = new Date();
                    let age = today.getFullYear() - selectedDate.getFullYear();
                    const monthDiff = today.getMonth() - selectedDate.getMonth();

                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < selectedDate.getDate())) {
                        age--;
                    }

                    if (age < 21) {
                        this.setCustomValidity('L\'adhérent doit avoir au moins 21 ans');
                        this.classList.add('is-invalid');
                        this.parentElement.parentElement.querySelector('.invalid-feedback')?.remove();
                        const feedback = document.createElement('div');
                        feedback.className = 'invalid-feedback';
                        feedback.textContent = 'L\'adhérent doit avoir au moins 21 ans';
                        this.parentElement.parentElement.appendChild(feedback);
                    } else {
                        this.setCustomValidity('');
                        this.classList.remove('is-invalid');
                        this.parentElement.parentElement.querySelector('.invalid-feedback')?.remove();
                    }
                });
            }

            // Validation de la taille du fichier
            const fileInput = document.querySelector('input[name="photoProfil"]');
            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file && file.size > 4048 * 1024) { // 4048 KB
                        alert('La taille du fichier ne doit pas dépasser 4 MB');
                        this.value = '';
                        this.classList.add('is-invalid');
                    } else {
                        this.classList.remove('is-invalid');
                    }
                });
            }

            // Formatage automatique du numéro de téléphone
            const phoneInput = document.querySelector('input[name="telephone"]');
            if (phoneInput) {
                phoneInput.addEventListener('input', function() {
                    // Supprimer tous les caractères non numériques sauf le +
                    let value = this.value.replace(/[^\d+\s-]/g, '');

                    // Limiter à 20 caractères
                    if (value.length > 20) {
                        value = value.substring(0, 20);
                    }

                    this.value = value;
                });
            }

            // Validation du numéro CNI (seulement des chiffres)
            const cniInput = document.querySelector('input[name="numCni"]');
            if (cniInput) {
                cniInput.addEventListener('input', function() {
                    // Supprimer tous les caractères non numériques
                    let value = this.value.replace(/\D/g, '');

                    // Limiter à 13 caractères
                    if (value.length > 13) {
                        value = value.substring(0, 13);
                    }

                    this.value = value;
                });
            }

            // Validation en temps réel des champs requis
            const requiredInputs = document.querySelectorAll(
                'input[required], select[required], textarea[required]');
            requiredInputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value.trim() === '') {
                        this.classList.add('is-invalid');
                    } else {
                        this.classList.remove('is-invalid');
                    }
                });

                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.classList.remove('is-invalid');
                    }
                });
            });

            // Validation de l'email
            const emailInput = document.querySelector('input[name="email"]');
            if (emailInput) {
                emailInput.addEventListener('blur', function() {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (this.value && !emailRegex.test(this.value)) {
                        this.classList.add('is-invalid');
                    } else if (this.value) {
                        this.classList.remove('is-invalid');
                    }
                });
            }

            // Animation des champs requis
            const labels = document.querySelectorAll('.form-label.required');
            labels.forEach(label => {
                label.style.fontWeight = '600';
            });
        });
    </script>

@endsection
