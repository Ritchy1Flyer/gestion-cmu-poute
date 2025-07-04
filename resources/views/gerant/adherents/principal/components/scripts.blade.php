<script>
    // Variables globales
    let currentStep = 1;
    let currentSort = {
        column: 'nom',
        direction: 'asc'
    };
    let selectedAdherents = [];
    let searchTimeout = null;

    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        initializeComponents();
        setupEventListeners();

        @if ($errors->any())
            showCreateModal();
        @endif
    });

    function initializeComponents() {
        // Initialiser les tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Initialiser le formatage du téléphone
        initPhoneFormatting();
    }

    function setupEventListeners() {
        // Recherche en temps réel
        const searchInput = document.getElementById('globalSearch');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    performSearch(this.value);
                }, 300);
            });
        }

        // Filtres
        ['statusFilter', 'carnetTypeFilter', 'dateFrom', 'dateTo', 'ageMin', 'ageMax', 'perPageSelect'].forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.addEventListener('change', applyFilters);
            }
        });

        // Gestion des checkboxes
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('row-checkbox')) {
                updateSelectedAdherents();
            }
        });
    }

    // Gestion des étapes du formulaire
    function changeStep(direction) {
        const totalSteps = 3;
        const newStep = currentStep + direction;

        if (newStep < 1 || newStep > totalSteps) return;

        // Validation de l'étape actuelle avant de continuer
        if (direction > 0 && !validateCurrentStep()) {
            return;
        }

        // Masquer l'étape actuelle
        document.getElementById(`step-${currentStep}`).style.display = 'none';
        document.querySelector(`[data-step="${currentStep}"]`).classList.remove('active');

        // Afficher la nouvelle étape
        currentStep = newStep;
        document.getElementById(`step-${currentStep}`).style.display = 'block';
        document.querySelector(`[data-step="${currentStep}"]`).classList.add('active');

        // Mettre à jour les boutons
        updateStepButtons();
    }

    function updateStepButtons() {
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');

        prevBtn.style.display = currentStep > 1 ? 'inline-block' : 'none';
        nextBtn.style.display = currentStep < 3 ? 'inline-block' : 'none';
        submitBtn.style.display = currentStep === 3 ? 'inline-block' : 'none';
    }

    function validateCurrentStep() {
        const currentStepElement = document.getElementById(`step-${currentStep}`);
        const requiredFields = currentStepElement.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            showNotification('Veuillez remplir tous les champs obligatoires', 'warning');
        }

        return isValid;
    }

    // Formatage du téléphone
    function initPhoneFormatting() {
        const phoneInput = document.getElementById('telephone');
        if (!phoneInput) return;

        phoneInput.addEventListener('input', function(e) {
            const value = e.target.value.replace(/[^\d+]/g, '');
            let formatted = '';

            if (value.startsWith('+221')) {
                const numbers = value.substring(4);
                formatted = '+221';
                if (numbers.length > 0) formatted += ' ' + numbers.substring(0, 2);
                if (numbers.length > 2) formatted += ' ' + numbers.substring(2, 5);
                if (numbers.length > 5) formatted += ' ' + numbers.substring(5, 7);
                if (numbers.length > 7) formatted += ' ' + numbers.substring(7, 9);
            } else {
                formatted = value;
            }

            e.target.value = formatted;
        });
    }

    // Recherche et filtres
    function performSearch(term) {
        if (term.length < 2) {
            hideSearchSuggestions();
            if (term.length === 0) applyFilters();
            return;
        }

        // Afficher les suggestions
        showSearchSuggestions(term);
        applyFilters();
    }

    function showSearchSuggestions(term) {
        // Simuler des suggestions (à remplacer par un appel AJAX)
        const suggestions = [{
                name: 'Jean Dupont',
                email: 'jean@example.com'
            },
            {
                name: 'Marie Martin',
                email: 'marie@example.com'
            }
        ].filter(item =>
            item.name.toLowerCase().includes(term.toLowerCase()) ||
            item.email.toLowerCase().includes(term.toLowerCase())
        );

        const suggestionsContainer = document.getElementById('searchSuggestions');
        if (suggestions.length > 0) {
            suggestionsContainer.innerHTML = suggestions.map(item =>
                `<a class="dropdown-item" href="#" onclick="selectSuggestion('${item.name}')">
                <div class="d-flex justify-content-between">
                    <span>${item.name}</span>
                    <small class="text-muted">${item.email}</small>
                </div>
            </a>`
            ).join('');
            suggestionsContainer.style.display = 'block';
        } else {
            hideSearchSuggestions();
        }
    }

    function hideSearchSuggestions() {
        const suggestionsContainer = document.getElementById('searchSuggestions');
        if (suggestionsContainer) {
            suggestionsContainer.style.display = 'none';
        }
    }

    function selectSuggestion(name) {
        document.getElementById('globalSearch').value = name;
        hideSearchSuggestions();
        applyFilters();
    }

    function applyFilters() {
        showLoading(true);

        const formData = new FormData();
        formData.append('search', document.getElementById('globalSearch').value);
        formData.append('status', document.getElementById('statusFilter').value);
        formData.append('carnet_type', document.getElementById('carnetTypeFilter').value);
        formData.append('date_from', document.getElementById('dateFrom').value);
        formData.append('date_to', document.getElementById('dateTo').value);
        formData.append('age_min', document.getElementById('ageMin').value);
        formData.append('age_max', document.getElementById('ageMax').value);
        formData.append('per_page', document.getElementById('perPageSelect').value);
        formData.append('sort_column', currentSort.column);
        formData.append('sort_direction', currentSort.direction);

        // Simuler un appel AJAX (à remplacer par un vrai appel)
        setTimeout(() => {
            showLoading(false);
            showNotification('Filtres appliqués avec succès', 'success');
        }, 1000);
    }

    function resetFilters() {
        document.getElementById('filtersForm').reset();
        currentSort = {
            column: 'nom',
            direction: 'asc'
        };
        applyFilters();
    }

    function clearSearch() {
        document.getElementById('globalSearch').value = '';
        hideSearchSuggestions();
        applyFilters();
    }

    // Tri du tableau
    function sortTable(column) {
        if (currentSort.column === column) {
            currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
        } else {
            currentSort.column = column;
            currentSort.direction = 'asc';
        }

        // Mettre à jour les icônes de tri
        document.querySelectorAll('.sort-icon').forEach(icon => {
            icon.style.opacity = '0.5';
        });

        applyFilters();
    }

    // Gestion des sélections
    function toggleSelectAll() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.row-checkbox');

        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
        });

        updateSelectedAdherents();
    }

    function updateSelectedAdherents() {
        selectedAdherents = Array.from(document.querySelectorAll('.row-checkbox:checked'))
            .map(checkbox => checkbox.value);

        // Mettre à jour l'interface selon la sélection
        updateBulkActionsVisibility();
    }

    function updateBulkActionsVisibility() {
        const bulkActions = document.querySelector('.dropdown');
        if (bulkActions) {
            bulkActions.style.display = selectedAdherents.length > 0 ? 'block' : 'none';
        }
    }

    // Actions sur les adhérents
    function viewAdherent(id) {
        // Charger les détails de l'adhérent
        fetch(`/adherents/${id}`)
            .then(response => response.json())
            .then(data => {
                showAdherentDetails(data);
            })
            .catch(error => {
                showNotification('Erreur lors du chargement des détails', 'error');
            });
    }

    function editAdherent(id) {
        // Charger les données pour l'édition
        fetch(`/adherents/${id}/edit`)
            .then(response => response.json())
            .then(data => {
                populateEditForm(data);
                showEditModal();
            })
            .catch(error => {
                showNotification('Erreur lors du chargement des données', 'error');
            });
    }

    function deleteAdherent(id) {
        if (confirm('Êtes-vous sûr de vouloir supprimer cet adhérent ?')) {
            fetch(`/adherents/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Adhérent supprimé avec succès', 'success');
                        applyFilters(); // Recharger la liste
                    } else {
                        showNotification('Erreur lors de la suppression', 'error');
                    }
                })
                .catch(error => {
                    showNotification('Erreur lors de la suppression', 'error');
                });
        }
    }

    // Actions en lot
    function bulkAction(action) {
        if (selectedAdherents.length === 0) {
            showNotification('Veuillez sélectionner au moins un adhérent', 'warning');
            return;
        }

        let confirmMessage = '';
        switch (action) {
            case 'activate':
                confirmMessage = `Activer ${selectedAdherents.length} adhérent(s) ?`;
                break;
            case 'deactivate':
                confirmMessage = `Désactiver ${selectedAdherents.length} adhérent(s) ?`;
                break;
            case 'delete':
                confirmMessage = `Supprimer définitivement ${selectedAdherents.length} adhérent(s) ?`;
                break;
        }

        if (confirm(confirmMessage)) {
            fetch('/adherents/bulk-action', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        action: action,
                        ids: selectedAdherents
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(`Action "${action}" effectuée avec succès`, 'success');
                        applyFilters();
                        selectedAdherents = [];
                        document.getElementById('selectAll').checked = false;
                    } else {
                        showNotification('Erreur lors de l\'action en lot', 'error');
                    }
                })
                .catch(error => {
                    showNotification('Erreur lors de l\'action en lot', 'error');
                });
        }
    }

    // Actions spéciales
    function generateCard(id) {
        window.open(`/adherents/${id}/card`, '_blank');
        showNotification('Génération de la carte en cours...', 'info');
    }

    function sendCredentials(id) {
        fetch(`/adherents/${id}/send-credentials`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Identifiants envoyés par email', 'success');
                } else {
                    showNotification('Erreur lors de l\'envoi', 'error');
                }
            })
            .catch(error => {
                showNotification('Erreur lors de l\'envoi', 'error');
            });
    }

    // Export de données
    function exportData(format) {
        const params = new URLSearchParams();
        params.append('format', format);
        params.append('search', document.getElementById('globalSearch').value);
        params.append('status', document.getElementById('statusFilter').value);

        window.open(`/adherents/export?${params}`, '_blank');
        showNotification(`Export ${format.toUpperCase()} en cours...`, 'info');
    }

    // Modals
    function showCreateModal() {
        const modal = new bootstrap.Modal(document.getElementById('modal-create-adherent'));
        modal.show();
        currentStep = 1;
        updateStepButtons();
    }

    function showEditModal() {
        const modal = new bootstrap.Modal(document.getElementById('modal-edit-adherent'));
        modal.show();
    }

    function showImportModal() {
        const modal = new bootstrap.Modal(document.getElementById('modal-import'));
        modal.show();
    }

    function showAdherentDetails(data) {
        // Populer le modal de détails avec les données
        const modal = new bootstrap.Modal(document.getElementById('modal-view-adherent'));
        modal.show();
    }

    function populateEditForm(data) {
        // Remplir le formulaire d'édition avec les données
        Object.keys(data).forEach(key => {
            const field = document.querySelector(`[name="${key}"]`);
            if (field) {
                field.value = data[key];
            }
        });
    }

    // Utilitaires
    function showLoading(show) {
        const spinner = document.getElementById('filtersLoading');
        if (spinner) {
            spinner.style.display = show ? 'inline-block' : 'none';
        }
    }

    function showNotification(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

        document.body.appendChild(toast);

        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 5000);
    }

    function togglePassword(button) {
        const input = button.previousElementSibling;
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);

        const icon = button.querySelector('.icon');
        if (type === 'text') {
            icon.innerHTML =
                '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
        } else {
            icon.innerHTML =
                '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
        }
    }

    // Sauvegarde des filtres
    function saveFilters() {
        const filters = {
            search: document.getElementById('globalSearch').value,
            status: document.getElementById('statusFilter').value,
            carnet_type: document.getElementById('carnetTypeFilter').value,
            date_from: document.getElementById('dateFrom').value,
            date_to: document.getElementById('dateTo').value,
            age_min: document.getElementById('ageMin').value,
            age_max: document.getElementById('ageMax').value,
            per_page: document.getElementById('perPageSelect').value
        };

        localStorage.setItem('adherents_filters', JSON.stringify(filters));
        showNotification('Filtres sauvegardés', 'success');
    }

    function loadSavedFilters() {
        const savedFilters = localStorage.getItem('adherents_filters');
        if (savedFilters) {
            const filters = JSON.parse(savedFilters);
            Object.keys(filters).forEach(key => {
                const element = document.getElementById(key === 'search' ? 'globalSearch' : key);
                if (element && filters[key]) {
                    element.value = filters[key];
                }
            });
        }
    }

    // Raccourcis clavier
    document.addEventListener('keydown', function(e) {
        // Ctrl + K pour focus sur la recherche
        if (e.ctrlKey && e.key === 'k') {
            e.preventDefault();
            document.getElementById('globalSearch').focus();
        }

        // Échap pour fermer les modals
        if (e.key === 'Escape') {
            const openModals = document.querySelectorAll('.modal.show');
            openModals.forEach(modal => {
                bootstrap.Modal.getInstance(modal).hide();
            });
        }
    });

    // Charger les filtres sauvegardés au démarrage
    document.addEventListener('DOMContentLoaded', function() {
        loadSavedFilters();
    });
</script>
