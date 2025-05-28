// Variables globales
let loaderTimeout;
let percentageInterval;
let isLoaderActive = false;

// Configuration
const LOADER_CONFIG = {
    minDuration: 1500,
    maxDuration: 3500,
    showOnPageLoad: true
};

console.log('🔄 Loader script chargé');

// Fonction pour afficher le loader
function showLoader() {
    console.log('🟢 showLoader() appelée');
    
    const loaderOverlay = document.getElementById('loader-overlay');
    //const percentageElement = document.getElementById('loading-percentage');
    
    if (!loaderOverlay) {
        console.error('❌ Element loader-overlay non trouvé');
        return;
    }
    
    // Nettoyer les anciens timeouts
    if (loaderTimeout) clearTimeout(loaderTimeout);
    if (percentageInterval) clearInterval(percentageInterval);
    
    isLoaderActive = true;
    
    // Afficher le loader
    loaderOverlay.classList.add('active');
    console.log('✅ Loader affiché');
    
    // Animation du pourcentage
    // if (percentageElement) {
    //     let percentage = 0;
    //     percentageElement.textContent = '0%';
        
    //     percentageInterval = setInterval(() => {
    //         percentage += Math.random() * 10 + 2;
    //         if (percentage > 90) percentage = 90;
    //         percentageElement.textContent = Math.round(percentage) + '%';
    //     }, 150);
    // }
}

// Fonction pour masquer le loader
function hideLoader() {
    console.log('🔴 hideLoader() appelée');
    
    const loaderOverlay = document.getElementById('loader-overlay');
    const percentageElement = document.getElementById('loading-percentage');
    
    if (!loaderOverlay || !isLoaderActive) return;
    
    // Terminer l'animation du pourcentage
    // if (percentageInterval) {
    //     clearInterval(percentageInterval);
    //     if (percentageElement) {
    //         percentageElement.textContent = '100%';
    //     }
    // }
    
    // Délai aléatoire
    const delay = Math.random() * (LOADER_CONFIG.maxDuration - LOADER_CONFIG.minDuration) + LOADER_CONFIG.minDuration;
    
    loaderTimeout = setTimeout(() => {
        loaderOverlay.classList.remove('active');
        isLoaderActive = false;
        console.log('✅ Loader masqué');
    }, delay);
}

// Fonction pour masquer immédiatement
function hideLoaderImmediately() {
    console.log('⚡ hideLoaderImmediately() appelée');
    
    const loaderOverlay = document.getElementById('loader-overlay');
    
    if (loaderTimeout) clearTimeout(loaderTimeout);
    //if (percentageInterval) clearInterval(percentageInterval);
    
    if (loaderOverlay) {
        loaderOverlay.classList.remove('active');
    }
    
    isLoaderActive = false;
    console.log('✅ Loader masqué immédiatement');
}

// Fonction de test (pour debug)
function testLoader() {
    console.log('🧪 Test du loader');
    showLoader();
    setTimeout(hideLoaderImmediately, 3000);
}

// Initialisation quand le DOM est prêt
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLoader);
} else {
    initLoader();
}

function initLoader() {
    console.log('🚀 Initialisation du loader');
    
    // Vérifier que l'élément existe
    const loaderOverlay = document.getElementById('loader-overlay');
    if (!loaderOverlay) {
        console.error('❌ Element #loader-overlay non trouvé dans le DOM');
        return;
    }
    
    console.log('✅ Element loader trouvé');
    
    // Afficher le loader au chargement initial si configuré
    if (LOADER_CONFIG.showOnPageLoad && document.readyState !== 'complete') {
        showLoader();
    }
    
    // Gestion des liens
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a');
        if (link) {
            const href = link.getAttribute('href');
            console.log('🔗 Clic sur lien:', href);
            
            if (href && 
                !href.startsWith('#') && 
                !href.startsWith('javascript:') && 
                !href.startsWith('mailto:') && 
                !href.startsWith('tel:')) {
                
               // console.log('📤 Affichage loader pour navigation');
                showLoader();
            }
        }
    });
    
    // Gestion des formulaires
    document.addEventListener('submit', function(e) {
        const form = e.target;
        const action = form.getAttribute('action');
        //console.log('📋 Soumission formulaire:', action);
        
        if (action && action !== '#' && !action.startsWith('javascript:')) {
            //console.log('📤 Affichage loader pour formulaire');
            showLoader();
        }
    });
    
    // Masquer le loader quand la page est chargée
    if (document.readyState === 'complete') {
        setTimeout(hideLoaderImmediately, 100);
    } else {
        window.addEventListener('load', function() {
            console.log('📄 Page complètement chargée');
            setTimeout(hideLoaderImmediately, 200);
        });
    }
    
    // Navigation avec le bouton précédent
    window.addEventListener('pageshow', function(e) {
        if (e.persisted) {
            console.log('🔙 Page restaurée depuis le cache');
            hideLoaderImmediately();
        }
    });
    
    // Sécurité: masquer le loader après 10 secondes max
    setTimeout(() => {
        if (isLoaderActive) {
           // console.log('⏰ Timeout sécurité - masquage forcé du loader');
            hideLoaderImmediately();
        }
    }, 10000);
}

// Exposition des fonctions pour debug
window.showLoader = showLoader;
window.hideLoader = hideLoader;
window.hideLoaderImmediately = hideLoaderImmediately;
window.testLoader = testLoader;

//console.log('✅ Fonctions loader exposées dans window');