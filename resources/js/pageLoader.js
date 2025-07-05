import gsap from 'gsap';
        window.addEventListener('load', () => {
            const loader = document.getElementById('page-loader');
            const body = document.body;
            const progressBar = document.getElementById('progress-bar');
            const loadingSteps = document.getElementById('loading-steps');
            const floatingElements = document.querySelectorAll('.floating-element');

            // Messages de chargement
            const loadingMessages = [
                'Initialisation du système...',
                'Vérification des connexions...',
                'Chargement des données CMU...',
                'Configuration de la sécurité...',
                'Préparation de l\'interface...',
                'Finalisation...'
            ];

            let currentStep = 0;
            let progress = 0;

            // Animation des éléments flottants
            floatingElements.forEach((element, index) => {
                gsap.to(element, {
                    y: "random(-30, 30)",
                    x: "random(-20, 20)",
                    rotation: "random(-15, 15)",
                    duration: "random(3, 6)",
                    repeat: -1,
                    yoyo: true,
                    ease: "sine.inOut",
                    delay: index * 0.2
                });
            });

            // Animation de la croix médicale
            gsap.to('.medical-cross', {
                rotation: 360,
                duration: 5,
                repeat: -1,
                ease: "none"
            });

            // Animation du texte de chargement
            gsap.fromTo('.loading-text', {
                opacity: 0,
                y: 20
            }, {
                opacity: 1,
                y: 0,
                duration: 1,
                ease: "power2.out"
            });

            // Simulation du chargement avec progression
            const loadingInterval = setInterval(() => {
                progress += Math.random() * 20 + 10;
                
                if (progress >= 100) {
                    progress = 100;
                    clearInterval(loadingInterval);
                    
                    // Animation de sortie du loader
                    setTimeout(() => {
                        gsap.to(loader, {
                            opacity: 0,
                            scale: 0.9,
                            duration: 1.5,
                            ease: "power2.inOut",
                            onComplete: () => {
                                loader.style.display = "none";
                               body.style.overflow = "auto";
                                
                            }
                        });
                    }, 500);
                }

                // Mise à jour de la barre de progression
                gsap.to(progressBar, {
                    width: `${Math.min(progress, 100)}%`,
                    duration: 0.3,
                    ease: "power2.out"
                });

                // Mise à jour du message de chargement
                const stepIndex = Math.floor((progress / 100) * loadingMessages.length);
                if (stepIndex !== currentStep && stepIndex < loadingMessages.length) {
                    currentStep = stepIndex;
                    
                    gsap.to(loadingSteps, {
                        opacity: 0,
                        duration: 0.2,
                        onComplete: () => {
                            loadingSteps.textContent = loadingMessages[currentStep];
                            gsap.to(loadingSteps, {
                                opacity: 1,
                                duration: 0.2
                            });
                        }
                    });
                }
            }, 100);
        });
    