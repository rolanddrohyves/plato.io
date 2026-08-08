@extends('admin.layouts.app')

@section('title', 'Tableau de bord - Platô.io')
@section('header', 'Tableau de bord')

@section('content')
<!-- Statistiques -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Chiffre d'affaires</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['revenue'] ?? 0, 0, ',', ' ') }} FCFA</p>
                <p class="text-xs text-green-500 mt-1">
                    <i class="fas fa-arrow-up mr-1"></i> +12.5%
                </p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Commandes</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['orders'] ?? 0 }}</p>
                <p class="text-xs text-blue-500 mt-1">
                    <i class="fas fa-arrow-up mr-1"></i> +8.2%
                </p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-shopping-cart text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Clients</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['clients'] ?? 0 }}</p>
                <p class="text-xs text-purple-500 mt-1">
                    <i class="fas fa-arrow-up mr-1"></i> +5.3%
                </p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="fas fa-users text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Produits</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['products'] ?? 0 }}</p>
                <p class="text-xs text-orange-500 mt-1">
                    <i class="fas fa-arrow-up mr-1"></i> +3.7%
                </p>
            </div>
            <div class="bg-orange-100 p-3 rounded-full">
                <i class="fas fa-boxes text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Alertes stock faible -->
@if(($stats['low_stock'] ?? 0) > 0)
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-yellow-400 text-xl"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    <strong>Attention :</strong> 
                    {{ $stats['low_stock'] }} produit(s) en stock faible.
                    <a href="{{ route('admin.stock.low') }}" class="font-medium underline hover:text-yellow-900">
                        Voir les produits
                    </a>
                </p>
            </div>
        </div>
    </div>
@endif

<!-- Graphiques -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Ventes mensuelles</h3>
        <canvas id="salesChart" height="250"></canvas>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 5 produits</h3>
        <canvas id="productsChart" height="250"></canvas>
    </div>
</div>

<!-- Commandes récentes -->
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Dernières commandes</h3>
        <a href="{{ route('admin.orders.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
            Voir toutes <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N° commande</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders ?? [] as $order)
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $order->order_number }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $order->client->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800">{{ number_format($order->total, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $order->status === 'delivered' ? 'bg-green-100 text-green-800' : 
                                   ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-sm">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-800">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-shopping-cart text-4xl block mb-2 text-gray-300"></i>
                            Aucune commande récente
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sales Chart (use monthlySales provided by controller)
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const monthlySales = @json($monthlySales ?? []);
        const monthNames = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
        const salesLabels = [];
        const salesData = [];
        for (let m = 1; m <= 12; m++) {
            salesLabels.push(monthNames[m - 1]);
            salesData.push(monthlySales[m] ? Number(monthlySales[m]) : 0);
        }

        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: salesLabels,
                datasets: [{
                    label: 'Ventes (FCFA)',
                    data: salesData,
                    borderColor: 'rgb(99, 102, 241)',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { return (value >= 1000) ? (value/1000) + 'k' : value; }
                        }
                    }
                }
            }
        });
        
        // Products Chart (use topProducts provided by controller)
        const productsCtx = document.getElementById('productsChart').getContext('2d');
        const topProductNames = @json($topProducts->pluck('name')) || [];
        const topProductSold = @json($topProducts->pluck('total_sold')) || [];
        const palette = ['#4F46E5', '#7C3AED', '#EC4899', '#F59E0B', '#10B981', '#06B6D4', '#F97316', '#8B5CF6'];

        new Chart(productsCtx, {
            type: 'doughnut',
            data: {
                labels: topProductNames,
                datasets: [{
                    data: topProductSold,
                    backgroundColor: palette.slice(0, topProductNames.length)
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    });
</script>
@endpush
@endsection