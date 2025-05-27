// ================================
// IMPORTS DES DÉPENDANCES
// ================================

// Bootstrap et configuration de base
import './bootstrap';
//import * as bootstrap from 'bootstrap';
import { Dropdown, Modal, Tooltip, Popover } from 'bootstrap';

// Tabler UI Framework
//import '@tabler/core/dist/js/tabler.min.js';
import '@tabler/core/js/tabler-theme.js';


// Librairies de graphiques et cartes
import ApexCharts from 'apexcharts';
import jsVectorMap from 'jsvectormap';
import 'jsvectormap/dist/maps/world.js';
import 'jsvectormap/dist/maps/world-merc.js';
import './toast';
import './deleteConfirmation'
//import './pageLoader';

// Alpine.js pour la réactivité
import Alpine from 'alpinejs';

// ================================
// CONFIGURATION GLOBALE
// ================================

// Rendre Bootstrap disponible globalement
 //window.bootstrap = bootstrap;
 window.bootstrap = {
    Dropdown,
    Modal,
    Tooltip,
    Popover
    // Ajoutez ici les autres composants si nécessaire
};

// Rendre Alpine disponible globalement
window.Alpine = Alpine;

// ================================
// SYSTÈME DE CHARGEMENT MODERNE
// ================================

 class ModernLoader {
    constructor() {
        this.isLoading = false;
        this.loadingOverlay = null;
        this.progressBar = null;
        this.init();
    }

    init() {
        this.createLoadingOverlay();
        this.setupFormInterceptors();
        this.setupLinkInterceptors();
        this.setupAjaxInterceptors();
    }

    createLoadingOverlay() {
        // Créer l'overlay de chargement avec animation moderne
        const overlay = document.createElement('div');
        overlay.id = 'modern-loading-overlay';
        overlay.innerHTML = `
            <div class="loading-backdrop">
                <div class="loading-container">
                    <div class="loading-spinner">
                        <div class="spinner-ring"></div>
                        <div class="spinner-ring"></div>
                        <div class="spinner-ring"></div>
                    </div>
                    <div class="loading-text">Traitement en cours...</div>
                    <div class="loading-progress">
                        <div class="progress-bar"></div>
                    </div>
                </div>
            </div>
        `;
        
        // Ajouter les styles CSS
        const styles = `
            <style>
            #modern-loading-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 9999;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
                pointer-events: none;
            }

            #modern-loading-overlay.active {
                opacity: 1;
                visibility: visible;
                pointer-events: all;
            }

            .loading-backdrop {
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.7);
                backdrop-filter: blur(8px);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .loading-container {
                text-align: center;
                color: white;
                transform: translateY(20px);
                transition: transform 0.3s ease;
            }

            #modern-loading-overlay.active .loading-container {
                transform: translateY(0);
            }

            .loading-spinner {
                position: relative;
                width: 60px;
                height: 60px;
                margin: 0 auto 20px;
            }

            .spinner-ring {
                position: absolute;
                width: 100%;
                height: 100%;
                border: 3px solid transparent;
                border-top: 3px solid #3b82f6;
                border-radius: 50%;
                animation: spin 1.2s linear infinite;
            }

            .spinner-ring:nth-child(2) {
                animation-delay: -0.4s;
                border-top-color: #10b981;
            }

            .spinner-ring:nth-child(3) {
                animation-delay: -0.8s;
                border-top-color: #f59e0b;
            }

            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            .loading-text {
                font-size: 16px;
                margin-bottom: 20px;
                font-weight: 500;
            }

            .loading-progress {
                width: 200px;
                height: 4px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 2px;
                overflow: hidden;
                margin: 0 auto;
            }

            .progress-bar {
                height: 100%;
                background: linear-gradient(90deg, #3b82f6, #10b981);
                border-radius: 2px;
                width: 0%;
                transition: width 0.3s ease;
                animation: progressPulse 1.5s ease-in-out infinite;
            }

            @keyframes progressPulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.7; }
            }

            /* Animation pour les éléments de page */
            .page-transition {
                transition: opacity 0.2s ease, transform 0.2s ease;
            }

            .page-transition.loading {
                opacity: 0.7;
                transform: scale(0.98);
                pointer-events: none;
            }

            /* Styles pour les boutons en chargement */
            .btn-loading {
                position: relative;
                pointer-events: none;
                opacity: 0.7;
            }

            .btn-loading::after {
                content: '';
                position: absolute;
                width: 16px;
                height: 16px;
                margin: auto;
                border: 2px solid transparent;
                border-top-color: currentColor;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                top: 0;
                left: 0;
                bottom: 0;
                right: 0;
            }
            </style>
        `;

        document.head.insertAdjacentHTML('beforeend', styles);
        document.body.appendChild(overlay);
        
        this.loadingOverlay = overlay;
        this.progressBar = overlay.querySelector('.progress-bar');
    }

    show(message = 'Traitement en cours...', showProgress = true) {
        if (this.isLoading) return;
        
        this.isLoading = true;
        
        // Mettre à jour le message
        const textElement = this.loadingOverlay.querySelector('.loading-text');
        textElement.textContent = message;
        
        // Afficher/masquer la barre de progression
        const progressElement = this.loadingOverlay.querySelector('.loading-progress');
        progressElement.style.display = showProgress ? 'block' : 'none';
        
        // Réinitialiser la progression
        if (showProgress) {
            this.setProgress(0);
            this.animateProgress();
        }
        
        // Ajouter la classe de transition à la page
        //document.body.classList.add('page-transition', 'loading');
        
        // Afficher l'overlay avec animation
        requestAnimationFrame(() => {
            this.loadingOverlay.classList.add('active');
        });
    }

    hide() {
        if (!this.isLoading) return;
        
        this.isLoading = false;
        
        // Masquer l'overlay
        this.loadingOverlay.classList.remove('active');
        
        // Retirer la classe de transition de la page
        setTimeout(() => {
            document.body.classList.remove('page-transition', 'loading');
        }, 300);
    }

    setProgress(percentage) {
        if (this.progressBar) {
            this.progressBar.style.width = `${Math.min(100, Math.max(0, percentage))}%`;
        }
    }

    animateProgress() {
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.random() * 15;
            if (progress >= 90) {
                progress = 90;
                clearInterval(interval);
            }
            this.setProgress(progress);
        }, 200);
        
        return interval;
    }

    setupFormInterceptors() {
        // Intercepter les soumissions de formulaires
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (form.classList.contains('no-loading')) return;
            
            // Ajouter classe de chargement au bouton submit
            const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
            if (submitBtn) {
                submitBtn.classList.add('btn-loading');
                submitBtn.disabled = true;
            }
            
            this.show('Enregistrement en cours...');
            
            // Si c'est un formulaire AJAX, on gère différemment
            if (form.classList.contains('ajax-form')) {
                e.preventDefault();
                this.handleAjaxForm(form);
            }
        });
    }

    setupLinkInterceptors() {
        // Intercepter les clics sur les liens (sauf ceux avec data-no-loading)
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a');
            if (!link || link.hasAttribute('data-no-loading') || 
                link.getAttribute('href')?.startsWith('#') ||
                link.getAttribute('target') === '_blank') return;
            
            this.show('Chargement de la page...');
        });
    }

    setupAjaxInterceptors() {
        // Intercepter les requêtes fetch
        const originalFetch = window.fetch;
        window.fetch = (...args) => {
            const [url, options = {}] = args;
            
            if (options.noLoading) {
                delete options.noLoading;
                return originalFetch(...args);
            }
            
            this.show('Chargement...');
            
            return originalFetch(...args)
                .then(response => {
                    this.hide();
                    return response;
                })
                .catch(error => {
                    this.hide();
                    throw error;
                });
        };
    }

    async handleAjaxForm(form) {
        try {
            const formData = new FormData(form);
            const response = await fetch(form.action || window.location.href, {
                method: form.method || 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                noLoading: true
            });

            if (response.ok) {
                const data = await response.json();
                this.hide();
                
                // Émettre un événement personnalisé pour notifier le succès
                window.dispatchEvent(new CustomEvent('ajaxFormSuccess', { 
                    detail: { data, form } 
                }));
                
                // Optionnel: redirection ou mise à jour de contenu
                if (data.redirect) {
                    this.show('Redirection...');
                    window.location.href = data.redirect;
                } else if (data.reload) {
                    this.show('Actualisation...');
                    window.location.reload();
                }
            } else {
                throw new Error('Erreur de soumission');
            }
        } catch (error) {
            this.hide();
            console.error('Erreur Ajax:', error);
            
            // Émettre un événement d'erreur
            window.dispatchEvent(new CustomEvent('ajaxFormError', { 
                detail: { error, form } 
            }));
        }
    }

 }

