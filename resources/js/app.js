// ================================
// IMPORTS DES DÉPENDANCES
// ================================

// Bootstrap et configuration de base
import './bootstrap';
import { Dropdown, Modal, Tooltip, Popover } from 'bootstrap';

// Tabler UI Framework
import '@tabler/core/js/tabler-theme.js';

// Librairies de graphiques et cartes
import ApexCharts from 'apexcharts';
import jsVectorMap from 'jsvectormap';
import 'jsvectormap/dist/maps/world.js';
import 'jsvectormap/dist/maps/world-merc.js';
import './toast';
import './deleteConfirmation';
import './pageLoader';

// Alpine.js pour la réactivité
import Alpine from 'alpinejs';

// ================================
// CONFIGURATION GLOBALE
// ================================

// Rendre Bootstrap disponible globalement
window.bootstrap = {
    Dropdown,
    Modal,
    Tooltip,
    Popover
    // Ajoutez ici les autres composants si nécessaire
};

// Rendre Alpine disponible globalement
window.Alpine = Alpine;

// Fonction pour réinitialiser un dropdown spécifique
window.reinitializeDropdown = function (element) {
    if (typeof element === 'string') {
        element = document.querySelector(element);
    }

    if (element) {
        // Supprimer l'instance existante
        const existingInstance = Dropdown.getInstance(element);
        if (existingInstance) {
            existingInstance.dispose();
        }

        // Créer une nouvelle instance
        return new Dropdown(element);
    }
};

// Fonction pour réinitialiser tous les dropdowns
window.reinitializeAllDropdowns = initializeDropdowns;

// ================================
// DÉMARRAGE DE L'APPLICATION
// ================================

// Démarrer Alpine.js
Alpine.start();
