{{-- <div>

    <form wire:submit.prevent="save">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    </svg>
                    Nouveau Document
                </h3>
            </div>
            <div class="card-body">
                <!-- Informations de base du document -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label required">Code Bénéficiaire</label>
                        <input type="text"
                            class="form-control @error('document.code_beneficiaire') is-invalid @enderror"
                            wire:model="document.code_beneficiaire" placeholder="Entrez le code bénéficiaire">
                        @error('document.code_beneficiaire')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label required">Type de Document</label>
                        <select class="form-select @error('document.typeDocument') is-invalid @enderror"
                            wire:model="document.typeDocument" name="typeDocument">
                            <option value="">Sélectionner...</option>
                            <option value="bon_pharmacie">Bon de Pharmacie</option>
                            <option value="attestation">Attestation</option>
                            <option value="lettre_garantie">Lettre de Garantie</option>
                        </select>
                        @error('document.typeDocument')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-hint mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <circle cx="12" cy="12" r="9" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            Les champs spécifiques apparaîtront automatiquement
                        </div>
                    </div>

                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Niveau Prestation</label>
                        <input type="text" class="form-control" wire:model="document.niveauPrestation">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type Prise en Charge</label>
                        <input type="text" class="form-control" wire:model="document.typePriseEnCharge">
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Date d'Émission</label>
                        <input type="date" class="form-control" wire:model="document.date_emission">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date d'Expiration</label>
                        <input type="date" class="form-control" wire:model="document.date_expiration">
                    </div>
                </div>

                <!-- Informations de la Structure Sanitaire -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="card-title mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M3 21l18 0" />
                                <path d="M5 21v-16a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v16" />
                                <path d="M9 9l0 .01" />
                                <path d="M9 12l0 .01" />
                                <path d="M9 15l0 .01" />
                                <path d="M13 9l0 .01" />
                                <path d="M13 12l0 .01" />
                                <path d="M13 15l0 .01" />
                            </svg>
                            Structure Sanitaire
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label required">Type de Structure</label>
                                <select
                                    class="form-select @error('structureSanitaire.typeStructure') is-invalid @enderror"
                                    wire:model="structureSanitaire.typeStructure">
                                    <option value="">Sélectionner le type...</option>
                                    <option value="hopital">Hôpital</option>
                                    <option value="clinique">Clinique</option>
                                    <option value="centre_sante">Centre de Santé</option>
                                    <option value="pharmacie">Pharmacie</option>
                                    <option value="laboratoire">Laboratoire</option>
                                    <option value="cabinet_medical">Cabinet Médical</option>
                                </select>
                                @error('structureSanitaire.typeStructure')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Nom de la Structure</label>
                                <input type="text"
                                    class="form-control @error('structureSanitaire.nomStructure') is-invalid @enderror"
                                    wire:model="structureSanitaire.nomStructure" placeholder="Nom de l'établissement">
                                @error('structureSanitaire.nomStructure')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <label class="form-label required">Adresse</label>
                                <textarea class="form-control @error('structureSanitaire.adresse') is-invalid @enderror"
                                    wire:model="structureSanitaire.adresse" rows="2" placeholder="Adresse complète de la structure"></textarea>
                                @error('structureSanitaire.adresse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date des Soins</label>
                                <input type="date" class="form-control"
                                    wire:model="structureSanitaire.date_soins">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Debug info (à supprimer en production) -->
                <div class="alert alert-info mb-4">
                    <strong>Debug:</strong> Type sélectionné: {{ $document['typeDocument'] ?? 'Aucun' }} |
                    Nombre de champs dynamiques: {{ count($dynamicFields) }}
                </div>

                <!-- Champs dynamiques -->
                @if ($document['typeDocument'])
                    <div class="card" wire:key="dynamic-fields-{{ $document['typeDocument'] }}">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">
                                @switch($document['typeDocument'])
                                    @case('bon_pharmacie')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" />
                                            <path d="M12 12l8 -4.5" />
                                            <path d="M12 12l0 9" />
                                            <path d="M12 12l-8 -4.5" />
                                        </svg>
                                        Médicaments
                                    @break

                                    @case('attestation')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M15 12h5l-1.5 -1.5" />
                                            <path d="M13 9.5l-2 -2l-2 2" />
                                            <path d="M4 21v-13a3 3 0 0 1 3 -3h10a3 3 0 0 1 3 3v6" />
                                            <path d="M21 15l-1.5 1.5" />
                                            <path d="M16 20l4 -4" />
                                        </svg>
                                        Prestations
                                    @break

                                    @case('lettre_garantie')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M9 12l2 2l4 -4" />
                                            <path d="M21 12c-1 0 -3 -1 -3 -3s2 -3 3 -3s3 1 3 3s-2 3 -3 3" />
                                            <path d="M21 6l-2 -2l-2 2" />
                                            <path d="M3 19h18" />
                                        </svg>
                                        Services Garantis
                                    @break
                                @endswitch
                            </h4>
                            <button type="button" class="btn btn-primary btn-sm" wire:click="addField">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Ajouter
                            </button>
                        </div>
                        <div class="card-body">
                            @if (count($dynamicFields) > 0)
                                <div id="dynamic-fields-container">
                                    @foreach ($dynamicFields as $index => $field)
                                        <div class="dynamic-field-item border rounded p-3 mb-3 position-relative"
                                            wire:key="field-{{ $index }}"
                                            style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); transition: all 0.3s ease;">

                                            @if (count($dynamicFields) > 1)
                                                <button type="button"
                                                    class="btn btn-outline-danger btn-sm position-absolute"
                                                    style="top: 10px; right: 10px; z-index: 10;"
                                                    wire:click="removeField({{ $index }})">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                        width="16" height="16" viewBox="0 0 24 24"
                                                        stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <line x1="18" y1="6" x2="6"
                                                            y2="18" />
                                                        <line x1="6" y1="6" x2="18"
                                                            y2="18" />
                                                    </svg>
                                                </button>
                                            @endif

                                            <div class="row">
                                                @switch($document['typeDocument'])
                                                    @case('bon_pharmacie')
                                                        <div class="col-md-4">
                                                            <label class="form-label required">Médicament</label>
                                                            <input type="text"
                                                                class="form-control @error('dynamicFields.' . $index . '.medicament') is-invalid @enderror"
                                                                wire:model="dynamicFields.{{ $index }}.medicament"
                                                                placeholder="Nom du médicament">
                                                            @error('dynamicFields.' . $index . '.medicament')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label required">Unité</label>
                                                            <input type="text"
                                                                class="form-control @error('dynamicFields.' . $index . '.unite') is-invalid @enderror"
                                                                wire:model="dynamicFields.{{ $index }}.unite"
                                                                placeholder="Ex: boîte, flacon">
                                                            @error('dynamicFields.' . $index . '.unite')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label required">Montant</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01"
                                                                    class="form-control @error('dynamicFields.' . $index . '.montant') is-invalid @enderror"
                                                                    wire:model="dynamicFields.{{ $index }}.montant"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                            @error('dynamicFields.' . $index . '.montant')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Taux</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01" class="form-control"
                                                                    wire:model="dynamicFields.{{ $index }}.taux"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                        </div>
                                                    @break

                                                    @case('attestation')
                                                        <div class="col-md-4">
                                                            <label class="form-label required">Nature Prestation</label>
                                                            <input type="text"
                                                                class="form-control @error('dynamicFields.' . $index . '.naturePrestation') is-invalid @enderror"
                                                                wire:model="dynamicFields.{{ $index }}.naturePrestation"
                                                                placeholder="Type de prestation">
                                                            @error('dynamicFields.' . $index . '.naturePrestation')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label required">Montant</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01"
                                                                    class="form-control @error('dynamicFields.' . $index . '.montants') is-invalid @enderror"
                                                                    wire:model="dynamicFields.{{ $index }}.montants"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                            @error('dynamicFields.' . $index . '.montants')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Part MS</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01" class="form-control"
                                                                    wire:model="dynamicFields.{{ $index }}.partMs"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Part Bénéficiaire</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01" class="form-control"
                                                                    wire:model="dynamicFields.{{ $index }}.partBeneficiaire"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                        </div>
                                                    @break

                                                    @case('lettre_garantie')
                                                        <div class="col-md-3">
                                                            <label class="form-label required">Acte/Service</label>
                                                            <input type="text"
                                                                class="form-control @error('dynamicFields.' . $index . '.acte_service_garatie') is-invalid @enderror"
                                                                wire:model="dynamicFields.{{ $index }}.acte_service_garatie"
                                                                placeholder="Description de l'acte">
                                                            @error('dynamicFields.' . $index . '.acte_service_garatie')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Date Garantie</label>
                                                            <input type="date" class="form-control"
                                                                wire:model="dynamicFields.{{ $index }}.date_garantie">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label required">Montant</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01"
                                                                    class="form-control @error('dynamicFields.' . $index . '.montants') is-invalid @enderror"
                                                                    wire:model="dynamicFields.{{ $index }}.montants"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                            @error('dynamicFields.' . $index . '.montants')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Part MS</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01" class="form-control"
                                                                    wire:model="dynamicFields.{{ $index }}.partMs"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Part Bénéficiaire</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01" class="form-control"
                                                                    wire:model="dynamicFields.{{ $index }}.partBeneficiaire"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                        </div>
                                                    @break
                                                @endswitch
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty">
                                    <div class="empty-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <line x1="12" y1="5" x2="12" y2="19" />
                                            <line x1="5" y1="12" x2="19" y2="12" />
                                        </svg>
                                    </div>
                                    <p class="empty-title">Aucun champ ajouté</p>
                                    <p class="empty-subtitle text-muted">
                                        Cliquez sur "Ajouter" pour commencer à saisir les informations
                                    </p>
                                    <div class="empty-action">
                                        <button type="button" class="btn btn-primary" wire:click="addField">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="5" y1="12" x2="19" y2="12" />
                                            </svg>
                                            Ajouter le premier champ
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <circle cx="12" cy="12" r="9" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <h4>Sélectionnez un type de document</h4>
                        <p class="mb-0">Choisissez le type de document ci-dessus pour voir apparaître les champs
                            spécifiques.</p>
                    </div>
                @endif
            </div>

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1" />
                    </svg>
                    Annuler
                </button>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <span wire:loading.remove>
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                            <circle cx="12" cy="14" r="2" />
                            <polyline points="14,4 14,8 8,8 8,4" />
                        </svg>
                        Enregistrer
                    </span>

                </button>
            </div>
        </div>
    </form>
</div> --}}

