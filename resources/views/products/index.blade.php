@extends('layouts.app')

@section('title', 'Produits')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Produits</h2>
            <p class="text-gray-600 mt-1">{{ $products->count() }} produit{{ $products->count() > 1 ? 's' : '' }}</p>
        </div>
        <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg transition-all">
            <i class="fas fa-plus text-2xl"></i>
        </button>
    </div>

    <!-- Barre de recherche -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
        <div class="flex items-center space-x-3">
            <i class="fas fa-search text-gray-400 text-xl"></i>
            <input type="text" placeholder="Rechercher un produit..." class="flex-1 outline-none text-gray-700" id="searchInput">
        </div>
    </div>

    <!-- Filtre -->
    <div class="mb-6">
        <button class="bg-white text-gray-700 px-6 py-2 rounded-full shadow-sm border border-gray-200">
            Tous
        </button>
    </div>
</div>

<!-- Liste des produits -->
@if($products->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-20">
        @foreach($products as $product)
        <div class="bg-white rounded-lg shadow-sm p-4 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between mb-3">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-box text-blue-600 text-2xl"></i>
                </div>
                <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                    En stock
                </span>
            </div>
            <h3 class="font-bold text-gray-900 text-lg mb-1">{{ $product->name }}</h3>
            <p class="text-gray-600 text-sm mb-3">{{ Str::limit($product->description, 50) }}</p>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500">Prix</p>
                    <p class="font-bold text-blue-600">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-500">Quantité</p>
                    <p class="font-bold text-gray-900">{{ $product->quantity }}</p>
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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucun produit</h3>
        <p class="text-gray-500 text-center mb-6">Ajoutez votre premier produit avec le<br>bouton +</p>
    </div>
@endif

<!-- Modal Nouveau Produit -->
<div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-end md:items-center justify-center">
    <div class="bg-white rounded-t-3xl md:rounded-3xl w-full md:max-w-lg max-h-[90vh] overflow-y-auto transform transition-transform duration-300" id="modalContent">
        <!-- Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 rounded-t-3xl">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">Nouveau produit</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="w-12 h-1 bg-gray-300 rounded-full mx-auto mt-2"></div>
        </div>

        <!-- Form -->
        <form action="{{ route('products.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-2">Nom du produit *</label>
                <input type="text" name="name" required class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="">
            </div>

            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-2">Catégorie *</label>
                <input type="text" name="category" required class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 text-sm mb-2">Prix achat</label>
                    <input type="number" name="cost_price" min="0" step="0.01" class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-2">Prix vente</label>
                    <input type="number" name="price" required min="0" step="0.01" class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-600 text-sm mb-2">Stock minimum</label>
                <input type="number" name="quantity" required min="0" class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-xl transition-colors">
                Enregistrer le produit
            </button>
        </form>
    </div>
</div>

<script>
// Recherche en temps réel
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const products = document.querySelectorAll('.grid > div');
    
    products.forEach(product => {
        const text = product.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            product.style.display = '';
        } else {
            product.style.display = 'none';
        }
    });
});

// Modal functions
function openModal() {
    const modal = document.getElementById('productModal');
    const modalContent = document.getElementById('modalContent');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modalContent.style.transform = 'translateY(0)';
    }, 10);
}

function closeModal() {
    const modal = document.getElementById('productModal');
    const modalContent = document.getElementById('modalContent');
    modalContent.style.transform = 'translateY(100%)';
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Fermer le modal en cliquant à l'extérieur
document.getElementById('productModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>

<style>
#modalContent {
    transform: translateY(100%);
}
</style>
@endsection
