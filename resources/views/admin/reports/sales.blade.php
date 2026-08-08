@extends('admin.layouts.app')

@section('title', 'Rapport des ventes - Platô.io')
@section('header', 'Rapport des ventes')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Chiffre d'affaires</p>
        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalRevenue ?? 0, 0, ',', ' ') }} FCFA</p>
        <p class="text-xs text-green-500 mt-1">
            <i class="fas fa-arrow-up mr-1"></i> +12.5% vs mois dernier
        </p>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Nombre de commandes</p>
        <p class="text-2xl font-bold text-gray-800">{{ $totalOrders ?? 0 }}</p>
        <p class="text-xs text-blue-500 mt-1">
            <i class="fas fa-arrow-up mr-1"></i> +8.2% vs mois dernier
        </p>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Panier moyen</p>
        <p class="text-2xl font-bold text-gray-800">{{ number_format($averageCart ?? 0, 0, ',', ' ') }} FCFA</p>
        <p class="text-xs text-purple-500 mt-1">
            <i class="fas fa-arrow-up mr-1"></i> +3.7% vs mois dernier
        </p>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Taux de conversion</p>
        <p class="text-2xl font-bold text-gray-800">{{ number_format($conversionRate ?? 0, 1) }}%</p>
        <p class="text-xs text-green-500 mt-1">
            <i class="fas fa-arrow-up mr-1"></i> +1.2% vs mois dernier
        </p>
    </div>
</div>

<!-- Filtres -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <option value="">Tous</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>En traitement</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Livrée</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
            </select>
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
            <i class="fas fa-filter mr-2"></i> Filtrer
        </button>
        <a href="{{ route('admin.reports.sales') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
            <i class="fas fa-times mr-2"></i> Réinitialiser
        </a>
        <a href="{{ route('admin.reports.excel') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition ml-auto">
            <i class="fas fa-file-excel mr-2"></i> Exporter Excel
        </a>
        <a href="{{ route('admin.reports.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
            <i class="fas fa-file-pdf mr-2"></i> Exporter PDF
        </a>
    </form>
</div>

<!-- Graphiques -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Ventes mensuelles</h3>
        <canvas id="monthlySalesChart" height="250"></canvas>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Ventes par catégorie</h3>
        <canvas id="categorySalesChart" height="250"></canvas>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 10 produits</h3>
        <canvas id="topProductsChart" height="250"></canvas>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Statut des commandes</h3>
        <canvas id="orderStatusChart" height="250"></canvas>
    </div>
</div>

<!-- Tableau détaillé -->
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">Détail des ventes</h3>
    </div>
    <div class="p-6 overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Période</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Commandes</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">CA</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Panier moyen</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Évolution</th>
                </tr>
            </thead>
            <tbody>
                @forelse($salesData ?? [] as $data)
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ $data['period'] }}</td>
                        <td class="px-4 py-3 text-right text-sm text-gray-600">{{ $data['orders'] }}</td>
                        <td class="px-4 py-3 text-right text-sm font-semibold text-gray-800">
                            {{ number_format($data['revenue'], 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-4 py-3 text-right text-sm text-gray-600">
                            {{ number_format($data['average'], 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if($data['growth'] > 0)
                                <span class="text-green-600 text-sm">
                                    <i class="fas fa-arrow-up mr-1"></i> +{{ number_format($data['growth'], 1) }}%
                                </span>
                            @elseif($data['growth'] < 0)
                                <span class="text-red-600 text-sm">
                                    <i class="fas fa-arrow-down mr-1"></i> {{ number_format($data['growth'], 1) }}%
                                </span>
                            @else
                                <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-chart-line text-4xl block mb-2 text-gray-300"></i>
                            Aucune donnée disponible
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
        // Ventes mensuelles
        const monthlyCtx = document.getElementById('monthlySalesChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: @json($monthlyLabels ?? []),
                datasets: [{
                    label: 'Ventes (FCFA)',
                    data: @json($monthlyData ?? []),
                    backgroundColor: 'rgba(99, 102, 241, 0.8)',
                    borderColor: 'rgb(99, 102, 241)',
                    borderWidth: 2,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value >= 1000 ? (value / 1000).toFixed(0) + 'k' : value;
                            }
                        }
                    }
                }
            }
        });
        
        // Ventes par catégorie
        const categoryCtx = document.getElementById('categorySalesChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: @json($categoryLabels ?? []),
                datasets: [{
                    data: @json($categoryData ?? []),
                    backgroundColor: [
                        '#4F46E5', '#7C3AED', '#EC4899', '#F59E0B',
                        '#10B981', '#3B82F6', '#EF4444', '#8B5CF6',
                        '#14B8A6', '#F97316'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Top 10 produits
        const productsCtx = document.getElementById('topProductsChart').getContext('2d');
        new Chart(productsCtx, {
            type: 'bar',
            data: {
                labels: @json($topProductsLabels ?? []),
                datasets: [{
                    label: 'Ventes (FCFA)',
                    data: @json($topProductsData ?? []),
                    backgroundColor: 'rgba(99, 102, 241, 0.8)',
                    borderColor: 'rgb(99, 102, 241)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value >= 1000 ? (value / 1000).toFixed(0) + 'k' : value;
                            }
                        }
                    }
                }
            }
        });
        
        // Statut des commandes
        const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'pie',
            data: {
                labels: @json($statusLabels ?? []),
                datasets: [{
                    data: @json($statusData ?? []),
                    backgroundColor: [
                        '#F59E0B', '#3B82F6', '#10B981', '#4F46E5',
                        '#EF4444', '#8B5CF6', '#EC4899'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection