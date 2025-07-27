@extends('layouts.default-dasbord')


@section('title', 'Modifier le médicament')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            Administration
                        </div>
                        <h2 class="page-title">
                            Modifier {{ $medication->nom_commercial }}
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            {{-- <a href="{{ route('admin.medications.show', $medication) }}" class="btn">
                                Voir le médicament
                            </a> --}}
                            <a href="{{ route('admin.medications.index') }}" class="btn">
                                Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container-xl">
                <div class="row row-cards">
                    <div class="col-12">
                        <form action="{{ route('admin.medications.update', $medication) }}" method="POST" class="card">
                            @csrf
                            @method('PUT')
                            <div class="card-header">
                                <h3 class="card-title">Informations du médicament</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required">Nom commercial</label>
                                            <input type="text" name="nom_commercial"
                                                class="form-control @error('nom_commercial') is-invalid @enderror"
                                                value="{{ old('nom_commercial', $medication->nom_commercial) }}"
                                                placeholder="Ex: Paracétamol" required>
                                            @error('nom_commercial')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">DCI / Principe actif</label>
                                            <input type="text" name="dci_principe_actif"
                                                class="form-control @error('dci_principe_actif') is-invalid @enderror"
                                                value="{{ old('dci_principe_actif', $medication->dci_principe_actif) }}"
                                                placeholder="Ex: Acétaminophène">
                                            @error('dci_principe_actif')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Classe thérapeutique</label>
                                            <select name="classe_therapeutique"
                                                class="form-select @error('classe_therapeutique') is-invalid @enderror">
                                                <option value="">Sélectionner une classe thérapeutique</option>
                                                <option value="Analgésiques"
                                                    {{ old('classe_therapeutique', $medication->classe_therapeutique) == 'Analgésiques' ? 'selected' : '' }}>
                                                    Analgésiques</option>
                                                <option value="Antibiotiques"
                                                    {{ old('classe_therapeutique', $medication->classe_therapeutique) == 'Antibiotiques' ? 'selected' : '' }}>
                                                    Antibiotiques</option>
                                                <option value="Anti-inflammatoires"
                                                    {{ old('classe_therapeutique', $medication->classe_therapeutique) == 'Anti-inflammatoires' ? 'selected' : '' }}>
                                                    Anti-inflammatoires</option>
                                                <option value="Cardiovasculaires"
                                                    {{ old('classe_therapeutique', $medication->classe_therapeutique) == 'Cardiovasculaires' ? 'selected' : '' }}>
                                                    Cardiovasculaires</option>
                                                <option value="Dermatologiques"
                                                    {{ old('classe_therapeutique', $medication->classe_therapeutique) == 'Dermatologiques' ? 'selected' : '' }}>
                                                    Dermatologiques</option>
                                                <option value="Gastro-intestinaux"
                                                    {{ old('classe_therapeutique', $medication->classe_therapeutique) == 'Gastro-intestinaux' ? 'selected' : '' }}>
                                                    Gastro-intestinaux</option>
                                                <option value="Neurologiques"
                                                    {{ old('classe_therapeutique', $medication->classe_therapeutique) == 'Neurologiques' ? 'selected' : '' }}>
                                                    Neurologiques</option>
                                                <option value="Respiratoires"
                                                    {{ old('classe_therapeutique', $medication->classe_therapeutique) == 'Respiratoires' ? 'selected' : '' }}>
                                                    Respiratoires</option>
                                                <option value="Vitamines"
                                                    {{ old('classe_therapeutique', $medication->classe_therapeutique) == 'Vitamines' ? 'selected' : '' }}>
                                                    Vitamines</option>
                                                <option value="Autres"
                                                    {{ old('classe_therapeutique', $medication->classe_therapeutique) == 'Autres' ? 'selected' : '' }}>
                                                    Autres</option>
                                            </select>
                                            @error('classe_therapeutique')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Sous-classe</label>
                                            <input type="text" name="sous_classe"
                                                class="form-control @error('sous_classe') is-invalid @enderror"
                                                value="{{ old('sous_classe', $medication->sous_classe) }}"
                                                placeholder="Ex: Anti-inflammatoire non stéroïdien">
                                            @error('sous_classe')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Dosage</label>
                                            <input type="text" name="dosage"
                                                class="form-control @error('dosage') is-invalid @enderror"
                                                value="{{ old('dosage', $medication->dosage) }}" placeholder="Ex: 500mg">
                                            @error('dosage')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Forme galénique</label>
                                            <input type="text" name="forme_galenique"
                                                class="form-control @error('forme_galenique') is-invalid @enderror"
                                                value="{{ old('forme_galenique', $medication->forme_galenique) }}"
                                                placeholder="Ex: Comprimé" required>
                                            @error('forme_galenique')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required">Prix MAJ (FCFA)</label>
                                            <input type="number" name="prix_maj" step="0.01"
                                                class="form-control @error('prix_maj') is-invalid @enderror"
                                                value="{{ old('prix_maj', $medication->prix_maj) }}" min="0"
                                                required>
                                            @error('prix_maj')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tarif référence SEN-CSU (€)</label>
                                            <input type="number" name="tarif_ref_sen_csu" step="0.01"
                                                class="form-control @error('tarif_ref_sen_csu') is-invalid @enderror"
                                                value="{{ old('tarif_ref_sen_csu', $medication->tarif_ref_sen_csu) }}"
                                                min="0">
                                            @error('tarif_ref_sen_csu')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Taux PEC SEN-CSU (%)</label>
                                            <input type="number" name="taux_pec_sen_csu" step="0.01"
                                                class="form-control @error('taux_pec_sen_csu') is-invalid @enderror"
                                                value="{{ old('taux_pec_sen_csu', $medication->taux_pec_sen_csu) }}"
                                                min="0" max="100">
                                            @error('taux_pec_sen_csu')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    {{-- Checkbox "Médicament disponible" --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-check form-switch">
                                                {{-- Le champ hidden DOIT précéder la checkbox --}}
                                                <input type="hidden" name="is_available" value="0">
                                                <input class="form-check-input" type="checkbox" name="is_available"
                                                    value="1"
                                                    {{ old('is_available', $medication->is_available) ? 'checked' : '' }}>
                                                <span class="form-check-label">Médicament disponible</span>
                                            </label>
                                            <small class="form-hint">Décochez si le médicament n'est pas disponible</small>
                                        </div>
                                    </div>

                                    {{-- Checkbox "Prescription requise" --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-check form-switch">
                                                <input type="hidden" name="requires_prescription" value="0">
                                                <input class="form-check-input" type="checkbox"
                                                    name="requires_prescription" value="1"
                                                    {{ old('requires_prescription', $medication->requires_prescription) ? 'checked' : '' }}>
                                                <span class="form-check-label">Prescription requise</span>
                                            </label>
                                            <small class="form-hint">Cochez si ce médicament nécessite une prescription
                                                médicale</small>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="card-footer text-end">
                                <div class="d-flex">
                                    <a href="{{ route('admin.medications.show', $medication) }}"
                                        class="btn btn-link">Annuler</a>
                                    <button type="submit" class="btn btn-primary ms-auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                            <path
                                                d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                            <path d="M16 5l3 3" />
                                        </svg>
                                        Mettre à jour
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.composants.footer')
    </div>

@endsection
