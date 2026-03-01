<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bienvenue - StockOS</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%232563eb'/><text x='50' y='70' font-size='60' text-anchor='middle' fill='white' font-family='Arial, sans-serif' font-weight='bold'>S</text></svg>">
    
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#2563eb">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="StockOS">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <link rel="manifest" href="/manifest.json">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- CSRF Refresh Script (chargé immédiatement) -->
    <script>
        // Rafraîchir le token CSRF immédiatement
        (function() {
            fetch('/api/csrf-token')
                .then(response => response.json())
                .then(data => {
                    const metaTag = document.querySelector('meta[name="csrf-token"]');
                    if (metaTag && data.token) {
                        metaTag.setAttribute('content', data.token);
                    }
                })
                .catch(error => console.error('Erreur CSRF:', error));
        })();
    </script>
    <script src="/csrf-refresh.js"></script>
    
    <!-- Clerk Script -->
    <script src="/clerk-init.js" defer></script>
    
    <!-- PWA Installation Script -->
    <script src="/pwa-install.js" defer></script>
</head>
<body class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 min-h-screen">
    <!-- Loader -->
    <div id="loader" class="fixed inset-0 flex items-center justify-center z-50">
        <div class="text-center">
            <!-- Logo animé -->
            <div class="inline-flex items-center justify-center w-24 h-24 bg-white rounded-3xl mb-6 shadow-2xl animate-bounce">
                <i class="fas fa-box text-blue-600 text-5xl"></i>
            </div>
            
            <h1 class="text-4xl font-bold text-white mb-4">StockOS</h1>
            <p class="text-blue-200 text-lg mb-8">Gestion de Stock Professionnelle</p>
            
            <!-- Barre de chargement -->
            <div class="w-64 h-2 bg-blue-900 rounded-full overflow-hidden mx-auto">
                <div class="h-full bg-white rounded-full animate-pulse" style="width: 60%"></div>
            </div>
            
            <p class="text-blue-300 mt-4 text-sm">Chargement en cours...</p>
        </div>
    </div>

    <!-- Contenu principal (caché au départ) -->
    <div id="main-content" class="hidden min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-6xl">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <!-- Colonne gauche - Présentation -->
                <div class="text-white">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-white bg-opacity-20 rounded-2xl mb-6">
                        <i class="fas fa-box text-white text-4xl"></i>
                    </div>
                    
                    <h1 class="text-5xl font-bold mb-4">StockOS</h1>
                    <p class="text-2xl text-blue-200 mb-8">Gérez votre stock en toute simplicité</p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <span class="text-lg">Gestion des produits en temps réel</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <span class="text-lg">Suivi des ventes et approvisionnements</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <span class="text-lg">Statistiques et rapports détaillés</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <span class="text-lg">Accessible partout, sur tous vos appareils</span>
                        </div>
                    </div>
                </div>

                <!-- Colonne droite - Connexion -->
                <div class="bg-white rounded-3xl shadow-2xl p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Bienvenue !</h2>
                    <p class="text-gray-600 mb-8">Connectez-vous pour accéder à votre espace</p>

                    <!-- Messages d'erreur -->
                    @if ($errors->any())
                        <div class="bg-red-50 border-2 border-red-200 rounded-lg p-3 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle text-red-600 mr-2"></i>
                                <span class="text-red-800 text-sm font-semibold">
                                    @foreach ($errors->all() as $error)
                                        {{ $error }}
                                    @endforeach
                                </span>
                            </div>
                        </div>
                    @endif
                    
                    @if (session('error'))
                        <div class="bg-red-50 border-2 border-red-200 rounded-lg p-3 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle text-red-600 mr-2"></i>
                                <span class="text-red-800 text-sm font-semibold">{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    <!-- Formulaire de connexion -->
                    <form action="{{ route('login.post') }}" method="POST" id="loginForm" onsubmit="return handleSubmit(event)">
                        @csrf
                        
                        <!-- Username -->
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user mr-2 text-blue-600"></i>
                                Nom d'utilisateur
                            </label>
                            <input type="text" name="login" id="login" placeholder="Votre nom d'utilisateur" required
                                   autocomplete="username"
                                   class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-colors">
                        </div>

                        <!-- Mot de passe -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-lock mr-2 text-blue-600"></i>
                                Mot de passe
                            </label>
                            <input type="password" name="password" id="password" placeholder="Votre mot de passe" required
                                   autocomplete="current-password"
                                   class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-colors">
                        </div>

                        <!-- Bouton de connexion -->
                        <button type="submit" id="submitBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-colors mb-4">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            <span id="btnText">Se connecter</span>
                        </button>
                    </form>

                    <!-- Lien inscription -->
                    <div class="text-center">
                        <p class="text-gray-600">
                            Pas encore de compte ?
                            <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                                S'inscrire gratuitement
                            </a>
                        </p>
                        
                        <!-- Bouton de téléchargement -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <a href="{{ route('download') }}" class="inline-flex items-center justify-center w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold py-3 px-6 rounded-lg transition-all transform hover:scale-105 shadow-lg">
                                <i class="fas fa-download mr-2"></i>
                                Télécharger l'Application
                            </a>
                            <p class="text-xs text-gray-500 mt-2">
                                Disponible sur Android, iOS, Windows, Mac et Linux
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-12 text-white text-sm">
                <p>© 2026 StockOS - Gestion de Stock Professionnelle</p>
                <p class="mt-2 text-blue-200">Accessible sur mobile, tablette et ordinateur</p>
            </div>
        </div>
    </div>

    <script>
        // Simuler un chargement puis afficher le contenu
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('loader').classList.add('hidden');
                document.getElementById('main-content').classList.remove('hidden');
            }, 1500);
        });
        
        // Gérer la soumission du formulaire (compatible iPhone)
        function handleSubmit(event) {
            event.preventDefault();
            
            const form = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const login = document.getElementById('login').value;
            const password = document.getElementById('password').value;
            
            // Vérifier que les champs sont remplis
            if (!login || !password) {
                alert('Veuillez remplir tous les champs');
                return false;
            }
            
            // Désactiver le bouton et afficher le chargement
            submitBtn.disabled = true;
            btnText.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Connexion...';
            
            // Récupérer le token CSRF
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            
            // Créer les données du formulaire
            const formData = new FormData();
            formData.append('_token', csrfToken);
            formData.append('login', login);
            formData.append('password', password);
            
            // Envoyer la requête
            fetch('{{ route("login.post") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                credentials: 'same-origin'
            })
            .then(response => {
                if (response.redirected) {
                    window.location.href = response.url;
                    return;
                }
                return response.json();
            })
            .then(data => {
                if (data && data.error) {
                    alert(data.error);
                    submitBtn.disabled = false;
                    btnText.innerHTML = 'Se connecter';
                } else if (data && data.redirect) {
                    window.location.href = data.redirect;
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                // En cas d'erreur, soumettre le formulaire normalement
                form.submit();
            });
            
            return false;
        }
    </script>
</body>
</html>
