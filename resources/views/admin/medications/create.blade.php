@extends('layouts.admin')

@section('title', 'Ajouter un médicament')

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            Administration
                        </div>
                        <h2 class="page-title">
                            Ajouter un médicament
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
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
                        <form action="{{ route('admin.medications.store') }}" method="POST" class="card">
                            @csrf
                            <div class="card-header">
                                <h3 class="card-title">Informations du médicament</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required">Nom du médicament</label>
                                            <input type="text" name="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                value="{{ old('name') }}" placeholder="Ex: Paracétamol" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required">Code médicament</label>
                                            <input type="text" name="code"
                                                class="form-control @error('code') is-invalid @enderror"
                                                value="{{ old('code') }}" placeholder="Ex: PARA500" required>
                                            @error('code')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-hint">Code unique d'identification du médicament</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required">Catégorie</label>
                                            <select name="category"
                                                class="form-select @error('category') is-invalid @enderror" required>
                                                <option value="">Sélectionner une catégorie</option>
                                                <option value="Analgésiques"
                                                    {{ old('category') == 'Analgésiques' ? 'selected' : '' }}>Analgésiques
                                                </option>
                                                <option value="Antibiotiques"
                                                    {{ old('category') == 'Antibiotiques' ? 'selected' : '' }}>Antibiotiques
                                                </option>
                                                <option value="Anti-inflammatoires"
                                                    {{ old('category') == 'Anti-inflammatoires' ? 'selected' : '' }}>
                                                    Anti-inflammatoires</option>
                                                <option value="Cardiovasculaires"
                                                    {{ old('category') == 'Cardiovasculaires' ? 'selected' : '' }}>
                                                    Cardiovasculaires</option>
                                                <option value="Dermatologiques"
                                                    {{ old('category') == 'Dermatologiques' ? 'selected' : '' }}>
                                                    Dermatologiques</option>
                                                <option value="Gastro-intestinaux"
                                                    {{ old('category') == 'Gastro-intestinaux' ? 'selected' : '' }}>
                                                    Gastro-intestinaux</option>
                                                <option value="Neurologiques"
                                                    {{ old('category') == 'Neurologiques' ? 'selected' : '' }}>
                                                    Neurologiques</option>
                                                <option value="Respiratoires"
                                                    {{ old('category') == 'Respiratoires' ? 'selected' : '' }}>
                                                    Respiratoires</option>
                                                <option value="Vitamines"
                                                    {{ old('category') == 'Vitamines' ? 'selected' : '' }}>Vitamines
                                                </option>
                                                <option value="Autres" {{ old('category') == 'Autres' ? 'selected' : '' }}>
                                                    Autres</option>
                                            </select>
                                            @error('category')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Dosage</label>
                                            <input type="text" name="dosage"
                                                class="form-control @error('dosage') is-invalid @enderror"
                                                value="{{ old('dosage') }}" placeholder="Ex: 500mg">
                                            @error('dosage')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror"
                                        placeholder="Description détaillée du médicament...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required">Stock initial</label>
                                            <input type="number" name="stock_quantity"
                                                class="form-control @error('stock_quantity') is-invalid @enderror"
                                                value="{{ old('stock_quantity', 0) }}" min="0" required>
                                            @error('stock_quantity')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required">Prix unitaire (€)</label>
                                            <input type="number" name="unit_price" step="0.01"
                                                class="form-control @error('unit_price') is-invalid @enderror"
                                                value="{{ old('unit_price') }}" min="0" required>
                                            @error('unit_price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_available"
                                                    value="1" {{ old('is_available', true) ? 'checked' : '' }}>
                                                <span class="form-check-label">Médicament disponible</span>
                                            </label>
                                            <small class="form-hint">Décochez si le médicament n'est temporairement pas
                                                disponible</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox"
                                                    name="requires_prescription" value="1"
                                                    {{ old('requires_prescription') ? 'checked' : '' }}>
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
                                    <a href="{{ route('admin.medications.index') }}" class="btn btn-link">Annuler</a>
                                    <button type="submit" class="btn btn-primary ms-auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <line x1="12" y1="5" x2="12" y2="19" />
                                            <line x1="5" y1="12" x2="19" y2="12" />
                                        </svg>
                                        Créer le médicament
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
