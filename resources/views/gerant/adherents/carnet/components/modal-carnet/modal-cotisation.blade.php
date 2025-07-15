{{-- <div class="modal modal-blur fade" id="modal-cotisation" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title text-success">Nouvelle Cotisation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('gerant.cotisation.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Bénéficiaire</label>
                                <select name="user_id" class="form-select form-control-lg" >
                                    <option value="">-- Choisir un Bénéficiaire --</option>
                                    @foreach ($adherents as $beneficiaire)
                                        <option value="{{ $beneficiaire->user_id }}">
                                            {{ $beneficiaire->user->nom_complet }} -
                                            {{ $beneficiaire->code_beneficiaire }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Périodicité</label>
                                <select name="periodicite" class="form-select form-control-lg" >
                                    <option value="">-- Choisir la périodicité --</option>
                                    @foreach (\App\Enums\Cotisations\PeriodiciteCotisation::cases() as $periodicite)
                                        <option value="{{ $periodicite->value }}">{{ $periodicite->name }}</option>
                                    @endforeach
                                </select>
                                @error('periodicite')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Montant (F)</label>
                                <input type="number" name="montant" class="form-control form-control-lg"
                                    placeholder="1750" min="0" >
                                @error('montant')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon me-1">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .modal-content {
        border-radius: 10px;
        border: none;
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

    .form-label {
        font-weight: 500;
        color: #495057;
    }

    .form-select,
    .form-control {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 10px;
    }

    .form-select:focus,
    .form-control:focus {
        border-color: #2fb344;
        box-shadow: 0 0 0 0.25rem rgba(47, 179, 68, 0.25);
    }

    .btn-outline-secondary {
        border-radius: 8px;
        padding: 8px 20px;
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

    .btn-outline-secondary:hover {
        background-color: #f8f9fa;
    }

    .text-danger {
        font-size: 0.875em;
    }
</style> --}}

<!-- Modal Ajouter Cotisation -->
<div class="modal modal-blur fade" id="modal-add-cotisation" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouvelle Cotisation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('gerant.cotisation.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <!-- Période Type -->
                    <div class="mb-3">
                        <label class="form-label ">Type de Période</label>
                        <div class="form-selectgroup-boxes row mb-3">
                            <div class="col-lg-4">
                                <label class="form-selectgroup-item">
                                    <input type="radio" name="periodicite" value="annuelle"
                                        class="form-selectgroup-input" />
                                    <span class="form-selectgroup-label d-flex align-items-center p-3">
                                        <span class="me-3">
                                            <span class="form-selectgroup-check"></span>
                                        </span>
                                        <span class="form-selectgroup-label-content">
                                            <span class="form-selectgroup-title strong mb-1">Annuelle</span>
                                            <span class="d-block text-secondary">Cotisation annuelle (3500 XOF)</span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <div class="col-lg-4">
                                <label class="form-selectgroup-item">
                                    <input type="radio" name="periodicite" value="droit_adhesion"
                                        class="form-selectgroup-input" checked />
                                    <span class="form-selectgroup-label d-flex align-items-center p-3">
                                        <span class="me-3">
                                            <span class="form-selectgroup-check"></span>
                                        </span>
                                        <span class="form-selectgroup-label-content">
                                            <span class="form-selectgroup-title strong mb-1">Droit Adhésion</span>
                                            <span class="d-block text-secondary">Frais d'adhésion (1000 XOF)</span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <div class="col-lg-4">
                                <label class="form-selectgroup-item">
                                    <input type="radio" name="periodicite" value="semestrielle"
                                        class="form-selectgroup-input" />
                                    <span class="form-selectgroup-label d-flex align-items-center p-3">
                                        <span class="me-3">
                                            <span class="form-selectgroup-check"></span>
                                        </span>
                                        <span class="form-selectgroup-label-content">
                                            <span class="form-selectgroup-title strong mb-1">Semestrielle</span>
                                            <span class="d-block text-secondary">Cotisation semestrielle (1750
                                                XOF)</span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div>
                        @error('periodicite')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bénéficiaire</label>
                        <select name="user_id" class="form-select form-control-lg">
                            <option value="">-- Choisir un Bénéficiaire --</option>
                            @foreach ($adherents as $beneficiaire)
                                <option value="{{ $beneficiaire->user_id }}">
                                    {{ $beneficiaire->user->nom_complet }} -
                                    {{ $beneficiaire->code_beneficiaire }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- Montant -->
                    <div class="mb-3">
                        <label class="form-label ">Montant</label>
                        <div class="input-group">
                            <input type="number" name="montant" class="form-control" step="0.01" min="0"
                                placeholder="0.00" />
                            <span class="input-group-text">XOF</span>
                        </div>
                        @error('montant')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- Date de Paiement -->
                    <div class="mb-3">
                        <label class="form-label ">Date de Paiement</label>
                        <input type="date" name="date_paiement" class="form-control" value="{{ date('Y-m-d') }}" />
                        @error('date_paiement')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- Mode de Paiement -->
                    <div class="mb-3">
                        <label class="form-label">Mode de Paiement</label>
                        <select name="mode_paiement" class="form-select">
                            <option value="">Sélectionner le mode</option>
                            <option value="especes">Espèces</option>
                            <option value="cheque">Chèque</option>
                            <option value="virement">Virement</option>
                            <option value="mobile_money">Mobile Money</option>
                        </select>
                        @error('mode_paiement')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- Référence -->
                    <div class="mb-3">
                        <label class="form-label">Référence de Paiement (optionnelle)</label>
                        <input type="text" name="reference_paiement" class="form-control"
                            placeholder="Numéro de référence..." />
                        @error('reference_paiement')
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
                        Ajouter la Cotisation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
