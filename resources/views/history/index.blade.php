@extends('layouts.app')

@section('title', 'Historique')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">📊 Historique des Opérations</h2>
    <p class="text-gray-600 mt-1">Consultez et téléchargez vos rapports mensuels</p>
</div>

<!-- Sélecteur de Mois et Boutons de Téléchargement -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
        <!-- Sélecteur de Mois -->
        <div class="flex items-center space-x-3">
            <label for="month" class="text-sm font-semibold text-gray-700">Mois :</label>
            <select id="month" onchange="changeMonth(this.value)" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @foreach($availableMonths as $m)
                    <option value="{{ $m['value'] }}" {{ $m['value'] == $month ? 'selected' : '' }}>
                        {{ $m['label'] }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <!-- Boutons de Téléchargement -->
        <div class="flex space-x-3">
            <a href="{{ route('history.download.excel', ['month' => $month]) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                <i class="fas fa-file-excel"></i>
                <span>Excel</span>
            </a>
            <a href="{{ route('history.download.pdf', ['month' => $month]) }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                <i class="fas fa-file-pdf"></i>
                <span>PDF</span>
            </a>
        </div>
    </div>
</div>

<!-- Statistiques du Mois -->
<div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-green-500">
        <p class="text-sm text-gray-600">Ventes</p>
        <p class="text-2xl font-bold text-gray-900">{{ $nombreVentes }}</p>
        <p class="text-xs text-green-600 font-semibold">{{ number_format($totalVentes, 0, ',', ' ') }} FCFA</p>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-blue-500">
        <p class="text-sm text-gray-600">Approvisionnements</p>
        <p class="text-2xl font-bold text-gray-900">{{ $nombreApprovisionnements }}</p>
        <p class="text-xs text-blue-600 font-semibold">{{ number_format($totalApprovisionnements, 0, ',', ' ') }} FCFA</p>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-orange-500">
        <p class="text-sm text-gray-600">Mouvements</p>
        <p class="text-2xl font-bold text-gray-900">{{ $nombreMouvements }}</p>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-purple-500">
        <p class="text-sm text-gray-600">Total Opérations</p>
        <p class="text-2xl font-bold text-gray-900">{{ $nombreVentes + $nombreApprovisionnements + $nombreMouvements }}</p>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-indigo-500">
        <p class="text-sm text-gray-600">Bénéfice Net</p>
        <p class="text-2xl font-bold text-gray-900">{{ number_format($beneficeNet, 0, ',', ' ') }}</p>
        <p class="text-xs text-indigo-600 font-semibold">FCFA</p>
    </div>
</div>

<!-- Onglets -->
<div class="bg-white rounded-lg shadow-sm mb-20">
    <div class="border-b border-gray-200">
        <nav class="flex space-x-4 px-6" aria-label="Tabs">
            <button onclick="showTab('ventes')" id="tab-ventes" class="tab-button border-b-2 border-blue-600 text-blue-600 py-4 px-4 font-semibold">
                Ventes ({{ $nombreVentes }})
            </button>
            <button onclick="showTab('approvisionnements')" id="tab-approvisionnements" class="tab-button border-b-2 border-transparent text-gray-600 hover:text-gray-900 py-4 px-4 font-semibold">
                Approvisionnements ({{ $nombreApprovisionnements }})
            </button>
            <button onclick="showTab('mouvements')" id="tab-mouvements" class="tab-button border-b-2 border-transparent text-gray-600 hover:text-gray-900 py-4 px-4 font-semibold">
                Mouvements ({{ $nombreMouvements }})
            </button>
        </nav>
    </div>
    
    <!-- Contenu Ventes -->
    <div id="content-ventes" class="tab-content p-6">
        @if($sales->count() > 0)
            <div class="space-y-3">
                @foreach($sales as $sale)
                <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900">{{ $sale->product->name ?? 'Produit supprimé' }}</h4>
                            <p class="text-sm text-gray-600">Quantité: {{ $sale->quantity }} × {{ number_format($sale->unit_price, 0, ',', ' ') }} FCFA</p>
                            <p class="text-xs text-gray-500">{{ $sale->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xl font-bold text-green-600">{{ number_format($sale->total, 0, ',', ' ') }} FCFA</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-shopping-cart text-gray-400 text-5xl mb-4"></i>
                <p class="text-gray-600">Aucune vente ce mois-ci</p>
            </div>
        @endif
    </div>
    
    <!-- Contenu Approvisionnements -->
    <div id="content-approvisionnements" class="tab-content p-6 hidden">
        @if($supplies->count() > 0)
            <div class="space-y-3">
                @foreach($supplies as $supply)
                <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900">{{ $supply->product->name ?? 'Produit supprimé' }}</h4>
                            <p class="text-sm text-gray-600">Quantité: {{ $supply->quantity }} × {{ number_format($supply->unit_cost, 0, ',', ' ') }} FCFA</p>
                            @if($supply->supplier)
                                <p class="text-sm text-gray-600">Fournisseur: {{ $supply->supplier }}</p>
                            @endif
                            <p class="text-xs text-gray-500">{{ $supply->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xl font-bold text-blue-600">{{ number_format($supply->total, 0, ',', ' ') }} FCFA</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-truck text-gray-400 text-5xl mb-4"></i>
                <p class="text-gray-600">Aucun approvisionnement ce mois-ci</p>
            </div>
        @endif
    </div>
    
    <!-- Contenu Mouvements -->
    <div id="content-mouvements" class="tab-content p-6 hidden">
        @if($movements->count() > 0)
            <div class="space-y-3">
                @foreach($movements as $movement)
                <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-orange-500">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900">{{ $movement->product->name ?? 'Produit supprimé' }}</h4>
                            <p class="text-sm text-gray-600">Type: <span class="font-semibold">{{ ucfirst($movement->type) }}</span></p>
                            <p class="text-sm text-gray-600">Quantité: {{ $movement->quantity }}</p>
                            @if($movement->note)
                                <p class="text-sm text-gray-600">Note: {{ $movement->note }}</p>
                            @endif
                            <p class="text-xs text-gray-500">{{ $movement->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-exchange-alt text-gray-400 text-5xl mb-4"></i>
                <p class="text-gray-600">Aucun mouvement ce mois-ci</p>
            </div>
        @endif
    </div>
</div>

<script>
    function changeMonth(month) {
        window.location.href = '{{ route("history.index") }}?month=' + month;
    }
    
    function showTab(tab) {
        // Masquer tous les contenus
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });
        
        // Réinitialiser tous les boutons
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('border-blue-600', 'text-blue-600');
            button.classList.add('border-transparent', 'text-gray-600');
        });
        
        // Afficher le contenu sélectionné
        document.getElementById('content-' + tab).classList.remove('hidden');
        
        // Activer le bouton sélectionné
        const activeButton = document.getElementById('tab-' + tab);
        activeButton.classList.remove('border-transparent', 'text-gray-600');
        activeButton.classList.add('border-blue-600', 'text-blue-600');
    }
</script>
@endsection
