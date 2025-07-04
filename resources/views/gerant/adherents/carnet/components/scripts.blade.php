<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Variables globales
        let currentFilters = {};
        let searchTimeout;

        // Initialisation
        initializeEventListeners();
        initializeKeyboardShortcuts();

        function initializeEventListeners() {
            // Recherche en temps réel
            document.getElementById('quickSearch').addEventListener('input', function(e) {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    performSearch(e.target.value);
                }, 300);
            });

            // Toggle filtres
            document.getElementById('toggleFilters').addEventListener('click', function() {
                const panel = document.getElementById('filtersPanel');
                if (panel.style.display === 'none') {
                    panel.style.display = 'block';
                    this.classList.add('active');
                } else {
                    panel.style.display = 'none';
                    this.classList.remove('active');
                }
            });

            // Filtres en temps réel
            ['filterStatus', 'filterBeneficiaires', 'filterDateFrom', 'filterDateTo'].forEach(id => {
                document.getElementById(id).addEventListener('change', applyFilters);
            });
        }

        function initializeKeyboardShortcuts() {
            document.addEventListener('keydown', function(e) {
                // Ctrl+K pour focus sur recherche
                if (e.ctrlKey && e.key === 'k') {
                    e.preventDefault();
                    document.getElementById('quickSearch').focus();
                }

                // Escape pour fermer les modals
                if (e.key === 'Escape') {
                    const modals = document.querySelectorAll('.modal.show');
                    modals.forEach(modal => {
                        bootstrap.Modal.getInstance(modal)?.hide();
                    });
                }
            });
        }

        function performSearch(query) {
            showLoading();

            fetch(`{{ route('carnet.search') }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        query: query,
                        filters: currentFilters
                    })
                })
                .then(response => response.json())
                .then(data => {
                    updateCarnetGrid(data.carnets);
                    updatePagination(data.pagination);
                    hideLoading();
                })
                .catch(error => {
                    console.error('Erreur de recherche:', error);
                    showNotification('Erreur lors de la recherche', 'error');
                    hideLoading();
                });
        }

        function applyFilters() {
            currentFilters = {
                status: document.getElementById('filterStatus').value,
                beneficiaires: document.getElementById('filterBeneficiaires').value,
                date_from: document.getElementById('filterDateFrom').value,
                date_to: document.getElementById('filterDateTo').value
            };

            const query = document.getElementById('quickSearch').value;
            performSearch(query);

            // Mettre à jour le compteur de filtres
            const activeFilters = Object.values(currentFilters).filter(v => v !== '').length;
            const filterCount = document.getElementById('filterCount');
            if (activeFilters > 0) {
                filterCount.textContent = `${activeFilters} filtre(s) actif(s)`;
                filterCount.className = 'ms-2 text-primary';
            } else {
                filterCount.textContent = '';
            }
        }

        function resetFilters() {
            document.getElementById('filterStatus').value = '';
            document.getElementById('filterBeneficiaires').value = '';
            document.getElementById('filterDateFrom').value = '';
            document.getElementById('filterDateTo').value = '';
            document.getElementById('quickSearch').value = '';

            currentFilters = {};
            performSearch('');
        }

        function updateCarnetGrid(carnets) {
            const grid = document.getElementById('carnetsGrid');
            if (carnets.length === 0) {
                grid.innerHTML = `
                <div class="col-12">
                    <div class="empty">
                        <p class="empty-title">Aucun carnet trouvé</p>
                        <p class="empty-subtitle text-secondary">
                            Aucun carnet ne correspond à vos critères de recherche.
                        </p>
                    </div>
                </div>
            `;
                return;
            }

            grid.innerHTML = carnets.map(carnet => createCarnetCard(carnet)).join('');
        }

        function createCarnetCard(carnet) {
            const statusBadge = getStatusBadge(carnet);
            return `
            <div class="col-md-6 col-lg-4 carnet-card" data-carnet-id="${carnet.id}">
                <div class="card modern-carnet-card h-100">
                    <div class="card-header border-0 pb-0">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="avatar avatar-lg">
                                    <img src="${carnet.adherent_principal.photo_url}" alt="Photo profil" class="rounded-circle">
                                </div>
                            </div>
                            <div class="col">
                                <h3 class="card-title mb-1">${carnet.adherent_principal.nom} ${carnet.adherent_principal.prenom}</h3>
                                <div class="text-secondary">Adhérent Principal</div>
                                <div class="mt-1">${statusBadge}</div>
                            </div>
                            <div class="col-auto">
                                <div class="dropdown">
                                    <button class="btn btn-ghost-secondary btn-icon" data-bs-toggle="dropdown">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <circle cx="12" cy="12" r="1"/>
                                            <circle cx="12" cy="5" r="1"/>
                                            <circle cx="12" cy="19" r="1"/>
                                        </svg>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="/carnet/${carnet.id}">Voir détails</a>
                                        <a class="dropdown-item" href="#" onclick="editCarnet(${carnet.id})">Modifier</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item text-danger" href="#" onclick="deleteCarnet(${carnet.id})">Supprimer</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body position-relative overflow-hidden">
                        <div class="cmu-card-bg"></div>
                        <div class="cmu-logo-container">
                            <img src="/images/logo_cmu_poute.png" alt="CMU Logo" class="cmu-logo">
                        </div>
                        <div class="carnet-number">${carnet.numero_carnet}</div>
                        <div class="carnet-info">
                            <div class="row">
                                <div class="col-6">
                                    <div class="info-label">Créé le</div>
                                    <div class="info-value">${formatDate(carnet.date_creation)}</div>
                                </div>
                                <div class="col-6">
                                    <div class="info-label">Expire le</div>
                                    <div class="info-value">${formatDate(carnet.date_expiration)}</div>
                                </div>
                            </div>
                        </div>
                        <div class="beneficiaires-count">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                            ${carnet.beneficiaires_count} bénéficiaire(s)
                        </div>
                    </div>
                    <div class="card-footer border-0 pt-0">
                        <div class="row g-2">
                            <div class="col">
                                <button class="btn btn-outline-primary w-100" onclick="showPrincipalInfo(${carnet.id})">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                        <circle cx="12" cy="7" r="4"/>
                                    </svg>
                                    Infos Principal
                                </button>
                            </div>
                            <div class="col">
                                <a href="/carnet/${carnet.id}" class="btn btn-primary w-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>
                                    Bénéficiaires
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        }

        function getStatusBadge(carnet) {
            const now = new Date();
            const expiration = new Date(carnet.date_expiration);
            const thirtyDaysFromNow = new Date(now.getTime() + (30 * 24 * 60 * 60 * 1000));

            if (expiration < now) {
                return '<span class="badge bg-danger">Expiré</span>';
            } else if (expiration < thirtyDaysFromNow) {
                return '<span class="badge bg-warning">Expire bientôt</span>';
            } else {
                return '<span class="badge bg-success">Actif</span>';
            }
        }

        function showLoading() {
            document.getElementById('carnetsGrid').style.display = 'none';
            document.getElementById('loadingState').style.display = 'flex';
        }

        function hideLoading() {
            document.getElementById('carnetsGrid').style.display = 'flex';
            document.getElementById('loadingState').style.display = 'none';
        }

        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('fr-FR');
        }

        function showNotification(message, type = 'info') {
            // Implémentation des notifications toast
            const toast = document.createElement('div');
            toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.remove();
            }, 5000);
        }

        // Fonctions globales
        window.showPrincipalInfo = function(carnetId) {
            fetch(`/carnet/${carnetId}/principal-info`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('principalInfoContent').innerHTML = data.html;
                    new bootstrap.Modal(document.getElementById('modal-principal-info')).show();
                })
                .catch(error => {
                    showNotification('Erreur lors du chargement des informations', 'error');
                });
        };

        window.editCarnet = function(carnetId) {
            // Implémentation de l'édition
            showNotification('Fonctionnalité d\'édition en cours de développement', 'info');
        };

        window.deleteCarnet = function(carnetId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce carnet ?')) {
                fetch(`/carnet/${carnetId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.querySelector(`[data-carnet-id="${carnetId}"]`).remove();
                            showNotification('Carnet supprimé avec succès', 'success');
                        } else {
                            showNotification('Erreur lors de la suppression', 'error');
                        }
                    })
                    .catch(error => {
                        showNotification('Erreur lors de la suppression', 'error');
                    });
            }
        };

        window.createCarnet = function() {
            const form = document.getElementById('newCarnetForm');
            const formData = new FormData(form);

            fetch('{{ route('carnet.store') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        bootstrap.Modal.getInstance(document.getElementById('modal-new-carnet')).hide();
                        showNotification('Carnet créé avec succès', 'success');
                        location.reload(); // Recharger pour afficher le nouveau carnet
                    } else {
                        showNotification('Erreur lors de la création', 'error');
                    }
                })
                .catch(error => {
                    showNotification('Erreur lors de la création', 'error');
                });
        };

        window.exportData = function(format) {
            const params = new URLSearchParams({
                format: format,
                ...currentFilters,
                query: document.getElementById('quickSearch').value
            });

            window.open(`{{ route('carnet.export') }}?${params.toString()}`, '_blank');
        };
    });
</script>

<style>
    .modern-carnet-card {
        transition: all 0.3s ease;
        border: 1px solid #e6e7e9;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .modern-carnet-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .cmu-card-bg {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        opacity: 0.1;
        border-radius: 0.375rem;
    }

    .cmu-logo-container {
        position: absolute;
        top: 10px;
        right: 15px;
    }

    .cmu-logo {
        width: 40px;
        height: 40px;
        opacity: 0.8;
    }

    .carnet-number {
        font-family: 'Courier New', monospace;
        font-size: 1.1rem;
        font-weight: bold;
        color: #495057;
        margin-bottom: 1rem;
        letter-spacing: 1px;
    }

    .carnet-info {
        margin-bottom: 1rem;
    }

    .info-label {
        font-size: 0.75rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-value {
        font-weight: 600;
        color: #495057;
    }

    .beneficiaires-count {
        display: flex;
        align-items: center;
        font-size: 0.9rem;
        color: #495057;
        background: rgba(255, 255, 255, 0.9);
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        width: fit-content;
    }

    .btn-ghost-secondary {
        background: transparent;
        border: none;
        color: #6c757d;
    }

    .btn-ghost-secondary:hover {
        background: rgba(108, 117, 125, 0.1);
        color: #495057;
    }

    #filtersPanel {
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .carnet-card {
        animation: fadeInUp 0.5s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .placeholder-glow .placeholder {
        animation: placeholder-glow 2s ease-in-out infinite alternate;
    }

    @keyframes placeholder-glow {
        50% {
            opacity: 0.2;
        }
    }
</style>
