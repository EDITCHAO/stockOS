<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - StockOS</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%232563eb'/><text x='50' y='70' font-size='60' text-anchor='middle' fill='white' font-family='Arial, sans-serif' font-weight='bold'>S</text></svg>">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- CSRF Protection -->
    <script src="/csrf-refresh.js"></script>
</head>
<body class="bg-gray-50">
    <!-- Header Admin -->
    <header class="bg-gradient-to-r from-purple-600 to-purple-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-white p-2 rounded-lg">
                        <i class="fas fa-shield-alt text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white">Dashboard Développeur</h1>
                        <p class="text-purple-200 text-sm">Gestion des comptes clients</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span id="currentTime" class="text-sm text-purple-200"></span>
                    
                    <!-- Menu développeur -->
                    <div class="relative">
                        <button onclick="toggleAdminMenu()" class="bg-white text-purple-600 w-10 h-10 rounded-full flex items-center justify-center font-semibold hover:bg-purple-50 transition-colors focus:outline-none">
                            <i class="fas fa-user-shield"></i>
                        </button>
                        
                        <!-- Menu déroulant -->
                        <div id="adminMenu" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                            <div class="p-4 border-b border-gray-200 bg-purple-50">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-purple-600 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg">
                                        <i class="fas fa-code"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-purple-600 font-semibold">
                                            <i class="fas fa-shield-alt mr-1"></i>
                                            Développeur
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="py-2">
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 hover:bg-gray-50 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-purple-50 text-purple-600' : 'text-gray-700' }}">
                                    <i class="fas fa-users w-5"></i>
                                    <span class="ml-3">Gestion des Clients</span>
                                </a>
                                <a href="{{ route('admin.versions') }}" class="flex items-center px-4 py-3 hover:bg-gray-50 transition-colors {{ request()->routeIs('admin.versions') ? 'bg-purple-50 text-purple-600' : 'text-gray-700' }}">
                                    <i class="fas fa-code-branch w-5"></i>
                                    <span class="ml-3">Gestion des Versions</span>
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
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer Admin -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="text-center text-gray-600 text-sm">
                <p>© 2026 StockOS - Dashboard Développeur</p>
                <p class="mt-1 text-xs text-gray-500">Accès réservé au développeur uniquement</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleAdminMenu() {
            const menu = document.getElementById('adminMenu');
            menu?.classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('adminMenu');
            const button = event.target.closest('button[onclick="toggleAdminMenu()"]');
            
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

        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html>
