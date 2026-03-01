@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Connexion</h2>
            <p class="text-gray-600 mt-1">Accédez à votre compte</p>
        </div>
        <button onclick="openLoginModal()" class="bg-blue-600 hover:bg-blue-700 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg transition-all">
            <i class="fas fa-plus text-2xl"></i>
        </button>
    </div>
</div>

<!-- État vide -->
<div class="flex flex-col items-center justify-center py-16 mb-20">
    <div class="mb-6 text-8xl">
        🔐
    </div>
    <h3 class="text-xl font-semibold text-gray-700 mb-2">Connectez-vous</h3>
    <p class="text-gray-500 text-center">Cliquez sur le bouton + pour vous connecter</p>
</div>

<!-- Modal de Connexion -->
<div id="loginModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-end md:items-center justify-center">
    <div class="bg-white rounded-t-3xl md:rounded-3xl w-full md:max-w-lg max-h-[90vh] overflow-y-auto transform transition-transform duration-300" id="loginModalContent">
        <!-- Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 rounded-t-3xl">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">Se connecter</h3>
                <button type="button" onclick="closeLoginModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="w-12 h-1 bg-gray-300 rounded-full mx-auto mt-2"></div>
        </div>

        <!-- Form -->
        <form action="{{ route('login.post') }}" method="POST" class="p-6">
            @csrf
            
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-red-600 text-sm">{{ session('error') }}</p>
                </div>
            @endif

            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-2">Nom d'utilisateur ou Email *</label>
                <input type="text" name="login" required class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="euloge ou email@exemple.com" value="{{ old('login') }}">
                @error('login')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-600 text-sm mb-2">Mot de passe *</label>
                <input type="password" name="password" required class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="••••••••">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-xl transition-colors mb-4">
                Se connecter
            </button>

            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Pas encore de compte ? 
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold">S'inscrire</a>
                </p>
            </div>
        </form>
    </div>
</div>

<script>
// Modal functions
function openLoginModal() {
    const modal = document.getElementById('loginModal');
    const modalContent = document.getElementById('loginModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modalContent.style.transform = 'translateY(0)';
    }, 10);
}

function closeLoginModal() {
    const modal = document.getElementById('loginModal');
    const modalContent = document.getElementById('loginModalContent');
    modalContent.style.transform = 'translateY(100%)';
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Fermer le modal en cliquant à l'extérieur
document.getElementById('loginModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeLoginModal();
    }
});

// Ouvrir automatiquement le modal s'il y a une erreur
@if(session('error') || $errors->any())
    openLoginModal();
@endif
</script>

<style>
#loginModalContent {
    transform: translateY(100%);
}
</style>
@endsection
