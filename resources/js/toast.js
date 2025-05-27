// resources/js/toast.js
function closeToast() {
    const toast = document.querySelector('.modern-toast');
    const overlay = document.querySelector('.toast-overlay');
    
    if (toast) {
        // Arrêter toutes les animations en cours
        toast.style.animation = 'none';
        overlay.style.animation = 'none';
        
        // Forcer l'affichage pour éviter les conflits
        toast.style.opacity = '1';
        toast.style.transform = 'translate(-50%, -50%) scale(1)';
        
        // Appliquer l'animation de sortie immédiatement
        requestAnimationFrame(() => {
            toast.style.animation = 'toastSlideOut 0.3s ease-in forwards';
            overlay.style.animation = 'overlayFadeOut 0.3s ease-in forwards';
        });
        
        // Supprimer les éléments après l'animation
        setTimeout(() => {
            if (toast.parentNode) toast.remove();
            if (overlay.parentNode) overlay.remove();
        }, 300);
    }
}

// Auto-suppression après 5 secondes (optionnel)
document.addEventListener('DOMContentLoaded', function() {
    const toast = document.querySelector('.modern-toast');
    if (toast) {
        // Ajouter un timer visible (optionnel)
        let timeLeft = 5;
        
        // Supprimer l'auto-suppression si l'utilisateur interagit
        let autoCloseTimer = setTimeout(() => {
            closeToast();
        }, 5000);
        
        // Annuler l'auto-suppression si l'utilisateur survole le toast
        toast.addEventListener('mouseenter', () => {
            clearTimeout(autoCloseTimer);
            toast.style.animationPlayState = 'paused';
        });
        
        // Reprendre l'auto-suppression quand l'utilisateur sort
        toast.addEventListener('mouseleave', () => {
            toast.style.animationPlayState = 'running';
            autoCloseTimer = setTimeout(() => {
                closeToast();
            }, 2000); // 2 secondes supplémentaires
        });
    }
});

// Alternative pour déclencher depuis n'importe où
window.closeToast = closeToast;