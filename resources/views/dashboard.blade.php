@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="mb-6 lg:mb-8">
    <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 flex items-center space-x-2">
        <span>Bonjour, {{ Auth::user()->name }}</span>
        <span class="text-3xl lg:text-4xl">👋</span>
    </h2>
    <p class="text-gray-600 text-sm lg:text-base mt-1 flex items-center space-x-2">
        <i class="far fa-clock"></i>
        <span>{{ now()->locale('fr')->isoFormat('DD MMMM YYYY [à] HH:mm') }}</span>
    </p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
    <!-- Produits Actifs -->
    <div class="bg-white rounded-lg shadow-sm p-4 lg:p-6 border-t-4 border-red-500">
        <div class="flex items-center justify-between mb-2 lg:mb-4">
            <div class="bg-red-100 p-2 lg:p-3 rounded-lg">
                <i class="fas fa-box text-red-500 text-xl lg:text-2xl"></i>
            </div>
        </div>
        <h3 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $produitsActifs }}</h3>
        <p class="text-gray-600 text-xs lg:text-sm mt-1">PRODUITS ACTIFS</p>
    </div>

    <!-- Unités en Stock -->
    <div class="bg-white rounded-lg shadow-sm p-4 lg:p-6 border-t-4 border-green-500">
        <div class="flex items-center justify-between mb-2 lg:mb-4">
            <div class="bg-green-100 p-2 lg:p-3 rounded-lg">
                <i class="fas fa-chart-line text-green-500 text-xl lg:text-2xl"></i>
            </div>
        </div>
        <h3 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $unitesStock }}</h3>
        <p class="text-gray-600 text-xs lg:text-sm mt-1">UNITÉS EN STOCK</p>
    </div>

    <!-- Valeur Stock -->
    <div class="bg-white rounded-lg shadow-sm p-4 lg:p-6 border-t-4 border-yellow-500">
        <div class="flex items-center justify-between mb-2 lg:mb-4">
            <div class="bg-yellow-100 p-2 lg:p-3 rounded-lg">
                <i class="fas fa-coins text-yellow-500 text-xl lg:text-2xl"></i>
            </div>
        </div>
        <h3 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $valeurStock }}</h3>
        <p class="text-gray-600 text-xs lg:text-sm mt-1">VALEUR STOCK</p>
    </div>

    <!-- Chiffre d'Affaires -->
    <div class="bg-white rounded-lg shadow-sm p-4 lg:p-6 border-t-4 border-blue-500">
        <div class="flex items-center justify-between mb-2 lg:mb-4">
            <div class="bg-blue-100 p-2 lg:p-3 rounded-lg">
                <i class="fas fa-bullseye text-blue-500 text-xl lg:text-2xl"></i>
            </div>
        </div>
        <h3 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $chiffreAffaires }}</h3>
        <p class="text-gray-600 text-xs lg:text-sm mt-1">CHIFFRE D'AFFAIRES</p>
    </div>
</div>

<!-- Revenus Nets -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-6 lg:p-8 mb-20">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-blue-200 text-xs lg:text-sm font-medium mb-2">REVENUS NETS</p>
            <h3 class="text-2xl lg:text-4xl font-bold text-white">{{ number_format($revenusNets, 0, ',', ' ') }} <span class="text-lg lg:text-2xl">FCFA</span></h3>
        </div>
        <div class="bg-white bg-opacity-20 p-3 lg:p-4 rounded-lg">
            <i class="fas fa-money-bill-wave text-white text-2xl lg:text-4xl"></i>
        </div>
    </div>
</div>
@endsection
