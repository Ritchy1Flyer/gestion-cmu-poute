<script>
    let currentStep = 1;

    document.addEventListener('DOMContentLoaded', function() {
        // Si erreurs Laravel, ouvrir le modal automatiquement
        @if ($errors->any())
            showCreateModal();
        @endif
    });

    // Affiche le modal d’ajout d’adhérent
    function showCreateModal() {
        const modal = new bootstrap.Modal(document.getElementById('modal-create-adherent'));
        modal.show();
        currentStep = 1;
        updateStepButtons();
    }

    // Gère le changement d’étape
    function changeStep(direction) {
        const totalSteps = 3;
        const newStep = currentStep + direction;

        if (newStep < 1 || newStep > totalSteps) return;

        if (direction > 0 && !validateCurrentStep()) return;

        // Masquer étape actuelle
        document.getElementById(`step-${currentStep}`).style.display = 'none';
        document.querySelector(`[data-step="${currentStep}"]`).classList.remove('active');

        // Afficher la nouvelle étape
        currentStep = newStep;
        document.getElementById(`step-${currentStep}`).style.display = 'block';
        document.querySelector(`[data-step="${currentStep}"]`).classList.add('active');

        updateStepButtons();
    }

    // Met à jour l'affichage des boutons
    function updateStepButtons() {
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');

        prevBtn.style.display = currentStep > 1 ? 'inline-block' : 'none';
        nextBtn.style.display = currentStep < 3 ? 'inline-block' : 'none';
        submitBtn.style.display = currentStep === 3 ? 'inline-block' : 'none';
    }

    // Validation simple des champs requis de l’étape actuelle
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

        return isValid;
    }
</script>
