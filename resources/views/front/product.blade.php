@extends('front.layouts.app')

@section('title', $product->name . ' - Platô.io')

@section('content')
<div class="container mx-auto px-4 py-8">
    <nav class="text-sm mb-8">
        <a href="{{ route('home') }}" class="text-gray-500 hover:text-indigo-600">Accueil</a>
        <span class="text-gray-400 mx-2">/</span>
        <a href="{{ route('shop.index') }}" class="text-gray-500 hover:text-indigo-600">Boutique</a>
        <span class="text-gray-400 mx-2">/</span>
        @if($product->category)
            <a href="{{ route('shop.category', $product->category->slug) }}" class="text-gray-500 hover:text-indigo-600">
                {{ $product->category->name }}
            </a>
            <span class="text-gray-400 mx-2">/</span>
        @endif
        <span class="text-gray-800">{{ $product->name }}</span>
    </nav>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Image -->
        <div>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="w-full rounded-lg shadow-lg">
            @else
                <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center">
                    <i class="fas fa-box text-gray-400 text-6xl"></i>
                </div>
            @endif
        </div>
        
        <!-- Informations -->
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
            
            @if($product->brand)
                <p class="text-gray-500 mb-2">Marque: <span class="font-medium">{{ $product->brand }}</span></p>
            @endif
            
            <div class="flex items-center mb-4">
                <div class="flex text-yellow-400">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star{{ $i <= round($product->average_rating) ? '' : '-o' }}"></i>
                    @endfor
                </div>
                <span class="text-sm text-gray-500 ml-2">({{ $product->reviews_count ?? 0 }} avis)</span>
            </div>
            
            <div class="mb-4">
                @if($product->is_on_sale && $product->sale_discount_percentage)
                    <span class="text-2xl text-gray-400 line-through">{{ number_format($product->selling_price, 0, ',', ' ') }} FCFA</span>
                    <span class="text-3xl font-bold text-red-600 ml-2">
                        {{ number_format($product->final_price, 0, ',', ' ') }} FCFA
                    </span>
                    <span class="ml-2 bg-red-500 text-white text-sm px-2 py-1 rounded-full">
                        -{{ $product->sale_discount_percentage }}%
                    </span>
                @else
                    <span class="text-3xl font-bold text-gray-800">
                        {{ number_format($product->selling_price, 0, ',', ' ') }} FCFA
                    </span>
                @endif
            </div>
            
            <p class="text-gray-600 mb-6">{{ $product->short_description }}</p>
            
            <div class="mb-6">
                <p class="text-sm text-gray-500">Disponibilité:</p>
                @if($product->stock_quantity > 0)
                    <span class="text-green-600 font-medium">
                        <i class="fas fa-check-circle mr-1"></i> En stock ({{ $product->stock_quantity }} unités)
                    </span>
                @else
                    <span class="text-red-600 font-medium">
                        <i class="fas fa-times-circle mr-1"></i> Rupture de stock
                    </span>
                @endif
            </div>
            
            @if($product->stock_quantity > 0)
                <div class="flex gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantité</label>
                        <input type="number" id="quantity" value="1" min="1" max="{{ $product->stock_quantity }}"
                               class="w-20 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>
                    <button onclick="addToCartWithQuantity({{ $product->id }})" 
                            class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                        <i class="fas fa-shopping-cart mr-2"></i> Ajouter au panier
                    </button>
                </div>
            @endif
            
            <div class="mt-6 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-500">
                    <i class="fas fa-shield-alt mr-1"></i> Garantie {{ $product->warranty_months }} mois
                </p>
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-undo mr-1"></i> Retour sous 14 jours
                </p>
            </div>
        </div>
    </div>
    
    <!-- Description détaillée -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold mb-4">Description détaillée</h2>
        <div class="prose max-w-none text-gray-600">
            {!! nl2br($product->long_description ?? $product->description) !!}
        </div>
    </div>
    
    <!-- Spécifications techniques -->
    @if($product->specifications)
        <div class="mt-8">
            <h2 class="text-2xl font-bold mb-4">Spécifications techniques</h2>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <tbody>
                        @foreach(json_decode($product->specifications, true) ?? [] as $key => $value)
                            <tr class="border-t border-gray-200">
                                <td class="px-6 py-3 bg-gray-50 font-medium text-gray-700 w-1/3">{{ $key }}</td>
                                <td class="px-6 py-3 text-gray-600">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
    
    <!-- Produits similaires -->
    @if($related && $related->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold mb-4">Produits similaires</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($related as $product)
                    @include('front.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
    function addToCartWithQuantity(productId) {
        const quantity = document.getElementById('quantity').value;
        
        fetch(`/cart/add/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartBadge(data.cart_count);
                alertify.success(data.message);
            } else {
                alertify.error(data.message);
            }
        })
        .catch(error => {
            alertify.error('Erreur lors de l\'ajout au panier');
        });
    }
</script>
@endsection