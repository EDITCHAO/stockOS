@extends('layouts.admin')

@section('content')
<!-- Statistiques -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Utilisateurs -->
    <div class="bg-white rounded-lg shadow-sm p-6 border-t-4 border-blue-500">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-blue-100 p-3 rounded-lg">
                <i class="fas fa-users text-blue-500 text-2xl"></i>
            </div>
        </div>
        <h3 class="text-3xl font-bold text-gray-900">{{ $pendingUsers->count() + $approvedUsers->count() }}</h3>
        <p class="text-gray-600 text-sm mt-1">TOTAL UTILISATEURS</p>
    </div>

    <!-- En Attente -->
    <div class="bg-white rounded-lg shadow-sm p-6 border-t-4 border-yellow-500">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-yellow-100 p-3 rounded-lg">
                <i class="fas fa-clock text-yellow-500 text-2xl"></i>
            </div>
        </div>
        <h3 class="text-3xl font-bold text-gray-900">{{ $pendingUsers->count() }}</h3>
        <p class="text-gray-600 text-sm mt-1">EN ATTENTE</p>
    </div>

    <!-- Approuvés -->
    <div class="bg-white rounded-lg shadow-sm p-6 border-t-4 border-green-500">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-green-100 p-3 rounded-lg">
                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
            </div>
        </div>
        <h3 class="text-3xl font-bold text-gray-900">{{ $approvedUsers->where('blocked', false)->count() }}</h3>
        <p class="text-gray-600 text-sm mt-1">ACTIFS</p>
    </div>

    <!-- Bloqués -->
    <div class="bg-white rounded-lg shadow-sm p-6 border-t-4 border-red-500">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-red-100 p-3 rounded-lg">
                <i class="fas fa-ban text-red-500 text-2xl"></i>
            </div>
        </div>
        <h3 class="text-3xl font-bold text-gray-900">{{ $approvedUsers->where('blocked', true)->count() }}</h3>
        <p class="text-gray-600 text-sm mt-1">BLOQUÉS</p>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
        <i class="fas fa-check-circle mr-3 text-xl"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- Inscriptions en attente -->
