@extends('admin.layouts.app')

@section('title', 'Stock faible - Platô.io')
@section('header', 'Alerte stock faible')

@section('content')
<div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded">
    <div class="flex items-center">
        <div class="flex-shrink-0">
            <i class="fas fa-exclamation-triangle text-yellow-400 text-2xl"></i>
        </div>
        <div class="ml-3">
            <p class="text-sm text-yellow-700">
                <strong>⚠️ Alerte stock :</strong> 
                {{ $products->count() }} produit(s) sont en stock faible.
            </p>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">Produits en stock faible</h3>
        <p class="text-sm text-gray-500">Ces produits nécessitent un réapprovisionnement</p>
    </div>
    
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Stock actuel</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Seuil min</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Manque</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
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
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $product->category->name ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center text-sm font-mono text-gray-600">{{ $product->sku }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="text-sm font-bold text-red-600">{{ $product->stock_quantity }}</span>
                            </td>
                            <td class="px-4 py-3 text-center text-sm text-gray-600">{{ $product->min_stock_threshold }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="text-sm font-bold text-red-600">
                                    {{ $product->min_stock_threshold - $product->stock_quantity }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button onclick="openStockModal({{ $product->id }})" 
                                        class="bg-indigo-600 text-white px-3 py-1 rounded-lg hover:bg-indigo-700 transition text-sm">
                                    <i class="fas fa-edit mr-1"></i> Mettre à jour
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-500">
                                <i class="fas fa-check-circle text-5xl block mb-3 text-green-300"></i>
                                <p class="text-lg font-medium text-gray-600">Aucun produit en stock faible</p>
                                <p class="text-sm text-gray-400 mt-1">Tous les produits ont un stock suffisant</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal mise à jour stock (réutilisé) -->
@include('admin.stock.partials.modal')
@endsection