<div class="modal modal-blur fade" id="modal-add-document" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouveau Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('gerant.document.store') }}" method="POST">
                @csrf
                <input type="hidden" name="carnet_id" value="{{ $carnet->id }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Type de Document</label>
                        <select name="typeDocument" id="typeDocument" class="form-select" required>
                            <option value="">-- Sélectionner le type de document --</option>
                            @foreach (\App\Enums\Prestations\TypeDocument::cases() as $type)
                                <option value="{{ $type->value }}"
                                    {{ old('typeDocument') == $type->value ? 'selected' : '' }}>{{ $type->value }}
                                </option>
                            @endforeach
                        </select>
                        @error('typeDocument')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Bénéficiaire</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">-- Sélectionner un bénéficiaire --</option>
                            @foreach ($adherents as $beneficiaire)
                                <option value="{{ $beneficiaire->user_id }}"
                                    {{ old('user_id') == $beneficiaire->user_id ? 'selected' : '' }}>
                                    {{ $beneficiaire->nom_complet }}</option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Type de Structure Sanitaire</label>
                        <select name="typeStructure" id="typeStructure" class="form-select" required>
                            <option value="">-- Sélectionner le type de document --</option>
                            @foreach (\App\Enums\Prestations\TypeStructureSanitaire::cases() as $type)
                                <option value="{{ $type->value }}"
                                    {{ old('typeStructure') == $type->value ? 'selected' : '' }}>{{ $type->value }}
                                </option>
                            @endforeach
                        </select>
                        @error('typeStructure')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label required">Nom</label>
                                <input type="text" name="nomStructure" class="form-control"
                                    placeholder="Parmacie hopital ..." value="{{ old('nomStructure') }}" required />
                                @error('nomStructure')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label required">Adresse</label>
                                <input type="text" name="adresse" class="form-control" placeholder="Poute hlm-Sismar"
                                    value="{{ old('adresse') }}" required />
                                @error('adresse')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Date de Soins</label>
                        <input type="date" name="date_soins" class="form-control" value="{{ old('date_soins') }}"
                            required>
                        @error('date_soins')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- Fields for Lettre de Garantie -->
                    <div id="lettreDeGarantieFields" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label required">Acte de Service de Garantie</label>
                            <input type="text" name="acte_service_garantie" class="form-control"
                                placeholder="Acte de service de garantie" value="{{ old('acte_service_garantie') }}">
                            @error('acte_service_garantie')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Date de Garantie</label>
                            <input type="date" name="date_garantie" class="form-control"
                                value="{{ old('date_garantie') }}">
                            @error('date_garantie')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <!-- Fields for Attestation de Soins -->
                    <div id="attestationDeSoinsFields" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label required">Nature de Prestation</label>
                            <input type="text" name="naturePrestation" class="form-control"
                                placeholder="Nature de prestation" value="{{ old('naturePrestation') }}">
                            @error('naturePrestation')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Fields for Bon de Pharmacie -->
                    <div id="bonDePharmacieFields" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label required">Médicament</label>
                            <input type="text" name="medicament" class="form-control" placeholder="Médicament"
                                value="{{ old('medicament') }}">
                            @error('medicament')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Unité</label>
                            <input type="number" name="unite" class="form-control" placeholder="Unité"
                                value="{{ old('unite') }}">
                            @error('unite')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Montant</label>
                            <input type="number" name="montant" class="form-control" placeholder="Montant"
                                value="{{ old('montant') }}">
                            @error('montant')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Taux</label>
                            <input type="number" name="taux" class="form-control" placeholder="Taux"
                                value="{{ old('taux') }}">
                            @error('taux')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Date d'Emission</label>
                        <input type="date" name="date_emission" class="form-control"
                            value="{{ old('date_emission') }}" required>
                        @error('date_emission')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Date d'Expiration</label>
                        <input type="date" name="date_expiration" class="form-control"
                            value="{{ old('date_expiration') }}" required>
                        @error('date_expiration')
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
                        Ajouter le Document
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('typeDocument').addEventListener('change', function() {
        var typeDocument = this.value;
        var lettreDeGarantieFields = document.getElementById('lettreDeGarantieFields');
        var attestationDeSoinsFields = document.getElementById('attestationDeSoinsFields');
        var bonDePharmacieFields = document.getElementById('bonDePharmacieFields');

        // Hide all fields initially
        lettreDeGarantieFields.style.display = 'none';
        attestationDeSoinsFields.style.display = 'none';
        bonDePharmacieFields.style.display = 'none';

        // Show fields based on the selected document type
        if (typeDocument === 'lettre_de_garantie') {
            lettreDeGarantieFields.style.display = 'block';
        } else if (typeDocument === 'attestation_de_soins') {
            attestationDeSoinsFields.style.display = 'block';
        } else if (typeDocument === 'bon_de_pharmacie') {
            bonDePharmacieFields.style.display = 'block';
        }
    });

    // Trigger the change event to show the correct fields based on the old value
    document.getElementById('typeDocument').dispatchEvent(new Event('change'));
</script>