@php
    use App\Enums\Prestations\TypeDocument;
    use App\Enums\Prestations\NiveauPrestations;
    use App\Enums\Prestations\TypePriseEnCharge;
    use App\Enums\Prestations\TypeStructureSanitaire;
@endphp

<div>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M5 12l5 5l10 -10" />
            </svg>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24"
                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <circle cx="12" cy="12" r="9" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <form wire:submit.prevent="save">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    </svg>
                    Nouveau Document
                </h3>
            </div>
            <div class="card-body">
                <!-- Informations de base du document -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label required">Code Bénéficiaire</label>
                        <input type="text"
                            class="form-control @error('document.code_beneficiaire') is-invalid @enderror"
                            wire:model="document.code_beneficiaire" placeholder="Entrez le code bénéficiaire">
                        @error('document.code_beneficiaire')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Type de Document</label>
                        <select class="form-select @error('document.typeDocument') is-invalid @enderror"
                            wire:model="document.typeDocument">
                            <option value="">Sélectionner...</option>
                            @foreach (TypeDocument::cases() as $type)
                                <option value="{{ $type->value }}">{{ $type->value }}</option>
                            @endforeach
                        </select>
                        @error('document.typeDocument')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-hint mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <circle cx="12" cy="12" r="9" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            Les champs spécifiques apparaîtront automatiquement
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Niveau Prestation</label>
                        <select class="form-select @error('document.niveauPrestation') is-invalid @enderror"
                            wire:model="document.niveauPrestation">
                            <option value="">Sélectionner...</option>
                            @foreach (NiveauPrestations::cases() as $type)
                                <option value="{{ $type->value }}">{{ $type->value }}</option>
                            @endforeach

                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type Prise en Charge</label>
                        <select class="form-select @error('document.typePriseEnCharge') is-invalid @enderror"
                            wire:model="document.typePriseEnCharge">
                            <option value="">Sélectionner...</option>
                            @foreach (TypePriseEnCharge::cases() as $type)
                                <option value="{{ $type->value }}">{{ $type->value }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Date d'Émission</label>
                        <input type="date" class="form-control" wire:model="document.date_emission">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date d'Expiration</label>
                        <input type="date" class="form-control" wire:model="document.date_expiration">
                    </div>
                </div>

                <!-- Informations de la Structure Sanitaire -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="card-title mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M3 21l18 0" />
                                <path d="M5 21v-16a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v16" />
                                <path d="M9 9l0 .01" />
                                <path d="M9 12l0 .01" />
                                <path d="M9 15l0 .01" />
                                <path d="M13 9l0 .01" />
                                <path d="M13 12l0 .01" />
                                <path d="M13 15l0 .01" />
                            </svg>
                            Structure Sanitaire
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label required">Type de Structure</label>
                                <select
                                    class="form-select @error('structureSanitaire.typeStructure') is-invalid @enderror"
                                    wire:model="structureSanitaire.typeStructure">
                                    <option value="">Sélectionner le type...</option>
                                    @foreach (TypeStructureSanitaire::cases() as $type)
                                        <option value="{{ $type->value }}">{{ $type->value }}</option>
                                    @endforeach
                                </select>
                                @error('structureSanitaire.typeStructure')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Nom de la Structure</label>
                                <input type="text"
                                    class="form-control @error('structureSanitaire.nomStructure') is-invalid @enderror"
                                    wire:model="structureSanitaire.nomStructure" placeholder="Nom de l'établissement">
                                @error('structureSanitaire.nomStructure')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <label class="form-label required">Adresse</label>
                                <textarea class="form-control @error('structureSanitaire.adresse') is-invalid @enderror"
                                    wire:model="structureSanitaire.adresse" rows="2" placeholder="Adresse complète de la structure"></textarea>
                                @error('structureSanitaire.adresse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date des Soins</label>
                                <input type="date" class="form-control"
                                    wire:model="structureSanitaire.date_soins">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Debug info (à supprimer en production) -->
                <div class="alert alert-info mb-4">
                    <strong>Debug:</strong> Type sélectionné: {{ $document['typeDocument'] ?? 'Aucun' }} |
                    Nombre de champs dynamiques: {{ count($dynamicFields) }}
                </div>

                <!-- Champs dynamiques -->
                @if ($document['typeDocument'])
                    <div class="card" wire:key="dynamic-fields-{{ $document['typeDocument'] }}">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">
                                @switch($document['typeDocument'])
                                    @case('bon_pharmacie')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" />
                                            <path d="M12 12l8 -4.5" />
                                            <path d="M12 12l0 9" />
                                            <path d="M12 12l-8 -4.5" />
                                        </svg>
                                        Médicaments
                                    @break

                                    @case('attestation')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M15 12h5l-1.5 -1.5" />
                                            <path d="M13 9.5l-2 -2l-2 2" />
                                            <path d="M4 21v-13a3 3 0 0 1 3 -3h10a3 3 0 0 1 3 3v6" />
                                            <path d="M21 15l-1.5 1.5" />
                                            <path d="M16 20l4 -4" />
                                        </svg>
                                        Prestations
                                    @break

                                    @case('lettre_garantie')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M9 12l2 2l4 -4" />
                                            <path d="M21 12c-1 0 -3 -1 -3 -3s2 -3 3 -3s3 1 3 3s-2 3 -3 3" />
                                            <path d="M21 6l-2 -2l-2 2" />
                                            <path d="M3 19h18" />
                                        </svg>
                                        Services Garantis
                                    @break
                                @endswitch
                            </h4>
                            <button type="button" class="btn btn-primary btn-sm" wire:click="addField">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Ajouter
                            </button>
                        </div>
                        <div class="card-body">
                            @if (count($dynamicFields) > 0)
                                <div id="dynamic-fields-container">
                                    @foreach ($dynamicFields as $index => $field)
                                        <div class="dynamic-field-item border rounded p-3 mb-3 position-relative"
                                            wire:key="field-{{ $index }}"
                                            style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); transition: all 0.3s ease;">

                                            @if (count($dynamicFields) > 1)
                                                <button type="button"
                                                    class="btn btn-outline-danger btn-sm position-absolute"
                                                    style="top: 10px; right: 10px; z-index: 10;"
                                                    wire:click="removeField({{ $index }})">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                        width="16" height="16" viewBox="0 0 24 24"
                                                        stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <line x1="18" y1="6" x2="6"
                                                            y2="18" />
                                                        <line x1="6" y1="6" x2="18"
                                                            y2="18" />
                                                    </svg>
                                                </button>
                                            @endif

                                            <div class="row">
                                                @switch($document['typeDocument'])
                                                    @case('bon_pharmacie')
                                                        <div class="col-md-4">
                                                            <label class="form-label required">Médicament</label>
                                                            <input type="text"
                                                                class="form-control @error('dynamicFields.' . $index . '.medicament') is-invalid @enderror"
                                                                wire:model="dynamicFields.{{ $index }}.medicament"
                                                                placeholder="Nom du médicament">
                                                            @error('dynamicFields.' . $index . '.medicament')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label required">Unité</label>
                                                            <input type="text"
                                                                class="form-control @error('dynamicFields.' . $index . '.unite') is-invalid @enderror"
                                                                wire:model="dynamicFields.{{ $index }}.unite"
                                                                placeholder="Ex: boîte, flacon">
                                                            @error('dynamicFields.' . $index . '.unite')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label required">Montant</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01"
                                                                    class="form-control @error('dynamicFields.' . $index . '.montant') is-invalid @enderror"
                                                                    wire:model="dynamicFields.{{ $index }}.montant"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                            @error('dynamicFields.' . $index . '.montant')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        {{-- <div class="col-md-3">
                                                            <label class="form-label">Taux</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01" class="form-control"
                                                                    wire:model="dynamicFields.{{ $index }}.taux"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                        </div> --}}
                                                    @break

                                                    @case('attestation')
                                                        <div class="col-md-4">
                                                            <label class="form-label required">Nature Prestation</label>
                                                            <input type="text"
                                                                class="form-control @error('dynamicFields.' . $index . '.naturePrestation') is-invalid @enderror"
                                                                wire:model="dynamicFields.{{ $index }}.naturePrestation"
                                                                placeholder="Type de prestation">
                                                            @error('dynamicFields.' . $index . '.naturePrestation')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label required">Montant</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01"
                                                                    class="form-control @error('dynamicFields.' . $index . '.montants') is-invalid @enderror"
                                                                    wire:model="dynamicFields.{{ $index }}.montants"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                            @error('dynamicFields.' . $index . '.montants')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Part MS</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01" class="form-control"
                                                                    wire:model="dynamicFields.{{ $index }}.partMs"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Part Bénéficiaire</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01" class="form-control"
                                                                    wire:model="dynamicFields.{{ $index }}.partBeneficiaire"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                        </div>
                                                    @break

                                                    @case('lettre_garantie')
                                                        <div class="col-md-3">
                                                            <label class="form-label required">Acte/Service</label>
                                                            <input type="text"
                                                                class="form-control @error('dynamicFields.' . $index . '.acte_service_garantie') is-invalid @enderror"
                                                                wire:model="dynamicFields.{{ $index }}.acte_service_garantie"
                                                                placeholder="Description de l'acte">
                                                            @error('dynamicFields.' . $index . '.acte_service_garantie')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Date Garantie</label>
                                                            <input type="date" class="form-control"
                                                                wire:model="dynamicFields.{{ $index }}.date_garantie">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label required">Montant</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01"
                                                                    class="form-control @error('dynamicFields.' . $index . '.montants') is-invalid @enderror"
                                                                    wire:model="dynamicFields.{{ $index }}.montants"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                            @error('dynamicFields.' . $index . '.montants')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Part MS</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01" class="form-control"
                                                                    wire:model="dynamicFields.{{ $index }}.partMs"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Part Bénéficiaire</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.01" class="form-control"
                                                                    wire:model="dynamicFields.{{ $index }}.partBeneficiaire"
                                                                    placeholder="0.00">
                                                                <span class="input-group-text">€</span>
                                                            </div>
                                                        </div>
                                                    @break
                                                @endswitch
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty">
                                    <div class="empty-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <line x1="12" y1="5" x2="12" y2="19" />
                                            <line x1="5" y1="12" x2="19" y2="12" />
                                        </svg>
                                    </div>
                                    <p class="empty-title">Aucun champ ajouté</p>
                                    <p class="empty-subtitle text-muted">
                                        Cliquez sur "Ajouter" pour commencer à saisir les informations
                                    </p>
                                    <div class="empty-action">
                                        <button type="button" class="btn btn-primary" wire:click="addField">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="5" y1="12" x2="19" y2="12" />
                                            </svg>
                                            Ajouter le premier champ
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <circle cx="12" cy="12" r="9" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <h4>Sélectionnez un type de document</h4>
                        <p class="mb-0">Choisissez le type de document ci-dessus pour voir apparaître les champs
                            spécifiques.</p>
                    </div>
                @endif
            </div>

            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('gerant.prestation.index') }}" class="btn btn-success">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1" />
                    </svg>
                    Annuler
                </a>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <span wire:loading.remove>
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                            <circle cx="12" cy="14" r="2" />
                            <polyline points="14,4 14,8 8,8 8,4" />
                        </svg>
                        Enregistrer
                    </span>
                </button>
            </div>
        </div>
    </form>


</div>
