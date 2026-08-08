@extends('admin.layouts.app')

@section('title', 'Gestion des produits - Platô.io')
@section('header', 'Gestion des produits')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200 flex flex-wrap justify-between items-center gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">Liste des produits</h3>
            <p class="text-sm text-gray-500">Gerez votre catalogue de produits</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.products.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                <i class="fas fa-file-export mr-2"></i> Exporter
            </a>
            <a href="{{ route('admin.products.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition flex items-center">
                <i class="fas fa-plus mr-2"></i> Ajouter
            </a>
        </div>
    </div>
    
    <div class="p-6">
        <!-- Filtres -->
        <div class="mb-4">
            <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap gap-3">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Rechercher un produit..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
                <div>
                    <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Toutes les categories</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="stock_status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Tous les stocks</option>
                        <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>En stock</option>
                        <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Stock faible</option>
                        <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Rupture</option>
                    </select>
                </div>
                <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-filter mr-1"></i> Filtrer
                </button>
                <a href="{{ route('admin.products.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-times mr-1"></i> Reinitialiser
                </a>
            </form>
        </div>
        
        <!-- Tableau -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categorie</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products ?? [] as $product)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-mono text-gray-600">{{ $product->sku }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    @if($product->hasImage())
                                        <img src="{{ $product->thumbnail_url }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-10 h-10 rounded object-cover mr-3 border border-gray-200"
                                             loading="lazy">
                                    @else
                                        <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center mr-3 border border-gray-200">
                                            <i class="fas fa-box text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ Str::limit($product->short_description ?? '', 50) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $product->category->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-sm text-right">
                                <div>
                                    <span class="font-semibold text-gray-800">
                                        {{ number_format($product->selling_price, 0, ',', ' ') }} FCFA
                                    </span>
                                    @if($product->is_on_sale && $product->sale_discount_percentage)
                                        <span class="block text-xs text-red-600 line-through">
                                            {{ number_format($product->purchase_price, 0, ',', ' ') }} FCFA
                                        </span>
                                        <span class="block text-xs text-green-600">
                                            -{{ number_format($product->sale_discount_percentage, 0) }}%
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div>
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $product->stock_quantity > 10 ? 'bg-green-100 text-green-800' : 
                                           ($product->stock_quantity > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $product->stock_quantity }}
                                    </span>
                                    @if($product->stock_quantity <= $product->min_stock_threshold && $product->stock_quantity > 0)
                                        <p class="text-xs text-yellow-600 mt-1">
                                            <i class="fas fa-exclamation-triangle mr-1"></i> Stock faible
                                        </p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex flex-col items-center gap-1">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                        <i class="fas {{ $product->is_active ? 'fa-check-circle' : 'fa-minus-circle' }} mr-1"></i>
                                        {{ $product->is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                    @if($product->is_featured)
                                        <span class="text-xs text-yellow-600">
                                            <i class="fas fa-star mr-1"></i> Une
                                        </span>
                                    @endif
                                    @if($product->is_best_seller)
                                        <span class="text-xs text-orange-600">
                                            <i class="fas fa-crown mr-1"></i> Best-seller
                                        </span>
                                    @endif
                                    @if($product->is_new)
                                        <span class="text-xs text-blue-600">
                                            <i class="fas fa-fire mr-1"></i> Nouveau
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.products.show', $product) }}" 
                                       class="text-blue-600 hover:text-blue-800 transition" 
                                       title="Voir les details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" 
                                       class="text-yellow-600 hover:text-yellow-800 transition" 
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.products.toggle-status', $product) }}" 
                                       class="text-{{ $product->is_active ? 'orange' : 'green' }}-600 hover:text-{{ $product->is_active ? 'orange' : 'green' }}-800 transition" 
                                       title="{{ $product->is_active ? 'Desactiver' : 'Activer' }}"
                                       onclick="event.preventDefault(); document.getElementById('toggle-status-form-{{ $product->id }}').submit();">
                                        <i class="fas {{ $product->is_active ? 'fa-pause-circle' : 'fa-play-circle' }}"></i>
                                    </a>
                                    <form id="toggle-status-form-{{ $product->id }}" 
                                          action="{{ route('admin.products.toggle-status', $product) }}" 
                                          method="POST" 
                                          class="hidden">
                                        @csrf
                                        @method('PATCH')
                                    </form>
                                    <button onclick="confirmDelete('delete-form-{{ $product->id }}')" 
                                            class="text-red-600 hover:text-red-800 transition" 
                                            title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $product->id }}" 
                                          action="{{ route('admin.products.destroy', $product) }}" 
                                          method="POST" 
                                          class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-gray-500">
                                <i class="fas fa-boxes text-5xl block mb-3 text-gray-300"></i>
                                <p class="text-lg font-medium text-gray-600">Aucun produit trouve</p>
                                <p class="text-sm text-gray-400 mt-1">Commencez par ajouter votre premier produit</p>
                                <a href="{{ route('admin.products.create') }}" class="inline-block mt-4 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                                    <i class="fas fa-plus mr-2"></i> Ajouter un produit
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if(isset($products) && method_exists($products, 'links'))
            <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                <div class="text-sm text-gray-500">
                    Affichage de 
                    <span class="font-medium text-gray-700">{{ $products->firstItem() }}</span> a 
                    <span class="font-medium text-gray-700">{{ $products->lastItem() }}</span> sur 
                    <span class="font-medium text-gray-700">{{ $products->total() }}</span> produits
                </div>
                <div>
                    {{ $products->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Confirmation de suppression
    function confirmDelete(formId) {
        if (confirm('Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.')) {
            document.getElementById(formId).submit();
        }
    }
</script>
@endpush
@endsection