@extends('layouts.default-dasbord')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Nouvelle demande de bon de pharmacie</h2>
                        <div class="text-muted mt-1">Remplissez le formulaire pour soumettre votre demande</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <circle cx="12" cy="12" r="9" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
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

                <div class="row row-deck row-cards">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations de la demande</h3>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('pharmacy-requests.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label required">Médicaments demandés</label>
                                                <textarea class="form-control @error('medications') is-invalid @enderror" name="medications" rows="4" required
                                                    placeholder="Listez les médicaments dont vous avez besoin (nom, dosage, quantité)...">{{ old('medications') }}</textarea>
                                                <small class="form-hint">Exemple: Paracétamol 500mg - 2 boîtes, Ibuprofène
                                                    400mg - 1 boîte</small>
                                                @error('medications')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label required">Raison médicale</label>
                                                <textarea class="form-control @error('medical_reason') is-invalid @enderror" name="medical_reason" rows="3"
                                                    required placeholder="Expliquez brièvement la raison médicale de cette demande...">{{ old('medical_reason') }}</textarea>
                                                <small class="form-hint">Cette information aide l'administrateur à évaluer
                                                    votre demande</small>
                                                @error('medical_reason')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Montant estimé (€)</label>
                                                <div class="input-group">
                                                    <input type="number" step="0.01" min="0"
                                                        class="form-control @error('estimated_amount') is-invalid @enderror"
                                                        name="estimated_amount" value="{{ old('estimated_amount') }}"
                                                        placeholder="0.00">
                                                    <span class="input-group-text">€</span>
                                                </div>
                                                <small class="form-hint">Montant approximatif si vous le connaissez</small>
                                                @error('estimated_amount')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nom du médecin prescripteur</label>
                                                <input type="text"
                                                    class="form-control @error('doctor_name') is-invalid @enderror"
                                                    name="doctor_name" value="{{ old('doctor_name') }}"
                                                    placeholder="Dr. Nom du médecin">
                                                <small class="form-hint">Nom du médecin qui a prescrit les
                                                    médicaments</small>
                                                @error('doctor_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label">Ordonnance (PDF, JPG, PNG)</label>
                                                <input type="file"
                                                    class="form-control @error('prescription_file') is-invalid @enderror"
                                                    name="prescription_file" accept=".pdf,.jpg,.jpeg,.png">
                                                <small class="form-hint">
                                                    <strong>Formats acceptés :</strong> PDF, JPG, PNG -
                                                    <strong>Taille maximale :</strong> 2MB
                                                </small>
                                                @error('prescription_file')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card bg-light-subtle">
                                        <div class="card-body">
                                            <div class="d-flex">
                                                <div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-blue"
                                                        width="24" height="24" viewBox="0 0 24 24"
                                                        stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <circle cx="12" cy="12" r="9" />
                                                        <line x1="12" y1="8" x2="12.01"
                                                            y2="8" />
                                                        <polyline points="11,12 12,12 12,16 13,16" />
                                                    </svg>
                                                </div>
                                                <div class="ms-3">
                                                    <h4 class="card-title">Information importante</h4>
                                                    <p class="text-muted mb-0">
                                                        Votre demande sera examinée par un administrateur. Vous recevrez une
                                                        notification par email dès qu'elle sera traitée.
                                                        Assurez-vous que toutes les informations sont correctes avant de
                                                        soumettre.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-footer mt-4">
                                        <div class="d-flex justify-content-between">
                                            <a href="{{ route('mes-demandes') }}" class="btn btn-secondary">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M5 12l14 0" />
                                                    <path d="M5 12l6 6" />
                                                    <path d="M5 12l6 -6" />
                                                </svg>
                                                Annuler
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M12 19l7 -7l-7 -7" />
                                                    <path d="M5 12l14 0" />
                                                </svg>
                                                Soumettre la demande
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Validation côté client pour le fichier
            const fileInput = document.querySelector('input[name="prescription_file"]');
            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file) {
                        // Vérifier la taille (2MB max)
                        if (file.size > 2 * 1024 * 1024) {
                            alert('Le fichier est trop volumineux. Taille maximale : 2MB');
                            this.value = '';
                            return;
                        }

                        // Vérifier le type
                        const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                        if (!allowedTypes.includes(file.type)) {
                            alert('Type de fichier non autorisé. Formats acceptés : PDF, JPG, PNG');
                            this.value = '';
                            return;
                        }
                    }
                });
            }

            // Auto-resize des textareas
            const textareas = document.querySelectorAll('textarea');
            textareas.forEach(textarea => {
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = this.scrollHeight + 'px';
                });
            });
        });
    </script>
@endpush
