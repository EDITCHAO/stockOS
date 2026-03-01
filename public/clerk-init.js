// Configuration et initialisation de Clerk
// Remplacez 'YOUR_PUBLISHABLE_KEY' par votre clé Clerk
// Obtenez votre clé sur: https://dashboard.clerk.com/

const CLERK_PUBLISHABLE_KEY = 'pk_test_YOUR_KEY_HERE'; // À remplacer par votre clé Clerk

// Vérification de la configuration
if (CLERK_PUBLISHABLE_KEY === 'pk_test_YOUR_KEY_HERE') {
    console.warn('⚠️ CLERK: Clé API non configurée. Veuillez ajouter votre clé dans clerk-init.js');
}

// Charger Clerk
(function() {
    // Créer le script Clerk
    const script = document.createElement('script');
    script.src = 'https://cdn.clerk.com/clerk-js/v4/clerk.js';
    script.async = true;
    script.crossOrigin = 'anonymous';
    
    script.onload = function() {
        // Initialiser Clerk
        window.Clerk.load({
            publishableKey: CLERK_PUBLISHABLE_KEY,
            appearance: {
                baseTheme: 'light',
                variables: {
                    colorPrimary: '#2563eb',
                    colorBackground: '#ffffff',
                    colorText: '#1f2937',
                    colorTextSecondary: '#6b7280',
                    colorDanger: '#ef4444',
                    colorSuccess: '#10b981',
                    colorWarning: '#f59e0b',
                    fontFamily: '"Segoe UI", Tahoma, Geneva, Verdana, sans-serif',
                    borderRadius: '0.75rem'
                },
                elements: {
                    card: 'shadow-xl',
                    formButtonPrimary: 'bg-blue-600 hover:bg-blue-700',
                    socialButtonsBlockButton: 'border-2 hover:bg-gray-50',
                    formFieldInput: 'border-2 focus:border-blue-500',
                    footerActionLink: 'text-blue-600 hover:text-blue-700'
                }
            },
            localization: {
                locale: 'fr-FR'
            }
        }).then((clerk) => {
            console.log('✅ Clerk chargé avec succès');
            
            // Vérifier si l'utilisateur est connecté
            if (clerk.user) {
                console.log('✅ Utilisateur connecté:', clerk.user.fullName);
                handleUserSession(clerk.user);
            } else {
                console.log('ℹ️ Aucun utilisateur connecté');
            }
        }).catch((error) => {
            console.error('❌ Erreur lors du chargement de Clerk:', error);
        });
    };
    
    document.head.appendChild(script);
})();

// Gérer la session utilisateur
function handleUserSession(user) {
    // Envoyer les informations au backend Laravel
    fetch('/api/clerk/session', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            clerk_id: user.id,
            email: user.primaryEmailAddress?.emailAddress,
            name: user.fullName,
            username: user.username,
            image: user.imageUrl
        })
    })
    .then(response => response.json())
    .then(data => {
        console.log('✅ Session synchronisée avec Laravel');
        // Rediriger vers le dashboard si nécessaire
        if (window.location.pathname === '/login' || window.location.pathname === '/register') {
            window.location.href = '/dashboard';
        }
    })
    .catch(error => {
        console.error('❌ Erreur de synchronisation:', error);
    });
}

// Fonction de connexion
window.clerkSignIn = function() {
    if (window.Clerk) {
        window.Clerk.openSignIn();
    }
};

// Fonction d'inscription
window.clerkSignUp = function() {
    if (window.Clerk) {
        window.Clerk.openSignUp();
    }
};

// Fonction de déconnexion
window.clerkSignOut = function() {
    if (window.Clerk) {
        window.Clerk.signOut().then(() => {
            window.location.href = '/login';
        });
    }
};

// Écouter les changements de session
window.addEventListener('clerk:loaded', (event) => {
    console.log('✅ Clerk événement loaded');
});

window.addEventListener('clerk:signed-in', (event) => {
    console.log('✅ Utilisateur connecté via Clerk');
    handleUserSession(event.detail.user);
});

window.addEventListener('clerk:signed-out', (event) => {
    console.log('ℹ️ Utilisateur déconnecté');
    window.location.href = '/login';
});
