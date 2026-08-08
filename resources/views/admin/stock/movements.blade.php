@extends('admin.layouts.app')

@section('title', 'Mouvements de stock - Platô.io')
@section('header', 'Mouvements de stock')

@section('content')
<!-- Filtres -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Produit</label>
            <select name="product_id" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent min-w-[200px]">
                <option value="">Tous les produits</option>
                @foreach($products ?? [] as $product)
                    <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }} ({{ $product->sku }})
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
            <select name="type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <option value="">Tous</option>
                <option value="add" {{ request('type') == 'add' ? 'selected' : '' }}>Ajout</option>
                <option value="remove" {{ request('type') == 'remove' ? 'selected' : '' }}>Retrait</option>
                <option value="adjust" {{ request('type') == 'adjust' ? 'selected' : '' }}>Ajustement</option>
                <option value="initial" {{ request('type') == 'initial' ? 'selected' : '' }}>Initial</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
            <i class="fas fa-filter mr-2"></i> Filtrer
        </button>
        <a href="{{ route('admin.stock.movements') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
            <i class="fas fa-times mr-2"></i> Réinitialiser
        </a>
        <a href="{{ route('admin.stock.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition ml-auto">
            <i class="fas fa-file-export mr-2"></i> Exporter
        </a>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">Historique des mouvements</h3>
        <span class="text-sm text-gray-500">{{ $movements->total() }} mouvements</span>
    </div>
    
    <div class="p-6 overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ancien stock</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Nouveau stock</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements ?? [] as $movement)
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $movement->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-sm font-medium text-gray-900">{{ $movement->product->name ?? 'Produit supprimé' }}</p>
                            <p class="text-xs text-gray-500">SKU: {{ $movement->product->sku ?? 'N/A' }}</p>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $movement->type === 'add' ? 'bg-green-100 text-green-800' : 
                                   ($movement->type === 'remove' ? 'bg-red-100 text-red-800' : 
                                   ($movement->type === 'adjust' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-600')) }}">
                                <i class="fas {{ $movement->type_icon }} mr-1"></i>
                                {{ $movement->type_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-sm font-semibold {{ $movement->quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center text-sm text-gray-600">{{ $movement->old_quantity }}</td>
                        <td class="px-4 py-3 text-center text-sm font-semibold text-gray-800">{{ $movement->new_quantity }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $movement->user->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $movement->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-gray-500">
                            <i class="fas fa-history text-5xl block mb-3 text-gray-300"></i>
                            <p class="text-lg font-medium text-gray-600">Aucun mouvement de stock</p>
                            <p class="text-sm text-gray-400 mt-1">Les mouvements de stock apparaîtront ici</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if(isset($movements) && method_exists($movements, 'links'))
        <div class="p-4 border-t border-gray-200">
            {{ $movements->links() }}
        </div>
    @endif
</div>
@endsection