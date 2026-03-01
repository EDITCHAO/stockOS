@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">🗑️ Corbeille</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                ← Retour
            </a>
            @if($deletedClients->count() > 0)
            <form action="{{ route('admin.trash.empty') }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir vider la corbeille ? Cette action est IRRÉVERSIBLE !')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                    🗑️ Vider la corbeille
                </button>
            </form>
            @endif
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    @if($deletedClients->count() === 0)
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <div class="text-6xl mb-4">🗑️</div>
        <h2 class="text-2xl font-bold text-gray-700 mb-2">La corbeille est vide</h2>
        <p class="text-gray-600">Aucun client supprimé</p>
    </div>
    @else
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Entreprise</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Téléphone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateurs</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supprimé le</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($deletedClients as $client)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $client->name }}</div>
                        <div class="text-sm text-gray-500">{{ $client->business_name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $client->email }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $client->phone ?? 'N/A' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $client->users->count() }} utilisateur(s)
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $client->deleted_at->format('d/m/Y H:i') }}
                        <div class="text-xs text-gray-400">
                            ({{ $client->deleted_at->diffForHumans() }})
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex gap-2">
                            <form action="{{ route('admin.trash.restore', $client->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded" title="Restaurer">
                                    ↩️ Restaurer
                                </button>
                            </form>
                            <form action="{{ route('admin.trash.forceDelete', $client->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce client ? Cette action est IRRÉVERSIBLE et l\'email sera bloqué !')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded" title="Supprimer définitivement">
                                    ❌ Supprimer
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="font-bold text-blue-900 mb-2">ℹ️ Informations</h3>
        <ul class="text-sm text-blue-800 space-y-1">
            <li>• <strong>Restaurer</strong> : Récupère le client et toutes ses données (produits, ventes, etc.)</li>
            <li>• <strong>Supprimer</strong> : Supprime définitivement et bloque l'email (ne pourra plus s'inscrire)</li>
            <li>• <strong>Vider la corbeille</strong> : Supprime définitivement tous les clients et bloque leurs emails</li>
        </ul>
    </div>
    @endif
</div>
@endsection
