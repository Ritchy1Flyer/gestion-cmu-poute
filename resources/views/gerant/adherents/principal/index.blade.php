@extends('layouts.default-dasbord')

@section('contenu')
    <!-- Composant Livewire principal -->
    @livewire('adherent-principal-manager')


    <!-- Modals -->
    @include('gerant.adherents.principal.components.create-modal', [
        'typeCarnet' => \App\Enums\CarnetType::cases(),
    ])

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if ($errors->any())
                var modal = new bootstrap.Modal(document.getElementById('modal-create-adherent'));
                modal.show();
            @endif
        });
    </script>
    <script>
        // Scripts pour les notifications et interactions
        document.addEventListener('livewire:init', () => {
            Livewire.on('filters-reset', () => {
                if (typeof toastr !== 'undefined') {
                    toastr.info('Filtres réinitialisés');
                }
            });

            Livewire.on('filters-saved', (event) => {
                if (typeof toastr !== 'undefined') {
                    toastr.success(event.message);
                }
            });

            Livewire.on('show-alert', (event) => {
                if (typeof toastr !== 'undefined') {
                    toastr[event.type](event.message);
                }
            });
        });

        // Fonctions pour les actions individuelles
        function viewAdherent(id) {
            // Logique pour voir les détails
            console.log('Voir adhérent:', id);
        }

        function editAdherent(id) {
            // Logique pour modifier
            console.log('Modifier adhérent:', id);
        }

        function deleteAdherent(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet adhérent ?')) {
                // Logique pour supprimer
                console.log('Supprimer adhérent:', id);
            }
        }

        function generateCard(id) {
            // Logique pour générer la carte
            console.log('Générer carte pour:', id);
        }

        function sendCredentials(id) {
            // Logique pour envoyer les identifiants
            console.log('Envoyer identifiants pour:', id);
        }
    </script>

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



    @include('gerant.adherents.principal.components.scripts')
@endsection
