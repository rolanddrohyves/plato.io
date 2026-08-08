@extends('admin.layouts.app')

@section('title', 'Détails de la catégorie - Platô.io')
@section('header', 'Détails de la catégorie')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">{{ $category->name }}</h3>
        <div class="flex gap-2">
            <a href="{{ route('admin.categories.edit', $category) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
                <i class="fas fa-edit mr-2"></i> Modifier
            </a>
            <a href="{{ route('admin.categories.index') }}" class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-arrow-left mr-2"></i> Retour
            </a>
        </div>
    </div>
    
    <div class="p-6">
        <!-- Informations de la catégorie -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <h4 class="text-sm font-medium text-gray-500">Nom</h4>
                <p class="text-lg font-semibold text-gray-800">{{ $category->name }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Slug</h4>
                <p class="text-lg font-semibold text-gray-800">{{ $category->slug }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Icône</h4>
                @if($category->icon)
                    <i class="fas fa-{{ $category->icon }} text-2xl text-indigo-600"></i>
                    <span class="ml-2 text-gray-600">fa-{{ $category->icon }}</span>
                @else
                    <span class="text-gray-400">Aucune</span>
                @endif
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Statut</h4>
                @if($category->is_active)
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-1"></i> Actif
                    </span>
                @else
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                        <i class="fas fa-minus-circle mr-1"></i> Inactif
                    </span>
                @endif
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Catégorie parente</h4>
                <p class="text-gray-800">{{ $category->parent->name ?? 'Aucune' }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Position</h4>
                <p class="text-gray-800">{{ $category->position }}</p>
            </div>
            <div class="md:col-span-2">
                <h4 class="text-sm font-medium text-gray-500">Description</h4>
                <p class="text-gray-800">{{ $category->description ?? 'Aucune description' }}</p>
            </div>
        </div>
        
        <!-- Produits de la catégorie -->
        <div class="border-t border-gray-200 pt-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">
                Produits de cette catégorie ({{ $productCount ?? 0 }})
            </h4>
            
            @if(isset($products) && $products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($products as $product)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                            <h5 class="font-medium text-gray-800">{{ $product->name }}</h5>
                            <p class="text-sm text-gray-500">{{ number_format($product->selling_price, 0, ',', ' ') }} FCFA</p>
                            <span class="text-xs {{ $product->stock_quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                <i class="fas {{ $product->stock_quantity > 0 ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                                {{ $product->stock_quantity > 0 ? 'En stock' : 'Rupture' }}
                            </span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            @else
                <p class="text-gray-500 text-center py-8">
                    <i class="fas fa-box text-3xl block mb-2 text-gray-300"></i>
                    Aucun produit dans cette catégorie.
                </p>
            @endif
        </div>
    </div>
</div>
@endsection
