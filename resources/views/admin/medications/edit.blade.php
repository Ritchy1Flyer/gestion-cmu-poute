@extends('layouts.admin')

@section('title', 'Modifier le médicament')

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
                            Modifier {{ $medication->name }}
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('admin.medications.show', $medication) }}" class="btn">
                                Voir le médicament
                            </a>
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
                                            <label class="form-label required">Nom du médicament</label>
                                            <input type="text" name="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                value="{{ old('name', $medication->name) }}" placeholder="Ex: Paracétamol"
                                                required>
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
                                                value="{{ old('code', $medication->code) }}" placeholder="Ex: PARA500"
                                                required>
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
                                                    {{ old('category', $medication->category) == 'Analgésiques' ? 'selected' : '' }}>
                                                    Analgésiques</option>
                                                <option value="Antibiotiques"
                                                    {{ old('category', $medication->category) == 'Antibiotiques' ? 'selected' : '' }}>
                                                    Antibiotiques</option>
                                                <option value="Anti-inflammatoires"
                                                    {{ old('category', $medication->category) == 'Anti-inflammatoires' ? 'selected' : '' }}>
                                                    Anti-inflammatoires</option>
                                                <option value="Cardiovasculaires"
                                                    {{ old('category', $medication->category) == 'Cardiovasculaires' ? 'selected' : '' }}>
                                                    Cardiovasculaires</option>
                                                <option value="Dermatologiques"
                                                    {{ old('category', $medication->category) == 'Dermatologiques' ? 'selected' : '' }}>
                                                    Dermatologiques</option>
                                                <option value="Gastro-intestinaux"
                                                    {{ old('category', $medication->category) == 'Gastro-intestinaux' ? 'selected' : '' }}>
                                                    Gastro-intestinaux</option>
                                                <option value="Neurologiques"
                                                    {{ old('category', $medication->category) == 'Neurologiques' ? 'selected' : '' }}>
                                                    Neurologiques</option>
                                                <option value="Respiratoires"
                                                    {{ old('category', $medication->category) == 'Respiratoires' ? 'selected' : '' }}>
                                                    Respiratoires</option>
                                                <option value="Vitamines"
                                                    {{ old('category', $medication->category) == 'Vitamines' ? 'selected' : '' }}>
                                                    Vitamines</option>
                                                <option value="Autres"
                                                    {{ old('category', $medication->category) == 'Autres' ? 'selected' : '' }}>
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
                                                value="{{ old('dosage', $medication->dosage) }}" placeholder="Ex: 500mg">
                                            @error('dosage')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror"
                                        placeholder="Description détaillée du médicament...">{{ old('description', $medication->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required">Stock actuel</label>
                                            <input type="number" name="stock_quantity"
                                                class="form-control @error('stock_quantity') is-invalid @enderror"
                                                value="{{ old('stock_quantity', $medication->stock_quantity) }}"
                                                min="0" required>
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
                                                value="{{ old('unit_price', $medication->unit_price) }}" min="0"
                                                required>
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
                                                    value="1"
                                                    {{ old('is_available', $medication->is_available) ? 'checked' : '' }}>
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
    </div>
@endsection
