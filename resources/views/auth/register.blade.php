<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - StockOS</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%232563eb'/><text x='50' y='70' font-size='60' text-anchor='middle' fill='white' font-family='Arial, sans-serif' font-weight='bold'>S</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-500 to-blue-700 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="bg-blue-600 text-white w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-box text-4xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">Inscription</h1>
            <p class="text-gray-600 mt-2">Créez votre compte StockOS</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Formulaire d'inscription -->
        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nom complet *</label>
                <input type="text" name="name" required value="{{ old('name') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Jean Dupont">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nom d'utilisateur *</label>
                <input type="text" name="username" required value="{{ old('username') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="jean_dupont">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Email *</label>
                <input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="email@exemple.com">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Téléphone *</label>
                <input type="tel" name="phone" required value="{{ old('phone') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="+237 6XX XX XX XX">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Entreprise</label>
                <input type="text" name="company" value="{{ old('company') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Nom de votre entreprise">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Mot de passe *</label>
                <input type="password" name="password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="••••••••">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Confirmer le mot de passe *</label>
                <input type="password" name="password_confirmation" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="••••••••">
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <p class="text-sm text-yellow-800">
                    <i class="fas fa-info-circle mr-2"></i>
                    Votre compte sera activé après validation par l'administrateur.
                </p>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-colors mb-4">
                S'inscrire
            </button>
        </form>

        <div class="text-center">
            <p class="text-gray-600">Vous avez déjà un compte?</p>
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Se connecter</a>
        </div>
    </div>
</body>
</html>
