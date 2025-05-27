// resources/js/pageLoader.js

class PageLoader {
    constructor() {
        this.loaderHtml = `
            <div id="page-loader" class="page-loader">
                <div class="page page-center">
                    <div class="container container-slim py-4">
                        <div class="text-center">
                            <div class="mb-3">
                                <a href="." class="navbar-brand navbar-brand-autodark">
                                    <img src="/images/logo-small.svg" height="36" alt="" />
                                </a>
                            </div>
                            <div class="text-secondary mb-3" id="loader-message">Chargement en cours...</div>
                            <div class="progress progress-sm">
                                <div class="progress-bar progress-bar-indeterminate"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        this.messages = {
            loading: 'Chargement en cours...',
            login: 'Connexion en cours...',
            logout: 'Déconnexion en cours...',
            register: 'Création du compte...',
            update: 'Mise à jour en cours...',
            delete: 'Suppression en cours...',
            save: 'Enregistrement en cours...',
            upload: 'Téléchargement en cours...',
            processing: 'Traitement en cours...',
            redirect: 'Redirection...'
        };

        this.init();
    }

    init() {
        // Créer le loader au chargement initial
        this.createLoader();

        // Intercepter les requêtes Axios
        this.setupAxiosInterceptors();

        // Intercepter les soumissions de formulaires
        this.setupFormInterceptors();

        // Intercepter la navigation
        this.setupNavigationInterceptors();

        // Cacher le loader quand la page est entièrement chargée
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => this.hide(), 500);
            });
        } else {
            this.hide();
        }
    }

    createLoader() {
        // Supprimer l'ancien loader s'il existe
        const existingLoader = document.getElementById('page-loader');
        if (existingLoader) {
            existingLoader.remove();
        }

        // Créer le nouveau loader
        const loaderElement = document.createElement('div');
        loaderElement.innerHTML = this.loaderHtml;
        document.body.appendChild(loaderElement.firstElementChild);

        // Ajouter les styles CSS
        this.addStyles();
    }

    addStyles() {
        if (!document.getElementById('page-loader-styles')) {
            const styles = `
                <style id="page-loader-styles">
                    .page-loader {
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: rgba(255, 255, 255, 0.95);
                        backdrop-filter: blur(5px);
                        z-index: 9999;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        opacity: 1;
                        visibility: visible;
                        transition: opacity 0.3s ease, visibility 0.3s ease;
                    }

                    .page-loader.hidden {
                        opacity: 0;
                        visibility: hidden;
                    }

                    .page-loader .page {
                        background: transparent;
                    }

                    body.dark .page-loader {
                        background: rgba(26, 32, 44, 0.95);
                    }

                    .progress-bar-indeterminate {
                        animation: indeterminate 2s infinite linear;
                        background: linear-gradient(90deg, transparent, #0969da, transparent);
                        background-size: 50% 100%;
                    }

                    @keyframes indeterminate {
                        0% { transform: translateX(-100%); }
                        100% { transform: translateX(200%); }
                    }
                </style>
            `;
            document.head.insertAdjacentHTML('beforeend', styles);
        }
    }

    show(message = 'loading') {
        const loader = document.getElementById('page-loader');
        const messageElement = document.getElementById('loader-message');

        if (loader) {
            messageElement.textContent = this.messages[message] || message;
            loader.classList.remove('hidden');
        } else {
            this.createLoader();
            this.show(message);
        }
    }

    hide() {
        const loader = document.getElementById('page-loader');
        if (loader) {
            loader.classList.add('hidden');
            setTimeout(() => {
                if (loader.classList.contains('hidden')) {
                    loader.style.display = 'none';
                }
            }, 300);
        }
    }

    setupAxiosInterceptors() {
        if (typeof axios !== 'undefined') {
            // Intercepteur de requête
            axios.interceptors.request.use(
                (config) => {
                    // Déterminer le type de requête pour afficher le bon message
                    let message = 'processing';

                    if (config.url?.includes('/login')) message = 'login';
                    else if (config.url?.includes('/logout')) message = 'logout';
                    else if (config.url?.includes('/register')) message = 'register';
                    else if (config.method === 'post') message = 'save';
                    else if (config.method === 'put' || config.method === 'patch') message = 'update';
                    else if (config.method === 'delete') message = 'delete';

                    this.show(message);
                    return config;
                },
                (error) => {
                    this.hide();
                    return Promise.reject(error);
                }
            );

            // Intercepteur de réponse
            axios.interceptors.response.use(
                (response) => {
                    this.hide();
                    return response;
                },
                (error) => {
                    this.hide();
                    return Promise.reject(error);
                }
            );
        }
    }

    setupFormInterceptors() {
        // Intercepter toutes les soumissions de formulaires
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (form.tagName === 'FORM') {
                let message = 'processing';

                // Déterminer le type d'action basé sur les classes ou attributs du formulaire
                if (form.classList.contains('login-form') || form.action.includes('/login')) {
                    message = 'login';
                } else if (form.classList.contains('register-form') || form.action.includes('/register')) {
                    message = 'register';
                } else if (form.classList.contains('delete-form') || form.querySelector('input[name="_method"][value="DELETE"]')) {
                    message = 'delete';
                } else if (form.querySelector('input[name="_method"][value="PUT"], input[name="_method"][value="PATCH"]')) {
                    message = 'update';
                } else {
                    message = 'save';
                }

                this.show(message);
            }
        });
    }

    setupNavigationInterceptors() {
        // Intercepter les clics sur les liens
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a');
            if (link && link.href && !link.href.startsWith('#') && !link.hasAttribute('download')) {
                // Vérifier si c'est un lien externe
                if (link.hostname !== window.location.hostname) return;

                // Vérifier si c'est un lien de déconnexion
                if (link.href.includes('/logout') || link.classList.contains('logout-link')) {
                    this.show('logout');
                } else if (!link.classList.contains('no-loader')) {
                    this.show('loading');
                }
            }
        });

        // Intercepter le bouton retour du navigateur
        window.addEventListener('popstate', () => {
            this.show('loading');
        });
    }

    // Méthodes publiques pour un contrôle manuel
    showLogin() { this.show('login'); }
    showLogout() { this.show('logout'); }
    showRegister() { this.show('register'); }
    showUpdate() { this.show('update'); }
    showDelete() { this.show('delete'); }
    showSave() { this.show('save'); }
    showUpload() { this.show('upload'); }
    showProcessing() { this.show('processing'); }
    showRedirect() { this.show('redirect'); }

    // Méthode pour personnaliser les messages
    setMessage(key, message) {
        this.messages[key] = message;
    }

    // Méthode pour ajouter de nouveaux types de messages
    addMessage(key, message) {
        this.messages[key] = message;
    }
}

// Initialiser le loader
const pageLoader = new PageLoader();

// Exporter pour utilisation dans d'autres modules
export default pageLoader;