<div class="mb-8">
    <h3 class="text-xl font-bold text-gray-900 mb-4">
        Inscriptions en attente 
        <span class="bg-red-500 text-white text-sm px-3 py-1 rounded-full ml-2">{{ $pendingUsers->count() }}</span>
    </h3>

    @if($pendingUsers->count() > 0)
        <div class="space-y-3">
            @foreach($pendingUsers as $user)
            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-900">{{ $user->name }}</h4>
                        <p class="text-sm text-gray-600">{{ $user->email }}</p>
                        @if($user->phone)
                            <p class="text-sm text-gray-600">Tél: {{ $user->phone }}</p>
                        @endif
                        
                        <!-- Informations de connexion -->
                        <div class="mt-2 bg-purple-50 border border-purple-200 rounded-lg p-2 inline-block">
                            <div class="flex items-center space-x-4">
                                <div>
                                    <p class="text-xs text-purple-600 font-semibold">USERNAME</p>
                                    <div class="flex items-center space-x-2">
                                        <p class="text-sm font-mono font-bold text-gray-900">{{ $user->username ?? 'N/A' }}</p>
                                        @if($user->username)
                                        <button onclick="copyText('{{ $user->username }}')" class="text-purple-600 hover:text-purple-700">
                                            <i class="fas fa-copy text-xs"></i>
                                        </button>
                                        @endif
                                    </div>
                                </div>
                                <div class="border-l border-purple-300 pl-4">
                                    <p class="text-xs text-purple-600 font-semibold">MOT DE PASSE</p>
                                    <div class="flex items-center space-x-2">
                                        <p class="text-sm font-mono font-bold text-gray-900" id="pwd-pending-{{ $user->id }}">••••••••</p>
                                        <button onclick="togglePwdPending({{ $user->id }}, '{{ $user->plain_password ?? 'N/A' }}')" class="text-purple-600 hover:text-purple-700">
                                            <i class="fas fa-eye text-xs" id="eye-pending-{{ $user->id }}"></i>
                                        </button>
                                        @if($user->plain_password)
                                        <button onclick="copyText('{{ $user->plain_password }}')" class="text-purple-600 hover:text-purple-700">
                                            <i class="fas fa-copy text-xs"></i>
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <p class="text-xs text-gray-500 mt-1">Inscrit le {{ $user->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    
                    <div class="flex space-x-2">
                        <button onclick="showUserDetails({{ $user->id }})" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-eye mr-1"></i> Détails
                        </button>
                        
                        <form action="{{ route('admin.approve', $user) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-colors">
                                <i class="fas fa-check mr-1"></i> Approuver
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.reject', $user) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir rejeter cette inscription ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-colors">
                                <i class="fas fa-times mr-1"></i> Rejeter
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="bg-gray-50 rounded-lg p-8 text-center">
            <i class="fas fa-check-circle text-green-500 text-5xl mb-4"></i>
            <p class="text-gray-600">Aucune inscription en attente</p>
        </div>
    @endif
</div>

<!-- Utilisateurs approuvés -->
<div class="mb-20">
    <h3 class="text-xl font-bold text-gray-900 mb-4">
        Utilisateurs approuvés
        <span class="bg-green-500 text-white text-sm px-3 py-1 rounded-full ml-2">{{ $approvedUsers->count() }}</span>
    </h3>

    @if($approvedUsers->count() > 0)
        <div class="space-y-3">
            @foreach($approvedUsers as $user)
            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 {{ $user->blocked ? 'border-red-500' : 'border-green-500' }}">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3 flex-1">
                        <div class="bg-{{ $user->blocked ? 'red' : 'green' }}-100 w-12 h-12 rounded-full flex items-center justify-center">
                            <span class="text-{{ $user->blocked ? 'red' : 'green' }}-600 font-bold text-lg">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        </div>
                        
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900">{{ $user->name }}</h4>
                            <p class="text-sm text-gray-600">{{ $user->email }}</p>
                            
                            <!-- Informations de connexion -->
                            <div class="mt-2 bg-purple-50 border border-purple-200 rounded-lg p-2 inline-block">
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <p class="text-xs text-purple-600 font-semibold">USERNAME</p>
                                        <div class="flex items-center space-x-2">
                                            <p class="text-sm font-mono font-bold text-gray-900">{{ $user->username ?? 'N/A' }}</p>
                                            @if($user->username)
                                            <button onclick="copyText('{{ $user->username }}')" class="text-purple-600 hover:text-purple-700">
                                                <i class="fas fa-copy text-xs"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="border-l border-purple-300 pl-4">
                                        <p class="text-xs text-purple-600 font-semibold">MOT DE PASSE</p>
                                        <div class="flex items-center space-x-2">
                                            <p class="text-sm font-mono font-bold text-gray-900" id="pwd-{{ $user->id }}">••••••••</p>
                                            <button onclick="togglePwd({{ $user->id }}, '{{ $user->plain_password ?? 'N/A' }}')" class="text-purple-600 hover:text-purple-700">
                                                <i class="fas fa-eye text-xs" id="eye-{{ $user->id }}"></i>
                                            </button>
                                            @if($user->plain_password)
                                            <button onclick="copyText('{{ $user->plain_password }}')" class="text-purple-600 hover:text-purple-700">
                                                <i class="fas fa-copy text-xs"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <p class="text-xs text-gray-500 mt-1">Rôle: {{ ucfirst($user->role) }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <!-- Bouton Voir Détails -->
                        <button onclick="showUserDetails({{ $user->id }})" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-eye mr-1"></i> Détails
                        </button>
                        
                        @if($user->blocked)
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">
                                <i class="fas fa-ban mr-1"></i> Bloqué
                            </span>
                            <form action="{{ route('admin.unblock', $user) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-colors">
                                    <i class="fas fa-unlock mr-1"></i> Débloquer
                                </button>
                            </form>
                        @else
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                <i class="fas fa-check-circle mr-1"></i> Actif
                            </span>
                            @if($user->username !== 'euloge')
                            <form action="{{ route('admin.block', $user) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir bloquer ce compte ?')">
                                @csrf
                                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition-colors">
                                    <i class="fas fa-ban mr-1"></i> Bloquer
                                </button>
                            </form>
                            @endif
                        @endif
                        
                        @if($user->username !== 'euloge')
                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('⚠️ ATTENTION: Êtes-vous sûr de vouloir SUPPRIMER définitivement ce compte ? Cette action est irréversible !')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                                <i class="fas fa-trash mr-1"></i> Supprimer
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="bg-gray-50 rounded-lg p-8 text-center">
            <i class="fas fa-users text-gray-400 text-5xl mb-4"></i>
            <p class="text-gray-600">Aucun utilisateur approuvé</p>
        </div>
    @endif
</div>

<!-- Modal Détails Utilisateur -->
<div id="userDetailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 rounded-t-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-user-circle mr-3"></i>
                    Détails du Client
                </h3>
                <button onclick="closeUserDetails()" class="text-white hover:text-gray-200 transition-colors">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Contenu -->
        <div id="userDetailsContent" class="p-6">
            <!-- Le contenu sera chargé ici -->
        </div>
    </div>
</div>

<script>
    // Données des utilisateurs (JSON)
    const usersData = {
        @foreach($pendingUsers->merge($approvedUsers) as $user)
        {{ $user->id }}: {
            id: {{ $user->id }},
            name: "{{ $user->name }}",
            username: "{{ $user->username ?? 'N/A' }}",
            password: "{{ $user->plain_password ?? 'N/A' }}",
            email: "{{ $user->email }}",
            phone: "{{ $user->phone ?? 'N/A' }}",
            role: "{{ ucfirst($user->role) }}",
            approved: {{ $user->approved ? 'true' : 'false' }},
            blocked: {{ $user->blocked ? 'true' : 'false' }},
            clerk_id: "{{ $user->clerk_id ?? 'N/A' }}",
            avatar: "{{ $user->avatar ?? '' }}",
            created_at: "{{ $user->created_at->format('d/m/Y à H:i') }}",
            updated_at: "{{ $user->updated_at->format('d/m/Y à H:i') }}",
            sales_count: {{ $user->sales_count ?? 0 }},
            supplies_count: {{ $user->supplies_count ?? 0 }},
            movements_count: {{ $user->movements_count ?? 0 }}
        },
        @endforeach
    };

    function showUserDetails(userId) {
        const user = usersData[userId];
        if (!user) return;

        const modal = document.getElementById('userDetailsModal');
        const content = document.getElementById('userDetailsContent');

        // Statut
        let statusBadge = '';
        if (!user.approved) {
            statusBadge = '<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold"><i class="fas fa-clock mr-1"></i> En attente</span>';
        } else if (user.blocked) {
            statusBadge = '<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold"><i class="fas fa-ban mr-1"></i> Bloqué</span>';
        } else {
            statusBadge = '<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold"><i class="fas fa-check-circle mr-1"></i> Actif</span>';
        }

        content.innerHTML = `
            <!-- Avatar et Nom -->
            <div class="text-center mb-6">
                ${user.avatar ? 
                    `<img src="${user.avatar}" alt="${user.name}" class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-blue-500">` :
                    `<div class="w-24 h-24 rounded-full mx-auto mb-4 bg-blue-500 flex items-center justify-center border-4 border-blue-600">
                        <span class="text-white text-4xl font-bold">${user.name.charAt(0).toUpperCase()}</span>
                    </div>`
                }
                <h4 class="text-2xl font-bold text-gray-900 mb-2">${user.name}</h4>
                ${statusBadge}
            </div>

            <!-- Informations de Connexion -->
            <div class="bg-purple-50 border-2 border-purple-200 rounded-xl p-4 mb-6">
                <h5 class="font-bold text-purple-900 mb-3 flex items-center text-lg">
                    <i class="fas fa-key mr-2"></i>
                    Informations de Connexion
                </h5>
                <div class="space-y-3">
                    <div class="bg-white rounded-lg p-3 border border-purple-200">
                        <p class="text-xs text-purple-600 font-semibold mb-1">USERNAME</p>
                        <div class="flex items-center justify-between">
                            <p class="font-mono text-lg font-bold text-gray-900">${user.username}</p>
                            <button onclick="copyToClipboard('${user.username}')" class="text-purple-600 hover:text-purple-700">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg p-3 border border-purple-200">
                        <p class="text-xs text-purple-600 font-semibold mb-1">MOT DE PASSE</p>
                        <div class="flex items-center justify-between">
                            <p class="font-mono text-lg font-bold text-gray-900" id="password-${user.id}">••••••••</p>
                            <div class="flex space-x-2">
                                <button onclick="togglePassword(${user.id}, '${user.password}')" class="text-purple-600 hover:text-purple-700">
                                    <i class="fas fa-eye" id="eye-${user.id}"></i>
                                </button>
                                <button onclick="copyToClipboard('${user.password}')" class="text-purple-600 hover:text-purple-700">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations Personnelles -->
            <div class="bg-gray-50 rounded-xl p-4 mb-6">
                <h5 class="font-bold text-gray-900 mb-3 flex items-center text-lg">
                    <i class="fas fa-user mr-2"></i>
                    Informations Personnelles
                </h5>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 font-semibold mb-1">NOM COMPLET</p>
                        <p class="text-gray-900 font-semibold">${user.name}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold mb-1">RÔLE</p>
                        <p class="text-gray-900 font-semibold">${user.role}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold mb-1">EMAIL</p>
                        <p class="text-gray-900 font-semibold break-all">${user.email}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold mb-1">TÉLÉPHONE</p>
                        <p class="text-gray-900 font-semibold">${user.phone}</p>
                    </div>
                </div>
            </div>

            <!-- Informations Système -->
            <div class="bg-gray-50 rounded-xl p-4 mb-6">
                <h5 class="font-bold text-gray-900 mb-3 flex items-center text-lg">
                    <i class="fas fa-cog mr-2"></i>
                    Informations Système
                </h5>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 font-semibold mb-1">ID UTILISATEUR</p>
                        <p class="text-gray-900 font-mono">#${user.id}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold mb-1">CLERK ID</p>
                        <p class="text-gray-900 font-mono text-xs">${user.clerk_id}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold mb-1">DATE D'INSCRIPTION</p>
                        <p class="text-gray-900">${user.created_at}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold mb-1">DERNIÈRE MODIFICATION</p>
                        <p class="text-gray-900">${user.updated_at}</p>
                    </div>
                </div>
            </div>

            <!-- Statistiques des Opérations -->
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-4 mb-6">
                <h5 class="font-bold text-blue-900 mb-3 flex items-center text-lg">
                    <i class="fas fa-chart-line mr-2"></i>
                    Opérations du Client
                </h5>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-white rounded-lg p-3 border-2 border-green-200">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-shopping-cart text-green-600 text-2xl"></i>
                            <span class="text-3xl font-bold text-green-600">${user.sales_count}</span>
                        </div>
                        <p class="text-xs text-gray-600 font-semibold">VENTES</p>
                    </div>
                    <div class="bg-white rounded-lg p-3 border-2 border-blue-200">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-truck text-blue-600 text-2xl"></i>
                            <span class="text-3xl font-bold text-blue-600">${user.supplies_count}</span>
                        </div>
                        <p class="text-xs text-gray-600 font-semibold">APPROVISIONNEMENTS</p>
                    </div>
                    <div class="bg-white rounded-lg p-3 border-2 border-orange-200">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-exchange-alt text-orange-600 text-2xl"></i>
                            <span class="text-3xl font-bold text-orange-600">${user.movements_count}</span>
                        </div>
                        <p class="text-xs text-gray-600 font-semibold">MOUVEMENTS</p>
                    </div>
                </div>
                <div class="mt-3 bg-white rounded-lg p-3 border border-blue-200">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-700">TOTAL OPÉRATIONS</span>
                        <span class="text-2xl font-bold text-blue-600">${user.sales_count + user.supplies_count + user.movements_count}</span>
                    </div>
                </div>
            </div>

            <!-- Bouton Fermer -->
            <div class="text-center">
                <button onclick="closeUserDetails()" class="bg-gray-600 hover:bg-gray-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Fermer
                </button>
            </div>
        `;

        modal.classList.remove('hidden');
    }

    function closeUserDetails() {
        document.getElementById('userDetailsModal').classList.add('hidden');
    }

    function togglePassword(userId, password) {
        const passwordEl = document.getElementById(`password-${userId}`);
        const eyeIcon = document.getElementById(`eye-${userId}`);
        
        if (passwordEl.textContent === '••••••••') {
            passwordEl.textContent = password;
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordEl.textContent = '••••••••';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            // Afficher une notification
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
            notification.innerHTML = '<i class="fas fa-check mr-2"></i> Copié !';
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 2000);
        });
    }

    // Fonction pour copier du texte (version simplifiée)
    function copyText(text) {
        navigator.clipboard.writeText(text).then(() => {
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
            notification.innerHTML = '<i class="fas fa-check mr-2"></i> Copié !';
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 2000);
        });
    }

    // Fonction pour afficher/masquer le mot de passe (utilisateurs approuvés)
    function togglePwd(userId, password) {
        const pwdEl = document.getElementById(`pwd-${userId}`);
        const eyeIcon = document.getElementById(`eye-${userId}`);
        
        if (pwdEl.textContent === '••••••••') {
            pwdEl.textContent = password;
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            pwdEl.textContent = '••••••••';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }

    // Fonction pour afficher/masquer le mot de passe (inscriptions en attente)
    function togglePwdPending(userId, password) {
        const pwdEl = document.getElementById(`pwd-pending-${userId}`);
        const eyeIcon = document.getElementById(`eye-pending-${userId}`);
        
        if (pwdEl.textContent === '••••••••') {
            pwdEl.textContent = password;
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            pwdEl.textContent = '••••••••';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }

    // Fermer le modal en cliquant en dehors
    document.getElementById('userDetailsModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeUserDetails();
        }
    });
</script>
@endsection


<!-- Corbeille -->
<div class="mb-8">
    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
        <i class="fas fa-trash text-gray-600 mr-2"></i>
        Corbeille
        <span class="bg-gray-500 text-white text-sm px-3 py-1 rounded-full ml-2">{{ $deletedClients->count() }}</span>
    </h3>

    @if($deletedClients->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden mb-4">
            <div class="bg-gray-100 px-6 py-3 border-b border-gray-200 flex justify-between items-center">
                <p class="text-sm text-gray-600">
                    <i class="fas fa-info-circle mr-1"></i>
                    Les clients supprimés peuvent être restaurés ou supprimés définitivement
                </p>
                <form action="{{ route('admin.trash.empty') }}" method="POST" onsubmit="return confirm('⚠️ ATTENTION: Vider la corbeille supprimera DÉFINITIVEMENT tous les clients et bloquera leurs emails. Cette action est IRRÉVERSIBLE !')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                        <i class="fas fa-trash-alt mr-1"></i> Vider la corbeille
                    </button>
                </form>
            </div>
            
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
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="bg-gray-200 w-10 h-10 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-building text-gray-500"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $client->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $client->business_name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $client->email }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $client->phone ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold">
                                {{ $client->users->count() }} utilisateur(s)
                            </span>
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
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded transition-colors" title="Restaurer">
                                        <i class="fas fa-undo mr-1"></i> Restaurer
                                    </button>
                                </form>
                                <form action="{{ route('admin.trash.forceDelete', $client->id) }}" method="POST" onsubmit="return confirm('⚠️ ATTENTION: Supprimer définitivement ce client ? Cette action est IRRÉVERSIBLE et l\'email sera bloqué !')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded transition-colors" title="Supprimer définitivement">
                                        <i class="fas fa-times mr-1"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h4 class="font-bold text-blue-900 mb-2 flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                Informations sur la Corbeille
            </h4>
            <ul class="text-sm text-blue-800 space-y-1">
                <li>• <strong>Restaurer</strong> : Récupère le client et toutes ses données (produits, ventes, approvisionnements, mouvements)</li>
                <li>• <strong>Supprimer</strong> : Supprime définitivement le client et bloque son email (ne pourra plus s'inscrire)</li>
                <li>• <strong>Vider la corbeille</strong> : Supprime définitivement tous les clients et bloque tous leurs emails</li>
            </ul>
        </div>
    @else
        <div class="bg-gray-50 rounded-lg p-8 text-center border-2 border-dashed border-gray-300">
            <i class="fas fa-trash text-gray-400 text-5xl mb-4"></i>
            <h4 class="text-xl font-bold text-gray-700 mb-2">La corbeille est vide</h4>
            <p class="text-gray-600">Aucun client supprimé</p>
        </div>
    @endif
</div>
