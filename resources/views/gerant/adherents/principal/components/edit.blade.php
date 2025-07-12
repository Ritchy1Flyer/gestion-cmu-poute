@extends('layouts.default-dasbord')
@section('title', 'Modifier l\'Adhérent')
@section('contenu')

    <div class="page-wrapper">
        <!-- Header moderne et épuré -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle text-muted">
                            ADHÉRENT
                        </div>
                        <h2 class="page-title">
                            {{ $adherent->user->nom }} {{ $adherent->user->prenom }}
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <button type="submit" form="update-form" class="btn btn-success">
                                <i class="ti ti-device-floppy me-1"></i>
                                Modifier
                            </button>
                            <a href="{{ route('gerant.adherants.index') }}" class="btn btn-outline-secondary">
                                Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <!-- Messages d'alerte -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <i class="ti ti-alert-circle icon alert-icon"></i>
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
                                <i class="ti ti-check icon alert-icon"></i>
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
                                <i class="ti ti-x icon alert-icon"></i>
                            </div>
                            <div>
                                <h4 class="alert-title">Erreur !</h4>
                                <div class="text-muted">{{ session('error') }}</div>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                <form id="update-form" action="{{ route('gerant.adherants.update', $adherent->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Layout en 2 colonnes comme l'image de référence -->
                    <div class="row row-cards">
                        <!-- Colonne gauche : Informations personnelles -->
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Informations personnelles</h3>
                                </div>
                                <div class="card-body">
                                    <!-- Photo de profil en haut -->
                                    <div class="row mb-4">
                                        <div class="col-auto">
                                            @if ($adherent->photoProfil)
                                                <span class="avatar avatar-xl"
                                                    style="background-image: url({{ Storage::url($adherent->photoProfil) }})"></span>
                                            @else
                                                <span class="avatar avatar-xl">
                                                    <i class="ti ti-user"></i>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col">
                                            <div class="mb-2">
                                                <label class="form-label">Photo de profil</label>
                                                <input type="file"
                                                    class="form-control @error('photoProfil') is-invalid @enderror"
                                                    name="photoProfil" accept="image/jpeg,image/png,image/jpg">
                                                <small class="form-hint">Formats acceptés: JPEG, PNG, JPG. Max 4MB.</small>
                                                @error('photoProfil')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Informations de base -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">Nom :</label>
                                                <input type="text"
                                                    class="form-control @error('nom') is-invalid @enderror" name="nom"
                                                    value="{{ old('nom', $adherent->user->nom) }}" required>
                                                @error('nom')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">Prénom :</label>
                                                <input type="text"
                                                    class="form-control @error('prenom') is-invalid @enderror"
                                                    name="prenom" value="{{ old('prenom', $adherent->user->prenom) }}"
                                                    required>
                                                @error('prenom')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">Email :</label>
                                                <input type="email"
                                                    class="form-control @error('email') is-invalid @enderror" name="email"
                                                    value="{{ old('email', $adherent->user->email) }}" required>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">Téléphone :</label>
                                                <input type="tel"
                                                    class="form-control @error('telephone') is-invalid @enderror"
                                                    name="telephone"
                                                    value="{{ old('telephone', $adherent->user->telephone) }}" required>
                                                @error('telephone')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label required">Adresse :</label>
                                        <textarea class="form-control @error('adresse') is-invalid @enderror" name="adresse" rows="2" maxlength="100"
                                            required>{{ old('adresse', $adherent->user->adresse) }}</textarea>
                                        @error('adresse')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">Date de naissance :</label>
                                                <input type="date"
                                                    class="form-control @error('date_naissance') is-invalid @enderror"
                                                    name="date_naissance"
                                                    value="{{ old('date_naissance', $adherent->user->date_naissance?->format('Y-m-d')) }}"
                                                    max="{{ now()->subYears(21)->format('Y-m-d') }}" required>
                                                @error('date_naissance')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label required">Lieu de naissance :</label>
                                                <input type="text"
                                                    class="form-control @error('lieu_naissance') is-invalid @enderror"
                                                    name="lieu_naissance"
                                                    value="{{ old('lieu_naissance', $adherent->lieu_naissance) }}"
                                                    maxlength="30" required>
                                                @error('lieu_naissance')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Colonne droite : Informations du compte -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Informations du compte</h3>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Type de carnet</label>
                                        <div class="mb-2">
                                            <span
                                                class="badge bg-primary fs-6">{{ $adherent->carnet->type_carnet ?? 'N/A' }}</span>
                                        </div>
                                        <select class="form-select @error('type_carnet') is-invalid @enderror"
                                            name="type_carnet" required>
                                            <option value="">Sélectionner un type</option>
                                            @foreach ($typeCarnet as $type)
                                                <option value="{{ $type->value }}"
                                                    {{ old('type_carnet', $adherent->carnet->type_carnet ?? '') == $type->value ? 'selected' : '' }}>
                                                    {{ $type->value }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('type_carnet')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Statut</label>
                                        <div>
                                            <span class="badge bg-success">Actif</span>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Numéro CNI</label>
                                        <div class="form-control-plaintext">{{ $adherent->numCni }}</div>
                                        <small class="text-muted">Non modifiable</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Code bénéficiaire</label>
                                        <div class="form-control-plaintext">
                                            {{ $adherent->beneficiaire->code_beneficiaire ?? 'N/A' }}</div>
                                        <small class="text-muted">Non modifiable</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Inscription</label>
                                        <div class="form-control-plaintext">
                                            {{ $adherent->created_at?->format('d/m/Y à H:i') ?? 'N/A' }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Dernière connexion</label>
                                        <div class="form-control-plaintext">
                                            {{ $adherent->user->last_login_at?->format('d/m/Y à H:i') ?? 'Jamais' }}</div>
                                    </div>

                                    <!-- Actions rapides -->
                                    <div class="mt-4">
                                        <a href="{{ route('gerant.adherants.show', $adherent->id) }}"
                                            class="btn btn-outline-info w-100 mb-2">
                                            <i class="ti ti-eye me-1"></i>
                                            Voir le profil complet
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Carte d'avertissement -->
                            <div class="card mt-3">
                                <div class="card-body">
                                    <div class="d-flex align-items-center text-warning">
                                        <i class="ti ti-alert-triangle me-2"></i>
                                        <div>
                                            <div class="fw-bold">Attention</div>
                                            <div class="text-muted small">
                                                • Email modifié = nouvelle vérification<br>
                                                • CNI et code non modifiables<br>
                                                • Changements immédiats
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @include('layouts.composants.footer')
    </div>

    @push('styles')
        <style>
            .page-pretitle {
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                line-height: 1.5;
                color: #6c757d;
            }

            .page-title {
                font-size: 1.75rem;
                font-weight: 600;
                line-height: 1.25;
                color: #1e293b;
                margin: 0;
            }

            .card {
                border: 1px solid #e2e8f0;
                border-radius: 0.5rem;
                box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            }

            .card-header {
                background-color: #fff;
                border-bottom: 1px solid #e2e8f0;
                padding: 1rem 1.5rem;
            }

            .card-title {
                font-size: 1.125rem;
                font-weight: 600;
                color: #1e293b;
                margin: 0;
            }

            .card-body {
                padding: 1.5rem;
            }

            .form-label {
                font-weight: 500;
                color: #374151;
                margin-bottom: 0.5rem;
            }

            .form-label.required::after {
                content: " *";
                color: #ef4444;
            }

            .form-control,
            .form-select {
                border: 1px solid #d1d5db;
                border-radius: 0.375rem;
                padding: 0.5rem 0.75rem;
                font-size: 0.875rem;
            }

            .form-control:focus,
            .form-select:focus {
                border-color: #3b82f6;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            }

            .form-control-plaintext {
                padding: 0.5rem 0;
                font-weight: 500;
                color: #1e293b;
            }

            .btn {
                border-radius: 0.375rem;
                font-weight: 500;
                padding: 0.5rem 1rem;
            }

            .btn-success {
                background-color: #10b981;
                border-color: #10b981;
            }

            .btn-success:hover {
                background-color: #059669;
                border-color: #059669;
            }

            .btn-outline-secondary {
                color: #6b7280;
                border-color: #d1d5db;
            }

            .btn-outline-secondary:hover {
                background-color: #f9fafb;
                color: #374151;
            }

            .btn-outline-info {
                color: #0ea5e9;
                border-color: #0ea5e9;
            }

            .btn-outline-info:hover {
                background-color: #0ea5e9;
                color: white;
            }

            .badge {
                font-size: 0.75rem;
                font-weight: 500;
                padding: 0.25rem 0.5rem;
                border-radius: 0.25rem;
            }

            .bg-primary {
                background-color: #3b82f6 !important;
            }

            .bg-success {
                background-color: #10b981 !important;
            }

            .avatar {
                border: 2px solid #e5e7eb;
            }

            .alert {
                border-radius: 0.5rem;
                border: none;
            }

            .alert-icon {
                width: 1.5rem;
                height: 1.5rem;
                margin-right: 0.75rem;
                margin-top: 0.125rem;
            }

            .text-warning {
                color: #f59e0b !important;
            }

            .text-muted {
                color: #6b7280 !important;
            }

            .small {
                font-size: 0.875rem;
            }

            .row-cards>.col-md-4 .card {
                height: fit-content;
            }

            @media (min-width: 768px) {
                .col-md-4 .card:first-child {
                    position: sticky;
                    top: 1rem;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Validation date de naissance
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
                        } else {
                            this.setCustomValidity('');
                            this.classList.remove('is-invalid');
                        }
                    });
                }

                // Validation taille fichier
                const fileInput = document.querySelector('input[name="photoProfil"]');
                if (fileInput) {
                    fileInput.addEventListener('change', function() {
                        const file = this.files[0];
                        if (file && file.size > 4048 * 1024) {
                            alert('La taille du fichier ne doit pas dépasser 4 MB');
                            this.value = '';
                            this.classList.add('is-invalid');
                        } else {
                            this.classList.remove('is-invalid');
                        }
                    });
                }

                // Formatage téléphone
                const phoneInput = document.querySelector('input[name="telephone"]');
                if (phoneInput) {
                    phoneInput.addEventListener('input', function() {
                        let value = this.value.replace(/[^\d+\s-]/g, '');
                        if (value.length > 20) {
                            value = value.substring(0, 20);
                        }
                        this.value = value;
                    });
                }

                // Confirmation modification email
                const form = document.querySelector('#update-form');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        const emailInput = document.querySelector('input[name="email"]');
                        const originalEmail = '{{ $adherent->user->email }}';

                        if (emailInput.value !== originalEmail) {
                            if (!confirm(
                                    'Email modifié. L\'adhérent devra vérifier sa nouvelle adresse. Continuer ?'
                                    )) {
                                e.preventDefault();
                            }
                        }
                    });
                }
            });
        </script>
    @endpush

@endsection
