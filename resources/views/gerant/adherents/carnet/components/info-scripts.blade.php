<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Variables globales
        let currentStep = 1;
        let selectedBeneficiaires = [];
        let searchTimeout;

        // Initialisation
        initializeEventListeners();
        initializeFormValidation();
        initializeSearch();

        // === GESTION DES ÉVÉNEMENTS ===
        function initializeEventListeners() {
            // Recherche
            document.getElementById('searchBeneficiaires').addEventListener('input', handleSearch);

            // Sélection multiple
            document.getElementById('selectAll').addEventListener('change', handleSelectAll);
            document.querySelectorAll('.beneficiaire-checkbox').forEach(checkbox => {
                checkbox.addEventListener('change', handleBeneficiaireSelect);
            });

            // Tri des colonnes
            document.querySelectorAll('.table-sort').forEach(button => {
                button.addEventListener('click', handleSort);
            });

            // Navigation du formulaire multi-étapes
            document.getElementById('nextStep').addEventListener('click', nextStep);
            document.getElementById('prevStep').addEventListener('click', prevStep);

            // Aperçu photo
            document.querySelector('input[name="photoProfil"]').addEventListener('change', handlePhotoPreview);

            // Soumission du formulaire
            document.getElementById('addBeneficiaireForm').addEventListener('submit', handleFormSubmit);

            // Raccourcis clavier
            document.addEventListener('keydown', handleKeyboardShortcuts);
        }

        // === RECHERCHE ===
        function handleSearch(e) {
            const query = e.target.value.trim();

            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (query.length >= 2) {
                    searchBeneficiaires(query);
                    showSearchSuggestions(query);
                } else if (query.length === 0) {
                    resetSearch();
                }
            }, 300);
        }



        function showSearchSuggestions(query) {
            // Implémentation des suggestions de recherche
            const suggestions = document.getElementById('searchSuggestions');
            // Logique pour afficher les suggestions
        }

        function resetSearch() {
            location.reload(); // Recharger pour afficher tous les bénéficiaires
        }

        // === SÉLECTION MULTIPLE ===
        function handleSelectAll(e) {
            const checkboxes = document.querySelectorAll('.beneficiaire-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
            updateSelectedBeneficiaires();
        }

        function handleBeneficiaireSelect() {
            updateSelectedBeneficiaires();
            updateSelectAllState();
        }

        function updateSelectedBeneficiaires() {
            selectedBeneficiaires = Array.from(document.querySelectorAll('.beneficiaire-checkbox:checked'))
                .map(checkbox => parseInt(checkbox.value));
        }

        function updateSelectAllState() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.beneficiaire-checkbox');
            const checkedBoxes = document.querySelectorAll('.beneficiaire-checkbox:checked');

            if (checkedBoxes.length === 0) {
                selectAll.indeterminate = false;
                selectAll.checked = false;
            } else if (checkedBoxes.length === checkboxes.length) {
                selectAll.indeterminate = false;
                selectAll.checked = true;
            } else {
                selectAll.indeterminate = true;
            }
        }

        // === TRI DES COLONNES ===
        function handleSort(e) {
            const button = e.currentTarget;
            const sortBy = button.getAttribute('data-sort');
            const currentOrder = button.getAttribute('data-order') || 'asc';
            const newOrder = currentOrder === 'asc' ? 'desc' : 'asc';

            // Mettre à jour l'état visuel
            document.querySelectorAll('.table-sort').forEach(btn => {
                btn.classList.remove('sort-asc', 'sort-desc');
            });
            button.classList.add(`sort-${newOrder}`);
            button.setAttribute('data-order', newOrder);

            // Effectuer le tri
            sortTable(sortBy, newOrder);
        }

        function sortTable(column, order) {
            const tbody = document.getElementById('beneficiairesTableBody');
            const rows = Array.from(tbody.querySelectorAll('tr'));

            rows.sort((a, b) => {
                let aVal, bVal;

                switch (column) {
                    case 'beneficiaire':
                        aVal = a.querySelector('td:nth-child(2) .font-weight-medium').textContent
                            .trim();
                        bVal = b.querySelector('td:nth-child(2) .font-weight-medium').textContent
                            .trim();
                        break;
                    case 'code':
                        aVal = a.querySelector('td:nth-child(3)').textContent.trim();
                        bVal = b.querySelector('td:nth-child(3)').textContent.trim();
                        break;
                    case 'naissance':
                        aVal = new Date(a.querySelector('td:nth-child(4)').textContent.trim().split('/')
                            .reverse().join('-'));
                        bVal = new Date(b.querySelector('td:nth-child(4)').textContent.trim().split('/')
                            .reverse().join('-'));
                        break;
                    case 'status':
                        aVal = a.querySelector('td:nth-child(6)').textContent.trim();
                        bVal = b.querySelector('td:nth-child(6)').textContent.trim();
                        break;
                    case 'entree':
                        aVal = new Date(a.querySelector('td:nth-child(7)').textContent.trim().split('/')
                            .reverse().join('-'));
                        bVal = new Date(b.querySelector('td:nth-child(7)').textContent.trim().split('/')
                            .reverse().join('-'));
                        break;
                    default:
                        return 0;
                }

                if (aVal < bVal) return order === 'asc' ? -1 : 1;
                if (aVal > bVal) return order === 'asc' ? 1 : -1;
                return 0;
            });

            // Réinsérer les lignes triées
            rows.forEach(row => tbody.appendChild(row));
        }

        // === FORMULAIRE MULTI-ÉTAPES ===
        function nextStep() {
            if (validateCurrentStep()) {
                if (currentStep < 3) {
                    hideStep(currentStep);
                    currentStep++;
                    showStep(currentStep);
                    updateStepButtons();
                }
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                hideStep(currentStep);
                currentStep--;
                showStep(currentStep);
                updateStepButtons();
            }
        }

        function showStep(step) {
            document.getElementById(`step${step}`).style.display = 'block';
            document.getElementById(`step${step}`).classList.add('fade-in');
        }

        function hideStep(step) {
            document.getElementById(`step${step}`).style.display = 'none';
            document.getElementById(`step${step}`).classList.remove('fade-in');
        }

        function updateStepButtons() {
            const prevBtn = document.getElementById('prevStep');
            const nextBtn = document.getElementById('nextStep');
            const submitBtn = document.getElementById('submitBtn');

            prevBtn.style.display = currentStep > 1 ? 'block' : 'none';

            if (currentStep === 3) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'block';
            } else {
                nextBtn.style.display = 'block';
                submitBtn.style.display = 'none';
            }
        }

        function validateCurrentStep() {
            const currentStepElement = document.getElementById(`step${currentStep}`);
            const requiredFields = currentStepElement.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    showFieldError(field, 'Ce champ est requis');
                    isValid = false;
                } else {
                    clearFieldError(field);
                }
            });

            // Validation spécifique par étape
            if (currentStep === 3) {
                const password = document.querySelector('input[name="password"]');
                const confirmPassword = document.querySelector('input[name="password_confirmation"]');

                if (password.value !== confirmPassword.value) {
                    showFieldError(confirmPassword, 'Les mots de passe ne correspondent pas');
                    isValid = false;
                }
            }

            return isValid;
        }

        // === VALIDATION DES CHAMPS ===
        function initializeFormValidation() {
            const form = document.getElementById('addBeneficiaireForm');
            const inputs = form.querySelectorAll('input[required]');

            inputs.forEach(input => {
                input.addEventListener('blur', validateField);
                input.addEventListener('input', clearFieldError);
            });
        }

        function validateField(e) {
            const field = e.target;
            const value = field.value.trim();

            if (!value && field.hasAttribute('required')) {
                showFieldError(field, 'Ce champ est requis');
            } else if (field.type === 'email' && value && !isValidEmail(value)) {
                showFieldError(field, 'Format d\'email invalide');
            } else {
                clearFieldError(field);
            }
        }

        function showFieldError(field, message) {
            field.classList.add('is-invalid');
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.textContent = message;
            }
        }

        function clearFieldError(field) {
            field.classList.remove('is-invalid');
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.textContent = '';
            }
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        // === APERÇU PHOTO ===
        function handlePhotoPreview(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('photoPreview');
                    const img = document.getElementById('previewImage');
                    img.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }

        // === SOUMISSION DU FORMULAIRE ===
        function handleFormSubmit(e) {
            e.preventDefault();

            if (!validateCurrentStep()) {
                return;
            }

            const formData = new FormData(e.target);
            const submitBtn = document.getElementById('submitBtn');

            // Désactiver le bouton et afficher le loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
            Enregistrement...
        `;

            fetch(e.target.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Bénéficiaire ajouté avec succès', 'success');
                        bootstrap.Modal.getInstance(document.getElementById('modal-add-beneficiaire'))
                            .hide();
                        location.reload(); // Recharger pour afficher le nouveau bénéficiaire
                    } else {
                        showNotification(data.message || 'Erreur lors de l\'ajout', 'error');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showNotification('Erreur lors de l\'ajout du bénéficiaire', 'error');
                })
                .finally(() => {
                    // Réactiver le bouton
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1">
                    <polyline points="20,6 9,17 4,12"></polyline>
                </svg>
                Enregistrer
            `;
                });
        }

        // === ACTIONS SUR LES BÉNÉFICIAIRES ===
        window.viewBeneficiaire = function(id) {
            fetch(`{{ route('beneficiaires.show', '') }}/${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('beneficiaireDetails').innerHTML = data.html;
                        bootstrap.Modal.getOrCreateInstance(document.getElementById(
                            'modal-view-beneficiaire')).show();
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showNotification('Erreur lors du chargement des détails', 'error');
                });
        };

        window.editBeneficiaire = function(id) {
            fetch(`{{ route('beneficiaires.edit', '') }}/${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('editBeneficiaireForm').innerHTML = data.html;
                        bootstrap.Modal.getOrCreateInstance(document.getElementById(
                            'modal-edit-beneficiaire')).show();
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showNotification('Erreur lors du chargement du formulaire', 'error');
                });
        };

        window.deleteBeneficiaire = function(id) {
            document.getElementById('confirmDeleteBtn').onclick = function() {
                fetch(`{{ route('beneficiaires.destroy', '') }}/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showNotification('Bénéficiaire supprimé avec succès', 'success');
                            document.querySelector(`tr[data-beneficiaire-id="${id}"]`).remove();
                            updateBeneficiairesCount();
                        } else {
                            showNotification(data.message || 'Erreur lors de la suppression',
                                'error');
                        }
                        bootstrap.Modal.getInstance(document.getElementById(
                            'modal-delete-beneficiaire')).hide();
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        showNotification('Erreur lors de la suppression', 'error');
                    });
            };

            bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-delete-beneficiaire'))
                .show();
        };

        // === FILTRES ===
        window.filterBeneficiaires = function(filter) {
            const rows = document.querySelectorAll('#beneficiairesTableBody tr');

            rows.forEach(row => {
                const statusBadge = row.querySelector('.status-badge');
                if (!statusBadge) return;

                const status = statusBadge.textContent.trim().toLowerCase();

                switch (filter) {
                    case 'all':
                        row.style.display = '';
                        break;
                    case 'active':
                        row.style.display = status.includes('actif') ? '' : 'none';
                        break;
                    case 'inactive':
                        row.style.display = status.includes('inactif') ? '' : 'none';
                        break;
                }
            });

            updateBeneficiairesCount();
        };





        // === RACCOURCIS CLAVIER ===
        function handleKeyboardShortcuts(e) {
            if (e.ctrlKey && e.key === 'k') {
                e.preventDefault();
                document.getElementById('searchBeneficiaires').focus();
            }

            if (e.key === 'Escape') {
                // Fermer les modals ouverts
                const openModals = document.querySelectorAll('.modal.show');
                openModals.forEach(modal => {
                    bootstrap.Modal.getInstance(modal).hide();
                });
            }
        }

        // === UTILITAIRES ===
        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').style.display = 'none';
        }

        function updateBeneficiairesTable(beneficiaires) {
            // Mettre à jour le tableau avec les nouveaux données
            // Implémentation selon la structure des données retournées
        }

        function updatePagination(pagination) {
            // Mettre à jour la pagination
            document.getElementById('displayFrom').textContent = pagination.from || 0;
            document.getElementById('displayTo').textContent = pagination.to || 0;
            document.getElementById('totalBeneficiaires').textContent = pagination.total || 0;
        }

        function updateBeneficiairesCount() {
            const visibleRows = document.querySelectorAll(
                '#beneficiairesTableBody tr[style=""], #beneficiairesTableBody tr:not([style])');
            document.getElementById('beneficiairesCount').textContent = visibleRows.length;
        }

        function showNotification(message, type = 'info') {
            // Créer et afficher une notification toast
            const toast = document.createElement('div');
            toast.className =
                `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

            document.body.appendChild(toast);

            // Auto-remove après 5 secondes
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 5000);
        }

        // Réinitialiser le formulaire quand le modal se ferme
        document.getElementById('modal-add-beneficiaire').addEventListener('hidden.bs.modal', function() {
            currentStep = 1;
            document.getElementById('addBeneficiaireForm').reset();
            hideStep(2);
            hideStep(3);
            showStep(1);
            updateStepButtons();
            document.getElementById('photoPreview').style.display = 'none';

            // Nettoyer les erreurs de validation
            document.querySelectorAll('.is-invalid').forEach(field => {
                field.classList.remove('is-invalid');
            });
        });

        // Afficher les erreurs de validation si le modal doit s'ouvrir
        @if ($errors->any())
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-add-beneficiaire')).show();
        @endif
    });
</script>
