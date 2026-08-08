@extends('admin.layouts.app')

@section('title', 'Détails du fournisseur - Platô.io')
@section('header', 'Fournisseur')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">{{ $supplier->company_name ?? $supplier->name }}</h1>
            <p class="text-sm text-gray-500">{{ $supplier->email }}</p>
        </div>
        <a href="{{ route('admin.suppliers.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
            Retour à la liste
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="space-y-3">
            <p><strong>Contact :</strong> {{ $supplier->contact_name ?? 'N/A' }}</p>
            <p><strong>Téléphone :</strong> {{ $supplier->phone ?? 'N/A' }}</p>
            <p><strong>Adresse :</strong> {{ $supplier->address ?? 'N/A' }}</p>
            <p><strong>Ville :</strong> {{ $supplier->city ?? 'N/A' }}</p>
            <p><strong>Pays :</strong> {{ $supplier->country ?? 'N/A' }}</p>
        </div>
        <div class="space-y-3">
            <p><strong>Site web :</strong> <a href="{{ $supplier->website }}" class="text-indigo-600 hover:text-indigo-800">{{ $supplier->website }}</a></p>
            <p><strong>N° TVA :</strong> {{ $supplier->tax_id ?? 'N/A' }}</p>
            <p><strong>Statut :</strong> <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $supplier->status === 'active' ? 'bg-green-100 text-green-700' : ($supplier->status === 'blocked' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-800') }}">{{ ucfirst($supplier->status) }}</span></p>
            <p><strong>Produits actifs :</strong> {{ $activeProducts }}</p>
            <p><strong>Valeur totale du stock :</strong> {{ number_format($totalStockValue ?? 0, 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    <div class="bg-gray-50 rounded-xl p-4">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Produits récents</h2>
        @if($supplier->products->isEmpty())
            <p class="text-gray-600">Aucun produit lié à ce fournisseur.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-white border-b border-gray-200">
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($supplier->products as $product)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $product->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $product->sku }}</td>
                                <td class="px-4 py-3 text-sm font-semibold text-gray-800">{{ number_format($product->selling_price, 0, ',', ' ') }} FCFA</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $product->stock_quantity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
