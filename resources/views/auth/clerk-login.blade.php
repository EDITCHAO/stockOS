<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion - StockOS</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%232563eb'/><text x='50' y='70' font-size='60' text-anchor='middle' fill='white' font-family='Arial, sans-serif' font-weight='bold'>S</text></svg>">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Clerk Script -->
    <script src="/clerk-init.js" defer></script>
    
    <!-- CSRF Refresh Script -->
    <script src="/csrf-refresh.js"></script>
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

        <!-- Carte de connexion -->
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Bienvenue !</h2>
            <p class="text-gray-600 mb-8">Connectez-vous pour continuer</p>

            <!-- Clerk Sign In Component -->
            <div id="clerk-signin"></div>

            <!-- Ou séparateur -->
            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-gray-500">Ou</span>
                </div>
            </div>

            <!-- Connexion développeur -->
            <div class="bg-purple-50 border-2 border-purple-200 rounded-xl p-4 mb-6">
                <div class="flex items-center mb-3">
                    <i class="fas fa-code text-purple-600 mr-2"></i>
                    <span class="font-semibold text-purple-900">Accès Développeur</span>
                </div>
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <input type="hidden" name="login" value="euloge">
                    <input type="password" name="password" placeholder="Code développeur" 
                           class="w-full px-4 py-3 bg-white border-2 border-purple-200 rounded-lg focus:outline-none focus:border-purple-500 mb-3">
                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-lg transition-colors">
                        <i class="fas fa-shield-alt mr-2"></i>
                        Connexion Développeur
                    </button>
                </form>
            </div>

            <!-- Lien inscription -->
            <div class="text-center">
                <p class="text-gray-600">
                    Pas encore de compte ?
                    <a href="{{ route('clerk.register') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                        S'inscrire
                    </a>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8 text-gray-600 text-sm">
            <p>© 2026 StockOS - Tous droits réservés</p>
        </div>
    </div>

    <script>
        // Initialiser le composant Clerk Sign In
        window.addEventListener('load', function() {
            if (window.Clerk) {
                window.Clerk.mountSignIn(document.getElementById('clerk-signin'), {
                    routing: 'path',
                    path: '/login',
                    signUpUrl: '/register',
                    afterSignInUrl: '/dashboard',
                    appearance: {
                        elements: {
                            rootBox: 'w-full',
                            card: 'shadow-none border-0 p-0',
                            headerTitle: 'hidden',
                            headerSubtitle: 'hidden',
                            socialButtonsBlockButton: 'w-full py-3 text-base font-semibold',
                            socialButtonsBlockButtonText: 'text-base',
                            dividerRow: 'hidden',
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
