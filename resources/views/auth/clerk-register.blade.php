<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription - StockOS</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%232563eb'/><text x='50' y='70' font-size='60' text-anchor='middle' fill='white' font-family='Arial, sans-serif' font-weight='bold'>S</text></svg>">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Clerk Script -->
    <script src="/clerk-init.js" defer></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-600 rounded-2xl mb-4 shadow-lg">
                <i class="fas fa-box text-white text-4xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-2">StockOS</h1>
            <p class="text-gray-600">Gestion de Stock Professionnelle</p>
        </div>

        <!-- Carte d'inscription -->
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Créer un compte</h2>
            <p class="text-gray-600 mb-8">Commencez gratuitement dès aujourd'hui</p>

            <!-- Clerk Sign Up Component -->
            <div id="clerk-signup"></div>

            <!-- Lien connexion -->
            <div class="text-center mt-6">
                <p class="text-gray-600">
                    Vous avez déjà un compte ?
                    <a href="{{ route('clerk.login') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                        Se connecter
                    </a>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8 text-gray-600 text-sm">
            <p>© 2026 StockOS - Tous droits réservés</p>
            <p class="mt-2">
                En vous inscrivant, vous acceptez nos
                <a href="#" class="text-blue-600 hover:underline">Conditions d'utilisation</a>
                et notre
                <a href="#" class="text-blue-600 hover:underline">Politique de confidentialité</a>
            </p>
        </div>
    </div>

    <script>
        // Initialiser le composant Clerk Sign Up
        window.addEventListener('load', function() {
            if (window.Clerk) {
                window.Clerk.mountSignUp(document.getElementById('clerk-signup'), {
                    routing: 'path',
                    path: '/register',
                    signInUrl: '/login',
                    afterSignUpUrl: '/dashboard',
                    appearance: {
                        elements: {
                            rootBox: 'w-full',
                            card: 'shadow-none border-0 p-0',
                            headerTitle: 'hidden',
                            headerSubtitle: 'hidden',
                            socialButtonsBlockButton: 'w-full py-3 text-base font-semibold',
                            socialButtonsBlockButtonText: 'text-base',
                            dividerRow: 'my-6',
                            formFieldInput: 'py-3',
                            formButtonPrimary: 'py-3 text-base font-semibold',
                            footerActionLink: 'text-blue-600 hover:text-blue-700 font-semibold'
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
