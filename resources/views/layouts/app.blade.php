<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>StockOS - @yield('title', 'Gestion de Stock')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%232563eb'/><text x='50' y='70' font-size='60' text-anchor='middle' fill='white' font-family='Arial, sans-serif' font-weight='bold'>S</text></svg>">
    
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#2563eb">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="StockOS">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="StockOS">
    
    <!-- Apple Touch Icons -->
    <link rel="apple-touch-icon" href="/icons/icon-152x152.svg">
    <link rel="apple-touch-icon" sizes="152x152" href="/icons/icon-152x152.svg">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/icon-192x192.svg">
    <link rel="apple-touch-icon" sizes="167x167" href="/icons/icon-192x192.svg">
    
    <!-- Manifest -->
    <link rel="manifest" href="/manifest.json">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- CSRF Protection -->
    <script src="/csrf-refresh.js"></script>
    
    <!-- Bug Reporter -->
    <script src="/bug-reporter.js"></script>
    
    <!-- Pull to Refresh -->
    <script src="/pull-to-refresh.js"></script>
    
    <!-- PWA Installation Script -->
    <script src="/pwa-install.js" defer></script>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="bg-blue-600 text-white p-2 rounded-lg">
                    <i class="fas fa-box text-xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">StockOS</h1>
            </div>
            <div class="flex items-center space-x-4">
                <span id="currentTime" class="text-sm text-gray-600"></span>
                
                @guest
                    <!-- Rond bleu pour les visiteurs non connectés -->
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-semibold hover:bg-blue-700 transition-colors">
                        <i class="fas fa-user"></i>
                    </a>
                @endguest
                
                @auth
                    <!-- Rond bleu avec initiale pour les utilisateurs connectés -->
                    <div class="relative">
                        <button onclick="toggleUserMenu()" class="bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-semibold hover:bg-blue-700 transition-colors focus:outline-none">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </button>
                        
                        <!-- Menu déroulant -->
                        <div id="userMenu" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                            <div class="p-4 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                            <p class="text-xs text-gray-500">@if(Auth::user()->username){{ '@' . Auth::user()->username }}@else{{ Auth::user()->email }}@endif</p>
                                        </div>
                                    </div>
                                    <button onclick="toggleUserMenu()" class="text-gray-400 hover:text-gray-600">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="py-2">
                                <!-- Notification de mise à jour -->
                                <div id="updateNotification" class="hidden px-4 py-3 bg-gradient-to-r from-orange-50 to-yellow-50 border-l-4 border-orange-500">
                                    <div class="flex items-start">
                                        <i class="fas fa-sync-alt text-orange-600 text-xl mr-3 mt-1"></i>
                                        <div class="flex-1">
                                            <p class="font-semibold text-orange-900 text-sm">Mise à jour disponible !</p>
                                            <p class="text-xs text-orange-700 mt-1" id="updateVersionName"></p>
                                            <button onclick="showUpdateModal()" class="mt-2 bg-orange-600 hover:bg-orange-700 text-white text-xs px-3 py-1 rounded-lg transition-colors">
                                                <i class="fas fa-download mr-1"></i> Voir les détails
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <a href="{{ route('download') }}" class="flex items-center px-4 py-3 hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-download w-5 text-green-600"></i>
                                    <span class="ml-3 text-gray-700 font-medium">Télécharger l'Application</span>
                                    <span class="ml-auto text-xs text-gray-500">
                                        <i class="fas fa-mobile-alt mr-1"></i>
                                        Tous appareils
                                    </span>
                                </a>
                            </div>
                            
                            <div class="border-t border-gray-200">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center px-4 py-3 hover:bg-red-50 transition-colors text-left">
                                        <i class="fas fa-sign-out-alt w-5 text-red-600"></i>
                                        <span class="ml-3 text-red-600 font-semibold">Déconnexion</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Modal Mise à Jour -->
    <div id="updateModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="bg-gradient-to-r from-orange-600 to-orange-700 p-6 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-sync-alt mr-3"></i>
                        Mise à Jour Disponible
                    </h3>
                    <button onclick="closeUpdateModal()" class="text-white hover:text-gray-200 transition-colors">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>
            </div>

            <!-- Contenu -->
            <div class="p-6" id="updateModalContent">
                <!-- Le contenu sera chargé dynamiquement -->
            </div>
        </div>
    </div>

    <!-- Modal Guide d'Installation -->
    <div id="installModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-mobile-alt mr-3"></i>
                        Installer l'Application
                    </h3>
                    <button onclick="closeInstallGuide()" class="text-white hover:text-gray-200 transition-colors">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>
            </div>

            <!-- Contenu -->
            <div class="p-6">
                <!-- Android -->
                <div class="mb-6">
                    <h4 class="text-xl font-bold text-gray-900 mb-3 flex items-center">
                        <i class="fab fa-android text-green-600 text-2xl mr-2"></i>
                        Android
                    </h4>
                    <div class="bg-green-50 border-2 border-green-200 rounded-xl p-4">
                        <ol class="space-y-2 text-gray-700">
                            <li class="flex items-start">
                                <span class="bg-green-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">1</span>
                                <span>Ouvrir l'application dans <strong>Chrome</strong></span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-green-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">2</span>
                                <span>Appuyer sur le menu <strong>⋮</strong> (3 points)</span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-green-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">3</span>
                                <span>Sélectionner <strong>"Ajouter à l'écran d'accueil"</strong></span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-green-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">4</span>
                                <span>Confirmer et l'icône apparaîtra sur votre écran</span>
                            </li>
                        </ol>
                    </div>
                </div>

                <!-- iOS -->
                <div class="mb-6">
                    <h4 class="text-xl font-bold text-gray-900 mb-3 flex items-center">
                        <i class="fab fa-apple text-gray-800 text-2xl mr-2"></i>
                        iOS (iPhone/iPad)
                    </h4>
                    <div class="bg-gray-50 border-2 border-gray-200 rounded-xl p-4">
                        <ol class="space-y-2 text-gray-700">
                            <li class="flex items-start">
                                <span class="bg-gray-800 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">1</span>
                                <span>Ouvrir l'application dans <strong>Safari</strong></span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-gray-800 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">2</span>
                                <span>Appuyer sur le bouton <strong>Partager</strong> <i class="fas fa-share"></i></span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-gray-800 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">3</span>
                                <span>Sélectionner <strong>"Sur l'écran d'accueil"</strong></span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-gray-800 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">4</span>
                                <span>Confirmer et l'icône apparaîtra sur votre écran</span>
                            </li>
                        </ol>
                    </div>
                </div>

                <!-- Avantages -->
                <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-4">
                    <h5 class="font-bold text-blue-900 mb-2 flex items-center">
                        <i class="fas fa-star mr-2"></i>
                        Avantages
                    </h5>
                    <ul class="space-y-1 text-sm text-blue-800">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-2"></i>
                            Accès rapide depuis l'écran d'accueil
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-2"></i>
                            Fonctionne hors ligne
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-2"></i>
                            Mode plein écran
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-2"></i>
                            Pas besoin de télécharger depuis un store
                        </li>
                    </ul>
                </div>

                <!-- Bouton Fermer -->
                <div class="text-center mt-6">
                    <button onclick="closeInstallGuide()" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                        <i class="fas fa-check mr-2"></i>
                        Compris !
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-around py-3">
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center space-y-1 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-600' }}">
                    <i class="fas fa-home text-xl"></i>
                    <span class="text-xs">Accueil</span>
                </a>
                <a href="{{ route('products.index') }}" class="flex flex-col items-center space-y-1 {{ request()->routeIs('products.*') ? 'text-blue-600' : 'text-gray-600' }} hover:text-blue-600">
                    <i class="fas fa-box text-xl"></i>
                    <span class="text-xs">Produits</span>
                </a>
                <a href="{{ route('movements.index') }}" class="flex flex-col items-center space-y-1 {{ request()->routeIs('movements.*') ? 'text-blue-600' : 'text-gray-600' }} hover:text-blue-600">
                    <i class="fas fa-warehouse text-xl"></i>
                    <span class="text-xs">Stock</span>
                </a>
                <a href="{{ route('sales.index') }}" class="flex flex-col items-center space-y-1 {{ request()->routeIs('sales.*') ? 'text-blue-600' : 'text-gray-600' }} hover:text-blue-600">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <span class="text-xs">Ventes</span>
                </a>
                <a href="{{ route('supplies.index') }}" class="flex flex-col items-center space-y-1 {{ request()->routeIs('supplies.*') ? 'text-blue-600' : 'text-gray-600' }} hover:text-blue-600">
                    <i class="fas fa-truck text-xl"></i>
                    <span class="text-xs">Appros</span>
                </a>
                <a href="{{ route('history.index') }}" class="flex flex-col items-center space-y-1 {{ request()->routeIs('history.*') ? 'text-blue-600' : 'text-gray-600' }} hover:text-blue-600">
                    <i class="fas fa-history text-xl"></i>
                    <span class="text-xs">Historique</span>
                </a>
            </div>
        </div>
    </nav>

    <script>
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            menu?.classList.toggle('hidden');
        }

        function showInstallGuide() {
            document.getElementById('installModal').classList.remove('hidden');
            toggleUserMenu(); // Fermer le menu utilisateur
        }

        function closeInstallGuide() {
            document.getElementById('installModal').classList.add('hidden');
        }

        // Fermer le modal en cliquant en dehors
        document.addEventListener('click', function(event) {
            const modal = document.getElementById('installModal');
            if (event.target === modal) {
                closeInstallGuide();
            }
        });

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('userMenu');
            const button = event.target.closest('button[onclick="toggleUserMenu()"]');
            
            if (!button && menu && !menu.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });

        // Mise à jour de l'heure en temps réel
        function updateTime() {
            const now = new Date();
            const days = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
            const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
            
            const day = days[now.getDay()];
            const date = now.getDate().toString().padStart(2, '0');
            const month = months[now.getMonth()];
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            
            const timeString = `${day}. ${date} ${month} ${hours}:${minutes}`;
            document.getElementById('currentTime').textContent = timeString;
        }

        // Mettre à jour l'heure immédiatement et toutes les secondes
        updateTime();
        setInterval(updateTime, 1000);

        // Vérifier les mises à jour disponibles
        @auth
        let updateData = null;

        function checkForUpdates() {
            fetch('/api/version/check', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.has_update && data.latest_version) {
                    updateData = data.latest_version;
                    showUpdateNotification(data.latest_version);
                }
            })
            .catch(error => console.error('Erreur vérification mise à jour:', error));
        }

        function showUpdateNotification(version) {
            const notification = document.getElementById('updateNotification');
            const versionName = document.getElementById('updateVersionName');
            
            if (notification && versionName) {
                versionName.textContent = `Version ${version.version} - ${version.name}`;
                notification.classList.remove('hidden');
            }
        }

        function showUpdateModal() {
            if (!updateData) return;

            const modal = document.getElementById('updateModal');
            const content = document.getElementById('updateModalContent');

            let featuresHtml = '';
            if (updateData.features && updateData.features.length > 0) {
                featuresHtml = `
                    <div class="mb-6">
                        <h4 class="font-bold text-green-900 mb-3 flex items-center text-lg">
                            <i class="fas fa-star text-green-600 mr-2"></i>
                            Nouvelles Fonctionnalités
                        </h4>
                        <ul class="space-y-2">
                            ${updateData.features.map(feature => `
                                <li class="flex items-start">
                                    <i class="fas fa-check text-green-600 mr-2 mt-1"></i>
                                    <span class="text-gray-700">${feature}</span>
                                </li>
                            `).join('')}
                        </ul>
                    </div>
                `;
            }

            let fixesHtml = '';
            if (updateData.fixes && updateData.fixes.length > 0) {
                fixesHtml = `
                    <div class="mb-6">
                        <h4 class="font-bold text-blue-900 mb-3 flex items-center text-lg">
                            <i class="fas fa-wrench text-blue-600 mr-2"></i>
                            Corrections de Bugs
                        </h4>
                        <ul class="space-y-2">
                            ${updateData.fixes.map(fix => `
                                <li class="flex items-start">
                                    <i class="fas fa-check text-blue-600 mr-2 mt-1"></i>
                                    <span class="text-gray-700">${fix}</span>
                                </li>
                            `).join('')}
                        </ul>
                    </div>
                `;
            }

            let betaBadge = '';
            if (updateData.is_beta) {
                betaBadge = '<span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm font-semibold ml-2"><i class="fas fa-flask mr-1"></i> BETA</span>';
            }

            content.innerHTML = `
                <!-- Version Info -->
                <div class="text-center mb-6">
                    <div class="bg-gradient-to-r from-orange-100 to-yellow-100 rounded-xl p-6 border-2 border-orange-200">
                        <h4 class="text-3xl font-bold text-orange-900 mb-2">
                            Version ${updateData.version}
                            ${betaBadge}
                        </h4>
                        <p class="text-xl text-orange-700 font-semibold">${updateData.name}</p>
                        ${updateData.released_at ? `<p class="text-sm text-orange-600 mt-2">Sortie le ${updateData.released_at}</p>` : ''}
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-gray-50 rounded-xl p-4 mb-6">
                    <p class="text-gray-700">${updateData.description}</p>
                </div>

                ${featuresHtml}
                ${fixesHtml}

                <!-- Boutons -->
                <div class="flex space-x-3">
                    <button onclick="installUpdate()" class="flex-1 bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                        <i class="fas fa-download mr-2"></i>
                        Installer la mise à jour
                    </button>
                    <button onclick="closeUpdateModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-3 rounded-lg font-semibold transition-colors">
                        Plus tard
                    </button>
                </div>
            `;

            modal.classList.remove('hidden');
            toggleUserMenu(); // Fermer le menu utilisateur
        }

        function closeUpdateModal() {
            document.getElementById('updateModal').classList.add('hidden');
        }

        function installUpdate() {
            const button = event.target;
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Installation...';

            fetch('/api/version/update', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Afficher un message de succès
                    const content = document.getElementById('updateModalContent');
                    content.innerHTML = `
                        <div class="text-center py-8">
                            <i class="fas fa-check-circle text-green-600 text-6xl mb-4"></i>
                            <h4 class="text-2xl font-bold text-gray-900 mb-2">Mise à jour réussie !</h4>
                            <p class="text-gray-600 mb-6">L'application va se recharger...</p>
                        </div>
                    `;

                    // Recharger la page après 2 secondes
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    alert('Erreur lors de la mise à jour');
                    button.disabled = false;
                    button.innerHTML = '<i class="fas fa-download mr-2"></i> Installer la mise à jour';
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors de la mise à jour');
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-download mr-2"></i> Installer la mise à jour';
            });
        }

        // Vérifier les mises à jour au chargement
        checkForUpdates();

        // Vérifier les mises à jour toutes les 5 minutes
        setInterval(checkForUpdates, 5 * 60 * 1000);
        @endauth
    </script>
</body>
</html>
