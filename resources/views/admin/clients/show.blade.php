@extends('admin.layouts.app')

@section('title', 'Détails du client - Platô.io')
@section('header', 'Détails du client')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Informations client -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Informations client</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Nom complet</p>
                        <p class="text-sm text-gray-900">{{ $client->first_name }} {{ $client->last_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Email</p>
                        <p class="text-sm text-gray-900">{{ $client->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Téléphone</p>
                        <p class="text-sm text-gray-900">{{ $client->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">WhatsApp</p>
                        <p class="text-sm text-gray-900">{{ $client->whatsapp ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Type de client</p>
                        <p class="text-sm text-gray-900">{{ $client->client_type_label ?? $client->client_type }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Entreprise</p>
                        <p class="text-sm text-gray-900">{{ $client->company ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Points de fidélité</p>
                        <p class="text-sm text-gray-900">{{ $client->loyalty_points ?? 0 }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Remise</p>
                        <p class="text-sm text-gray-900">{{ $client->discount_percentage ?? 0 }}%</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Adresses -->
        <div class="bg-white rounded-xl shadow-sm mt-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Adresses</h3>
            </div>
            <div class="p-6">
                @php
                    $addresses = json_decode($client->addresses, true) ?? [];
                @endphp
                @if($addresses)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($addresses as $address)
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <p class="text-sm text-gray-800">{{ $address['address'] ?? '' }}</p>
                                <p class="text-sm text-gray-800">{{ $address['city'] ?? '' }} {{ $address['postal_code'] ?? '' }}</p>
                                <p class="text-sm text-gray-800">{{ $address['country'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">Aucune adresse enregistrée</p>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Statistiques -->
    <div>
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200">
                <h4 class="text-md font-semibold text-gray-700">Statistiques</h4>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <p class="text-sm text-gray-500">Total des commandes</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $orderStats['total_orders'] ?? 0 }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total dépensé</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($orderStats['total_spent'] ?? 0, 0, ',', ' ') }} FCFA</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Dernière commande</p>
                    <p class="text-sm text-gray-800">{{ $orderStats['last_order_date'] ? \Carbon\Carbon::parse($orderStats['last_order_date'])->format('d/m/Y') : 'Aucune' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Points de fidélité</p>
                    <p class="text-sm font-medium text-purple-600">{{ $client->loyalty_points ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <!-- Dernières commandes -->
        <div class="bg-white rounded-xl shadow-sm mt-4">
            <div class="p-6 border-b border-gray-200">
                <h4 class="text-md font-semibold text-gray-700">Dernières commandes</h4>
            </div>
            <div class="p-6">
                @forelse($recentOrders ?? [] as $order)
                    <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-500">{{ $order->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-gray-800">{{ number_format($order->total, 0, ',', ' ') }} FCFA</p>
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $order->status === 'delivered' ? 'bg-green-100 text-green-800' : 
                                   ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $order->status_label }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">Aucune commande</p>
                @endforelse
                
                <a href="{{ route('admin.clients.orders', $client) }}" class="mt-3 inline-block text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                    <i class="fas fa-arrow-right mr-1"></i> Voir toutes les commandes
                </a>
            </div>
        </div>
    </div>
</div>
@endsection