// ================================
// CONFIGURATION ALPINE.JS
// ================================

// Configuration des données Alpine avant le démarrage
document.addEventListener('alpine:init', () => {
    // Handler pour les modals avec gestion d'erreurs
    Alpine.data('modalHandler', () => ({
        init() {
            // Auto-ouvrir le modal s'il y a des erreurs
            if (this.hasErrors) {
                this.$nextTick(() => {
                    const modal = new bootstrap.Modal(this.$refs.modal);
                    modal.show();
                });
            }
        }
    }));

//     // Handler pour le système de chargement
    Alpine.data('loadingHandler', () => ({
        isLoading: false,
        
        showLoading(message = 'Chargement...') {
            this.isLoading = true;
            window.modernLoader.show(message);
        },
        
        hideLoading() {
            this.isLoading = false;
            window.modernLoader.hide();
        },
        
        async submitForm(form, message = 'Enregistrement...') {
            this.showLoading(message);
            try {
                await window.modernLoader.handleAjaxForm(form);
            } catch (error) {
                this.hideLoading();
                throw error;
            }
        }
    }));
 });

// =================================
// INITIALISATION DE L'APPLICATION
// =================================

 document.addEventListener('DOMContentLoaded', () => {
//     // Initialiser le système de chargement moderne
     window.modernLoader = new ModernLoader();
    
    // Gérer les événements de succès/erreur Ajax
    window.addEventListener('ajaxFormSuccess', (e) => {
        // Afficher une notification de succès
        console.log('Formulaire soumis avec succès:', e.detail);
        
        // Vous pouvez ajouter ici une notification toast
        // showToast('Enregistrement réussi !', 'success');
    });
    
    window.addEventListener('ajaxFormError', (e) => {
        // Afficher une notification d'erreur
        console.error('Erreur de formulaire:', e.detail);
        
        // Vous pouvez ajouter ici une notification toast
        // showToast('Erreur lors de l\'enregistrement', 'error');
    });
    
    // Masquer le loader au chargement initial de la page
    window.addEventListener('load', () => {
        setTimeout(() => {
            if (window.modernLoader) {
                window.modernLoader.hide();
            }
        }, 500);
    });
 });
// Fonction pour réinitialiser un dropdown spécifique
 window.reinitializeDropdown = function(element) {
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