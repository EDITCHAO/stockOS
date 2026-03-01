@extends('layouts.app')

@section('title', 'Utilisateurs')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Utilisateurs</h2>
            <p class="text-gray-600 mt-1">Gestion des accès</p>
        </div>
        <button onclick="openUserModal()" class="bg-blue-600 hover:bg-blue-700 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg transition-all">
            <i class="fas fa-plus text-2xl"></i>
        </button>
    </div>
</div>

<!-- Liste des utilisateurs -->
@if($users->count() > 0)
    <div class="space-y-3 mb-20">
        @foreach($users as $user)
        <div class="bg-white rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3 flex-1">
                    <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-lg">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </div>
                    
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-500">@{{ $user->username }}</p>
                        <p class="text-xs text-gray-400">{{ $user->phone }}</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : '' }}
                        {{ $user->role === 'manager' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $user->role === 'employee' ? 'bg-gray-100 text-gray-700' : '' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                    <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <!-- État vide -->
    <div class="flex flex-col items-center justify-center py-16 mb-20">
        <div class="mb-6 text-8xl">
            👥
        </div>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucun utilisateur</h3>
        <p class="text-gray-500 text-center">Ajoutez votre premier collaborateur</p>
    </div>
@endif

<!-- Modal Nouvel Utilisateur -->
<div id="userModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-end md:items-center justify-center">
    <div class="bg-white rounded-t-3xl md:rounded-3xl w-full md:max-w-lg max-h-[90vh] overflow-y-auto transform transition-transform duration-300" id="userModalContent">
        <!-- Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 rounded-t-3xl">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">Nouvel utilisateur</h3>
                <button type="button" onclick="closeUserModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="w-12 h-1 bg-gray-300 rounded-full mx-auto mt-2"></div>
        </div>

        <!-- Form -->
        <form action="{{ route('users.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-2">Nom complet *</label>
                <input type="text" name="name" required class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ex: Jean Dupont">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-2">Nom d'utilisateur *</label>
                <input type="text" name="username" required class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="jean_dupont">
                @error('username')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-2">Email *</label>
                <input type="email" name="email" required class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="email@exemple.com">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-2">Téléphone *</label>
                <input type="tel" name="phone" required class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="+237 6XX XX XX XX">
                @error('phone')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-2">Mot de passe *</label>
                <input type="password" name="password" required class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="••••••••">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-600 text-sm mb-2">Rôle *</label>
                <select name="role" required class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none">
                    <option value="">— Sélectionner un rôle —</option>
                    <option value="admin">👑 Administrateur</option>
                    <option value="manager">👔 Manager</option>
                    <option value="employee">👤 Employé</option>
                </select>
                @error('role')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-xl transition-colors">
                Ajouter l'utilisateur
            </button>
        </form>
    </div>
</div>

<script>
// Modal functions
function openUserModal() {
    const modal = document.getElementById('userModal');
    const modalContent = document.getElementById('userModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modalContent.style.transform = 'translateY(0)';
    }, 10);
}

function closeUserModal() {
    const modal = document.getElementById('userModal');
    const modalContent = document.getElementById('userModalContent');
    modalContent.style.transform = 'translateY(100%)';
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Fermer le modal en cliquant à l'extérieur
document.getElementById('userModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeUserModal();
    }
});
</script>

<style>
#userModalContent {
    transform: translateY(100%);
}
</style>
@endsection
