<div class="page-wrapper">
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">Pharmacie</div>
                    <h2 class="page-title">Nouvelle demande</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible">
                    <div class="d-flex">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M5 12l5 5l10 -10" />
                            </svg>
                        </div>
                        <div>{{ session('success') }}</div>
                    </div>
                    <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                </div>
            @endif
            @if (session()->has('error'))
                <div class="alert alert-danger alert-dismissible">
                    <div class="d-flex">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                                <path d="M12 9v4" />
                                <path d="M12 17h.01" />
                            </svg>
                        </div>
                        <div>{{ session('error') }}</div>
                    </div>
                    <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                </div>
            @endif
            <div class="row row-cards">
                <!-- Sélection des médicaments -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Sélection des médicaments</h3>
                            <div class="card-actions">
                                <div class="input-icon">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <circle cx="10" cy="10" r="7" />
                                            <line x1="21" y1="21" x2="15" y2="15" />
                                        </svg>
                                    </span>
                                    <input type="text" wire:model.live="search" class="form-control"
                                        placeholder="Rechercher un médicament...">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($medications->isEmpty())
                                <div class="empty">
                                    <div class="empty-img">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted"
                                            width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M9 12l2 2l4-4" />
                                        </svg>
                                    </div>
                                    <p class="empty-title">Aucun médicament trouvé</p>
                                    <p class="empty-subtitle text-muted">
                                        @if ($search)
                                            Aucun médicament ne correspond à votre recherche "{{ $search }}".
                                        @else
                                            Aucun médicament disponible pour le moment.
                                        @endif
                                    </p>
                                </div>
                            @else
                                <div class="accordion" id="medicationAccordion">
                                    @foreach ($medications as $category => $categoryMedications)
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="heading{{ Str::slug($category) }}">
                                                <button class="accordion-button {{ $search ? '' : 'collapsed' }}"
                                                    type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#collapse{{ Str::slug($category) }}"
                                                    aria-expanded="{{ $search ? 'true' : 'false' }}"
                                                    aria-controls="collapse{{ Str::slug($category) }}">
                                                    <div class="d-flex align-items-center">
                                                        <span
                                                            class="badge bg-primary-lt me-2">{{ $categoryMedications->count() }}</span>
                                                        {{ $category }}
                                                    </div>
                                                </button>
                                            </h2>
                                            <div id="collapse{{ Str::slug($category) }}"
                                                class="accordion-collapse collapse {{ $search ? 'show' : '' }}"
                                                aria-labelledby="heading{{ Str::slug($category) }}"
                                                data-bs-parent="#medicationAccordion">
                                                <div class="accordion-body">
                                                    <div class="row g-3">
                                                        @foreach ($categoryMedications as $medication)
                                                            <div class="col-md-6">
                                                                <div
                                                                    class="card card-sm {{ in_array($medication->id, $selectedMedications) ? 'border-primary bg-primary-lt' : '' }}">
                                                                    <div class="card-body">
                                                                        <div class="row align-items-center">
                                                                            <div class="col-auto">
                                                                                <label class="form-check form-switch">
                                                                                    <input class="form-check-input"
                                                                                        type="checkbox"
                                                                                        wire:click="toggleMedication({{ $medication->id }})"
                                                                                        {{ in_array($medication->id, $selectedMedications) ? 'checked' : '' }}>
                                                                                </label>
                                                                            </div>
                                                                            <div class="col">
                                                                                <div class="font-weight-medium">
                                                                                    {{ $medication->nom_commercial }}
                                                                                </div>
                                                                                <div class="text-muted">
                                                                                    @if ($medication->dci_principe_actif)
                                                                                        <span
                                                                                            class="badge bg-secondary">{{ $medication->dci_principe_actif }}</span>
                                                                                    @endif
                                                                                    @if ($medication->dosage)
                                                                                        <span
                                                                                            class="ms-1">{{ $medication->dosage }}</span>
                                                                                    @endif
                                                                                    @if ($medication->forme_galenique)
                                                                                        <span class="ms-1">-
                                                                                            {{ $medication->forme_galenique }}</span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-auto">
                                                                                <div class="text-end">
                                                                                    <div class="font-weight-medium">
                                                                                        {{ number_format($medication->tarif_ref_sen_csu, 0, ',', ' ') }}
                                                                                        FCFA</div>
                                                                                    @if ($medication->requires_prescription)
                                                                                        <div
                                                                                            class="text-warning small">
                                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                                class="icon icon-sm"
                                                                                                width="16"
                                                                                                height="16"
                                                                                                viewBox="0 0 24 24"
                                                                                                stroke-width="2"
                                                                                                stroke="currentColor"
                                                                                                fill="none"
                                                                                                stroke-linecap="round"
                                                                                                stroke-linejoin="round">
                                                                                                <path stroke="none"
                                                                                                    d="M0 0h24v24H0z"
                                                                                                    fill="none" />
                                                                                                <path
                                                                                                    d="M12 9v2m0 4v.01" />
                                                                                                <path
                                                                                                    d="M5 19h14a2 2 0 0 0 1.414 -1.414l-7 -7a2 2 0 0 0 -2.828 0l-7 7a2 2 0 0 0 1.414 1.414z" />
                                                                                            </svg>
                                                                                            Prescription
                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        @if (in_array($medication->id, $selectedMedications))
                                                                            <div class="mt-3" wire:ignore>
                                                                                <div class="row align-items-center">
                                                                                    <div class="col-auto">
                                                                                        <label
                                                                                            class="form-label mb-0">Quantité
                                                                                            :</label>
                                                                                    </div>
                                                                                    <div class="col-auto">
                                                                                        <div class="input-group input-group-sm"
                                                                                            style="width: 120px;">
                                                                                            <button
                                                                                                class="btn btn-outline-secondary"
                                                                                                type="button"
                                                                                                wire:click.prevent="decreaseQuantity({{ $medication->id }})"
                                                                                                onclick="event.stopPropagation();">-</button>
                                                                                            <input type="number"
                                                                                                class="form-control text-center"
                                                                                                wire:model.live="quantities.{{ $medication->id }}"
                                                                                                min="1"
                                                                                                onclick="event.stopPropagation();">
                                                                                            <button
                                                                                                class="btn btn-outline-secondary"
                                                                                                type="button"
                                                                                                wire:click.prevent="increaseQuantity({{ $medication->id }})"
                                                                                                onclick="event.stopPropagation();">+</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- Résumé de la commande -->
                <div class="col-lg-4">
                    <div class="card ">
                        <div class="card-header">
                            <h3 class="card-title">Résumé de la demande</h3>
                        </div>
                        <div class="card-body">
                            @if (empty($selectedMedications))
                                <div class="empty text-center py-4">
                                    <div class="empty-img">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted"
                                            width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <circle cx="9" cy="21" r="1" />
                                            <circle cx="20" cy="21" r="1" />
                                            <path
                                                d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2 -1.61l1.6 -8.39h-15" />
                                        </svg>
                                    </div>
                                    <p class="empty-title">Aucun médicament sélectionné</p>
                                    <p class="empty-subtitle text-muted">Sélectionnez des médicaments pour voir le
                                        résumé</p>
                                </div>
                            @else
                                <div class="list-group list-group-flush">
                                    @foreach ($selectedMedicationsDetails as $item)
                                        <div class="list-group-item">
                                            <div class="row align-items-center">
                                                <div class="col">
                                                    <div class="font-weight-medium">
                                                        {{ $item['medication']->nom_commercial }}</div>
                                                    <div class="text-muted small">Quantité: {{ $item['quantity'] }}
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="font-weight-medium">
                                                        {{ number_format($item['subtotal'], 0, ',', ' ') }} FCFA</div>
                                                    <div class="text-muted small">
                                                        {{ number_format($item['medication']->tarif_ref_sen_csu, 0, ',', ' ') }}
                                                        FCFA × {{ $item['quantity'] }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col"><strong>Total des articles :</strong></div>
                                    <div class="col-auto"><span>{{ $totalItems }}</span></div>
                                </div>
                                <div class="row">
                                    <div class="col"><strong>Prix total estimé :</strong></div>
                                    <div class="col-auto"><strong>{{ number_format($totalPrice, 0, ',', ' ') }}
                                            FCFA</strong></div>
                                </div>
                            @endif
                        </div>
                        <div class="card-footer">
                            <form wire:submit="submit">
                                <!-- Informations médicales -->
                                <div class="mb-3">
                                    <label class="form-label required">Raison médicale</label>
                                    <textarea wire:model="medical_reason" class="form-control @error('medical_reason') is-invalid @enderror"
                                        rows="3" placeholder="Décrivez la raison de cette demande..." required></textarea>
                                    @error('medical_reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nom du médecin</label>
                                    <input type="text" wire:model="doctor_name"
                                        class="form-control @error('doctor_name') is-invalid @enderror"
                                        placeholder="Dr. Nom du médecin">
                                    @error('doctor_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Ordonnance (optionnel)</label>
                                    <input type="file" wire:model="prescription_file"
                                        class="form-control @error('prescription_file') is-invalid @enderror"
                                        accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="form-hint">PDF, JPG, PNG - Max 5MB</small>
                                    @error('prescription_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if ($prescription_file)
                                        <div class="mt-2">
                                            <span class="badge bg-success">Fichier sélectionné:
                                                {{ $prescription_file->getClientOriginalName() }}</span>
                                        </div>
                                    @endif
                                </div>
                                <button type="submit" class="btn btn-primary w-100"
                                    {{ empty($selectedMedications) ? 'disabled' : '' }} wire:loading.attr="disabled">
                                    <span wire:loading.remove>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 19l7 -7l-7 -7" />
                                            <path d="M5 12l14 0" />
                                        </svg>
                                        Soumettre la demande
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Empêcher la fermeture des accordéons lors des clics sur les contrôles
        document.addEventListener('click', function(e) {
            // Si le clic est sur un bouton de quantité ou un input, empêcher la propagation
            if (e.target.matches('.btn-outline-secondary') ||
                e.target.matches('input[type="number"]') ||
                e.target.matches('.form-check-input')) {
                e.stopPropagation();
            }
        });
        // Gérer les événements Livewire
        Livewire.on('prevent-accordion-close', () => {
            // Maintenir l'état des accordéons ouverts
            document.querySelectorAll('.accordion-collapse.show').forEach(function(element) {
                element.classList.add('show');
            });
        });
    });
    // Empêcher la soumission du formulaire lors des clics sur les boutons +/-
    document.addEventListener('click', function(e) {
        if (e.target.matches('.btn-outline-secondary')) {
            e.preventDefault();
            e.stopPropagation();
        }
    });
</script>
