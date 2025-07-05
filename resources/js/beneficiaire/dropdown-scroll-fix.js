/* ===== SOLUTION JAVASCRIPT GLOBALE POUR LES DROPDOWNS ET MODALS ===== */

(() => {
    // Variables globales
    let originalBodyOverflow = "";
    let originalBodyPaddingRight = "";
    let Livewire; // Declaration of Livewire variable

    // 1. Fonction d'initialisation
    function initDropdownFix() {
        // Sauvegarder les styles originaux du body
        originalBodyOverflow = document.body.style.overflow;
        originalBodyPaddingRight = document.body.style.paddingRight;

        // Appliquer les corrections
        fixBootstrapDropdowns();
        fixLivewireDropdowns();
        fixModalInteractions();
        setupEventListeners();
        setupKeyboardShortcuts();
    }

    // 2. Correction des dropdowns Bootstrap
    function fixBootstrapDropdowns() {
        // Empêcher Bootstrap de modifier le body
        document.addEventListener("show.bs.dropdown", (e) => {
            // Ne pas bloquer le scroll
            document.body.style.overflow = "auto";
            document.body.style.paddingRight = "0px";

            // Ajouter classe pour identification
            e.target.closest(".dropdown").classList.add("dropdown-active");

            // Repositionner si nécessaire
            setTimeout(() => {
                repositionDropdown(e.target);
            }, 10);
        });

        document.addEventListener("hide.bs.dropdown", (e) => {
            // Restaurer les styles
            document.body.style.overflow = originalBodyOverflow;
            document.body.style.paddingRight = originalBodyPaddingRight;

            // Retirer la classe
            e.target.closest(".dropdown").classList.remove("dropdown-active");
        });

        // Correction pour les dropdowns dans les tables
        document.addEventListener("shown.bs.dropdown", (e) => {
            const dropdown = e.target.closest(".dropdown");
            const menu = dropdown.querySelector(".dropdown-menu");

            if (menu) {
                // Assurer la position correcte
                menu.style.position = "absolute";
                menu.style.top = "100%";
                menu.style.left = "0";
                menu.style.zIndex = "1000";

                // Vérifier si le dropdown dépasse
                const rect = menu.getBoundingClientRect();
                const viewportHeight = window.innerHeight;

                if (rect.bottom > viewportHeight) {
                    menu.style.top = "auto";
                    menu.style.bottom = "100%";
                }
            }
        });
    }

    // 3. Correction des dropdowns Livewire
    function fixLivewireDropdowns() {
        // Attendre que Livewire soit chargé
        document.addEventListener("livewire:init", () => {
            Livewire = window.Livewire; // Import or declare Livewire variable
            // Hook pour les mises à jour Livewire
            Livewire.hook("morph.updated", ({ el, component }) => {
                // Réappliquer les corrections après mise à jour
                setTimeout(() => {
                    fixDropdownsInElement(el);
                }, 50);
            });

            // Hook pour les éléments ajoutés
            Livewire.hook("element.updated", ({ el, component }) => {
                fixDropdownsInElement(el);
            });
        });

        // Gestion des suggestions de recherche
        document.addEventListener("input", (e) => {
            if (e.target.hasAttribute("wire:model.live.debounce.300ms")) {
                setTimeout(() => {
                    fixSuggestionDropdowns();
                }, 350);
            }
        });
    }

    // 4. Correction des interactions avec les modals
    function fixModalInteractions() {
        document.addEventListener("show.bs.modal", (e) => {
            // Fermer tous les dropdowns ouverts
            closeAllDropdowns();

            // Sauvegarder l'état du scroll
            originalBodyOverflow = document.body.style.overflow;
            originalBodyPaddingRight = document.body.style.paddingRight;
        });

        document.addEventListener("hide.bs.modal", (e) => {
            // Restaurer le scroll après fermeture du modal
            setTimeout(() => {
                document.body.style.overflow = "auto";
                document.body.style.paddingRight = "0px";
            }, 150);
        });
    }

    // 5. Configuration des event listeners
    function setupEventListeners() {
        // Fermer les dropdowns au clic extérieur
        document.addEventListener("click", (e) => {
            if (
                !e.target.closest(".dropdown") &&
                !e.target.closest(".livewire-suggestions")
            ) {
                closeAllDropdowns();
                closeLivewireSuggestions();
            }
        });

        // Gestion du scroll
        window.addEventListener("scroll", () => {
            repositionVisibleDropdowns();
        });

        // Gestion du redimensionnement
        window.addEventListener("resize", () => {
            repositionVisibleDropdowns();
        });

        // Empêcher la propagation du scroll dans les dropdowns
        document.addEventListener("wheel", (e) => {
            if (e.target.closest(".dropdown-menu")) {
                e.stopPropagation();
            }
        });
    }

    // 6. Raccourcis clavier
    function setupKeyboardShortcuts() {
        document.addEventListener("keydown", (e) => {
            // Échap pour fermer les dropdowns
            if (e.key === "Escape") {
                closeAllDropdowns();
                closeLivewireSuggestions();
            }

            // Ctrl+K pour la recherche
            if (e.ctrlKey && e.key === "k") {
                e.preventDefault();
                const searchInput = document.querySelector(
                    'input[wire\\:model\\.live\\.debounce\\.300ms="globalSearch"]'
                );
                if (searchInput) {
                    searchInput.focus();
                }
            }
        });
    }

    // 7. Fonctions utilitaires
    function repositionDropdown(trigger) {
        const dropdown = trigger.closest(".dropdown");
        const menu = dropdown.querySelector(".dropdown-menu");

        if (menu && menu.classList.contains("show")) {
            const rect = menu.getBoundingClientRect();
            const viewportHeight = window.innerHeight;
            const viewportWidth = window.innerWidth;

            // Repositionner verticalement si nécessaire
            if (rect.bottom > viewportHeight) {
                menu.style.top = "auto";
                menu.style.bottom = "100%";
            }

            // Repositionner horizontalement si nécessaire
            if (rect.right > viewportWidth) {
                menu.style.left = "auto";
                menu.style.right = "0";
            }
        }
    }

    function repositionVisibleDropdowns() {
        document.querySelectorAll(".dropdown-menu.show").forEach((menu) => {
            const dropdown = menu.closest(".dropdown");
            const trigger = dropdown.querySelector(".dropdown-toggle");
            if (trigger) {
                repositionDropdown(trigger);
            }
        });
    }

    function closeAllDropdowns() {
        document.querySelectorAll(".dropdown-menu.show").forEach((menu) => {
            menu.classList.remove("show");
            const dropdown = menu.closest(".dropdown");
            if (dropdown) {
                dropdown.classList.remove("dropdown-active");
            }
        });
    }

    function closeLivewireSuggestions() {
        document
            .querySelectorAll(
                '.livewire-suggestions, .dropdown-menu.show[style*="position: absolute"]'
            )
            .forEach((menu) => {
                menu.classList.remove("show");
                menu.style.display = "none";
            });
    }

    function fixDropdownsInElement(element) {
        element.querySelectorAll(".dropdown-menu").forEach((menu) => {
            menu.style.position = "absolute";
            menu.style.zIndex = "1000";
        });
    }

    function fixSuggestionDropdowns() {
        document.querySelectorAll(".dropdown-menu.show").forEach((menu) => {
            if (menu.closest(".input-group")) {
                menu.classList.add("livewire-suggestions");
                menu.style.position = "absolute";
                menu.style.top = "100%";
                menu.style.left = "0";
                menu.style.right = "0";
                menu.style.zIndex = "1000";
            }
        });
    }

    // 8. Fonction de réparation d'urgence
    function emergencyFix() {
        // Restaurer le scroll du body
        document.body.style.overflow = "auto";
        document.body.style.paddingRight = "0px";
        document.body.style.position = "static";

        // Fermer tous les dropdowns
        closeAllDropdowns();
        closeLivewireSuggestions();

        // Réappliquer les styles CSS
        document.querySelectorAll(".dropdown-menu").forEach((menu) => {
            menu.style.position = "absolute";
            menu.style.zIndex = "1000";
        });
    }

    // 9. Initialisation
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initDropdownFix);
    } else {
        initDropdownFix();
    }

    // 10. Exposer les fonctions globalement pour le debug
    window.DropdownFix = {
        init: initDropdownFix,
        emergency: emergencyFix,
        closeAll: closeAllDropdowns,
        reposition: repositionVisibleDropdowns,
    };

    // 11. Auto-réparation en cas de problème
    setInterval(() => {
        // Vérifier si le body est bloqué
        if (
            document.body.style.overflow === "hidden" &&
            !document.querySelector(".modal.show")
        ) {
            console.warn("Dropdown Fix: Body scroll was blocked, fixing...");
            emergencyFix();
        }
    }, 5000);
})();
