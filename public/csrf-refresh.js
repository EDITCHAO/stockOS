// Script pour rafraîchir automatiquement le token CSRF
// Évite l'erreur "419 Page Expired"

(function() {
    // Fonction pour obtenir le token CSRF actuel
    function getCsrfToken() {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        return metaTag ? metaTag.content : null;
    }

    // Fonction pour rafraîchir le token CSRF
    function refreshCsrfToken() {
        fetch('/api/csrf-token', {
            method: 'GET',
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(data => {
            if (data.token) {
                // Mettre à jour le meta tag
                const metaTag = document.querySelector('meta[name="csrf-token"]');
                if (metaTag) {
                    metaTag.content = data.token;
                }

                // Mettre à jour tous les champs CSRF dans les formulaires
                document.querySelectorAll('input[name="_token"]').forEach(input => {
                    input.value = data.token;
                });

                console.log('✅ Token CSRF rafraîchi');
            }
        })
        .catch(error => {
            console.error('❌ Erreur lors du rafraîchissement du token CSRF:', error);
        });
    }

    // Rafraîchir le token toutes les 30 minutes
    setInterval(refreshCsrfToken, 30 * 60 * 1000);

    // Rafraîchir le token quand la page devient visible (retour de l'utilisateur)
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            refreshCsrfToken();
        }
    });

    // Intercepter les erreurs 419 et rafraîchir automatiquement
    window.addEventListener('error', function(event) {
        if (event.message && event.message.includes('419')) {
            console.log('⚠️ Erreur 419 détectée, rafraîchissement du token...');
            refreshCsrfToken();
            
            // Afficher un message à l'utilisateur
            const message = document.createElement('div');
            message.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #fef3c7; border-left: 4px solid #f59e0b; padding: 16px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 9999; max-width: 400px;';
            message.innerHTML = `
                <div style="display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-exclamation-triangle" style="color: #f59e0b; font-size: 24px;"></i>
                    <div>
                        <strong style="color: #92400e;">Session expirée</strong>
                        <p style="color: #78350f; margin: 4px 0 0 0; font-size: 14px;">Veuillez soumettre à nouveau le formulaire.</p>
                    </div>
                </div>
            `;
            document.body.appendChild(message);
            
            setTimeout(() => {
                message.remove();
            }, 5000);
        }
    });

    // Ajouter le token CSRF aux requêtes AJAX
    if (window.fetch) {
        const originalFetch = window.fetch;
        window.fetch = function(...args) {
            const [url, options = {}] = args;
            
            // Ajouter le token CSRF aux requêtes POST, PUT, DELETE
            if (options.method && ['POST', 'PUT', 'DELETE', 'PATCH'].includes(options.method.toUpperCase())) {
                const token = getCsrfToken();
                if (token) {
                    options.headers = options.headers || {};
                    if (options.headers instanceof Headers) {
                        options.headers.append('X-CSRF-TOKEN', token);
                    } else {
                        options.headers['X-CSRF-TOKEN'] = token;
                    }
                }
            }
            
            return originalFetch.apply(this, [url, options]);
        };
    }

    console.log('✅ Protection CSRF activée');
})();
