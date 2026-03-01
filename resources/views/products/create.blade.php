@extends('layouts.app')

@section('title', 'Ajouter un produit')

@section('content')
<div class="mb-6">
    <div class="flex items-center space-x-4 mb-6">
        <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left text-2xl"></i>
        </a>
        <h2 class="text-3xl font-bold text-gray-900">Nouveau produit</h2>
    </div>
</div>

<form action="{{ route('products.store') }}" method="POST" class="mb-20">
    @csrf
    
    <div class="bg-white rounded-lg shadow-sm p-6 mb-4">
        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-2">Nom du produit *</label>
            <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ex: Ordinateur Portable HP">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Description du produit..."></textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-2">Catégorie</label>
            <input type="text" name="category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ex: Informatique">
            @error('category')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Prix (FCFA) *</label>
                <input type="number" name="price" required min="0" step="0.01" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0">
                @error('price')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Quantité *</label>
                <input type="number" name="quantity" required min="0" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0">
                @error('quantity')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="flex space-x-4">
        <a href="{{ route('products.index') }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-4 rounded-lg text-center transition-colors">
            Annuler
        </a>
        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-lg transition-colors">
            Ajouter le produit
        </button>
    </div>
</form>
@endsection
