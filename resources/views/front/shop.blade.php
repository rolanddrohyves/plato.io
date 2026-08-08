@extends('front.layouts.app')

@section('title', 'Boutique - Platô.io')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Boutique</h1>
    
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar filtres -->
        <aside class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow p-4 sticky top-24">
                <h3 class="font-semibold text-gray-800 mb-4">Filtres</h3>
                
                <form method="GET" action="{{ route('shop.index') }}">
                    <!-- Catégories -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                        <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">Toutes</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Prix -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prix (FCFA)</label>
                        <div class="flex gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" 
                                   placeholder="Min" 
                                   class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" 
                                   placeholder="Max" 
                                   class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>
                    </div>
                    
                    <!-- Tri -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Trier par</label>
                        <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">Par défaut</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Popularité</option>
                            <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Note</option>
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Plus récent</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-filter mr-2"></i> Appliquer
                    </button>
                    
                    <a href="{{ route('shop.index') }}" class="block text-center mt-2 text-sm text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times mr-1"></i> Réinitialiser
                    </a>
                </form>
            </div>
        </aside>
        
        <!-- Liste des produits -->
        <div class="flex-1">
            <div class="flex justify-between items-center mb-4">
                <p class="text-gray-600">{{ $products->total() }} produit(s) trouvé(s)</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                    @include('front.partials.product-card', ['product' => $product])
                @empty
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-search text-5xl text-gray-300 block mb-4"></i>
                        <p class="text-gray-500 text-lg">Aucun produit trouvé</p>
                        <a href="{{ route('shop.index') }}" class="text-indigo-600 hover:underline mt-2 inline-block">
                            Voir tous les produits
                        </a>
                    </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection