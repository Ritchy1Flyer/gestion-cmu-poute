{{-- @extends('layouts.default-dasbord') --}}
@extends('layouts.default-dasbord')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Gestion des utilisateurs</h2>
                        <div class="text-muted mt-1"> utilisateurs au total</div>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Nouvel utilisateur
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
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
                                    <path d="M12 9v2m0 4h.01" />
                                    <path d="M12 19a7 7 0 1 0 0 -14a7 7 0 0 0 0 14z" />
                                </svg>
                            </div>
                            <div>{{ session('error') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif


                <!-- Filtres -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="searchInput" name="search"
                                    placeholder="Rechercher par nom ou email..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="profil" id="roleFilter">
                                    <option value="">Tous les rôles</option>
                                    @foreach ($profils as $profil)
                                        <option value="{{ $profil->value }}">{{ $profil->value }}</option>
                                    @endforeach

                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="status" id="statusFilter">
                                    <option value="">Tous les statuts</option>
                                    <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>
                                        Vérifié</option>
                                    <option value="unverified" {{ request('status') === 'unverified' ? 'selected' : '' }}>
                                        Non vérifié</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100" id="resetFilters">Filtrer</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Liste des utilisateurs -->
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Utilisateur</th>
                                    <th>Rôle</th>
                                    <th>Statut</th>
                                    <th>Inscription</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr class="user-row" data-name="{{ strtolower($user->nom) }}"
                                        data-email="{{ strtolower($user->email) }}" data-profil="{{ $user->profil }}"
                                        data-verified="{{ $user->email_verified_at ? 'true' : 'false' }}">
                                        <td>
                                            <div class="d-flex py-1 align-items-center">
                                                <span
                                                    class="avatar me-2">{{ strtoupper(substr($user->prenom, 0, 1) . substr($user->nom, 0, 1)) }}</span>
                                                <div class="flex-fill">
                                                    <div class="font-weight-medium">{{ $user->prenom }}
                                                        {{ $user->nom }}
                                                    </div>
                                                    <div class="text-muted">{{ $user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $user->profil->value === 'admin' ? 'red' : 'blue' }}">
                                                {{ ucfirst($user->profil->value) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($user->email_verified_at)
                                                <span class="badge bg-success">Vérifié</span>
                                            @else
                                                <span class="badge bg-warning">Non vérifié</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $user->created_at->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            <div class="btn-list flex-nowrap">
                                                <a href="{{ route('admin.users.show', $user) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Voir
                                                </a>
                                                <a href="{{ route('admin.users.edit', $user) }}"
                                                    class="btn btn-sm btn-outline-secondary">
                                                    Modifier
                                                </a>
                                                @if ($user->id !== auth()->id())
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                            data-bs-toggle="dropdown">
                                                            Plus
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <button class="dropdown-item text-danger"
                                                                onclick="deleteUser({{ $user->id }})">
                                                                Supprimer
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="empty">
                                                <p class="empty-title">Aucun utilisateur trouvé</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($users->hasPages())
                        <div class="card-footer">
                            {{ $users->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @include('layouts.composants.footer')
    </div>



    <!-- Modal de confirmation -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="modal-title">Êtes-vous sûr ?</div>
                    <div>Cette action supprimera définitivement l'utilisateur et toutes ses données.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto"
                        data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function deleteUser(userId) {
            console.log('Tentative de suppression de l\'utilisateur:', userId);

            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            const form = document.getElementById('deleteForm');

            // Construire l'URL avec la route Laravel
            const deleteUrl = "{{ route('admin.users.destroy', ':id') }}".replace(':id', userId);
            console.log('URL de suppression:', deleteUrl);

            form.action = deleteUrl;
            modal.show();
        }

        function verifyUser(userId) {
            console.log('Vérification de l\'utilisateur:', userId);

            const verifyUrl = "{{ route('admin.users.verify', ':id') }}".replace(':id', userId);
            console.log('URL de vérification:', verifyUrl);

            fetch(verifyUrl, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            }).then(response => {
                if (response.ok) {
                    location.reload();
                } else {
                    console.error('Erreur lors de la vérification');
                }
            }).catch(error => {
                console.error('Erreur:', error);
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const roleFilter = document.getElementById('roleFilter');
            const statusFilter = document.getElementById('statusFilter');
            const resetFilters = document.getElementById('resetFilters');
            const rows = document.querySelectorAll('.user-row');

            function filterTable() {
                const searchTerm = searchInput.value.toLowerCase();
                const selectedRole = roleFilter ? roleFilter.value : '';
                const selectedStatus = statusFilter ? statusFilter.value : '';

                rows.forEach(row => {
                    const name = row.dataset.name.toLowerCase();
                    const email = row.dataset.email.toLowerCase();
                    const role = row.dataset.profil;
                    const isVerified = row.dataset.verified === 'true';

                    let showRow = true;

                    // Filtre de recherche
                    if (searchTerm && !name.includes(searchTerm) && !email.includes(searchTerm)) {
                        showRow = false;
                    }

                    // Filtre de rôle
                    if (selectedRole && role !== selectedRole) {
                        showRow = false;
                    }

                    // Filtre de statut
                    if (selectedStatus) {
                        switch (selectedStatus) {
                            case 'verified':
                                if (!isVerified) showRow = false;
                                break;
                            case 'unverified':
                                if (isVerified) showRow = false;
                                break;
                        }
                    }

                    row.style.display = showRow ? '' : 'none';
                });
            }

            searchInput.addEventListener('input', filterTable);

            if (roleFilter) {
                roleFilter.addEventListener('change', filterTable);
            }

            if (statusFilter) {
                statusFilter.addEventListener('change', filterTable);
            }

            if (resetFilters) {
                resetFilters.addEventListener('click', function() {
                    searchInput.value = '';
                    if (roleFilter) roleFilter.value = '';
                    if (statusFilter) statusFilter.value = '';
                    filterTable();
                });
            }
        });
    </script>
@endsection
