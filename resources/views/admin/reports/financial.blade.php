@extends('admin.layouts.app')

@section('title', 'Rapport financier - Platô.io')
@section('header', 'Rapport financier')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Revenus totaux</p>
        <p class="text-2xl font-bold text-green-600">{{ number_format($totalRevenue ?? 0, 0, ',', ' ') }} FCFA</p>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Dépenses totales</p>
        <p class="text-2xl font-bold text-red-600">{{ number_format($totalExpenses ?? 0, 0, ',', ' ') }} FCFA</p>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Bénéfice net</p>
        <p class="text-2xl font-bold text-indigo-600">{{ number_format($netProfit ?? 0, 0, ',', ' ') }} FCFA</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Évolution des revenus</h3>
        <canvas id="revenueChart" height="250"></canvas>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Répartition des dépenses</h3>
        <canvas id="expensesChart" height="250"></canvas>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">Détail financier</h3>
    </div>
    <div class="p-6 overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catégorie</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Pourcentage</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t border-gray-200">
                    <td class="px-4 py-3 text-sm font-medium text-gray-800">Ventes</td>
                    <td class="px-4 py-3 text-right text-sm font-semibold text-green-600">
                        {{ number_format($salesRevenue ?? 0, 0, ',', ' ') }} FCFA
                    </td>
                    <td class="px-4 py-3 text-center text-sm text-gray-600">{{ number_format($salesPercentage ?? 0, 1) }}%</td>
                    <td class="px-4 py-3 text-sm text-gray-600">Revenus des ventes</td>
                </tr>
                <tr class="border-t border-gray-200">
                    <td class="px-4 py-3 text-sm font-medium text-gray-800">Frais de livraison</td>
                    <td class="px-4 py-3 text-right text-sm text-red-600">
                        -{{ number_format($shippingCosts ?? 0, 0, ',', ' ') }} FCFA
                    </td>
                    <td class="px-4 py-3 text-center text-sm text-gray-600">{{ number_format($shippingPercentage ?? 0, 1) }}%</td>
                    <td class="px-4 py-3 text-sm text-gray-600">Frais de transport</td>
                </tr>
                <tr class="border-t border-gray-200">
                    <td class="px-4 py-3 text-sm font-medium text-gray-800">Frais de stock</td>
                    <td class="px-4 py-3 text-right text-sm text-red-600">
                        -{{ number_format($storageCosts ?? 0, 0, ',', ' ') }} FCFA
                    </td>
                    <td class="px-4 py-3 text-center text-sm text-gray-600">{{ number_format($storagePercentage ?? 0, 1) }}%</td>
                    <td class="px-4 py-3 text-sm text-gray-600">Gestion du stock</td>
                </tr>
                <tr class="border-t border-gray-200">
                    <td class="px-4 py-3 text-sm font-medium text-gray-800">Taxes</td>
                    <td class="px-4 py-3 text-right text-sm text-red-600">
                        -{{ number_format($taxCosts ?? 0, 0, ',', ' ') }} FCFA
                    </td>
                    <td class="px-4 py-3 text-center text-sm text-gray-600">{{ number_format($taxPercentage ?? 0, 1) }}%</td>
                    <td class="px-4 py-3 text-sm text-gray-600">TVA et taxes</td>
                </tr>
                <tr class="border-t border-gray-200 font-bold">
                    <td class="px-4 py-3 text-sm text-gray-800">Total</td>
                    <td class="px-4 py-3 text-right text-lg text-indigo-600">
                        {{ number_format($netProfit ?? 0, 0, ',', ' ') }} FCFA
                    </td>
                    <td class="px-4 py-3 text-center text-sm text-gray-600">100%</td>
                    <td class="px-4 py-3 text-sm text-gray-600">Bénéfice net</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Revenus chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: @json($revenueLabels ?? []),
                datasets: [{
                    label: 'Revenus',
                    data: @json($revenueData ?? []),
                    borderColor: 'rgb(99, 102, 241)',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: true,
                    tension: 0.4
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
                                return (value / 1000).toFixed(0) + 'k';
                            }
                        }
                    }
                }
            }
        });
        
        // Dépenses chart
        const expensesCtx = document.getElementById('expensesChart').getContext('2d');
        new Chart(expensesCtx, {
            type: 'pie',
            data: {
                labels: @json($expensesLabels ?? []),
                datasets: [{
                    data: @json($expensesData ?? []),
                    backgroundColor: ['#F59E0B', '#EF4444', '#8B5CF6', '#EC4899']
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