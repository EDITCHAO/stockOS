<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Télécharger StockOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 min-h-screen">
    <div class="container mx-auto px-4 py-12">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-white rounded-3xl mb-6 shadow-2xl">
                <i class="fas fa-box text-blue-600 text-5xl"></i>
            </div>
            <h1 class="text-5xl font-bold text-white mb-4">Télécharger StockOS</h1>
            <p class="text-xl text-blue-200">Disponible sur tous vos appareils</p>
        </div>

        <!-- Détection automatique -->
        <div id="auto-detect" class="max-w-2xl mx-auto mb-12">
            <div class="bg-white rounded-3xl shadow-2xl p-8">
                <div class="text-center">
                    <i class="fas fa-mobile-alt text-blue-600 text-6xl mb-4"></i>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Installation Recommandée</h2>
                    <p class="text-gray-600 mb-6" id="device-info">Détection de votre appareil...</p>
                    
                    <button id="install-btn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-xl text-lg transition-all transform hover:scale-105 shadow-lg">
                        <i class="fas fa-download mr-2"></i>
                        <span id="install-text">Installer Maintenant</span>
                    </button>
                    
                    <p class="text-sm text-gray-500 mt-4" id="install-note"></p>
                </div>
            </div>
        </div>

        <!-- Toutes les plateformes -->
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold text-white text-center mb-8">Toutes les Plateformes</h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Android -->
                <div class="bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-shadow">
                    <div class="text-center">
                        <i class="fab fa-android text-green-600 text-5xl mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Android</h3>
                        <p class="text-gray-600 mb-4 text-sm">APK pour Android 5.0+</p>
                        <button onclick="downloadAndroid()" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition-colors">
                            <i class="fas fa-download mr-2"></i>
                            Télécharger APK
                        </button>
                        <p class="text-xs text-gray-500 mt-2">Version 1.0.0 • 5 MB</p>
                    </div>
                </div>

                <!-- iPhone/iPad -->
                <div class="bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-shadow">
                    <div class="text-center">
                        <i class="fab fa-apple text-gray-800 text-5xl mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">iPhone / iPad</h3>
                        <p class="text-gray-600 mb-4 text-sm">PWA pour iOS 11.3+</p>
                        <button onclick="installIOS()" class="w-full bg-gray-800 hover:bg-gray-900 text-white font-semibold py-3 rounded-lg transition-colors">
                            <i class="fas fa-plus-square mr-2"></i>
                            Installer PWA
                        </button>
                        <p class="text-xs text-gray-500 mt-2">Installation via Safari</p>
                    </div>
                </div>

                <!-- Windows -->
                <div class="bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-shadow">
                    <div class="text-center">
                        <i class="fab fa-windows text-blue-600 text-5xl mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Windows</h3>
                        <p class="text-gray-600 mb-4 text-sm">PWA pour Windows 10+</p>
                        <button onclick="installWindows()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-colors">
                            <i class="fas fa-download mr-2"></i>
                            Installer PWA
                        </button>
                        <p class="text-xs text-gray-500 mt-2">Via Chrome ou Edge</p>
                    </div>
                </div>

                <!-- Mac -->
                <div class="bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-shadow">
                    <div class="text-center">
                        <i class="fab fa-apple text-gray-800 text-5xl mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">macOS</h3>
                        <p class="text-gray-600 mb-4 text-sm">PWA pour macOS 10.15+</p>
                        <button onclick="installMac()" class="w-full bg-gray-800 hover:bg-gray-900 text-white font-semibold py-3 rounded-lg transition-colors">
                            <i class="fas fa-download mr-2"></i>
                            Installer PWA
                        </button>
                        <p class="text-xs text-gray-500 mt-2">Via Safari ou Chrome</p>
                    </div>
                </div>

                <!-- Linux -->
                <div class="bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-shadow">
                    <div class="text-center">
                        <i class="fab fa-linux text-orange-600 text-5xl mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Linux</h3>
                        <p class="text-gray-600 mb-4 text-sm">PWA pour Linux</p>
                        <button onclick="installLinux()" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-semibold py-3 rounded-lg transition-colors">
                            <i class="fas fa-download mr-2"></i>
                            Installer PWA
                        </button>
                        <p class="text-xs text-gray-500 mt-2">Via Chrome ou Firefox</p>
                    </div>
                </div>

                <!-- Web -->
                <div class="bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-shadow">
                    <div class="text-center">
                        <i class="fas fa-globe text-purple-600 text-5xl mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Web</h3>
                        <p class="text-gray-600 mb-4 text-sm">Accès direct en ligne</p>
                        <a href="{{ route('login') }}" class="block w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-lg transition-colors">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            Ouvrir dans le Navigateur
                        </a>
                        <p class="text-xs text-gray-500 mt-2">Aucune installation requise</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="max-w-4xl mx-auto mt-12">
            <div class="bg-white bg-opacity-10 backdrop-blur-lg rounded-2xl p-8 text-white">
                <h3 class="text-2xl font-bold mb-6 text-center">Comment Installer ?</h3>
                
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl font-bold">1</span>
                        </div>
                        <h4 class="font-bold mb-2">Choisissez votre plateforme</h4>
                        <p class="text-sm text-blue-200">Sélectionnez Android, iOS, Windows, Mac ou Linux</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl font-bold">2</span>
                        </div>
                        <h4 class="font-bold mb-2">Téléchargez l'application</h4>
                        <p class="text-sm text-blue-200">Cliquez sur le bouton de téléchargement</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-3xl font-bold">3</span>
                        </div>
                        <h4 class="font-bold mb-2">Installez et profitez</h4>
                        <p class="text-sm text-blue-200">Suivez les instructions d'installation</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Retour -->
        <div class="text-center mt-12">
            <a href="{{ route('login') }}" class="text-white hover:text-blue-200 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour à la connexion
            </a>
        </div>
    </div>

    <script>
        // Détection de l'appareil
        function detectDevice() {
            const userAgent = navigator.userAgent.toLowerCase();
            const platform = navigator.platform.toLowerCase();
            
            if (/android/.test(userAgent)) {
                return 'android';
            } else if (/iphone|ipad|ipod/.test(userAgent)) {
                return 'ios';
            } else if (/win/.test(platform)) {
                return 'windows';
            } else if (/mac/.test(platform)) {
                return 'mac';
            } else if (/linux/.test(platform)) {
                return 'linux';
            }
            return 'web';
        }

        // Configuration de l'installation recommandée
        const device = detectDevice();
        const installBtn = document.getElementById('install-btn');
        const installText = document.getElementById('install-text');
        const deviceInfo = document.getElementById('device-info');
        const installNote = document.getElementById('install-note');

        switch(device) {
            case 'android':
                deviceInfo.textContent = 'Appareil Android détecté';
                installText.textContent = 'Télécharger APK Android';
                installNote.textContent = 'Fichier APK • 5 MB • Android 5.0+';
                installBtn.onclick = downloadAndroid;
                break;
            case 'ios':
                deviceInfo.textContent = 'iPhone/iPad détecté';
                installText.textContent = 'Installer sur iOS';
                installNote.textContent = 'Installation via Safari';
                installBtn.onclick = installIOS;
                break;
            case 'windows':
                deviceInfo.textContent = 'Windows détecté';
                installText.textContent = 'Installer sur Windows';
                installNote.textContent = 'PWA via Chrome ou Edge';
                installBtn.onclick = installWindows;
                break;
            case 'mac':
                deviceInfo.textContent = 'macOS détecté';
                installText.textContent = 'Installer sur Mac';
                installNote.textContent = 'PWA via Safari ou Chrome';
                installBtn.onclick = installMac;
                break;
            case 'linux':
                deviceInfo.textContent = 'Linux détecté';
                installText.textContent = 'Installer sur Linux';
                installNote.textContent = 'PWA via Chrome ou Firefox';
                installBtn.onclick = installLinux;
                break;
            default:
                deviceInfo.textContent = 'Navigateur Web';
                installText.textContent = 'Ouvrir dans le Navigateur';
                installNote.textContent = 'Aucune installation requise';
                installBtn.onclick = () => window.location.href = '{{ route("login") }}';
        }

        // Fonctions de téléchargement/installation
        function downloadAndroid() {
            // Vérifier si un APK existe
            fetch('/downloads/stockos.apk', { method: 'HEAD' })
                .then(response => {
                    if (response.ok) {
                        window.location.href = '/downloads/stockos.apk';
                    } else {
                        showInstructions('android');
                    }
                })
                .catch(() => showInstructions('android'));
        }

        function installIOS() {
            showInstructions('ios');
        }

        function installWindows() {
            if ('serviceWorker' in navigator) {
                showPWAInstall();
            } else {
                showInstructions('windows');
            }
        }

        function installMac() {
            if ('serviceWorker' in navigator) {
                showPWAInstall();
            } else {
                showInstructions('mac');
            }
        }

        function installLinux() {
            if ('serviceWorker' in navigator) {
                showPWAInstall();
            } else {
                showInstructions('linux');
            }
        }

        function showPWAInstall() {
            alert('Pour installer l\'application :\n\n1. Cliquez sur le menu de votre navigateur (⋮)\n2. Sélectionnez "Installer StockOS" ou "Ajouter à l\'écran d\'accueil"\n3. Suivez les instructions');
            window.location.href = '{{ route("login") }}';
        }

        function showInstructions(platform) {
            const instructions = {
                android: 'Pour installer sur Android :\n\n1. Téléchargez le fichier APK\n2. Autorisez l\'installation depuis des sources inconnues\n3. Ouvrez le fichier APK téléchargé\n4. Suivez les instructions d\'installation\n\nNote : L\'APK sera bientôt disponible. En attendant, utilisez la version PWA.',
                ios: 'Pour installer sur iPhone/iPad :\n\n1. Ouvrez ce site dans Safari\n2. Appuyez sur le bouton Partager (□↑)\n3. Sélectionnez "Sur l\'écran d\'accueil"\n4. Appuyez sur "Ajouter"\n\nL\'application sera installée sur votre écran d\'accueil !',
                windows: 'Pour installer sur Windows :\n\n1. Ouvrez ce site dans Chrome ou Edge\n2. Cliquez sur l\'icône d\'installation dans la barre d\'adresse\n3. Cliquez sur "Installer"\n\nL\'application sera ajoutée à votre menu Démarrer !',
                mac: 'Pour installer sur Mac :\n\n1. Ouvrez ce site dans Safari ou Chrome\n2. Dans Safari : Fichier → Ajouter au Dock\n3. Dans Chrome : Menu → Installer StockOS\n\nL\'application sera ajoutée à votre Dock !',
                linux: 'Pour installer sur Linux :\n\n1. Ouvrez ce site dans Chrome ou Firefox\n2. Cliquez sur l\'icône d\'installation dans la barre d\'adresse\n3. Cliquez sur "Installer"\n\nL\'application sera ajoutée à vos applications !'
            };
            
            alert(instructions[platform]);
            window.location.href = '{{ route("login") }}';
        }
    </script>
</body>
</html>
