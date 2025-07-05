(() => {
    const config = {
        checkInterval: 800,
        emergencyKey: "KeyS",
        debug: true,
    };

    function emergencyScrollFix() {
        const modalVisible = document.querySelector(".modal.show");
        if (modalVisible) return; // ne pas corriger si une vraie modal est ouverte

        // Rétablir les styles de scroll uniquement si bloqué
        if (
            document.body.style.overflow === "hidden" ||
            getComputedStyle(document.body).overflow === "hidden"
        ) {
            document.body.style.overflow = "auto";
        }

        if (getComputedStyle(document.documentElement).overflow === "hidden") {
            document.documentElement.style.overflow = "auto";
        }

        // Supprimer des classes uniquement si aucune modale visible
        document.body.classList.remove("overflow-hidden");
        document.documentElement.classList.remove("overflow-hidden");

        if (config.debug) {
            console.log("✅ Scroll débloqué (sans casser Bootstrap)");
        }
    }

    function setupLivewireFix() {
        if (!window.Livewire) return;

        document.addEventListener("livewire:navigated", () =>
            setTimeout(emergencyScrollFix, 100)
        );
        document.addEventListener("livewire:load", () =>
            setTimeout(emergencyScrollFix, 100)
        );

        window.Livewire.hook("message.processed", () => {
            setTimeout(() => {
                if (getComputedStyle(document.body).overflow === "hidden") {
                    emergencyScrollFix();
                }
            }, 50);
        });
    }

    function setupEmergencyShortcut() {
        document.addEventListener("keydown", (e) => {
            if (e.ctrlKey && e.altKey && e.code === config.emergencyKey) {
                e.preventDefault();
                emergencyScrollFix();

                const notification = document.createElement("div");
                notification.innerHTML = "✅ Scroll corrigé !";
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: #28a745;
                    color: white;
                    padding: 10px 20px;
                    border-radius: 5px;
                    z-index: 9999;
                    font-weight: bold;
                `;
                document.body.appendChild(notification);
                setTimeout(() => notification.remove(), 2000);
            }
        });
    }

    function init() {
        setupLivewireFix();
        setupEmergencyShortcut();
        setInterval(emergencyScrollFix, config.checkInterval);

        if (config.debug) {
            console.log("🚀 Scroll watcher actif (mode doux)");
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }
})();
