@extends('admin.layouts.app')

@section('title', 'Gestion des clients - Platô.io')
@section('header', 'Gestion des clients')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200 flex flex-wrap justify-between items-center gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">Liste des clients</h3>
            <p class="text-sm text-gray-500">Gérez votre base de clients</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.clients.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                <i class="fas fa-file-export mr-2"></i> Exporter
            </a>
        </div>
    </div>
    
    <div class="p-6">
        <!-- Recherche -->
        <div class="mb-4">
            <form method="GET" class="flex flex-wrap gap-3">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Rechercher un client..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
                <div>
                    <select name="client_type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Tous les types</option>
                        <option value="individual" {{ request('client_type') == 'individual' ? 'selected' : '' }}>Particulier</option>
                        <option value="company" {{ request('client_type') == 'company' ? 'selected' : '' }}>Entreprise</option>
                        <option value="reseller" {{ request('client_type') == 'reseller' ? 'selected' : '' }}>Revendeur</option>
                        <option value="vip" {{ request('client_type') == 'vip' ? 'selected' : '' }}>VIP</option>
                    </select>
                </div>
                <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-search mr-1"></i> Rechercher
                </button>
                <a href="{{ route('admin.clients.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-times mr-1"></i> Réinitialiser
                </a>
            </form>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Commandes</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients ?? [] as $client)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-semibold text-sm mr-3">
                                        {{ $client->first_name[0] ?? '' }}{{ $client->last_name[0] ?? '' }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $client->first_name }} {{ $client->last_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $client->company ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $client->email }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $client->phone ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    {{ $client->client_type === 'vip' ? 'bg-purple-100 text-purple-800' : 
                                       ($client->client_type === 'company' ? 'bg-blue-100 text-blue-800' : 
                                       ($client->client_type === 'reseller' ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-600')) }}">
                                    {{ $client->client_type_label ?? $client->client_type }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-sm text-gray-600">{{ $client->orders_count ?? 0 }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($client->is_active)
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i> Actif
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                        <i class="fas fa-minus-circle mr-1"></i> Inactif
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.clients.show', $client) }}" class="text-blue-600 hover:text-blue-800" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.clients.edit', $client) }}" class="text-yellow-600 hover:text-yellow-800" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.clients.orders', $client) }}" class="text-green-600 hover:text-green-800" title="Commandes">
                                        <i class="fas fa-shopping-cart"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-gray-500">
                                <i class="fas fa-users text-5xl block mb-3 text-gray-300"></i>
                                <p class="text-lg font-medium text-gray-600">Aucun client</p>
                                <p class="text-sm text-gray-400 mt-1">Les clients apparaîtront ici</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(isset($clients) && method_exists($clients, 'links'))
            <div class="mt-4">
                {{ $clients->links() }}
            </div>
        @endif
    </div>
</div>
@endsection