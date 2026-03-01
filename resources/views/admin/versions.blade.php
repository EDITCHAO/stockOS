@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-900 mb-2">Gestion des Versions</h2>
    <p class="text-gray-600">Créez et gérez les versions de l'application</p>
</div>

@if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
        <i class="fas fa-check-circle mr-3 text-xl"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- Créer une nouvelle version -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-8">
    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
        <i class="fas fa-plus-circle text-blue-600 mr-2"></i>
        Créer une Nouvelle Version
    </h3>

    <form action="{{ route('admin.versions.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Numéro de Version</label>
                <input type="text" name="version" placeholder="1.1.0" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nom de la Version</label>
                <input type="text" name="name" placeholder="Mise à jour majeure" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
            <textarea name="description" rows="3" placeholder="Description des changements..." required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nouvelles Fonctionnalités (une par ligne)</label>
            <textarea id="features-input" rows="4" placeholder="Nouvelle fonctionnalité 1&#10;Nouvelle fonctionnalité 2"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Corrections de Bugs (une par ligne)</label>
            <textarea id="fixes-input" rows="4" placeholder="Correction du bug 1&#10;Correction du bug 2"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
        </div>

        <div class="mb-4">
            <label class="flex items-center">
                <input type="checkbox" name="is_beta" value="1" class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <span class="ml-2 text-sm font-semibold text-gray-700">
                    Version Beta (uniquement pour les beta testers)
                </span>
            </label>
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Créer la Version
        </button>
    </form>
</div>

<!-- Beta Testers -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-8">
    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
        <i class="fas fa-flask text-orange-600 mr-2"></i>
        Beta Testers
        <span class="bg-orange-500 text-white text-sm px-3 py-1 rounded-full ml-2">{{ $betaTesters->count() }}</span>
    </h3>

    @if($betaTesters->count() > 0)
        <div class="space-y-2">
            @foreach($betaTesters as $tester)
            <div class="flex items-center justify-between p-3 bg-orange-50 border border-orange-200 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="bg-orange-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold">
                        {{ strtoupper(substr($tester->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">{{ $tester->name }}</p>
                        <p class="text-sm text-gray-600">{{ $tester->email }}</p>
                        <p class="text-xs text-orange-600">Version actuelle : {{ $tester->app_version }}</p>
                    </div>
                </div>
                <form action="{{ route('admin.beta-tester.toggle', $tester) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-colors text-sm">
                        <i class="fas fa-times mr-1"></i> Retirer
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600">Aucun beta tester pour le moment</p>
    @endif
</div>

<!-- Liste des Versions -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-20">
    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
        <i class="fas fa-list text-gray-600 mr-2"></i>
        Historique des Versions
    </h3>

    @if($versions->count() > 0)
        <div class="space-y-4">
            @foreach($versions as $version)
            <div class="border-l-4 {{ $version->is_beta ? 'border-orange-500 bg-orange-50' : 'border-blue-500 bg-blue-50' }} p-4 rounded-lg">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <h4 class="text-lg font-bold text-gray-900">
                            Version {{ $version->version }} - {{ $version->name }}
                            @if($version->is_beta)
                                <span class="bg-orange-500 text-white text-xs px-2 py-1 rounded-full ml-2">BETA</span>
                            @endif
                            @if($version->is_current_stable)
                                <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full ml-2">STABLE ACTUELLE</span>
                            @endif
                            @if($version->is_current_beta)
                                <span class="bg-orange-600 text-white text-xs px-2 py-1 rounded-full ml-2">BETA ACTUELLE</span>
                            @endif
                        </h4>
                        <p class="text-sm text-gray-600 mt-1">{{ $version->description }}</p>
                        @if($version->released_at)
                            <p class="text-xs text-gray-500 mt-1">Sortie le {{ $version->released_at->format('d/m/Y à H:i') }}</p>
                        @endif
                    </div>
                </div>

                @if($version->features && count($version->features) > 0)
                    <div class="mt-3">
                        <p class="text-sm font-semibold text-green-700 mb-1">
                            <i class="fas fa-star mr-1"></i> Nouvelles Fonctionnalités :
                        </p>
                        <ul class="list-disc list-inside text-sm text-gray-700 space-y-1">
                            @foreach($version->features as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($version->fixes && count($version->fixes) > 0)
                    <div class="mt-3">
                        <p class="text-sm font-semibold text-blue-700 mb-1">
                            <i class="fas fa-wrench mr-1"></i> Corrections :
                        </p>
                        <ul class="list-disc list-inside text-sm text-gray-700 space-y-1">
                            @foreach($version->fixes as $fix)
                                <li>{{ $fix }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600">Aucune version créée pour le moment</p>
    @endif
</div>

<script>
    // Convertir les textarea en arrays pour le formulaire
    document.querySelector('form').addEventListener('submit', function(e) {
        const featuresInput = document.getElementById('features-input');
        const fixesInput = document.getElementById('fixes-input');

        // Convertir les lignes en array
        const features = featuresInput.value.split('\n').filter(line => line.trim() !== '');
        const fixes = fixesInput.value.split('\n').filter(line => line.trim() !== '');

        // Créer des inputs cachés pour chaque élément
        features.forEach((feature, index) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = `features[${index}]`;
            input.value = feature.trim();
            this.appendChild(input);
        });

        fixes.forEach((fix, index) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = `fixes[${index}]`;
            input.value = fix.trim();
            this.appendChild(input);
        });
    });
</script>
@endsection
