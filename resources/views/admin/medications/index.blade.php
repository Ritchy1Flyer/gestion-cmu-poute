@extends('layouts.default-dasbord')

@section('title', 'Gestion des médicaments')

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
                            Gestion des médicaments
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('admin.medications.import') }}" class="btn btn-outline-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                    <path d="M12 11v6" />
                                    <path d="M9 14l3 -3l3 3" />
                                </svg>
                                Importer CSV
                            </a>
                            <a href="{{ route('admin.medications.create') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Nouveau médicament
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container-xl">
                <!-- Statistiques -->

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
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

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M18 6l-12 12" />
                                    <path d="M6 6l12 12" />
                                </svg>
                            </div>
                            <div>{{ session('error') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif
                <div class="row row-cards mb-3">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="bg-primary text-white avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M4.5 12.5l8 -8a4.94 4.94 0 0 1 7 7l-8 8a4.94 4.94 0 0 1 -7 -7" />
                                                <path d="M8.5 8.5l7 7" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">
                                            {{ $medications->total() }}
                                        </div>
                                        <div class="text-muted">
                                            Total médicaments
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="bg-success text-white avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M5 12l5 5l10 -10" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">
                                            {{ $medications->where('is_available', true)->count() }}
                                        </div>
                                        <div class="text-muted">
                                            Disponibles
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="bg-danger text-white avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M10 14l2 -2m0 0l2 -2m-2 2l-2 -2m2 2l2 2" />
                                                <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">
                                            {{ $medications->where('is_available', false)->count() }}
                                        </div>
                                        <div class="text-muted">
                                            Indisponibles
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Filtres et recherche -->
                <div class="row row-cards mb-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <circle cx="10" cy="10" r="7" />
                                                    <line x1="21" y1="21" x2="15" y2="15" />
                                                </svg>
                                            </span>
                                            <input type="text" id="searchInput" class="form-control"
                                                placeholder="Rechercher un médicament...">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <select id="categoryFilter" class="form-select">
                                            <option value="">Toutes les catégories</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category }}">{{ $category }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select id="availabilityFilter" class="form-select">
                                            <option value="">Tous les statuts</option>
                                            <option value="available">Disponibles</option>
                                            <option value="unavailable">Non disponibles</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select id="prescriptionFilter" class="form-select">
                                            <option value="">Prescription</option>
                                            <option value="required">Requise</option>
                                            <option value="not_required">Non requise</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" id="resetFilters" class="btn btn-outline-secondary w-100">
                                            Réinitialiser
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Liste des médicaments -->
                <div class="row row-cards">
                    <div class="col-12">
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table" id="medicationsTable">
                                    <thead>
                                        <tr>
                                            <th>Médicament</th>
                                            <th>Classe thérapeutique</th>
                                            <th>Prix</th>
                                            <th>Statut</th>
                                            <th>Prescription</th>
                                            <th class="w-1"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($medications as $medication)
                                            <tr class="medication-row"
                                                data-name="{{ strtolower($medication->nom_commercial) }}"
                                                data-category="{{ $medication->classe_therapeutique }}"
                                                data-available="{{ $medication->is_available ? 'true' : 'false' }}"
                                                data-requires-prescription="{{ $medication->requires_prescription ? 'true' : 'false' }}">
                                                <td>
                                                    <div class="d-flex py-1 align-items-center">
                                                        <span class="avatar me-2">
                                                            {{ strtoupper(substr($medication->nom_commercial, 0, 1) . substr($medication->classe_therapeutique, 0, 1)) }}
                                                        </span>
                                                        <div class="flex-fill">
                                                            <div class="font-weight-medium">
                                                                {{ $medication->nom_commercial }}</div>
                                                            <div class="text-muted">
                                                                <span
                                                                    class="badge bg-secondary">{{ $medication->dci_principe_actif }}</span>
                                                                @if ($medication->dosage)
                                                                    <span class="ms-1">{{ $medication->dosage }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge bg-azure-lt">{{ $medication->classe_therapeutique }}</span>
                                                </td>
                                                <td>
                                                    {{ number_format($medication->prix_maj, 0, ',', ' ') }} FCFA
                                                </td>
                                                <td>
                                                    @if ($medication->is_available)
                                                        <span class="badge bg-success">Disponible</span>
                                                    @else
                                                        <span class="badge bg-danger">Indisponible</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($medication->requires_prescription)
                                                        <span class="badge bg-warning">Requise</span>
                                                    @else
                                                        <span class="badge bg-info">Non requise</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-list flex-nowrap">
                                                        <a href="{{ route('admin.medications.show', $medication) }}"
                                                            class="btn btn-sm btn-outline-primary">
                                                            Voir
                                                        </a>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm dropdown-toggle align-text-top"
                                                                data-bs-toggle="dropdown">
                                                                Actions
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('admin.medications.edit', $medication) }}">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="icon dropdown-item-icon" width="24"
                                                                        height="24" viewBox="0 0 24 24"
                                                                        stroke-width="2" stroke="currentColor"
                                                                        fill="none" stroke-linecap="round"
                                                                        stroke-linejoin="round">
                                                                        <path stroke="none" d="M0 0h24v24H0z"
                                                                            fill="none" />
                                                                        <path
                                                                            d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                        <path
                                                                            d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                        <path d="M16 5l3 3" />
                                                                    </svg>
                                                                    Modifier
                                                                </a>
                                                                <form
                                                                    action="{{ route('admin.medications.destroy', $medication) }}"
                                                                    method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        class="dropdown-item text-danger"
                                                                        onclick="deleteMedication({{ $medication->id }})">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="icon dropdown-item-icon" width="24"
                                                                            height="24" viewBox="0 0 24 24"
                                                                            stroke-width="2" stroke="currentColor"
                                                                            fill="none" stroke-linecap="round"
                                                                            stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none" />
                                                                            <line x1="4" y1="7"
                                                                                x2="20" y2="7" />
                                                                            <line x1="10" y1="11"
                                                                                x2="10" y2="17" />
                                                                            <line x1="14" y1="11"
                                                                                x2="14" y2="17" />
                                                                            <path
                                                                                d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                            <path
                                                                                d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                        </svg>
                                                                        Supprimer
                                                                    </button>

                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <div class="empty">
                                                        <div class="empty-img"><img
                                                                src="{{ asset('img/undraw_medicine_b1ol.svg') }}"
                                                                height="128" alt=""></div>
                                                        <p class="empty-title">Aucun médicament trouvé</p>
                                                        <p class="empty-subtitle text-muted">
                                                            Commencez par ajouter votre premier médicament ou importez une
                                                            liste depuis un fichier CSV.
                                                        </p>
                                                        <div class="empty-action">
                                                            <a href="{{ route('admin.medications.create') }}"
                                                                class="btn btn-primary">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                    width="24" height="24" viewBox="0 0 24 24"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <line x1="12" y1="5" x2="12"
                                                                        y2="19" />
                                                                    <line x1="5" y1="12" x2="19"
                                                                        y2="12" />
                                                                </svg>
                                                                Ajouter un médicament
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if ($medications->hasPages())
                                <div class="card-footer">
                                    {{ $medications->appends(request()->query())->links('pagination::bootstrap-4') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.composants.footer')
    </div>
    {{-- modal de confirmation de suppression --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmation de suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Êtes-vous sûr de vouloir supprimer ce médicament ? Cette action est irréversible.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            const availabilityFilter = document.getElementById('availabilityFilter');
            const prescriptionFilter = document.getElementById('prescriptionFilter');
            const resetFilters = document.getElementById('resetFilters');
            const rows = document.querySelectorAll('.medication-row');

            function filterTable() {
                const searchTerm = searchInput.value.toLowerCase();
                const selectedCategory = categoryFilter.value;
                const selectedAvailability = availabilityFilter.value;
                const selectedPrescription = prescriptionFilter.value;

                rows.forEach(row => {
                    const name = row.dataset.name;
                    const category = row.dataset.category;
                    const isAvailable = row.dataset.available === 'true';
                    const requiresPrescription = row.dataset.requiresPrescription === 'true';

                    let showRow = true;

                    if (searchTerm && !name.includes(searchTerm)) {
                        showRow = false;
                    }

                    if (selectedCategory && category !== selectedCategory) {
                        showRow = false;
                    }

                    if (selectedAvailability) {
                        switch (selectedAvailability) {
                            case 'available':
                                if (!isAvailable) showRow = false;
                                break;
                            case 'unavailable':
                                if (isAvailable) showRow = false;
                                break;
                        }
                    }

                    if (selectedPrescription) {
                        switch (selectedPrescription) {
                            case 'required':
                                if (!requiresPrescription) showRow = false;
                                break;
                            case 'not_required':
                                if (requiresPrescription) showRow = false;
                                break;
                        }
                    }

                    row.style.display = showRow ? '' : 'none';
                });
            }

            searchInput.addEventListener('input', filterTable);
            categoryFilter.addEventListener('change', filterTable);
            availabilityFilter.addEventListener('change', filterTable);
            prescriptionFilter.addEventListener('change', filterTable);

            resetFilters.addEventListener('click', function() {
                searchInput.value = '';
                categoryFilter.value = '';
                availabilityFilter.value = '';
                prescriptionFilter.value = '';
                filterTable();
            });
        });

        function deleteMedication(medicationId) {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            const form = document.getElementById('deleteForm');
            const deleteUrl = "{{ route('admin.medications.destroy', ':id') }}".replace(':id', medicationId);
            form.action = deleteUrl;
            modal.show();
        }
    </script>
@endsection
