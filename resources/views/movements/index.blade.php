@extends('layouts.app')

@section('title', 'Mouvements')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Mouvements</h2>
            <p class="text-gray-600 mt-1">Historique des entrées et sorties</p>
        </div>
        <button onclick="openMovementModal()" class="bg-blue-600 hover:bg-blue-700 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg transition-all">
            <i class="fas fa-plus text-2xl"></i>
        </button>
    </div>

    <!-- Filtres -->
    <div class="flex space-x-2 overflow-x-auto pb-2 mb-6">
        <button onclick="filterMovements('tous')" class="filter-btn bg-white text-gray-700 px-6 py-2 rounded-full shadow-sm border border-gray-200 whitespace-nowrap">
            Tous
        </button>
        <button onclick="filterMovements('entree')" class="filter-btn bg-white text-gray-700 px-6 py-2 rounded-full shadow-sm border border-gray-200 whitespace-nowrap flex items-center space-x-2">
            <i class="fas fa-check text-green-600"></i>
            <span>Entrées</span>
        </button>
        <button onclick="filterMovements('sortie')" class="filter-btn bg-white text-gray-700 px-6 py-2 rounded-full shadow-sm border border-gray-200 whitespace-nowrap flex items-center space-x-2">
            <i class="fas fa-times text-red-600"></i>
            <span>Sorties</span>
        </button>
        <button onclick="filterMovements('inventaire')" class="filter-btn bg-white text-gray-700 px-6 py-2 rounded-full shadow-sm border border-gray-200 whitespace-nowrap flex items-center space-x-2">
            <i class="fas fa-clipboard-list text-gray-600"></i>
            <span>Inventaires</span>
        </button>
    </div>
</div>

<!-- Liste des mouvements -->
@if($movements->count() > 0)
    <div class="space-y-3 mb-20">
        @foreach($movements as $movement)
        <div class="bg-white rounded-lg shadow-sm p-4 movement-item" data-type="{{ $movement->type }}">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3 flex-1">
                    @if($movement->type === 'entree')
                        <div class="bg-green-100 p-2 rounded-lg">
                            <i class="fas fa-arrow-down text-green-600 text-lg"></i>
                        </div>
                    @elseif($movement->type === 'sortie')
                        <div class="bg-red-100 p-2 rounded-lg">
                            <i class="fas fa-arrow-up text-red-600 text-lg"></i>
                        </div>
                    @elseif($movement->type === 'inventaire')
                        <div class="bg-gray-100 p-2 rounded-lg">
                            <i class="fas fa-clipboard-list text-gray-600 text-lg"></i>
                        </div>
                    @else
                        <div class="bg-blue-100 p-2 rounded-lg">
                            <i class="fas fa-sync text-blue-600 text-lg"></i>
                        </div>
                    @endif
                    
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900">{{ $movement->product ? $movement->product->name : 'Produit supprimé' }}</h3>
                        <p class="text-sm text-gray-500">{{ $movement->created_at->locale('fr')->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                
                <div class="text-right">
                    <p class="font-bold {{ $movement->type === 'entree' ? 'text-green-600' : ($movement->type === 'sortie' ? 'text-red-600' : 'text-gray-900') }}">
                        {{ $movement->type === 'sortie' ? '-' : '+' }}{{ $movement->quantity }}
                    </p>
                    @if($movement->unit_price)
                        <p class="text-xs text-gray-500">{{ number_format($movement->unit_price, 0, ',', ' ') }} FCFA</p>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <!-- État vide -->
    <div class="flex flex-col items-center justify-center py-16 mb-20">
        <div class="mb-6">
            <svg class="w-32 h-32 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucun mouvement</h3>
        <p class="text-gray-500 text-center mb-6">Enregistrez vos premières entrées et<br>sorties</p>
    </div>
@endif

<!-- Modal Nouveau Mouvement -->
<div id="movementModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-end md:items-center justify-center">
    <div class="bg-white rounded-t-3xl md:rounded-3xl w-full md:max-w-lg max-h-[90vh] overflow-y-auto transform transition-transform duration-300" id="movementModalContent">
        <!-- Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 rounded-t-3xl">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">Nouveau mouvement</h3>
                <button type="button" onclick="closeMovementModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="w-12 h-1 bg-gray-300 rounded-full mx-auto mt-2"></div>
        </div>

        <!-- Form -->
        <form action="{{ route('movements.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-2">Produit *</label>
                <select name="product_id" required class="w-full px-4 py-3 bg-gray-50 border-2 border-blue-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none">
                    <option value="">— Sélectionner un produit —</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-2">Type de mouvement *</label>
                <div class="relative">
                    <select name="type" required id="movementType" class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none">
                        <option value="">— Sélectionner —</option>
                        <option value="entree">✅ Entrée</option>
                        <option value="sortie">🔻 Sortie</option>
                        <option value="inventaire">📋 Inventaire</option>
                        <option value="ajustement">⚙️ Ajustement</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-600 text-sm mb-2">Quantité *</label>
                    <input type="number" name="quantity" required min="1" class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-2">Prix unitaire</label>
                    <input type="number" name="unit_price" min="0" step="0.01" class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="">
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-xl transition-colors">
                Enregistrer
            </button>
        </form>
    </div>
</div>

<script>
// Modal functions
function openMovementModal() {
    const modal = document.getElementById('movementModal');
    const modalContent = document.getElementById('movementModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modalContent.style.transform = 'translateY(0)';
    }, 10);
}

function closeMovementModal() {
    const modal = document.getElementById('movementModal');
    const modalContent = document.getElementById('movementModalContent');
    modalContent.style.transform = 'translateY(100%)';
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Fermer le modal en cliquant à l'extérieur
document.getElementById('movementModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeMovementModal();
    }
});

// Filtrer les mouvements
function filterMovements(type) {
    const items = document.querySelectorAll('.movement-item');
    const buttons = document.querySelectorAll('.filter-btn');
    
    // Reset all buttons
    buttons.forEach(btn => {
        btn.classList.remove('bg-blue-600', 'text-white');
        btn.classList.add('bg-white', 'text-gray-700');
    });
    
    // Highlight active button
    event.target.closest('button').classList.remove('bg-white', 'text-gray-700');
    event.target.closest('button').classList.add('bg-blue-600', 'text-white');
    
    items.forEach(item => {
        if (type === 'tous' || item.dataset.type === type) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>

<style>
#movementModalContent {
    transform: translateY(100%);
}
</style>
@endsection
