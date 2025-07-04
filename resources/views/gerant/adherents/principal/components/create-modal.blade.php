<div class="modal modal-blur fade" id="modal-create-adherent" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon me-2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <line x1="19" y1="8" x2="19" y2="14"></line>
                        <line x1="22" y1="11" x2="16" y2="11"></line>
                    </svg>
                    Nouvel Adhérent Principal
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('adherants.store') }}" method="POST" enctype="multipart/form-data"
                id="createAdherentForm">
                @csrf
                <div class="modal-body">
                    <!-- Étapes du formulaire -->
                    <div class="steps steps-counter steps-lime mb-4">
                        <a href="#" class="step-item active" data-step="1">
                            <span class="step-counter">1</span>
                            <span class="step-title">Informations personnelles</span>
                        </a>
                        <a href="#" class="step-item" data-step="2">
                            <span class="step-counter">2</span>
                            <span class="step-title">Contact & Documents</span>
                        </a>
                        <a href="#" class="step-item" data-step="3">
                            <span class="step-counter">3</span>
                            <span class="step-title">Compte & Sécurité</span>
                        </a>
                    </div>

                    <!-- Étape 1: Informations personnelles -->
                    <div class="step-content" id="step-1">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Nom</label>
                                    <input type="text" name="nom" class="form-control"
                                        placeholder="Nom de famille" value="{{ old('nom') }}" required>
                                    @error('nom')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Prénom</label>
                                    <input type="text" name="prenom" class="form-control" placeholder="Prénom"
                                        value="{{ old('prenom') }}" required>
                                    @error('prenom')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Date de naissance</label>
                                    <input type="date" name="date_naissance" class="form-control"
                                        value="{{ old('date_naissance') }}" required>
                                    @error('date_naissance')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Lieu de naissance</label>
                                    <input type="text" name="lieu_naissance" class="form-control"
                                        placeholder="Lieu de naissance" value="{{ old('lieu_naissance') }}" required>
                                    @error('lieu_naissance')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Étape 2: Contact & Documents -->
                    <div class="step-content" id="step-2" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Téléphone</label>
                                    <input type="tel" name="telephone" id="telephone" class="form-control"
                                        placeholder="+221 77 345 89 07" value="{{ old('telephone') }}" required>
                                    @error('telephone')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="email@exemple.com" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Numéro CNI</label>
                                    <input type="text" name="numCni" class="form-control"
                                        placeholder="Numéro CNI" value="{{ old('numCni') }}" required>
                                    @error('numCni')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Type de carnet</label>
                                    <select name="type_carnet" class="form-select" required>
                                        <option value="">Sélectionner le type de carnet</option>
                                        @foreach ($typeCarnet as $type)
                                            <option value="{{ $type->value }}"
                                                {{ old('type_carnet') == $type->value ? 'selected' : '' }}>
                                                {{ $type->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('type_carnet')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Photo de profil</label>
                            <input type="file" name="photoProfil" class="form-control" accept="image/*">
                            <div class="form-hint">Formats acceptés: JPG, PNG. Taille max: 4MB</div>
                            @error('photoProfil')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Étape 3: Compte & Sécurité -->
                    <div class="step-content" id="step-3" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Mot de passe</label>
                                    <div class="input-group">
                                        <input type="password" name="password" class="form-control"
                                            placeholder="Mot de passe" required>
                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="togglePassword(this)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Confirmer le mot de passe</label>
                                    <input type="password" name="password_confirmation" class="form-control"
                                        placeholder="Confirmer le mot de passe" required>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <h4 class="alert-title">Informations importantes</h4>
                            <div class="text-muted">
                                <ul class="mb-0">
                                    <li>Un numéro de carnet sera automatiquement généré</li>
                                    <li>Un code bénéficiaire unique sera attribué</li>
                                    <li>L'adhérent recevra ses identifiants par email</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-outline-primary" id="prevBtn" onclick="changeStep(-1)"
                        style="display: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-1">
                            <polyline points="15,18 9,12 15,6"></polyline>
                        </svg>
                        Précédent
                    </button>
                    <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeStep(1)">
                        Suivant
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon ms-1">
                            <polyline points="9,18 15,12 9,6"></polyline>
                        </svg>
                    </button>
                    <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-1">
                            <polyline points="20,6 9,17 4,12"></polyline>
                        </svg>
                        Créer l'adhérent
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
