// Système de rapport de bugs automatique pour StockOS
(function() {
    'use strict';

    // Configuration
    const BUG_REPORT_ENDPOINT = '/api/bug-report';
    const MAX_STACK_LENGTH = 5000; // Limiter la taille du stack trace

    // Fonction pour envoyer le rapport de bug
    function sendBugReport(errorData) {
        // Récupérer le token CSRF
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        if (!csrfToken) {
            console.error('CSRF token non trouvé');
            return;
        }

        // Préparer les données
        const reportData = {
            error_message: errorData.message || 'Erreur inconnue',
            error_stack: errorData.stack ? errorData.stack.substring(0, MAX_STACK_LENGTH) : '',
            url: window.location.href,
            user_agent: navigator.userAgent,
            timestamp: new Date().toISOString(),
            screen_size: `${window.innerWidth}x${window.innerHeight}`,
            platform: navigator.platform,
        };

        // Envoyer le rapport
        fetch(BUG_REPORT_ENDPOINT, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify(reportData),
        })
        .then(response => response.json())
        .then(data => {
            console.log('✅ Rapport de bug envoyé avec succès');
        })
        .catch(error => {
            console.error('❌ Erreur lors de l\'envoi du rapport:', error);
        });
    }

    // Capturer les erreurs JavaScript non gérées
    window.addEventListener('error', function(event) {
        console.error('🐛 Erreur détectée:', event.error);
        
        sendBugReport({
            message: event.message || event.error?.message || 'Erreur JavaScript',
            stack: event.error?.stack || '',
            filename: event.filename,
            lineno: event.lineno,
            colno: event.colno,
        });
    });

    // Capturer les promesses rejetées non gérées
    window.addEventListener('unhandledrejection', function(event) {
        console.error('🐛 Promise rejetée:', event.reason);
        
        sendBugReport({
            message: event.reason?.message || 'Promise rejetée: ' + String(event.reason),
            stack: event.reason?.stack || '',
        });
    });

    // Capturer les erreurs de ressources (images, scripts, etc.)
    window.addEventListener('error', function(event) {
        if (event.target !== window) {
            const element = event.target;
            const tagName = element.tagName?.toLowerCase();
            
            if (tagName === 'img' || tagName === 'script' || tagName === 'link') {
                console.error('🐛 Erreur de chargement de ressource:', element.src || element.href);
                
                sendBugReport({
                    message: `Erreur de chargement: ${tagName} - ${element.src || element.href}`,
                    stack: `Type: ${tagName}\nURL: ${element.src || element.href}`,
                });
            }
        }
    }, true);

    // Fonction pour rapporter manuellement un bug
    window.reportBug = function(message, additionalInfo = {}) {
        sendBugReport({
            message: message,
            stack: JSON.stringify(additionalInfo, null, 2),
        });
    };

    // Afficher un message dans la console
    console.log('🛡️ Système de rapport de bugs activé - StockOS');
    console.log('💡 Pour rapporter manuellement un bug: reportBug("Message d\'erreur", {info: "détails"})');

})();
