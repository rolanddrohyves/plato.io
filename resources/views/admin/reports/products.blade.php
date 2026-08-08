@extends('admin.layouts.app')

@section('title', 'Rapport des produits - Platô.io')
@section('header', 'Rapport des produits')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Total produits</p>
        <p class="text-2xl font-bold text-gray-800">{{ $totalProducts ?? 0 }}</p>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Produits actifs</p>
        <p class="text-2xl font-bold text-green-600">{{ $activeProducts ?? 0 }}</p>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Stock faible</p>
        <p class="text-2xl font-bold text-red-600">{{ $lowStockProducts ?? 0 }}</p>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Valeur du stock</p>
        <p class="text-2xl font-bold text-gray-800">{{ number_format($stockValue ?? 0, 0, ',', ' ') }} FCFA</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 10 produits (ventes)</h3>
        <div class="space-y-3">
            @forelse($topProducts ?? [] as $product)
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">{{ $product->name }}</p>
                        <p class="text-xs text-gray-500">SKU: {{ $product->sku }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-800">{{ $product->total_sold ?? 0 }} vendus</p>
                        <p class="text-xs text-gray-500">{{ number_format($product->total_revenue ?? 0, 0, ',', ' ') }} FCFA</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Aucune donnée</p>
            @endforelse
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Produits en stock faible</h3>
        <div class="space-y-3">
            @forelse($lowStockList ?? [] as $product)
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">{{ $product->name }}</p>
                        <p class="text-xs text-gray-500">SKU: {{ $product->sku }}</p>
                    </div>
                    <div class="text-right">
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            {{ $product->stock_quantity }} en stock
                        </span>
                        <p class="text-xs text-gray-500 mt-1">Seuil: {{ $product->min_stock_threshold }}</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Aucun produit en stock faible</p>
            @endforelse
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">Liste des produits</h3>
        <a href="{{ route('admin.products.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
            <i class="fas fa-file-export mr-2"></i> Exporter
        </a>
    </div>
    <div class="p-6 overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Vendus</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">CA</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products ?? [] as $product)
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-10 h-10 rounded object-cover mr-3">
                                @else
                                    <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center mr-3">
                                        <i class="fas fa-box text-gray-400"></i>
                                    </div>
                                @endif
                                <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm font-mono text-gray-600">{{ $product->sku }}</td>
                        <td class="px-4 py-3 text-right text-sm font-semibold text-gray-800">
                            {{ number_format($product->selling_price, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $product->stock_quantity > $product->min_stock_threshold ? 'bg-green-100 text-green-800' : 
                                   ($product->stock_quantity > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $product->stock_quantity }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right text-sm text-gray-600">{{ $product->total_sold ?? 0 }}</td>
                        <td class="px-4 py-3 text-right text-sm font-semibold text-gray-800">
                            {{ number_format($product->total_revenue ?? 0, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($product->is_active)
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Actif</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Inactif</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">Aucun produit</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection