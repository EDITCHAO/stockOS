@extends('layouts.app')

@section('title', 'Ventes')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Ventes</h2>
            <p class="text-gray-600 mt-1">Commandes clients enregistrées</p>
        </div>
        <button onclick="openSaleModal()" class="bg-blue-600 hover:bg-blue-700 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg transition-all">
            <i class="fas fa-plus text-2xl"></i>
        </button>
    </div>
</div>

<!-- Liste des ventes -->
@if($sales->count() > 0)
    <div class="space-y-3 mb-20">
        @foreach($sales as $sale)
        <div class="bg-white rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3 flex-1">
                    <div class="bg-blue-100 p-2 rounded-lg">
                        <i class="fas fa-shopping-cart text-blue-600 text-lg"></i>
                    </div>
                    
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900">{{ $sale->product ? $sale->product->name : 'Produit supprimé' }}</h3>
                        <p class="text-sm text-gray-500">{{ $sale->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                
                <div class="text-right">
                    <p class="font-bold text-blue-600">{{ number_format($sale->total, 0, ',', ' ') }} FCFA</p>
                    <p class="text-xs text-gray-500">Qté: {{ $sale->quantity }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <!-- État vide -->
    <div class="flex flex-col items-center justify-center py-16 mb-20">
        <div class="mb-6 text-8xl">
            🛒
        </div>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucune vente</h3>
        <p class="text-gray-500 text-center mb-6">Enregistrez votre première<br>commande client</p>
    </div>
@endif

<!-- Modal Nouvelle Vente -->
<div id="saleModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-end md:items-center justify-center">
    <div class="bg-white rounded-t-3xl md:rounded-3xl w-full md:max-w-lg max-h-[90vh] overflow-y-auto transform transition-transform duration-300" id="saleModalContent">
        <!-- Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 rounded-t-3xl">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">Nouvelle vente</h3>
                <button type="button" onclick="closeSaleModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="w-12 h-1 bg-gray-300 rounded-full mx-auto mt-2"></div>
        </div>

        <!-- Form -->
        <form action="{{ route('sales.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-2">Produit *</label>
                <select name="product_id" required id="saleProduct" class="w-full px-4 py-3 bg-gray-50 border-2 border-blue-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none">
                    <option value="">— Sélectionner un produit —</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }} (Stock: {{ $product->quantity }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 text-sm mb-2">Quantité *</label>
                    <input type="number" name="quantity" required min="1" id="saleQuantity" class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-2">Prix unitaire *</label>
                    <input type="number" name="unit_price" required min="0" step="0.01" id="salePrice" class="w-full px-4 py-3 bg-gray-50 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="">
                </div>
            </div>

            <div class="mb-6 bg-blue-50 p-4 rounded-lg">
                <div class="flex items-center justify-between">
                    <span class="text-gray-700 font-medium">Total</span>
                    <span class="text-2xl font-bold text-blue-600" id="saleTotal">0 FCFA</span>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-xl transition-colors">
                Enregistrer la vente
            </button>
        </form>
    </div>
</div>

<script>
// Modal functions
function openSaleModal() {
    const modal = document.getElementById('saleModal');
    const modalContent = document.getElementById('saleModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modalContent.style.transform = 'translateY(0)';
    }, 10);
}

function closeSaleModal() {
    const modal = document.getElementById('saleModal');
    const modalContent = document.getElementById('saleModalContent');
    modalContent.style.transform = 'translateY(100%)';
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Fermer le modal en cliquant à l'extérieur
document.getElementById('saleModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeSaleModal();
    }
});

// Auto-remplir le prix et calculer le total
document.getElementById('saleProduct')?.addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const price = selectedOption.dataset.price;
    if (price) {
        document.getElementById('salePrice').value = price;
        calculateTotal();
    }
});

document.getElementById('saleQuantity')?.addEventListener('input', calculateTotal);
document.getElementById('salePrice')?.addEventListener('input', calculateTotal);

function calculateTotal() {
    const quantity = parseFloat(document.getElementById('saleQuantity').value) || 0;
    const price = parseFloat(document.getElementById('salePrice').value) || 0;
    const total = quantity * price;
    document.getElementById('saleTotal').textContent = total.toLocaleString('fr-FR') + ' FCFA';
}
</script>

<style>
#saleModalContent {
    transform: translateY(100%);
}
</style>
@endsection
