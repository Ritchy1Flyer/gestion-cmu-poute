{{-- <div class="modal modal-blur fade" id="modal-users" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title text-success">Nouvel(le) Adhérent(e)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('gerant.beneficiaires.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="carnet_id" value="{{ $carnet->id }}">

                    <!-- Nom et Prénom -->
                    <div class="row mb-3">
                        <div class="col-lg-6">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                                    </svg>
                                </span>
                                <input type="text" name="nom" value="{{ old('nom') }}" class="form-control"
                                    placeholder="Nom" />
                            </div>
                            @error('nom')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-lg-6">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                                    </svg>
                                </span>
                                <input type="text" name="prenom" value="{{ old('prenom') }}" class="form-control"
                                    placeholder="Prénom" />
                            </div>
                            @error('prenom')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date et Lieu de Naissance -->
                    <div class="row mb-3">
                        <div class="col-lg-6">
                            <label class="form-label">Date de Naissance</label>
                            <input type="date" name="date_naissance" class="form-control"
                                value="{{ old('date_naissance') }}" />
                            @error('date_naissance')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Lieu de Naissance</label>
                            <input type="text" name="lieu_naissance" class="form-control"
                                placeholder="Lieu de Naissance" value="{{ old('lieu_naissance') }}" />
                            @error('lieu_naissance')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Adresse -->
                    <div class="row mb-3">
                        <div class="col-lg-12">
                            <label class="form-label">Adresse</label>
                            <input type="text" name="adresse" class="form-control" placeholder="Adresse"
                                value="{{ old('adresse') }}" />
                            @error('adresse')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Email et Photo de Profil -->
                    <div class="row mb-3">
                        <div class="col-lg-8">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                                placeholder="Email" />
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Importer Votre Photo</label>
                            <input type="file" name="photoProfil" class="form-control" />
                            @error('photoProfil')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Informations importantes -->
                    <div class="alert alert-info mt-4">
                        <h4 class="alert-heading">Informations importantes</h4>
                        <ul class="mb-0">
                            <li>Un numéro de carnet sera automatiquement généré.</li>
                            <li>Un code bénéficiaire unique sera attribué.</li>
                            <li>L'adhérent recevra ses identifiants par email.</li>
                        </ul>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                <path d="M19 16h2m-2 -4h2" />
                            </svg>
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .modal-content {
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .modal-header {
        border-bottom: 1px solid #dee2e6;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
    }

    .modal-title {
        font-weight: 600;
    }

    .input-group-text {
        background-color: #f8f9fa;
        border-right: none;
    }

    .form-control {
        border-left: none;
        border-radius: 0 8px 8px 0;
    }

    .form-control:focus {
        border-color: #2fb344;
        box-shadow: 0 0 0 0.25rem rgba(47, 179, 68, 0.25);
    }

    .btn-success {
        background-color: #2fb344;
        border: none;
        border-radius: 8px;
        padding: 8px 20px;
    }

    .btn-success:hover {
        background-color: #279b37;
    }

    .text-danger {
        font-size: 0.875em;
    }

    .alert-info {
        background-color: #f6f6f6;
        border-color: #f8f9f9;
        color: #279b37;
        border-radius: 8px;
        padding: 1rem;
    }

    .alert-heading {
        color: #279b37;
        font-size: 1.1rem;
    }
</style> --}}

<<div class="modal modal-blur fade" id="modal-add-beneficiaire" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouveau Bénéficiaire</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('gerant.beneficiaires.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="carnet_id" value="{{ $carnet->id }}">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label required">Nom</label>
                                <input type="text" name="nom" class="form-control"
                                    placeholder="Nom du bénéficiaire" required />
                                @error('nom')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label required">Prénom</label>
                                <input type="text" name="prenom" class="form-control"
                                    placeholder="Prénom du bénéficiaire" required />
                                @error('prenom')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label required">Email</label>
                                <input type="email" name="email" class="form-control"
                                    placeholder="Email du bénéficiaire" required />
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label ">Téléphone</label>
                                <input type="text" name="telephone" class="form-control"
                                    placeholder="Numéro de téléphone" required />
                                @error('telephone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label required">Adresse</label>
                                <input type="text" name="adresse" class="form-control"
                                    placeholder="Adresse du bénéficiaire" required />
                                @error('adresse')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label required">Date de Naissance</label>
                                <input type="date" name="date_naissance" class="form-control" required />
                                @error('date_naissance')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label required">Lieu de Naissance</label>
                                <input type="text" name="lieu_naissance" class="form-control"
                                    placeholder="Ville de naissance" required />
                                @error('lieu_naissance')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo de Profil (optionnel)</label>
                        <input type="file" name="photoProfil" class="form-control" accept=".jpg,.jpeg,.png" />
                        <small class="form-hint">JPG, PNG - Max 2MB</small>
                        @error('photoProfil')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Date d'Entrée</label>
                        <input type="date" name="date_entree" class="form-control" value="{{ date('Y-m-d') }}"
                            required />
                        @error('date_entree')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary ms-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        Ajouter le Bénéficiaire
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>
